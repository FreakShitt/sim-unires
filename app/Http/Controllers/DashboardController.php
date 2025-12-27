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

    public function getCapaianMentoring(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            try {
                // Query untuk mendapatkan capaian mentoring per kategori
                $result = DB::select("
                    SELECT 
                        CASE 
                            WHEN po.Nama LIKE '%Putra%' THEN REPLACE(po.Nama, 'Putra', '')
                            WHEN po.Nama LIKE '%Putri%' THEN REPLACE(po.Nama, 'Putri', '')
                            ELSE po.Nama
                        END as nama_mentoring_base,
                        po.Jumlah_Pertemuan as target_pertemuan,
                        COUNT(DISTINCT pod.Pembinaan_Offered_Detail_Id) as total_sesi_terlaksana,
                        COUNT(DISTINCT prk.Pembinaan_Resident_Kehadiran_Id) as total_resident,
                        COUNT(CASE WHEN prk.Is_Hadir = 1 THEN 1 END) as total_kehadiran,
                        COUNT(CASE WHEN prk.Is_Hadir = 0 THEN 1 END) as total_tidak_hadir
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
                        nama_mentoring_base, po.Jumlah_Pertemuan
                    ORDER BY 
                        nama_mentoring_base
                ", [$termId, $thajaranId, $request->angkatan_id]);

                // Format data untuk pie charts dan gabungkan berdasarkan nama
                $mentoringGrouped = [];
                foreach ($result as $item) {
                    $nama = trim($item->nama_mentoring_base);
                    
                    if (!isset($mentoringGrouped[$nama])) {
                        $mentoringGrouped[$nama] = [
                            'total_kehadiran' => 0,
                            'total_resident' => 0,
                            'target_pertemuan' => $item->target_pertemuan
                        ];
                    }
                    
                    $mentoringGrouped[$nama]['total_kehadiran'] += $item->total_kehadiran;
                    $mentoringGrouped[$nama]['total_resident'] += $item->total_resident;
                }

                // Convert ke format final
                $mentoringData = [];
                foreach ($mentoringGrouped as $nama => $data) {
                    $totalExpected = $data['total_resident'] * $data['target_pertemuan'];
                    $tercapai = $totalExpected > 0 ? round(($data['total_kehadiran'] / $totalExpected) * 100, 0) : 0;
                    $belum = 100 - $tercapai;

                    $mentoringData[] = [
                        'nama' => $nama,
                        'tercapai' => $tercapai,
                        'belum' => $belum,
                        'total_tercapai' => $data['total_kehadiran'],
                        'total_belum' => max(0, $totalExpected - $data['total_kehadiran']),
                        'label_tercapai' => $data['total_kehadiran'] . ' TERCAPAI',
                        'label_belum' => max(0, $totalExpected - $data['total_kehadiran']) . ' BELUM'
                    ];
                }

                return response()->json([
                    'success' => true,
                    'data' => $mentoringData
                ]);
            } catch (\Exception $e) {
                \Log::error('Error loading capaian mentoring: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ], 500);
            }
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

            try {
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
                            vm.jenis_kelamin AS gender,
                            msn.Nilai_Angka AS nilai_akhir,
                            ic.Name_Class AS kelas,
                            mg.Name_Gender AS jenis_kelas,
                            '-' AS usroh,
                            COUNT(msd.Myklass_Sched_Detail_Id) AS total_hadir,
                            co.Jml_Pertemuan AS total_pertemuan,
                            CONCAT(
                                ROUND((COUNT(msd.Myklass_Sched_Detail_Id) / co.Jml_Pertemuan) * 100, 0),
                                '%'
                            ) AS presensi
                        ")
                    ->where('co.Thajaran_Id', $thajaranId)
                    ->where('co.Term_Id', $termId)
                    ->where('co.Angkatan_Id', $request->angkatan_id)
                    ->groupBy(
                        'c.Course_Id',
                        'c.Name_Of_Course',
                        'msn.nim',
                        'vm.nama',
                        'vm.jenis_kelamin',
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
            } catch (\Exception $e) {
                \Log::error('Error loading detail nilai: ' . $e->getMessage());
                return response()->json([
                    'data' => [],
                    'recordsTotal' => 0,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    public function getDetailKehadiranMahasiswa(Request $request)
    {
        try {
            $nim = $request->nim;
            $courseName = $request->course_name;
            $angkatanId = $request->angkatan_id;
            $termyear = $request->termyear;

            if (!$nim || !$courseName || !$angkatanId || !$termyear) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap'
                ], 400);
            }

            $explode = explode('/', $termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            // Get mahasiswa info dan nilai
            $mahasiswa = DB::table('sim_unires.Myklass_Student_Nilai as msn')
                ->join('sim_unires.Mstr_Course_Offered as co', 'msn.Course_Offered_Id', '=', 'co.Course_Offered_Id')
                ->join('sim_unires.Mstr_Course as c', 'co.Course_Id', '=', 'c.Course_Id')
                ->join('sim_unires.Index_Class as ic', 'co.Index_Class_Id', '=', 'ic.Index_Class_Id')
                ->leftJoin('sim_unires.v_mahasiswa as vm', DB::raw('msn.nim COLLATE utf8mb4_unicode_ci'), '=', DB::raw('vm.nim COLLATE utf8mb4_unicode_ci'))
                ->leftJoin('sim_unires.Mstr_Gender as mg', 'mg.Gender', '=', 'ic.Gender')
                ->select(
                    'vm.nama as nama_mahasiswa',
                    'msn.nim',
                    'vm.jenis_kelamin as gender',
                    'ic.Name_Class as kelas',
                    DB::raw("'-' as usroh"),
                    'msn.Nilai_Angka as nilai_akhir',
                    'c.Name_Of_Course as course_name',
                    'co.Jml_Pertemuan as total_pertemuan'
                )
                ->where('msn.nim', $nim)
                ->where('c.Name_Of_Course', $courseName)
                ->where('co.Thajaran_Id', $thajaranId)
                ->where('co.Term_Id', $termId)
                ->where('co.Angkatan_Id', $angkatanId)
                ->first();

            if (!$mahasiswa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data mahasiswa tidak ditemukan untuk mata kuliah ini'
                ], 404);
            }

            // Get detail kehadiran per pertemuan
            $kehadiran = DB::select("
                SELECT 
                    ms.Description as pertemuan_ke,
                    ms.Tanggal as tanggal,
                    CASE WHEN msd.Myklass_Sched_Detail_Id IS NOT NULL THEN 1 ELSE 0 END as is_hadir
                FROM 
                    sim_unires.Myklass_Sched ms
                INNER JOIN sim_unires.Mstr_Course_Offered co 
                    ON ms.Course_Offered_Id = co.Course_Offered_Id
                INNER JOIN sim_unires.Mstr_Course c 
                    ON co.Course_Id = c.Course_Id
                LEFT JOIN sim_unires.Myklass_Sched_Detail msd 
                    ON ms.Myklass_Sched_Id = msd.Myklass_Sched_Id 
                    AND msd.nim = ?
                WHERE 
                    c.Name_Of_Course = ?
                    AND co.Thajaran_Id = ?
                    AND co.Term_Id = ?
                    AND co.Angkatan_Id = ?
                ORDER BY 
                    ms.Myklass_Sched_Id
                LIMIT 12
            ", [$nim, $courseName, $thajaranId, $termId, $angkatanId]);

            // Hitung total hadir
            $totalHadir = collect($kehadiran)->where('is_hadir', 1)->count();
            $persentaseHadir = $mahasiswa->total_pertemuan > 0 
                ? round(($totalHadir / $mahasiswa->total_pertemuan) * 100, 0) 
                : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'mahasiswa' => $mahasiswa,
                    'kehadiran' => $kehadiran,
                    'total_hadir' => $totalHadir,
                    'persentase' => $persentaseHadir
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Error get detail kehadiran: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDataFakultas(Request $request)
    {
        if ($request->angkatan_id != null) {
            try {
                // Query untuk mengambil data resident per prodi dengan status yang benar
                $result = DB::select("
                    SELECT 
                        COALESCE(UPPER(TRIM(m.prodi)), 'TIDAK ADA PRODI') as fakultas,
                        UPPER(m.jenis_kelamin) as jenis_kelamin,
                        r.status_resident,
                        COUNT(*) as jumlah
                    FROM 
                        sim_unires.v_resident r
                    INNER JOIN sim_unires.v_mahasiswa m 
                        ON r.mahasiswa_id = m.id
                    WHERE 
                        r.tahun_ajaran_id = ?
                    GROUP BY 
                        m.prodi, m.jenis_kelamin, r.status_resident
                    ORDER BY 
                        m.prodi, m.jenis_kelamin, r.status_resident
                ", [$request->angkatan_id]);

                // Struktur data untuk tabel
                $fakultasData = [];
                
                // Proses data dari database
                foreach ($result as $item) {
                    $fakultas = $item->fakultas ?? 'TIDAK ADA PRODI';
                    $gender = ($item->jenis_kelamin == 'M' || $item->jenis_kelamin == 'MALE') ? 'putra' : 'putri';
                    $status = (int)$item->status_resident; // Status dari database
                    $jumlah = (int)$item->jumlah;
                    
                    // Initialize fakultas jika belum ada
                    if (!isset($fakultasData[$fakultas])) {
                        $fakultasData[$fakultas] = [
                            'fakultas' => $fakultas,
                            'putra_masuk' => 0,
                            'putra_keluar' => 0,
                            'putra_lulus' => 0,
                            'putri_masuk' => 0,
                            'putri_keluar' => 0,
                            'putri_lulus' => 0,
                        ];
                    }
                    
                    // Distribute berdasarkan status sebenarnya dari database
                    // Status: 1=Aktif/Masuk, 2=Keluar, 3=Lulus
                    if ($status == 1) {
                        $fakultasData[$fakultas][$gender . '_masuk'] += $jumlah;
                    } elseif ($status == 2) {
                        $fakultasData[$fakultas][$gender . '_keluar'] += $jumlah;
                    } elseif ($status == 3) {
                        $fakultasData[$fakultas][$gender . '_lulus'] += $jumlah;
                    }
                }

                // Sort fakultas alphabetically
                ksort($fakultasData);

                // Hitung total per kategori
                $totals = [
                    'fakultas' => 'TOTAL',
                    'putra_masuk' => 0,
                    'putra_keluar' => 0,
                    'putra_lulus' => 0,
                    'putri_masuk' => 0,
                    'putri_keluar' => 0,
                    'putri_lulus' => 0,
                ];

                foreach ($fakultasData as $data) {
                    $totals['putra_masuk'] += $data['putra_masuk'];
                    $totals['putra_keluar'] += $data['putra_keluar'];
                    $totals['putra_lulus'] += $data['putra_lulus'];
                    $totals['putri_masuk'] += $data['putri_masuk'];
                    $totals['putri_keluar'] += $data['putri_keluar'];
                    $totals['putri_lulus'] += $data['putri_lulus'];
                }

                // Convert ke array dan tambahkan total
                $dataArray = array_values($fakultasData);
                $dataArray[] = $totals;

                return response()->json([
                    'success' => true,
                    'data' => $dataArray,
                    'count' => count($dataArray)
                ]);
            } catch (\Exception $e) {
                \Log::error('Error loading fakultas data: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage(),
                    'line' => $e->getLine()
                ], 500);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Angkatan ID required'
        ], 400);
    }

    public function getAnalisisKehadiran(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $data = DB::table('sim_unires.Mstr_Course_Offered as co')
                ->join('sim_unires.Mstr_Course as c', 'co.Course_Id', '=', 'c.Course_Id')
                ->join('sim_unires.Index_Class as ic', 'co.Index_Class_Id', '=', 'ic.Index_Class_Id')
                ->leftJoin('sim_unires.Myklass_Sched as ms', 'co.Course_Offered_Id', '=', 'ms.Course_Offered_Id')
                ->leftJoin('sim_unires.Myklass_Sched_Detail as msd', 'ms.Myklass_Sched_Id', '=', 'msd.Myklass_Sched_Id')
                ->leftJoin('sim_unires.Myklass_Student_Enroll as mse', function($join) {
                    $join->on('co.Course_Offered_Id', '=', 'mse.Course_Offered_Id')
                         ->on('msd.nim', '=', 'mse.nim');
                })
                ->selectRaw("
                    c.Name_Of_Course as course_name,
                    COUNT(DISTINCT mse.nim) as total_mahasiswa,
                    COUNT(msd.Myklass_Sched_Detail_Id) as total_kehadiran,
                    (COUNT(DISTINCT mse.nim) * co.Jml_Pertemuan) as total_pertemuan_expected,
                    ROUND((COUNT(msd.Myklass_Sched_Detail_Id) / (COUNT(DISTINCT mse.nim) * co.Jml_Pertemuan)) * 100, 2) as persentase_hadir
                ")
                ->where('co.Thajaran_Id', $thajaranId)
                ->where('co.Term_Id', $termId)
                ->where('co.Angkatan_Id', $request->angkatan_id)
                ->groupBy('c.Course_Id', 'c.Name_Of_Course', 'co.Jml_Pertemuan')
                ->orderBy('c.Name_Of_Course')
                ->get();

            // Format data untuk chart
            $chartData = [
                'labels' => [],
                'hadir' => [],
                'tidak_hadir' => []
            ];

            foreach ($data as $item) {
                $chartData['labels'][] = $item->course_name;
                $chartData['hadir'][] = (float)$item->persentase_hadir;
                $chartData['tidak_hadir'][] = 100 - (float)$item->persentase_hadir;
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

    public function getAnalisisNilai(Request $request)
    {
        if ($request->angkatan_id != null && $request->termyear != null) {
            $explode = explode('/', $request->termyear);
            $termId = $explode[1];
            $thajaranId = $explode[0];

            $data = DB::table('sim_unires.Myklass_Student_Nilai as msn')
                ->join('sim_unires.Mstr_Course_Offered as co', 'msn.Course_Offered_Id', '=', 'co.Course_Offered_Id')
                ->join('sim_unires.Mstr_Course as c', 'co.Course_Id', '=', 'c.Course_Id')
                ->selectRaw("
                    c.Name_Of_Course as course_name,
                    ROUND(AVG(msn.Nilai_Angka), 2) as rata_rata_nilai,
                    COUNT(msn.nim) as jumlah_mahasiswa
                ")
                ->whereNotNull('msn.Nilai_Angka')
                ->where('msn.Nilai_Angka', '>', 0)
                ->where('co.Thajaran_Id', $thajaranId)
                ->where('co.Term_Id', $termId)
                ->where('co.Angkatan_Id', $request->angkatan_id)
                ->groupBy('c.Course_Id', 'c.Name_Of_Course')
                ->orderBy('c.Name_Of_Course')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Angkatan ID dan Term Year diperlukan'
        ]);
    }
}
