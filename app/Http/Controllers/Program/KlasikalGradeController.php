<?php

namespace App\Http\Controllers\Program;

use App\Http\Controllers\Controller;
use App\Models\Course_Offered;
use App\Models\Myklass_Moodle;
use App\Models\Myklass_Student_Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Ixudra\Curl\Facades\Curl;

class KlasikalGradeController extends Controller
{
    public function index()
    {
        return view('pages.admin.klasikal.course-grade');
    }

    public function getDataCourseGrade(Request $request)
    {
        try {
            if ($request->termyear != null && $request->angkatan_id != null) {
                # code...
                $explode = explode('/', $request->termyear);
                $year = $explode[0];
                $term = $explode[1];

                $dataCourse = Course_Offered::select(
                    'Mstr_Course_Offered.Course_Offered_Id',
                    'Mstr_Course.Course_Code',
                    'Mstr_Course.Name_Of_Course',
                    'Mstr_Course.Name_Of_English',
                    'Thajaran_Id',
                    'Term_Id',
                    'Jml_Pertemuan',
                    'Mstr_Course_Offered.Course_Id',
                    'Mstr_Gender.Gender',
                    'Index_Class.Index_Class_Id',
                    'Index_Class.Name_Class',
                    'Mstr_Gender.Name_Gender',
                    'Mstr_Course_Offered.Angkatan_Id',
                    'Mstr_Course_Offered.Course_Moodle_Id',
                    'Mstr_Course_Offered.Short_Name_Moodle',
                    'Mstr_Course_Offered.Group_Moodle_Id',
                    DB::raw("GROUP_CONCAT(Mstr_Dosen.Nama SEPARATOR ', ') as Dosen")
                )
                    ->join('Mstr_Course', 'Mstr_Course.Course_Id', '=', 'Mstr_Course_Offered.Course_Id')
                    ->join('Index_Class', 'Index_Class.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
                    ->join('Mstr_Gender', 'Mstr_Gender.Gender', '=', 'Index_Class.Gender')
                    ->join('Dosen_Course', 'Dosen_Course.Course_Offered_Id', '=', 'Mstr_Course_Offered.Course_Offered_Id')
                    ->join('Mstr_Dosen', 'Mstr_Dosen.Dosen_Id', '=', 'Dosen_Course.Dosen_Id')
                    ->where('Mstr_Course_Offered.Thajaran_Id', $year)
                    ->where('Mstr_Course_Offered.Term_Id', $term)
                    ->where('Mstr_Course_Offered.Angkatan_Id', $request->angkatan_id)
                    ->groupBy(
                        'Mstr_Course_Offered.Course_Offered_Id',
                        'Mstr_Course.Course_Code',
                        'Mstr_Course.Name_Of_Course',
                        'Mstr_Course.Name_Of_English',
                        'Thajaran_Id',
                        'Term_Id',
                        'Jml_Pertemuan',
                        'Mstr_Course_Offered.Course_Id',
                        'Mstr_Gender.Gender',
                        'Index_Class.Index_Class_Id',
                        'Index_Class.Name_Class',
                        'Mstr_Gender.Name_Gender',
                        'Mstr_Course_Offered.Angkatan_Id',
                        'Mstr_Course_Offered.Course_Moodle_Id',
                        'Mstr_Course_Offered.Short_Name_Moodle',
                        'Mstr_Course_Offered.Group_Moodle_Id'
                    )
                    ->orderBy('Mstr_Course.Name_Of_Course', 'asc')
                    ->orderBy('Index_Class.Name_Class', 'asc')
                    ->get();

                $no = 1;
                foreach ($dataCourse as $course) {
                    $course->no = $no++;
                }
                return response()->json([
                    'data' => $dataCourse,
                    'recordsTotal' => $dataCourse->count(),
                ]);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: '
            ], 500);
        }
    }

