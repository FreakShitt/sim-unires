<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Jobs\MahasiswaSyncJob;
use App\Models\Mahasiswa;
use App\Models\Myklass_Moodle;
use App\Models\Resident;
use App\Models\SyncJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('pages.admin.resident.mahasiswa');
    }

    public function getDataMahasiswa(Request $request)
    {
        if ($request->angkatan_id != null) {
            # code...
            $dataMahasiswa = Resident::select('mahasiswa.id', 'mahasiswa.nama', 'mahasiswa.email', 'mahasiswa.user_moodle_id', 'mahasiswa.nim')
                ->join('mahasiswa', 'resident.mahasiswa_id', '=', 'mahasiswa.id')
                ->join('kamar', 'resident.kamar_id', '=', 'kamar.id')
                ->join('usroh', 'kamar.usroh_id', '=', 'usroh.id')
                ->join('model_has_roles', function ($join) {
                    $join->on('resident.id', '=', 'model_has_roles.model_id')
                        ->where('model_has_roles.model_type', '=', 'App\\Models\\Resident');
                })
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->where('roles.name', '=', 'Resident')
                ->where('resident.tahun_ajaran_id', $request->angkatan_id)
                ->where('resident.status_resident', 1)
                ->get();
            $no = 1;
            foreach ($dataMahasiswa as $value) {
                $value->no = $no++;
            }

            return response()->json([
                'data' => $dataMahasiswa,
                'recordsTotal' => $dataMahasiswa->count()
            ]);
        }
    }

    public function UpdateDataMahasiswa(Request $request)
    {
        $mahasiswa = Mahasiswa::find($request->id);
        $mahasiswa->email = $request->email;
        $mahasiswa->save();
        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Diupdate'
        ]);
    }

    public function syncMahasiswaAll(Request $request)
    {
        try {
            // Generate unique job ID
            $jobId = Str::uuid();

            // Create job record
            $syncJob = SyncJob::create([
                'job_id' => $jobId,
                'type' => 'mahasiswa_sync',
                'status' => 'running',
                'data' => [
                    'angkatan_id' => $request->angkatan_id
                ]
            ]);

            // Dispatch job to background
            MahasiswaSyncJob::dispatch($jobId, $request->angkatan_id);

            return response()->json([
                'success' => true,
                'message' => 'Proses sinkronisasi dimulai',
                'job_id' => $jobId
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 200);
        }
    }

    public function checkSyncStatus(Request $request)
    {
        try {
            $jobId = $request->job_id;
            $syncJob = SyncJob::where('job_id', $jobId)->first();

            if (!$syncJob) {
                return response()->json([
                    'success' => false,
                    'message' => 'Job tidak ditemukan'
                ], 404);
            }

            if ($syncJob->status === 'completed') {
                return response()->json([
                    'success' => true,
                    'status' => 'completed',
                    'result' => $syncJob->result
                ]);
            } elseif ($syncJob->status === 'failed') {
                return response()->json([
                    'success' => false,
                    'status' => 'failed',
                    'message' => $syncJob->error
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'status' => 'running',
                    'message' => 'Proses masih berjalan...'
                ]);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }

    public function syncMahasiswa1(Request $request)
    {
        try {
            $functionname_create_user = 'core_user_create_users';
            $functionname_get_user = 'core_user_get_users';

            $dataMahasiswa = Resident::select('mahasiswa.id', 'mahasiswa.nama', 'mahasiswa.email', 'mahasiswa.user_moodle_id', 'mahasiswa.nim')
                ->join('mahasiswa', 'resident.mahasiswa_id', '=', 'mahasiswa.id')
                ->where('mahasiswa.nim', $request->nim)
                ->where('resident.status_resident', 1)
                ->orderBy('mahasiswa.id', 'asc')
                ->first();
            if ($dataMahasiswa == null) {
                return response()->json([
                    "success" => false,
                    "code" => '1',
                    "message" => 'Data mahasiswa tidak ditemukan'
                ], 200);
            }
            $moodleUrl = Myklass_Moodle::where('id', 1)->first();
            $url_moodle = $moodleUrl->url . $moodleUrl->token;
            $x = 1;
            $log = [];
            $log['NOTFOUND'] = '';
            if ($dataMahasiswa->email == null || $dataMahasiswa->email == '') {
                # code...;
                $log['EMAILNULL'][$x] = $dataMahasiswa->nim;
                return response()->json([
                    "success" => false,
                    "code" => '1',
                    "message" => 'Email mahasiswa tidak ditemukan',
                    "log" => $log
                ]);
            } else {
                $serverurl = $url_moodle . '&wsfunction=' . $functionname_get_user;
                $params = '&criteria[0][key]=username&criteria[0][value]=' . $dataMahasiswa->email;
                $restformat = '&moodlewsrestformat=json';
                $url = str_replace(" ", "%20", $serverurl . $params . $restformat);
                $response = Curl::to($url)->get();
                $response = json_decode($response, true);
                if ($response['users'] != null) {
                    # code...
                    $update_data_mhs = Mahasiswa::where([
                        ['nim', '=', $dataMahasiswa->nim],
                    ])->update([
                        'user_moodle_id' => $response['users'][0]['id'],
                    ]);
                } else {
                    if ($dataMahasiswa->email != null || $dataMahasiswa->email != '') {
                        $serverurl_new = $url_moodle . '&wsfunction=' . $functionname_create_user;
                        $params_new = '&users[0][username]=' . $dataMahasiswa->email . '&users[0][auth]=ldap&users[0][password]=UMY-' . $dataMahasiswa->nim . '&users[0][firstname]=' . $dataMahasiswa->nama . '&users[0][lastname]=' . $dataMahasiswa->nim . '&users[0][email]=' . $dataMahasiswa->email;
                        $restformat_new = '&moodlewsrestformat=json';
                        $url_new = str_replace(" ", "%20", $serverurl_new . $params_new . $restformat_new);
                        $response_new = Curl::to($url_new)->get();
                        $response_new = json_decode($response_new, true);
                        
                        if (count($response_new) == 3) {
                            return response()->json([
                                "success" => false,
                                "code" => '2',
                                "message" => 'Email ' . $dataMahasiswa->email . ' (' . $dataMahasiswa->nim . ') Sudah digunakan'
                            ], 200);
                        } else {
                            $update_data_mhs = Mahasiswa::where([
                                ['nim', '=', $dataMahasiswa->nim],
                            ])->update([
                                'user_moodle_id' => $response_new[0]['id'],
                            ]);
                        }
                        $log['TERISI'][$x] = $dataMahasiswa->nim;
                    } else {
                        $log['NOTFOUND'][$x] = $dataMahasiswa->nim . ', ' . $log['NOTFOUND'];
                        return response()->json([
                            "success" => false,
                            "code" => '1',
                            "message" => 'Email mahasiswa tidak ditemukan',
                            "log" => $log
                        ]);
                    }
                }
            }
            $total = $x;

            return response()->json([
                "success" => true,
                "message" => 'Data berhasil disinkronkan',
                "total" => $total,
                "log" => $log
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "success" => false,
                "code" => '1',
                "message" => $th->getMessage()
            ], 200);
        }
    }

    public function getPageMahasiswaOffered()
    {
        return view('pages.admin.resident.mahasiswa-offered');
    }

    public function getPageMahasiswaKaderisasi()
    {
        return view('pages.admin.resident.mahasiswa-kaderisasi');
    }

    public function ringkasanOffered(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $result = DB::select("
            SELECT
                m.nim,
                m.nama AS nama_mahasiswa,
                m.jenis_kelamin,
                COUNT(DISTINCT o.Pembinaan_Offered_Id) AS total_kegiatan,
                COALESCE(SUM(rk.Is_Hadir), 0) AS total_sesi_hadir,
                CASE 
                    WHEN COUNT(od.Pembinaan_Offered_Detail_Id) > 0 
                    THEN ROUND(COALESCE(SUM(rk.Is_Hadir), 0) / COUNT(od.Pembinaan_Offered_Detail_Id) * 100, 2)
                    ELSE 0 
                END AS persen_kehadiran
            FROM
                sim_unires.v_mahasiswa m
            INNER JOIN sim_unires.v_resident r
                ON m.id = r.mahasiswa_id
                AND r.tahun_ajaran_id = :tahunAjaranResident
            LEFT JOIN sim_unires.Pembinaan_Resident_Kehadiran rk
                ON rk.nim COLLATE utf8mb4_unicode_ci = m.nim COLLATE utf8mb4_unicode_ci
            LEFT JOIN sim_unires.Pembinaan_Offered_Detail od
                ON rk.Pembinaan_Offered_Detail_Id = od.Pembinaan_Offered_Detail_Id
            LEFT JOIN sim_unires.Pembinaan_Offered o
                ON od.Pembinaan_Offered_Id = o.Pembinaan_Offered_Id
                AND o.Term_Id = :termId
                AND o.Thajaran_Id = :thajaranId
                AND o.Angkatan_Id = :angkatanId
            GROUP BY
                m.nim, m.nama, m.jenis_kelamin
            ORDER BY
                CASE WHEN m.jenis_kelamin = 'M' THEN 0 ELSE 1 END,
                m.nim ASC
        ", [
                'termId' => $termId,
                'thajaranId' => $thajaranId,
                'angkatanId' => $request->angkatan_id,
                'tahunAjaranResident' => $request->angkatan_id
            ]);

            $no = 1;
            foreach ($result as $key) {
                $key->no = $no++;
            }

            return response()->json([
                'data' => $result,
                'recordsTotal' => count($result)
            ]);
        }
    }


    public function detailOffered(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $thajaranId = $explode[0];
            $termId = $explode[1];
            # code...

            $result = DB::select("
                SELECT
                    rk.nim,
                    m.nama AS nama_mahasiswa,
                    o.Nama AS kegiatan,
                    od.Pembinaan_Offered_Detail_Id AS sesi_id,
                    od.Nama AS nama_sesi,
                    od.Tanggal,
                    rk.Is_Hadir,
                    rk.Catatan
                FROM
                    sim_unires.Pembinaan_Resident_Kehadiran rk
                JOIN
                    sim_unires.Pembinaan_Offered_Detail od
                    ON rk.Pembinaan_Offered_Detail_Id = od.Pembinaan_Offered_Detail_Id
                JOIN
                    sim_unires.Pembinaan_Offered o
                    ON od.Pembinaan_Offered_Id = o.Pembinaan_Offered_Id
                JOIN
                    sim_unires.v_mahasiswa m
                    ON rk.nim COLLATE utf8mb4_unicode_ci = m.nim COLLATE utf8mb4_unicode_ci
                WHERE
                    rk.nim = :nim AND
                    o.Term_Id = :termId AND
                    o.Thajaran_Id = :thajaranId AND
                    o.Angkatan_Id = :angkatanId
                ORDER BY
                    od.Pembinaan_Offered_Detail_Id
            ", [
                'nim' => $request->nim,
                'termId' => $termId,
                'thajaranId' => $thajaranId,
                'angkatanId' => $request->angkatan_id
            ]);
            $no = 1;
            foreach ($result as $item) {
                $item->no = $no++;
            }

            return response()->json([
                'data' => $result,
                'recordsTotal' => count($result)
            ]);
        }
    }

    public function ringkasanKaderisasiResident(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $result = DB::select("
                SELECT
                    m.nim,
                    m.nama AS nama_mahasiswa,
                    m.jenis_kelamin,
                    COUNT(DISTINCT o.Pembinaan_Softskill_Id) AS total_kegiatan,
                    COALESCE(SUM(rk.Is_Hadir), 0) AS total_sesi_hadir,
                    CASE 
                        WHEN COUNT(od.Pembinaan_Softskill_Sesi_Id) > 0 
                        THEN ROUND(COALESCE(SUM(rk.Is_Hadir), 0) / COUNT(od.Pembinaan_Softskill_Sesi_Id) * 100, 2)
                        ELSE 0 
                    END AS persen_kehadiran
                FROM
                    sim_unires.v_mahasiswa m
                INNER JOIN sim_unires.v_resident r
                    ON m.id = r.mahasiswa_id
                    AND r.tahun_ajaran_id = :tahunAjaranResident
                LEFT JOIN sim_unires.Pembinaan_Softskill_Kehadiran rk
                    ON rk.nim COLLATE utf8mb4_unicode_ci = m.nim COLLATE utf8mb4_unicode_ci
                LEFT JOIN sim_unires.Pembinaan_Softskill_Sesi od
                    ON rk.Pembinaan_Softskill_Sesi_Id = od.Pembinaan_Softskill_Sesi_Id
                LEFT JOIN sim_unires.Pembinaan_Softskill o
                    ON od.Pembinaan_Softskill_Id = o.Pembinaan_Softskill_Id
                    AND o.Term_Id = :termId
                    AND o.Thajaran_Id = :thajaranId
                    AND o.Angkatan_Id = :angkatanId
                GROUP BY
                    m.nim, m.nama, m.jenis_kelamin
                ORDER BY
                    CASE WHEN m.jenis_kelamin = 'M' THEN 0 ELSE 1 END,
                    m.nim ASC
            ", [
                'termId' => $termId,
                'thajaranId' => $thajaranId,
                'angkatanId' => $request->angkatan_id,
                'tahunAjaranResident' => $request->angkatan_id
            ]);

            $no = 1;
            foreach ($result as $key) {
                $key->no = $no++;
            }

            return response()->json([
                'data' => $result,
                'recordsTotal' => count($result)
            ]);
        }
    }

    public function detailKaderisasiResident(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $thajaranId = $explode[0];
            $termId = $explode[1];
            # code...

            $result = DB::select("
                SELECT
                    rk.nim,
                    m.nama AS nama_mahasiswa,
                    o.Nama_Kegiatan AS kegiatan,
                    od.Pembinaan_Softskill_Sesi_Id AS sesi_id,
                    od.Nama_Sesi AS nama_sesi,
                    od.Jam,
                    rk.Is_Hadir,
                    rk.Catatan
                FROM
                    sim_unires.Pembinaan_Softskill_Kehadiran rk
                JOIN
                    sim_unires.Pembinaan_Softskill_Sesi od
                    ON rk.Pembinaan_Softskill_Sesi_Id = od.Pembinaan_Softskill_Sesi_Id
                JOIN
                    sim_unires.Pembinaan_Softskill o
                    ON od.Pembinaan_Softskill_Id = o.Pembinaan_Softskill_Id
                JOIN
                    sim_unires.v_mahasiswa m
                    ON rk.nim COLLATE utf8mb4_unicode_ci = m.nim COLLATE utf8mb4_unicode_ci
                WHERE
                    rk.nim = :nim AND
                    o.Term_Id = :termId AND
                    o.Thajaran_Id = :thajaranId AND
                    o.Angkatan_Id = :angkatanId
                ORDER BY
                    od.Pembinaan_Softskill_Id ASC
            ", [
                'nim' => $request->nim,
                'termId' => $termId,
                'thajaranId' => $thajaranId,
                'angkatanId' => $request->angkatan_id
            ]);
            $no = 1;
            foreach ($result as $item) {
                $item->no = $no++;
            }

            return response()->json([
                'data' => $result,
                'recordsTotal' => count($result)
            ]);
        }
    }
}
