<?php

namespace App\Http\Controllers\Program;

use App\Http\Controllers\Controller;
use App\Models\Pembinaan_Softskill;
use App\Models\Pembinaan_Softskill_Kehadiran;
use App\Models\Pembinaan_Softskill_Panitia;
use App\Models\Pembinaan_Softskill_Sesi;
use App\Models\Residentnew;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class KegiatanController extends Controller
{
    public function index()
    {
        return view('pages.admin.kegiatan.softskill-program');
    }

    public function getDataSoftskill(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $year = $explode[0];
            $term = $explode[1];

            if (session('user_data')['role_name'] == 'panitia') {
                $dataSoftskill = Pembinaan_Softskill::select(
                    'Pembinaan_Softskill.*',
                    'Mstr_Gender.Name_Gender',
                    'Mstr_Kegiatan.Nama as TypeKegiatan'
                )
                    ->where('Angkatan_Id', $request->angkatan_id)
                    ->where('Thajaran_Id', $year)
                    ->where('Term_Id', $term)
                    ->whereIn('Pembinaan_Softskill_Id', session('user_data')['pembinaan_softskill_ids']) // ⬅️ pakai whereIn
                    ->join('Mstr_Gender', 'Mstr_Gender.Gender', '=', 'Pembinaan_Softskill.Gender')
                    ->join('Mstr_Kegiatan', 'Mstr_Kegiatan.Kegiatan_Id', '=', 'Pembinaan_Softskill.Kegiatan_Id')
                    ->get();
            } else {
                $dataSoftskill = Pembinaan_Softskill::select(
                    'Pembinaan_Softskill.*',
                    'Mstr_Gender.Name_Gender',
                    'Mstr_Kegiatan.Nama as TypeKegiatan'
                )
                    ->where('Angkatan_Id', $request->angkatan_id)
                    ->where('Thajaran_Id', $year)
                    ->where('Term_Id', $term)
                    ->join('Mstr_Gender', 'Mstr_Gender.Gender', '=', 'Pembinaan_Softskill.Gender')
                    ->join('Mstr_Kegiatan', 'Mstr_Kegiatan.Kegiatan_Id', '=', 'Pembinaan_Softskill.Kegiatan_Id')
                    ->get();
            }


            $no = 1;
            foreach ($dataSoftskill as $item) {
                $item->no = $no++;
            }
            return response()->json([
                'data' => $dataSoftskill,
                'recordsTotal' => count($dataSoftskill)
            ]);
        }
    }

    public function createSoftkill(Request $request)
    {
        $request->validate([
            'Semester_Id' => 'required',
            'Angkatan_Id' => 'required',
            'Gender' => 'required',
            'Nama_Kegiatan' => 'required',
            'Tempat_Kegiatan' => 'required',
            'Deskripsi_Kegiatan' => 'required',
            'Waktu_Kegiatan' => 'required',
            'Presensi' => 'required',
            'Jumlah_Sesi' => 'required|integer|min:1',
            'Kegiatan_Id' => 'required'
        ]);
        $explode = explode('/', $request->Semester_Id);
        $year = $explode[0];
        $term = $explode[1];


        try {
            //code...
            DB::beginTransaction();

            $createdKegiatan = Pembinaan_Softskill::create([
                'Thajaran_Id' => $year,
                'Term_Id' => $term,
                'Gender' => $request->Gender,
                'Angkatan_Id' => $request->Angkatan_Id,
                'Nama_Kegiatan' => $request->Nama_Kegiatan,
                'Tempat_Kegiatan' => $request->Tempat_Kegiatan,
                'Deskripsi_Kegiatan' => $request->Deskripsi_Kegiatan,
                'Waktu_Kegiatan' => $request->Waktu_Kegiatan,
                'Presensi' => $request->Presensi,
                'Jumlah_Sesi' => $request->Jumlah_Sesi,
                'Kegiatan_Id' => $request->Kegiatan_Id
            ]);
            if ($createdKegiatan) {
                # code...
                $jumlah = $request->Jumlah_Sesi;
                for ($i = 1; $i <= $jumlah; $i++) {
                    Pembinaan_Softskill_Sesi::create([
                        'Pembinaan_Softskill_Id' => $createdKegiatan->Pembinaan_Softskill_Id,
                        'Sesi' =>  $i,
                        'Nama_Sesi' => $request->Nama_Kegiatan . ' Sesi ' . $i,
                        'Jam' => null,
                        'Materi' => null,
                        'Moderator' => null
                    ]);
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil disimpan'
                ]);
            } else {
                # code...
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Data gagal disimpan'
                ]);
            }
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating data: ' . $th->getMessage()
            ], 500);
        }
    }

    public function updateSoftkill(Request $request)
    {
        $request->validate([
            'Semester_Id' => 'required',
            'Angkatan_Id' => 'required',
            'Gender' => 'required',
            'Nama_Kegiatan' => 'required',
            'Tempat_Kegiatan' => 'required',
            'Deskripsi_Kegiatan' => 'required',
            'Waktu_Kegiatan' => 'required',
            'Presensi' => 'required',
            'Jumlah_Sesi' => 'required|integer|min:1',
            'Kegiatan_Id' => 'required'
        ]);
        $explode = explode('/', $request->Semester_Id);
        $year = $explode[0];
        $term = $explode[1];

        try {
            DB::beginTransaction();

            $updatedKegiatan = Pembinaan_Softskill::where('Pembinaan_Softskill_Id', $request->Pembinaan_Softskill_Id)->update([
                'Thajaran_Id' => $year,
                'Term_Id' => $term,
                'Gender' => $request->Gender,
                'Angkatan_Id' => $request->Angkatan_Id,
                'Nama_Kegiatan' => $request->Nama_Kegiatan,
                'Tempat_Kegiatan' => $request->Tempat_Kegiatan,
                'Deskripsi_Kegiatan' => $request->Deskripsi_Kegiatan,
                'Waktu_Kegiatan' => $request->Waktu_Kegiatan,
                'Presensi' => $request->Presensi,
                'Jumlah_Sesi' => $request->Jumlah_Sesi,
                'Kegiatan_Id' => $request->Kegiatan_Id
            ]);
            if ($updatedKegiatan) {
                # code...
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil disimpan'
                ]);
            } else {
                # code...
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Data gagal disimpan'
                ]);
            }
        } catch (\Throwable $th) {
            //throw $th;

            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating data: ' . $th->getMessage()
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        Pembinaan_Softskill::where('Pembinaan_Softskill_Id', $request->id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function getDataSoftskill_Sesi(Request $request)
    {
        $getDataSesi = Pembinaan_Softskill_Sesi::select('Pembinaan_Softskill_Sesi.*')
            ->where('Pembinaan_Softskill_Id', $request->Pembinaan_Softskill_Id)->get();

        $no = 1;
        foreach ($getDataSesi as $item) {
            $item->no = $no++;
        }
        return response()->json([
            'data' => $getDataSesi,
            'recordsTotal' => count($getDataSesi)
        ]);
    }

    public function storeSesi(Request $request)
    {

        $request->validate([
            'Pembinaan_Softskill_Id' => 'required',
            'Nama_Sesi' => 'required',
            'Jam' => 'required',
            'Pemateri' => 'required',
            'Materi' => 'required',
            'Moderator' => 'required',
        ]);
        $lastSesi = Pembinaan_Softskill_Sesi::where('Pembinaan_Softskill_Id', $request->Pembinaan_Softskill_Id)
            ->max('Sesi');
        $newSesi = $lastSesi ? $lastSesi + 1 : 1;
        Pembinaan_Softskill_Sesi::create([
            'Pembinaan_Softskill_Id' => $request->Pembinaan_Softskill_Id,
            'Nama_Sesi' => $request->Nama_Sesi,
            'Jam' => $request->Jam,
            'Pemateri' => $request->Pemateri,
            'Materi' => $request->Materi,
            'Moderator' => $request->Moderator,
            'Sesi' => $newSesi,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan'
        ]);
    }

    public function updateSesi(Request $request)
    {

        $request->validate([
            'Nama_Sesi' => 'required',
            'Jam' => 'required',
            'Pemateri' => 'required',
            'Materi' => 'required',
            'Moderator' => 'required',
        ]);
        Pembinaan_Softskill_Sesi::where('Pembinaan_Softskill_Sesi_Id', $request->Pembinaan_Softskill_Sesi_Id)->update([
            'Nama_Sesi' => $request->Nama_Sesi,
            'Jam' => $request->Jam,
            'Pemateri' => $request->Pemateri,
            'Materi' => $request->Materi,
            'Moderator' => $request->Moderator,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan'
        ]);
    }

    public function destroySesi(Request $request)
    {
        Log::info($request->id);
        Pembinaan_Softskill_Sesi::where('Pembinaan_Softskill_Sesi_Id', $request->id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function getDataPanitiaSoftSkill(Request $request)
    {

        $getDataPanitia = Pembinaan_Softskill_Panitia::select('Pembinaan_Softskill_Panitia.*')
            ->where('Pembinaan_Softskill_Id', $request->Pembinaan_Softskill_Id)->get();
        $no = 1;
        foreach ($getDataPanitia as $item) {
            $item->no = $no++;
        }
        return response()->json([
            'data' => $getDataPanitia,
            'recordsTotal' => count($getDataPanitia)
        ]);
    }

    public function createdPanitiaSoftSkill(Request $request)
    {

        $request->validate([
            'Resident_Id' => 'required',
            'Pembinaan_Softskill_Id' => 'required',
        ]);
        $getdataMahasiswa = DB::table('v_resident')
            ->select('v_mahasiswa.nim', 'v_mahasiswa.nama')
            ->join('v_mahasiswa', 'v_resident.mahasiswa_id', '=', 'v_mahasiswa.id')
            ->where('v_resident.id', $request->Resident_Id)
            ->first();
        $createdPanitia = Pembinaan_Softskill_Panitia::create([
            'Resident_Id' => $request->Resident_Id,
            'nim' => $getdataMahasiswa->nim,
            'Nama' => $getdataMahasiswa->nama,
            'Pembinaan_Softskill_Id' => $request->Pembinaan_Softskill_Id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
        ]);
    }

    public function deletePanitiaSoftSkill(Request $request)
    {
        Log::info($request->id);
        Pembinaan_Softskill_Panitia::where('Pembinaan_Softskill_Panitia_Id', $request->id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function pageUserMentoringKegiatan(Request $request)
    {
        $pembinaan_softskill_sesi_id = $request->get('pembinaan_softskill_sesi_id');
        $pembinaan_softskill_id = $request->get('pembinaan_softskill_id');

        $softskill = $this->getSoftskill($pembinaan_softskill_id);
        $softskill_sesi = $this->getSoftskillSesi($pembinaan_softskill_sesi_id);
        return view('pages.admin.kegiatan.user-kegiatan', compact(
            'pembinaan_softskill_sesi_id',
            'pembinaan_softskill_id',
            'softskill',
            'softskill_sesi'
        ));
    }

    private function getSoftskill($Pembinaan_Softskill_Id)
    {
        return Pembinaan_Softskill::where('Pembinaan_Softskill_Id', $Pembinaan_Softskill_Id)
            ->join('v_tahun_ajaran', 'v_tahun_ajaran.id', '=', 'Pembinaan_Softskill.Angkatan_Id')
            ->join('Mstr_Term', 'Mstr_Term.Term_Id', '=', 'Pembinaan_Softskill.Term_Id')->first();
    }

    private function getSoftskillSesi($Pembinaan_Softskill_Sesi_Id)
    {
        return Pembinaan_Softskill_Sesi::where('Pembinaan_Softskill_Sesi_Id', $Pembinaan_Softskill_Sesi_Id)->first();
    }

    public function getDataUserSoftSkill(Request $request)
    {
        try {
            $usrohId = $request->usroh_id;
            $pembinaanSoftskillSesiId = $request->pembinaan_softskill_sesi_id;

            // Validasi parameter required
            if (!$usrohId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usroh ID is required',
                    'data' => []
                ], 400);
            }

            if (!$pembinaanSoftskillSesiId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembinaan Offered Detail ID is required',
                    'data' => []
                ], 400);
            }

            // Query untuk mengambil data resident dengan status kehadiran
            $residentUser = Residentnew::select([
                'mh.nim',
                'mh.nama',
                DB::raw('COALESCE(prk.Is_Hadir, 0) as hadir'),
                DB::raw('COALESCE(prk.Catatan, "") as catatan')
            ])
                ->join('v_mahasiswa as mh', 'mh.id', '=', 'v_resident.mahasiswa_id')
                ->join('v_kamar as kr', 'kr.id', '=', 'v_resident.kamar_id')
                ->leftJoin('Pembinaan_Softskill_Kehadiran as prk', function ($join) use ($pembinaanSoftskillSesiId) {
                    $join->on('prk.nim', '=', DB::raw('mh.nim COLLATE utf8mb4_unicode_ci'))
                        ->where('prk.Pembinaan_Softskill_Sesi_Id', '=', $pembinaanSoftskillSesiId);
                })
                ->join('v_usroh as vu', 'kr.usroh_id', '=', 'vu.id')
                ->join('v_model_has_roles as vmhr', function ($join) {
                    $join->on('v_resident.id', '=', 'vmhr.model_id')
                        ->where('vmhr.model_type', 'App\Models\Resident');
                })
                ->join('v_roles as vrs', 'vrs.id', '=', 'vmhr.role_id')
                ->where('vrs.name', 'Resident')
                ->where('kr.usroh_id', $usrohId)
                ->orderBy('mh.nama', 'ASC')
                ->get();
            return response()->json([
                'success' => true,
                'data' => $residentUser,
                'recordsTotal' => $residentUser->count(),
                'message' => 'Data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getDataUserMentoring: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving data: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    public function saveKehadiranSoftskill(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'usroh_id' => 'required',
                'pembinaan_softskill_sesi_id' => 'required',
                'data' => 'required|array',
                'data.*.nim' => 'required|string',
                'data.*.hadir' => 'required',
                'data.*.catatan' => 'nullable|string'
            ]);

            $usrohId = $request->usroh_id;
            $pembinaanSoftskillSesiId = $request->pembinaan_softskill_sesi_id;
            $attendanceData = $request->data;

            DB::beginTransaction();

            $savedCount = 0;
            $updatedCount = 0;

            foreach ($attendanceData as $data) {
                $nim = $data['nim'];
                $hadir = ($data['hadir'] === 'true' || $data['hadir'] === true || $data['hadir'] === 1) ? 1 : 0;
                $catatan = $data['catatan'] ?? '';

                // Check if record already exists
                $existingRecord = Pembinaan_Softskill_Kehadiran::where('nim', $nim)
                    ->where('Pembinaan_Softskill_Sesi_Id', $pembinaanSoftskillSesiId)
                    ->first();

                if ($existingRecord) {
                    // Update existing record
                    $existingRecord->update([
                        'Is_Hadir' => $hadir,
                        'Catatan' => $catatan,
                        'updated_at' => now(),
                        'updated_by' => Session::get('user_data')['name'],
                    ]);
                    $updatedCount++;
                } else {
                    // Create new record
                    Pembinaan_Softskill_Kehadiran::create([
                        'nim' => $nim,
                        'Pembinaan_Softskill_Sesi_Id' => $pembinaanSoftskillSesiId,
                        'Is_Hadir' => $hadir,
                        'Catatan' => $catatan,
                        'created_by' => Session::get('user_data')['name']
                    ]);
                    $savedCount++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Data kehadiran berhasil disimpan. {$savedCount} data baru, {$updatedCount} data diupdate.",
                'data' => [
                    'saved_count' => $savedCount,
                    'updated_count' => $updatedCount,
                    'total_processed' => count($attendanceData)
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error in saveKehadiran: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error saving attendance data: ' . $e->getMessage()
            ], 500);
        }
    }
}
