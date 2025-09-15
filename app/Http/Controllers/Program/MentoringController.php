<?php

namespace App\Http\Controllers\Program;

use App\Http\Controllers\Controller;
use App\Models\Pembinaan;
use App\Models\Pembinaan_Offered;
use App\Models\Pembinaan_Offered_Detail;
use App\Models\Pembinaan_Resident_Kehadiran;
use App\Models\Resident;
use App\Models\Residentnew;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class MentoringController extends Controller
{
    public function index()
    {
        return view('pages.admin.mentoring.program-mentoring');
    }

    public function getDataMentoring(Request $request)
    {
        if ($request->termyear != null && $request->angkatan_id != null) {
            # code...
            $explode = explode('/', $request->termyear);
            $year = $explode[0];
            $term = $explode[1];

            $data = Pembinaan_Offered::select('Pembinaan_Offered_Id', 'Pembinaan_Offered.Nama as Nama_Pembinaan', 'Pembinaan_Offered.Gender', 'Pembinaan_Offered.Pembinaan_Id', 'Pembinaan_Offered.Angkatan_Id', 'Pembinaan_Offered.Term_Id', 'Pembinaan_Offered.Thajaran_Id', 'Name_Gender', 'Jumlah_Pertemuan', 'Mstr_Pembinaan.Nama as Jenis_Pembinaan')
                ->join('Mstr_Pembinaan', 'Mstr_Pembinaan.Pembinaan_Id', '=', 'Pembinaan_Offered.Pembinaan_Id')
                ->join('Mstr_Gender', 'Mstr_Gender.Gender', '=', 'Pembinaan_Offered.Gender')
                ->where('Angkatan_Id', $request->angkatan_id)
                ->where('Term_Id', $term)
                ->where('Thajaran_Id', $year)
                ->get();

            $no = 1;
            foreach ($data as $item) {
                $item->no = $no++;
            }
            return response()->json([
                'data' => $data,
                'recordsTotal' => count($data)
            ]);
        }
    }

    public function createMentoring(Request $request)
    {

        $validate = $request->validate([
            'Angkatan_Id'       => 'required',
            'Semester_Id'       => 'required',
            'Gender'            => 'required',
            'Nama'              => 'required',
            'Jumlah_Pertemuan'  => 'required|integer|min:1',
            'Pembinaan_Id'      => 'required',
        ]);
        $explode   = explode('/', $request->Semester_Id);
        $year      = $explode[0] ?? null;
        $semester  = $explode[1] ?? null;


        $mentoring = Pembinaan_Offered::create([
            'Angkatan_Id'       => $request->Angkatan_Id,
            'Term_Id'           => $semester,
            'Thajaran_Id'       => $year,
            'Gender'            => $request->Gender,
            'Nama'              => $request->Nama,
            'Jumlah_Pertemuan'  => $request->Jumlah_Pertemuan,
            'Pembinaan_Id'      => $request->Pembinaan_Id
        ]);


        if ($mentoring) {
            $jumlah_p = (int) $request->Jumlah_Pertemuan;

            for ($i = 1; $i <= $jumlah_p; $i++) {
                Pembinaan_Offered_Detail::create([
                    'Pembinaan_Offered_Id' => $mentoring->Pembinaan_Offered_Id,
                    'Nama'                 => $mentoring->Nama . ' ' . $i,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan!'
            ]);
        }


        return response()->json([
            'success' => false,
            'message' => 'Gagal menambah data'
        ]);
    }

    public function updateMentoring(Request $request)
    {
        $validate = $request->validate([
            'Pembinaan_Offered_Id' => 'required',
            'Angkatan_Id'          => 'required',
            'Semester_Id'          => 'required',
            'Gender'               => 'required',
            'Nama'                 => 'required',
            'Jumlah_Pertemuan'     => 'required|integer|min:1',
            'Pembinaan_Id'         => 'required',
        ]);

        $explode   = explode('/', $request->Semester_Id);
        $year      = $explode[0] ?? null;
        $semester  = $explode[1] ?? null;

        $mentoring = Pembinaan_Offered::where('Pembinaan_Offered_Id', $request->Pembinaan_Offered_Id)->update([
            'Angkatan_Id'       => $request->Angkatan_Id,
            'Term_Id'           => $semester,
            'Thajaran_Id'       => $year,
            'Gender'            => $request->Gender,
            'Nama'              => $request->Nama,
            'Jumlah_Pertemuan'  => $request->Jumlah_Pertemuan,
            'Pembinaan_Id'      => $request->Pembinaan_Id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupdate'
        ]);
    }

    public function deleteMentoring(Request $request)
    {
        $data = Pembinaan_Offered::find($request->id);
        $data->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function getDetailMentoring(Request $request)
    {
        $data = Pembinaan_Offered_Detail::select('Pembinaan_Offered_Detail_Id', 'Nama', 'Pembinaan_Offered_Id', 'Tanggal', 'Materi', 'Narasi')
            ->where('Pembinaan_Offered_Id', $request->Pembinaan_Offered_Id)
            ->get();

        $no = 1;
        foreach ($data as $key) {
            # code...
            $key->no = $no++;
            $key->Tanggal = $key->Tanggal
                ? Carbon::parse($key->Tanggal)->format('d-m-Y')
                : null;
        }

        return response()->json([
            'data' => $data,
            'recordsTotal' => count($data)
        ]);
    }

    public function updateDetailMentoring(Request $request)
    {
        try {
            //code...

            $request->validate([
                'Pembinaan_Offered_Detail_Id' => 'required',
                'Nama' => 'required',
                'Tanggal' => 'required',
                'Materi' => 'required',
                'Narasi' => 'required',
            ]);
            $date = new DateTime($request->Tanggal);
            $convertTanggal = $date->format('Y-m-d');
            Pembinaan_Offered_Detail::where('Pembinaan_Offered_Detail_Id', $request->Pembinaan_Offered_Detail_Id)->update([
                'Nama' => $request->Nama,
                'Tanggal' => $convertTanggal,
                'Materi' => $request->Materi,
                'Narasi' => $request->Narasi
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diupdate'
            ]);
        } catch (\Throwable $th) {
            //throw $th;

            return response()->json([
                'success' => false,
                'message' => 'Error updating data: ' . $th->getMessage()
            ]);
        }
    }

    public function pageUserMentoring(Request $request)
    {
        $pembinaan_offered_detail_id = $request->get('pembinaan_offered_detail_id');
        $pembinaan_offered_id = $request->get('pembinaan_offered_id');

        $mentoring_offered = $this->getMentoringOffered($pembinaan_offered_id);
        $mentoring_offered_detail = $this->getMentoringDetail($pembinaan_offered_detail_id);
        return view('pages.admin.mentoring.user-mentoring', compact(
            'pembinaan_offered_detail_id',
            'pembinaan_offered_id',
            'mentoring_offered',
            'mentoring_offered_detail'
        ));
    }

    public function getMentoringOffered($pembinaan_offered_id)
    {
        $data = Pembinaan_Offered::where('Pembinaan_Offered_Id', $pembinaan_offered_id)
            ->join('v_tahun_ajaran', 'v_tahun_ajaran.id', '=', 'Pembinaan_Offered.Angkatan_Id')
            ->join('Mstr_Term', 'Mstr_Term.Term_Id', '=', 'Pembinaan_Offered.Term_Id')
            ->first();
        return $data;
    }

    public function getMentoringDetail($pembinaan_offered_detail_id)
    {
        return Pembinaan_Offered_Detail::where('Pembinaan_Offered_Detail_Id', $pembinaan_offered_detail_id)->first();
    }

    public function getDataUserMentoring(Request $request)
    {
        try {
            $usrohId = $request->usroh_id;
            $pembinaanOfferedDetailId = $request->pembinaan_offered_detail_id;

            // Validasi parameter required
            if (!$usrohId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usroh ID is required',
                    'data' => []
                ], 400);
            }

            if (!$pembinaanOfferedDetailId) {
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
                DB::raw('COALESCE(prk.Catatan, "") as catatan'),
                'prk.Tanggal as tanggal',
            ])
                ->join('v_mahasiswa as mh', 'mh.id', '=', 'v_resident.mahasiswa_id')
                ->join('v_kamar as kr', 'kr.id', '=', 'v_resident.kamar_id')
                ->leftJoin('Pembinaan_Resident_Kehadiran as prk', function ($join) use ($pembinaanOfferedDetailId) {
                    $join->on('prk.nim', '=', DB::raw('mh.nim COLLATE utf8mb4_unicode_ci'))
                        ->where('prk.pembinaan_offered_detail_id', '=', $pembinaanOfferedDetailId);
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


    public function saveKehadiran(Request $request)
    {
        try {

            // Validasi input
            $request->validate([
                'usroh_id' => 'required',
                'pembinaan_offered_detail_id' => 'required',
                'data' => 'required|array',
                'data.*.nim' => 'required|string',
                'data.*.hadir' => 'required',
                'data.*.catatan' => 'nullable|string',
                'data.*.tanggal' => 'nullable',
            ]);

            $usrohId = $request->usroh_id;
            $pembinaanOfferedDetailId = $request->pembinaan_offered_detail_id;
            $attendanceData = $request->data;

            DB::beginTransaction();

            $savedCount = 0;
            $updatedCount = 0;

            foreach ($attendanceData as $data) {
                $nim = $data['nim'];
                $hadir = ($data['hadir'] === 'true' || $data['hadir'] === true || $data['hadir'] === 1) ? 1 : 0;
                $catatan = $data['catatan'] ?? '';

                // Check if record already exists
                $existingRecord = Pembinaan_Resident_Kehadiran::where('nim', $nim)
                    ->where('pembinaan_offered_detail_id', $pembinaanOfferedDetailId)
                    ->first();

                if ($existingRecord) {
                    // Update existing record
                    $existingRecord->update([
                        'Is_Hadir' => $hadir,
                        'Catatan' => $catatan,
                        'updated_at' => now(),
                        'updated_by' => Session::get('user_data')['name'],
                        'Tanggal' => $this->convertJsDateToMysql($data['tanggal'])
                    ]);
                    $updatedCount++;
                } else {
                    // Create new record
                    Pembinaan_Resident_Kehadiran::create([
                        'nim' => $nim,
                        'Pembinaan_Offered_Detail_Id' => $pembinaanOfferedDetailId,
                        'Is_Hadir' => $hadir,
                        'Catatan' => $catatan,
                        'created_by' => Session::get('user_data')['name'],
                        'Tanggal' => $this->convertJsDateToMysql($data['tanggal'])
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

    private function convertJsDateToMysql($jsDateString)
    {
        if (empty($jsDateString)) {
            return null;
        }

        try {
            // Parse ISO string langsung
            $carbonDate = \Carbon\Carbon::parse($jsDateString);
            return $carbonDate->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            Log::error('Error parsing ISO date: ' . $e->getMessage());
            return null;
        }
    }
}
