<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.admin.login');
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string',
                'password' => 'required|string',
            ]);

            // cari di staff lokal
            $user = Staff::where('username', $request->username)->first();
            $localAuth = $user && Hash::check($request->password, $user->password);

            if ($localAuth) {
                $roleData = $this->checkStaffRole($user);
                if ($roleData) {
                    return $this->successLogin($request, $user->name, $roleData);
                }
            } else {
                // SSO
                $response = Http::asForm()->post('https://sso.umy.ac.id/api/Authentication/Login', [
                    'username' => $request->username,
                    'password' => $request->password,
                ]);

                if (!$response->successful()) {
                    return $this->failedLogin();
                }

                $responseData = $response->json();
                $responseData = $responseData['code'];
                // $responseData = 0;
                if ($responseData === 0) {
                    // cek resident
                    $roleData = $this->checkResidentRole($request->username);
                    if ($roleData->isNotEmpty()) {
                        $ssoName = $roleData->first()->name;
                        return $this->successLogin($request, $ssoName, $roleData);
                    }

                    // kalau bukan resident, cek panitia
                    $checknimmhs = DB::table('v_mahasiswa')
                        ->where('email', $request->username)
                        ->first();

                    if (!$checknimmhs) {
                        return $this->failedLogin();
                    }

                    $roleData = $this->checkPanitiaRole($checknimmhs->nim);
                    if ($roleData) {
                        return $this->successLogin($request, $roleData->name, $roleData);
                    }
                }
            }

            return $this->failedLogin();
        } catch (\Throwable $th) {
            Log::info('Error login: ' . $th->getMessage());
            return $this->failedLogin();
        }
    }


    private function checkStaffRole($user)
    {
        return Staff::where('v_staff.id', $user->id)
            ->join('User_Role', 'v_staff.id', '=', 'User_Role.Staff_Id')
            ->join('Mstr_Role', 'User_Role.Role_Id', '=', 'Mstr_Role.Role_Id')
            ->select(
                'Mstr_Role.Role_Id as role_id',
                'Mstr_Role.Name as role_name',
                'v_staff.name as name'
            )
            ->first();
    }

    private function checkResidentRole($username)
    {


        return DB::table('v_resident as r')
            ->join('v_kamar as k', 'r.kamar_id', '=', 'k.id')
            ->join('v_usroh as u', 'k.usroh_id', '=', 'u.id')
            ->join('v_mahasiswa as m', 'r.mahasiswa_id', '=', 'm.id')
            ->join('v_tahun_ajaran as ta', 'r.tahun_ajaran_id', '=', 'ta.id')
            ->join('v_model_has_roles as mr', function ($join) {
                $join->on('r.id', '=', 'mr.model_id')
                    ->where('mr.model_type', '=', 'App\\Models\\Resident');
            })
            ->join('v_roles as ro', 'mr.role_id', '=', 'ro.id')
            ->where('m.email', $username)
            ->whereIn('ro.name', ['Senior', 'Assistant Senior', 'Supervisor', 'Sub ASR'])
            ->select(
                'ro.id as role_id',
                'ro.name as role_name',
                'm.nama as name',
                'u.id as usroh_id',
                'ta.id as tahun_ajaran_id',
                'ta.tahun_ajaran as tahun_ajaran'
            )
            ->get();
    }

    private function checkPanitiaRole($username)
    {
        $checkPanitia = DB::table('Pembinaan_Softskill_Panitia')
            ->join('v_mahasiswa', function ($join) {
                $join->on(
                    DB::raw('Pembinaan_Softskill_Panitia.nim COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('v_mahasiswa.nim COLLATE utf8mb4_unicode_ci')
                );
            })
            ->whereRaw('Pembinaan_Softskill_Panitia.nim COLLATE utf8mb4_unicode_ci = ?', [$username])
            ->select('Pembinaan_Softskill_Panitia.Pembinaan_Softskill_Id', 'v_mahasiswa.nama')
            ->get();

        if ($checkPanitia) {
            return (object) [
                'role_id' => 99,
                'role_name' => 'panitia',
                'name' => $checkPanitia->first()->nama,
                'pembinaan_softskill_ids' => $checkPanitia->pluck('Pembinaan_Softskill_Id')->toArray()
            ];
        }

        return null;
    }

    private function successLogin(Request $request, $name, $roleData)
    {
        // kalau roleData adalah collection (resident)
        if ($roleData instanceof \Illuminate\Support\Collection) {
            if ($roleData->isEmpty()) {
                return $this->failedLogin();
            }

            $role = $roleData->first();
            $roleName = '';
            if ($role->role_name != 'Admin') {
                # code...
                $roleName ='Tim Pembinaan';
            } else {
                $roleName = 'Admin';
            }
            $userData = [
                'name' => $name,
                'role_id' => $role->role_id,
                'role_name' => $roleName,
                'is_logged_in' => true,
                'usroh_list' => $roleData->map(function ($item) {
                    return [
                        'usroh_id' => $item->usroh_id,
                        'tahun_ajaran_id' => $item->tahun_ajaran_id,
                        'tahun_ajaran' => $item->tahun_ajaran
                    ];
                })->toArray()
            ];
        } else {
            // kalau roleData adalah object tunggal (staff / panitia)
            $userData = [
                'name' => $name,
                'role_id' => $roleData->role_id,
                'role_name' => $roleData->role_name,
                'is_logged_in' => true,
            ];

            if (isset($roleData->pembinaan_softskill_ids)) {
                $userData['pembinaan_softskill_ids'] = $roleData->pembinaan_softskill_ids;
            }
        }

        $request->session()->put('user_data', $userData);

        return response()->json([
            'status' => true,
            'message' => 'Login Berhasil',
            'redirect_url' => route('dashboard'),
        ], 200);
    }



    private function failedLogin()
    {
        return response()->json([
            'status' => false,
            'message' => 'Username atau Password Salah',
            'data' => null
        ], 401);
    }

    public function logout()
    {
        try {

            session()->forget(['user_data', 'is_logged_in']);
            session()->flush();

            return response()->json([
                'status' => true,
                'message' => 'success'
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat logout'
            ], 500);
        }
    }
}
