<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Staff;
use App\Models\UserRole;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('pages.admin.master.user');
    }

    public function getData()
    {
        $checkRole = Staff::join('User_Role', 'v_staff.id', '=', 'User_Role.Staff_Id')
            ->join('Mstr_Role', 'User_Role.Role_Id', '=', 'Mstr_Role.Role_Id')
            ->select(
                'v_staff.*',
                'Mstr_Role.Name as role_name',
                'Mstr_Role.Role_Id as role_id',
                'User_Role.User_Role_Id as user_role_id'
            )
            ->get();

        $no = 1;
        foreach ($checkRole as $item) {
            $item->no = $no++;
        }

        return response()->json([
            'data' => $checkRole,
            'recordsTotal' => $checkRole->count(),
        ]);
    }

    public function getDataStaff()
    {
        $staff = Staff::select('id', 'name')->get();
        return response()->json($staff);
    }

    public function getRoleUser()
    {
        $role = Role::select('Role_Id', 'Name')->get();
        return response()->json($role);
    }

    public function storeData(Request $request)
    {
        try {
            //code...
            $validated = $request->validate([
                'staff_id' => 'required',
                'role_id' => 'required',
            ]);

            $exist = UserRole::where('Staff_Id', $request->staff_id)->first();

            if ($exist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff sudah memiliki role'
                ], 422);
            }

            $userNew = UserRole::create([
                'Staff_Id' => $request->staff_id,
                'Role_Id' => $request->role_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Error creating data: ' . $th->getMessage()
            ], 500);
        }
    }

    public function deleteData(Request $request)
    {
        try {
            //code...
            $user = UserRole::find($request->id);
            $user->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Error deleting data: ' . $th->getMessage()
            ], 500);
        }
    }
}
