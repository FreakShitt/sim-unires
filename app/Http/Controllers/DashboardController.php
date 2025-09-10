<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // dd(session()->all());
        return view('pages.admin.dashboard.index');
    }

    public function dataResident(Request $request)
    {
        if ($request->angkatan_id != null) {
            $result = DB::select("
            SELECT 
                CASE 
                    WHEN m.jenis_kelamin = 'M' THEN 'Putra'
                    WHEN m.jenis_kelamin = 'F' THEN 'Putri'
                    ELSE 'Unknown'
                END as gender,
                COUNT(*) as jumlah
            FROM 
                sim_unires.v_resident r
            INNER JOIN sim_unires.v_mahasiswa m 
                ON r.mahasiswa_id = m.id
            WHERE 
                r.tahun_ajaran_id = ?
            GROUP BY 
                m.jenis_kelamin
            ORDER BY 
                m.jenis_kelamin
        ", [$request->angkatan_id]);

            // Format data untuk chart
            $chartData = [
                'putra' => 0,
                'putri' => 0,
                'total' => 0
            ];

            foreach ($result as $item) {
                if ($item->gender == 'Putra') {
                    $chartData['putra'] = (int)$item->jumlah;
                } elseif ($item->gender == 'Putri') {
                    $chartData['putri'] = (int)$item->jumlah;
                }
            }

            $chartData['total'] = $chartData['putra'] + $chartData['putri'];

            return response()->json([
                'success' => true,
                'data' => $chartData,
                'raw_data' => $result
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Angkatan ID is required'
        ]);
    }

    public function getDataMonitoring(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $result = DB::select("
            SELECT 
                po.Nama as nama_kegiatan,
                SUM(CASE WHEN prk.Is_Hadir = 1 THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN prk.Is_Hadir = 0 THEN 1 ELSE 0 END) as total_tidak_hadir,
                COUNT(prk.Pembinaan_Resident_Kehadiran_Id) as total_sesi,
                po.Jumlah_Pertemuan
            FROM 
                sim_unires.Pembinaan_Offered po
            LEFT JOIN sim_unires.Pembinaan_Offered_Detail pod 
                ON po.Pembinaan_Offered_Id = pod.Pembinaan_Offered_Id
            LEFT JOIN sim_unires.Pembinaan_Resident_Kehadiran prk 
                ON pod.Pembinaan_Offered_Detail_Id = prk.Pembinaan_Offered_Detail_Id
            WHERE 
                po.Term_Id = ?
                AND po.Thajaran_Id = ?
                AND po.Angkatan_Id = ?
            GROUP BY 
                po.Pembinaan_Offered_Id, po.Nama, po.Jumlah_Pertemuan
            ORDER BY 
                po.Nama
        ", [$termId, $thajaranId, $request->angkatan_id]);

            // Format data untuk chart
            $chartData = [
                'labels' => [],
                'hadir' => [],
                'tidak_hadir' => []
            ];

            foreach ($result as $item) {
                $chartData['labels'][] = $item->nama_kegiatan;
                $chartData['hadir'][] = (int)$item->total_hadir;
                $chartData['tidak_hadir'][] = (int)$item->total_tidak_hadir;
            }

            return response()->json([
                'success' => true,
                'data' => $chartData,
                'raw_data' => $result
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Angkatan ID dan Term Year diperlukan'
        ]);
    }

    public function getDataKaderisasi(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $result = DB::select("
            SELECT 
                po.Nama_Kegiatan as nama_kegiatan,
                SUM(CASE WHEN prk.Is_Hadir = 1 THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN prk.Is_Hadir = 0 THEN 1 ELSE 0 END) as total_tidak_hadir,
                COUNT(prk.Pembinaan_Softskill_Kehadiran_Id) as total_sesi,
                po.Jumlah_Sesi
            FROM 
                sim_unires.Pembinaan_Softskill po
            LEFT JOIN sim_unires.Pembinaan_Softskill_Sesi pod 
                ON po.Pembinaan_Softskill_Id = pod.Pembinaan_Softskill_Id
            LEFT JOIN sim_unires.Pembinaan_Softskill_Kehadiran prk 
                ON pod.Pembinaan_Softskill_Sesi_Id = prk.Pembinaan_Softskill_Sesi_Id
            WHERE 
                po.Term_Id = ?
                AND po.Thajaran_Id = ?
                AND po.Angkatan_Id = ?
            GROUP BY 
                po.Pembinaan_Softskill_Id, po.Nama_Kegiatan, po.Jumlah_Sesi
            ORDER BY 
                po.Nama_Kegiatan
        ", [$termId, $thajaranId, $request->angkatan_id]);

            // Format data untuk chart
            $chartData = [
                'labels' => [],
                'hadir' => [],
                'tidak_hadir' => []
            ];

            foreach ($result as $item) {
                $chartData['labels'][] = $item->nama_kegiatan;
                $chartData['hadir'][] = (int)$item->total_hadir;
                $chartData['tidak_hadir'][] = (int)$item->total_tidak_hadir;
            }

            return response()->json([
                'success' => true,
                'data' => $chartData,
                'raw_data' => $result
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Angkatan ID dan Term Year diperlukan'
        ]);
    }

    public function getDataKlasikal(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $data = DB::table('sim_unires.Myklass_Student_Nilai as msn')
                ->join('sim_unires.Mstr_Course_Offered as co', 'msn.Course_Offered_Id', '=', 'co.Course_Offered_Id')
                ->join('sim_unires.Mstr_Course as c', 'co.Course_Id', '=', 'c.Course_Id')
                ->join('sim_unires.Index_Class as ic', 'co.Index_Class_Id', '=', 'ic.Index_Class_Id')
                ->join('sim_unires.Mstr_Gender as g', 'ic.Gender', '=', 'g.Gender')
                ->selectRaw("
                CONCAT(c.Name_Of_Course, ' ', ic.Name_Class, ' ', g.Name_Gender) as course_label,
                ROUND(AVG(msn.Nilai_Angka), 2) as rata_rata_nilai,
                c.Name_Of_Course,
                ic.Name_Class,
                ic.Gender,
                COUNT(msn.Nilai_Angka) as jumlah_mahasiswa
            ")
                ->whereNotNull('msn.Nilai_Angka')
                ->where('msn.Nilai_Angka', '>', 0)
                ->where('co.Thajaran_Id', $thajaranId)
                ->where('co.Term_Id', $termId)
                ->where('co.Angkatan_Id', $request->angkatan_id)
                ->groupBy('c.Course_Id', 'ic.Index_Class_Id', 'c.Name_Of_Course', 'ic.Name_Class', 'g.Name_Gender')
                ->orderBy('c.Name_Of_Course')
                ->orderBy('ic.Name_Class')
                ->orderBy('ic.Gender')
                ->get();

            // Format data untuk chart
            $chartData = [
                'labels' => [],
                'nilai' => [],
                'colors' => []
            ];

            // Color palette untuk berbagai course
            $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69', '#6f42c1'];

            foreach ($data as $index => $item) {
                $chartData['labels'][] = $item->course_label;
                $chartData['nilai'][] = (float)$item->rata_rata_nilai;
                $chartData['colors'][] = $colors[$index % count($colors)];
            }

            return response()->json([
                'success' => true,
                'data' => $chartData,
                'raw_data' => $data
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Angkatan ID dan Term Year diperlukan'
        ]);
    }

    public function getDataTableKlasikal(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            # code...
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $data = DB::table('sim_unires.Myklass_Student_Nilai as msn')
                ->join('sim_unires.Mstr_Course_Offered as co', 'msn.Course_Offered_Id', '=', 'co.Course_Offered_Id')
                ->join('sim_unires.Mstr_Course as c', 'co.Course_Id', '=', 'c.Course_Id')
                ->join('sim_unires.Index_Class as ic', 'co.Index_Class_Id', '=', 'ic.Index_Class_Id')
                ->leftJoin('sim_unires.Myklass_Sched as ms', 'co.Course_Offered_Id', '=', 'ms.Course_Offered_Id')
                ->leftJoin('sim_unires.Myklass_Sched_Detail as msd', function ($join) {
                    $join->on('ms.Myklass_Sched_Id', '=', 'msd.Myklass_Sched_Id')
                        ->on('msn.nim', '=', 'msd.nim');
                })
                ->leftJoin('sim_unires.v_mahasiswa as vm', DB::raw('msn.nim COLLATE utf8mb4_unicode_ci'), '=', DB::raw('vm.nim COLLATE utf8mb4_unicode_ci'))
                ->leftJoin('sim_unires.Mstr_Gender as mg', 'mg.Gender', '=', 'ic.Gender')
                ->selectRaw("
                        c.Name_Of_Course AS course_name,
                        msn.nim,
                        vm.nama AS nama_mahasiswa,
                        msn.Nilai_Angka AS nilai_akhir,
                        ic.Name_Class AS kelas,
                        mg.Name_Gender AS jenis_kelas,
                        CONCAT(
                            'Hadir ',
                            ROUND((COUNT(msd.Myklass_Sched_Detail_Id) / co.Jml_Pertemuan) * 100, 0),
                            '%'
                        ) AS presensi
                    ")
                ->where('co.Thajaran_Id', $thajaranId)
                ->where('co.Term_Id', $termId)
                ->where('co.Angkatan_Id', $request->angkatan_id)
                ->groupBy(
                    'c.Course_Id',
                    'msn.nim',
                    'vm.nama',
                    'msn.Nilai_Angka',
                    'ic.Index_Class_Id',
                    'ic.Name_Class',
                    'mg.Name_Gender',
                    'co.Jml_Pertemuan'
                )
                ->orderBy('c.Name_Of_Course')
                ->orderBy('ic.Name_Class')
                ->orderBy('vm.nama')
                ->get();

            $no = 1;
            foreach ($data as $key) {
                # code...
                $key->no = $no++;
            }

            return response()->json([
                'data' => $data,
                'recordsTotal' => count($data)
            ]);
        }
    }
}