    public function getDataResidentGradeCourse(Request $request)
    {
        $dataResidentCourse = Course_Offered::join('Index_Class as ic', 'ic.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
            ->join('Usroh_Offered_Class as uoc', 'uoc.Index_Class_Id', '=', 'ic.Index_Class_Id')
            ->join('v_kamar as vk', 'vk.usroh_id', '=', 'uoc.Usroh_Id')
            ->join('v_resident as vr', 'vr.kamar_id', '=', 'vk.id')
            ->join('v_mahasiswa as vm', 'vm.id', '=', 'vr.mahasiswa_id')
            ->leftJoin('Myklass_Student_Enroll as mse', function ($join) use ($request) {
                $join->on(DB::raw('mse.nim COLLATE utf8mb4_unicode_ci'), '=', DB::raw('vm.nim COLLATE utf8mb4_unicode_ci'))
                    ->on('mse.Course_Offered_Id', '=', 'Mstr_Course_Offered.Course_Offered_Id');
            })
            ->leftJoin('Myklass_Student_Nilai as msn', function ($join) {
                $join->on(DB::raw('msn.nim COLLATE utf8mb4_unicode_ci'), '=', DB::raw('vm.nim COLLATE utf8mb4_unicode_ci'))
                    ->on('msn.Course_Offered_Id', '=', 'Mstr_Course_Offered.Course_Offered_Id');
            })
            ->join('v_usroh as vu', 'vk.usroh_id', '=', 'vu.id')
            ->join('v_model_has_roles as vmhr', function ($join) {
                $join->on('vr.id', '=', 'vmhr.model_id')
                    ->where('vmhr.model_type', 'App\Models\Resident');
            })
            ->join('v_roles as vrs', 'vrs.id', '=', 'vmhr.role_id')
            ->where('vrs.name', 'Resident')
            ->where('Mstr_Course_Offered.Course_Offered_Id', $request->Course_Offered_Id)
            ->where('vr.tahun_ajaran_id', $request->Angkatan_Id)
            ->where('vr.status_resident', 1)
            ->whereNotNull('vm.user_moodle_id')
            ->select(
                'vm.id',
                'vm.nim',
                'vm.nama',
                'ic.Name_Class',
                'Mstr_Course_Offered.Index_Class_Id',
                'ic.Gender',
                'uoc.Usroh_Id',
                'vk.nomor as kamar_nomor',
                'Mstr_Course_Offered.Thajaran_Id',
                'Mstr_Course_Offered.Term_Id',
                'Mstr_Course_Offered.Angkatan_Id',
                'Mstr_Course_Offered.Course_Moodle_Id',
                'Mstr_Course_Offered.Short_Name_Moodle',
                'Mstr_Course_Offered.Group_Moodle_Id',
                'Mstr_Course_Offered.Course_Offered_Id',
                'mse.Myklass_Student_Enroll_Id as STUDENTID_ENROLL',
                'msn.Nilai_Angka',
                'msn.Nilai_Huruf'
            )
            ->get();

        $no = 1;
        foreach ($dataResidentCourse as $value) {
            $value->no = $no++;
            $value->is_enrolled = $value->STUDENTID_ENROLL ? true : false;
        }

        return response()->json([
            'data' => $dataResidentCourse,
            'recordsTotal' => $dataResidentCourse->count(),
        ]);
    }

    public function syncofferedcoursestudentnilai(Request $request)
    {
        try {
            $get_datas = Course_Offered::join('Index_Class as ic', 'ic.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
                ->join('Usroh_Offered_Class as uoc', 'uoc.Index_Class_Id', '=', 'ic.Index_Class_Id')
                ->join('v_kamar as vk', 'vk.usroh_id', '=', 'uoc.Usroh_Id')
                ->join('v_resident as vr', 'vr.kamar_id', '=', 'vk.id')
                ->join('v_mahasiswa as vm', 'vm.id', '=', 'vr.mahasiswa_id')
                ->join('v_usroh as vu', 'vk.usroh_id', '=', 'vu.id')
                ->join('v_model_has_roles as vmhr', function ($join) {
                    $join->on('vr.id', '=', 'vmhr.model_id')
                        ->where('vmhr.model_type', 'App\Models\Resident');
                })
                ->join('v_roles as vrs', 'vrs.id', '=', 'vmhr.role_id')
                ->where('vrs.name', 'Resident')
                ->where('Mstr_Course_Offered.Course_Offered_Id', $request->Course_Offered_Id)
                ->where('vr.tahun_ajaran_id', $request->Angkatan_Id)
                ->where('vr.status_resident', 1)
                ->whereNotNull('vm.user_moodle_id')
                ->when($request->persiswa == 'true', function ($query) use ($request) {
                    $query->where('vm.nim', $request->nim);
                })
                ->select(
                    'vm.id',
                    'vm.nim',
                    'vm.nama',
                    'vm.user_moodle_id',
                    'ic.Name_Class',
                    'ic.Gender',
                    'ic.Index_Class_Id',
                    'uoc.Usroh_Id',
                    'vk.nomor as kamar_nomor'
                )
                ->get();
            $get_id_moodle = Course_Offered::where('Course_Offered_Id', $request->Course_Offered_Id)->first();
            $moodleUrl   = Myklass_Moodle::where('id', 1)->first();
            $url_moodle     = $moodleUrl->url . $moodleUrl->token;

            $functionname = 'gradereport_user_get_grade_items';
            $serverurl = $url_moodle . '&wsfunction=' . $functionname;

            if (count($get_datas) == 0) {
                return response()->json([
                    "success" => false,
                    "message" => 'Tidak ada data di simyklass, mahasiswa belum di enroll',
                ], 200);
            }

            $x = 0;
            $datas = [];
            $log = [];
            $all_log = '';

            foreach ($get_datas as $key) {
                $user_id = $key->user_moodle_id;

                if ($user_id != null) {
                    $params = [
                        'courseid' => $get_id_moodle->Course_Moodle_Id,
                        'userid'   => $user_id,
                        'moodlewsrestformat' => 'json'
                    ];

                    // $restformat = '&moodlewsrestformat=json';
                    // $url = str_replace(" ", "%20", $serverurl . $params . $restformat);
                    // $url = str_replace("#", "%23", $serverurl . $params . $restformat);
                    $url = $serverurl . '&' . http_build_query($params);

                    $response = Curl::to($url)->get();
                    $response = json_decode($response, true);

                    if (isset($response['usergrades'])) {
                        foreach ($response['usergrades'][0]['gradeitems'] as $nilais) {
                            if ($nilais['itemtype'] == 'course') {
                                $nilaiPersen = $nilais['percentageformatted'] ?? null;
                                if (empty($nilaiPersen) || $nilaiPersen === '-') {
                                    $substringnilai = 0;
                                } else {
                                    $substringnilai = floatval(str_replace('%', '', $nilaiPersen));
                                }

                                $datas[$x]['Nim'] =  $key->nim;
                                $datas[$x]['Name'] =  $key->nama;
                                $datas[$x]['Score'] =  $substringnilai;
                                $datas[$x]['Score_Letter'] =  (isset($nilais['lettergradeformatted']) ? ($nilais['lettergradeformatted'] == '-' ? 'E' : $nilais['lettergradeformatted']) : '');

                                $nilai_khs = Myklass_Student_Nilai::where([
                                    'Thajaran_Id' => $request->Thajaran_Id,
                                    'Term_Id' => $request->Term_Id,
                                    'nim' => $key->nim,
                                    'Course_Offered_Id' => $request->Course_Offered_Id
                                ])->first();

                                if ($nilai_khs) {
                                    # code...
                                    if ($nilai_khs->Nilai_Angka != $substringnilai) {
                                        # code...
                                        $users_updated = Myklass_Student_Nilai::where([
                                            'Thajaran_Id' => $request->Thajaran_Id,
                                            'Term_Id' => $request->Term_Id,
                                            'nim' => $key->nim,
                                            'Course_Offered_Id' => $request->Course_Offered_Id
                                        ])
                                            ->update([
                                                'Index_Class_Id' => $key->Index_Class_Id,
                                                'Hasil_Ujian_Ke' => $nilai_khs->Hasil_Ujian_Ke + 1,
                                                'Nilai_Angka' => $substringnilai,
                                                'Nilai_Huruf' => (isset($nilais['lettergradeformatted']) ? ($nilais['lettergradeformatted'] == '-' ? 'E' : $nilais['lettergradeformatted']) : ''),
                                            ]);
                                    } else {
                                        # code...
                                        $users_updated = Myklass_Student_Nilai::where([
                                            'Thajaran_Id' => $request->Thajaran_Id,
                                            'Term_Id' => $request->Term_Id,
                                            'nim' => $key->nim,
                                            'Course_Offered_Id' => $request->Course_Offered_Id
                                        ])
                                            ->update([
                                                'Index_Class_Id' => $key->Index_Class_Id,
                                                'Nilai_Angka' => $substringnilai,
                                                'Nilai_Huruf' => (isset($nilais['lettergradeformatted']) ? ($nilais['lettergradeformatted'] == '-' ? 'E' : $nilais['lettergradeformatted']) : ''),
                                            ]);
                                    }
                                } else {
                                    $users_created = Myklass_Student_Nilai::create([
                                        'Index_Class_Id' => $request->Index_Class_Id,
                                        'Thajaran_Id' => $request->Thajaran_Id,
                                        'Term_Id' => $request->Term_Id,
                                        'nim' => $key->nim,
                                        'Course_Offered_Id' => $request->Course_Offered_Id,
                                        'Hasil_Ujian_Ke' => 1,
                                        'Nilai_Angka' => $substringnilai,
                                        'Nilai_Huruf' => (isset($nilais['lettergradeformatted']) ? ($nilais['lettergradeformatted'] == '-' ? 'E' : $nilais['lettergradeformatted']) : ''),
                                        'created_by' => Session::get('user_data')['name'],
                                    ]);
                                }
                                $log[$x] = 'sukses';
                            }
                        }
                    }
                    if (isset($response['exception'])) {
                        # code...
                        $datas[$x]['Nim'] =  $key->nim;
                        $datas[$x]['Name'] =  $key->nama;
                        $datas[$x]['Score'] =  0;
                        $datas[$x]['Score_Letter'] =  '';
                        $log[$x]['Nim'] =  $key->nim;
                        $log[$x]['log'] =  $response['message'];

                        $all_log = $all_log . ($all_log == '' ? '' : ' | ') . $key->nim . ' ' . $response['message'];

                        continue;
                    }
                } else {
                    # code...
                    $datas[$x]['Nim'] =  $key->nim;
                    $datas[$x]['Name'] =  $key->nama;
                    $datas[$x]['Score'] =  0;
                    $datas[$x]['Score_Letter'] =  '';
                    $log[$x]['Nim'] =  $key->nim;
                    $log[$x]['log'] =  'Tidak Ada Data Nilai';

                    $all_log = $all_log . ($all_log == '' ? '' : ' | ') . $key->nim . ' Tidak Ada Data Nilai';

                    continue;
                }

                $x++;
            }

            return response()->json([
                'success' => true,
                'data' => $datas,
                'log' => $log,
                "message" => "Data berhasil di sync"
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'data' => [],
                'log' => [],
                "message" => $th->getMessage()
            ]);
        }
    }
}
