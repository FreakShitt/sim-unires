<?php

namespace App\Http\Controllers\Program;

use App\Http\Controllers\Controller;
use App\Models\Course_Offered;
use App\Models\Index_Class;
use App\Models\Myklass_Moodle;
use App\Models\Myklass_Sched;
use App\Models\Myklass_Sched_Detail;
use App\Models\Myklass_Student_Enroll;
use App\Models\Usroh_Offered_Class;
use App\Services\GroupMoodle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Ixudra\Curl\Facades\Curl;

class KlasikalController extends Controller
{
    public function pageCourseEnroll()
    {
        return view('pages.admin.klasikal.enroll-course');
    }

    public function getDataCourseEnrroll(Request $request)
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

    public function getDataResidentCourse(Request $request)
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
                'mse.Myklass_Student_Enroll_Id as STUDENTID_ENROLL'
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

    public function updateShortname(Request $request)
    {
        try {
            $checkCourse = Course_Offered::find($request->Course_Offered_Id);
            $moodleUrl   = Myklass_Moodle::where('id', 1)->first();
            $baseUrl     = $moodleUrl->url . $moodleUrl->token;
            $shortname   = $request->Short_Name_Moodle;

            // Build URL safely
            $params = http_build_query([
                'field'               => 'shortname',
                'value'               => $shortname,
                'moodlewsrestformat'  => 'json',
            ]);

            $urlCourse = $baseUrl . '&wsfunction=core_course_get_courses_by_field&' . $params;

            $response = Curl::to($urlCourse)->withTimeout(60)->get();
            $response = json_decode($response, true);
            if (empty($response['courses'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Shortname tidak ada di Myklass'
                ]);
            }

            $courseIdMoodle = $response['courses'][0]['id'];

            if ($checkCourse) {
                // Jika course sudah ada di DB → update mapping saja
                Course_Offered::where('Course_Offered_Id', $request->Course_Offered_Id)
                    ->update([
                        'Short_Name_Moodle' => $shortname,
                        'Course_Moodle_Id'  => $courseIdMoodle
                    ]);

                $getCourseMoodle = Course_Offered::where('Course_Offered_Id', $request->Course_Offered_Id)->first();

                // Check group di Moodle
                GroupMoodle::check_group(
                    $request->Index_Class_Id,
                    $getCourseMoodle->Course_Moodle_Id,
                    $request->Course_Offered_Id
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diupdate',
                ], 200);
            } else {
                // Jika course belum ada → buat group di Moodle
                $serverUrlGroup = $baseUrl . '&wsfunction=core_group_create_groups';
                $kelas          = Index_Class::where('Index_Class_Id', $request->Index_Class_Id)->first();

                $paramsGroup = http_build_query([
                    'groups' => [[
                        'courseid'    => $courseIdMoodle,
                        'idnumber'    => $request->Index_Class_Id . rand(1, 100),
                        'description' => $kelas->Name_Class . ' ' . ($kelas->Gender == 'M' ? 'Putra' : 'Putri'),
                        'name'        => $kelas->Name_Class . $kelas->Gender,
                    ]],
                    'moodlewsrestformat' => 'json'
                ]);

                $urlGroup = $serverUrlGroup . '&' . $paramsGroup;
                $responseGroup = Curl::to($urlGroup)->withTimeout(60)->get();
                $responseGroup = json_decode($responseGroup, true);

                $groupId = null;

                if (isset($responseGroup['message']) && $responseGroup['message'] == "Invalid parameter value detected") {
                    // Group mungkin sudah ada → cari ulang
                    $urlFindGroup = $baseUrl . '&wsfunction=core_group_get_course_groups&' . http_build_query([
                        'courseid'            => $courseIdMoodle,
                        'moodlewsrestformat'  => 'json'
                    ]);
                    $responseFindGroup = Curl::to($urlFindGroup)->withTimeout(60)->get();
                    $responseFindGroup = json_decode($responseFindGroup, true);

                    foreach ($responseFindGroup as $g) {
                        if ($g['name'] == $kelas->Name_Class . $kelas->Gender) {
                            $groupId = $g['id'];
                            break;
                        }
                    }
                } elseif (isset($responseGroup[0]['id'])) {
                    $groupId = $responseGroup[0]['id'];
                }

                Course_Offered::where('Course_Offered_Id', $request->Course_Offered_Id)
                    ->update([
                        'Short_Name_Moodle' => $shortname,
                        'Course_Moodle_Id'  => $courseIdMoodle,
                        'Group_Moodle_Id'   => $groupId,
                    ]);

                return response()->json([
                    "success" => true,
                    "message" => 'success insert data',
                ], 200);
            }
        } catch (\Throwable $th) {
            return response()->json([
                "success" => false,
                "code"    => 500,
                "message" => 'Terjadi kesalahan: ' . $th->getMessage(),
            ], 500);
        }
    }

    public function enrollMahasiswa(Request $request)
    {
        try {
            if ($request->Course_Moodle_Id == null) {
                # code...
                return response()->json([
                    'success' => false,
                    'message' => 'Shortname tidak ditemukan'
                ]);
            }

            GroupMoodle::check_group(
                $request->Index_Class_Id,
                $request->Course_Moodle_Id,
                $request->Course_Offered_Id
            );

            $course_moodle = Course_Offered::where('Course_Offered_Id', $request->Course_Offered_Id)->first();
            $moodleUrl   = Myklass_Moodle::where('id', 1)->first();
            $url_moodle     = $moodleUrl->url . $moodleUrl->token;


            $functionname = 'core_enrol_get_enrolled_users';
            $functionname_enroll = 'enrol_manual_enrol_users';
            $functionname_group_member = 'core_group_add_group_members';
            $functionname_group = 'core_group_create_groups';
            $functionname_unenroll = 'enrol_manual_unenrol_users';

            $serverurl = $url_moodle . '&wsfunction=' . $functionname;

            $params =   '&courseid=' . $request->Course_Moodle_Id;

            $restformat = '&moodlewsrestformat=json';
            $url = $serverurl . $params . $restformat;
            $response = Curl::to($url)->withTimeout(60000)->get();
            $response = json_decode($response, true);

            $datas = [];
            $s = 0;
            foreach ($response as $key) {
                foreach ($key['roles'] as $role) {
                    if ($role['roleid'] == 5) {
                        $datas[$s] = $key['id'];
                        $s++;
                    }
                }
            }

            try {
                $dataResidentCourse = Course_Offered::join('Index_Class as ic', 'ic.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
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

                $log = [];
                $x = 0;
                if (count($dataResidentCourse) > 0) {
                    # code...
                    $log['notfound'] = '';
                    foreach ($dataResidentCourse as $key) {

                        $user_moodle_id = $key->user_moodle_id;
                        if ($user_moodle_id == null) {
                            $log['notfound'] = $log['notfound'] . ($log['notfound'] == '' ? '' : ' ,') . $key->nim;
                        } else {
                            if (in_array($user_moodle_id, $datas)) {
                                $get_student_enrolls = Myklass_Student_Enroll::where([
                                    ['Term_Id', $request->Term_Id],
                                    ['Thajaran_Id', $request->Thajaran_Id],
                                    ['Course_Offered_Id', $course_moodle->Course_Offered_Id],
                                    ['nim', $key->nim],
                                ])->first();

                                if (!$get_student_enrolls) {

                                    $functionname_group_member_out = 'core_group_delete_group_members';
                                    $serverurl_unenroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member_out;
                                    $params_unenroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                        '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                    $restformat = '&moodlewsrestformat=json';
                                    $url_unenroll_group = $serverurl_unenroll_group . $params_unenroll_group . $restformat;
                                    $response_unenroll_group = Curl::to($url_unenroll_group)->withTimeout(60000)->get();
                                    $response_unenroll_group = json_decode($response_unenroll_group, true);

                                    $serverurl_enroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member;
                                    $params_enroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                        '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                    $restformat = '&moodlewsrestformat=json';
                                    $url_enroll_group = $serverurl_enroll_group . $params_enroll_group . $restformat;
                                    $response_enroll_group = Curl::to($url_enroll_group)->withTimeout(60000)->get();
                                    $response_enroll_group = json_decode($response_enroll_group, true);

                                    $users_insert = Myklass_Student_Enroll::create([
                                        'Term_Id' => $request->Term_Id,
                                        'Thajaran_Id' => $request->Thajaran_Id,
                                        'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                        'Index_Class_Id' => $request->Index_Class_Id,
                                        'nim' => $key->nim,
                                        'created_by' => Session::get('user_data')['name'],
                                    ]);
                                } else {
                                    if ($get_student_enrolls->Index_Class_Id != $key->Index_Class_Id) {
                                        $course_moodle_map_for_this = Course_Offered::where([
                                            ['Term_Id', $request->Term_Id],
                                            ['Thajaran_Id', $request->Thajaran_Id],
                                            ['Course_Offered_Id', $request->Course_Offered_Id],
                                            ['Index_Class_Id', $get_student_enrolls->Index_Class_Id],
                                        ])->first();

                                        $functionname_group_member_out = 'core_group_delete_group_members';
                                        $serverurl_unenroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member_out;
                                        $params_unenroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                            '&members[0][groupid]=' . $course_moodle_map_for_this->Group_Moodle_Id;
                                        $restformat = '&moodlewsrestformat=json';
                                        $url_unenroll_group = $serverurl_unenroll_group . $params_unenroll_group . $restformat;
                                        $response_unenroll_group = Curl::to($url_unenroll_group)->withTimeout(60000)->get();
                                        $response_unenroll_group = json_decode($response_unenroll_group, true);

                                        $delete_student_enroll = Myklass_Student_Enroll::where([
                                            ['Term_Id', $request->Term_Id],
                                            ['Thajaran_Id', $request->Thajaran_Id],
                                            ['Course_Offered_Id', $request->Course_Offered_Id],
                                            ['nim', $key->nim],
                                        ])->delete();

                                        $serverurl_enroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member;
                                        $params_enroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                            '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                        $restformat = '&moodlewsrestformat=json';
                                        $url_enroll_group = $serverurl_enroll_group . $params_enroll_group . $restformat;
                                        $response_enroll_group = Curl::to($url_enroll_group)->withTimeout(60000)->get();
                                        $response_enroll_group = json_decode($response_enroll_group, true);

                                        $users_insert = Myklass_Student_Enroll::create([
                                            'Term_Id' => $request->Term_Id,
                                            'Thajaran_Id' => $request->Thajaran_Id,
                                            'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                            'Index_Class_Id' => $request->Index_Class_Id,
                                            'nim' => $key->nim,
                                            'created_by' => Session::get('user_data')['name'],
                                        ]);
                                    } else {
                                        $serverurl_enroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member;
                                        $params_enroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                            '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                        $restformat = '&moodlewsrestformat=json';
                                        $url_enroll_group = $serverurl_enroll_group . $params_enroll_group . $restformat;
                                        $response_enroll_group = Curl::to($url_enroll_group)->withTimeout(60000)->get();
                                        $response_enroll_group = json_decode($response_enroll_group, true);
                                    }
                                }
                            } else {
                                $users_exist = Myklass_Student_Enroll::where([
                                    'Term_Id' => $request->Term_Id,
                                    'Thajaran_Id' => $request->Thajaran_Id,
                                    'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                    'nim' => $key->nim
                                ])->first();
                                if ($users_exist) {
                                    # code...
                                    $users_delete = Myklass_Student_Enroll::where([
                                        'Term_Id' => $request->Term_Id,
                                        'Thajaran_Id' => $request->Thajaran_Id,
                                        'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                        'nim' => $key->nim
                                    ])->delete();
                                }
                                $serverurl_enroll = $url_moodle . '&wsfunction=' . $functionname_enroll;
                                $params_enroll =   '&enrolments[0][roleid]=5' .
                                    '&enrolments[0][userid]=' . $user_moodle_id .
                                    '&enrolments[0][courseid]=' . $request->Course_Moodle_Id;
                                $restformat = '&moodlewsrestformat=json';
                                $url_enroll = $serverurl_enroll . $params_enroll . $restformat;
                                $response_enroll = Curl::to($url_enroll)->withTimeout(60000)->get();
                                $response_enroll = json_decode($response_enroll, true);

                                $serverurl_enroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member;
                                $params_enroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                    '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                $restformat = '&moodlewsrestformat=json';
                                $url_enroll_group = $serverurl_enroll_group . $params_enroll_group . $restformat;
                                $response_enroll_group = Curl::to($url_enroll_group)->withTimeout(60000)->get();
                                $response_enroll_group = json_decode($response_enroll_group, true);

                                $users_insert = Myklass_Student_Enroll::create([
                                    'Term_Id' => $request->Term_Id,
                                    'Thajaran_Id' => $request->Thajaran_Id,
                                    'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                    'Index_Class_Id' => $request->Index_Class_Id,
                                    'nim' => $key->nim,
                                    'created_by' => Session::get('user_data')['name'],
                                ]);
                            }
                        }
                        $x++;
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil enroll'
                ]);
            } catch (\Throwable $th) {
                //throw $th;
                return response()->json([
                    'success' => false,
                    'message' => 'Data gagal enroll'
                ]);
            }
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data gagal enroll'
            ]);
        }
    }

    public function getCoursePresence()
    {
        return view('pages.admin.klasikal.course-presence');
    }

    public function getDataCoursePresence(Request $request)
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
                    ->whereNotNull('Mstr_Course_Offered.Short_Name_Moodle')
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

    public function getDataCoursePresenceMahasiswa(Request $request)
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
                'mse.Myklass_Student_Enroll_Id as STUDENTID_ENROLL'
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

    public function syncgetofferedcoursepresence(Request $request)
    {
        try {
            $dataResidentCourse = Course_Offered::join('Index_Class as ic', 'ic.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
                ->join('Usroh_Offered_Class as uoc', 'uoc.Index_Class_Id', '=', 'ic.Index_Class_Id')
                ->join('v_kamar as vk', 'vk.usroh_id', '=', 'uoc.Usroh_Id')
                ->join('v_resident as vr', 'vr.kamar_id', '=', 'vk.id')
                ->join('v_mahasiswa as vm', 'vm.id', '=', 'vr.mahasiswa_id')
                ->where('Mstr_Course_Offered.Course_Offered_Id', $request->Course_Offered_Id)
                ->where('vr.tahun_ajaran_id', $request->Angkatan_Id)
                ->where('vr.status_resident', 1)
                ->whereNotNull('vm.user_moodle_id')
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

            $get_id_moodle = Course_Offered::find($request->Course_Offered_Id);

            $moodleUrl   = Myklass_Moodle::where('id', 1)->first();
            $url_moodle     = $moodleUrl->url . $moodleUrl->token;

            if (!$get_id_moodle || $get_id_moodle->Course_Moodle_Id == null) {
                # code...
                return response()->json([
                    "success" => false,
                    "message" => "Shortname tidak ditemukan"
                ]);
            }

            $id_first = '';
            foreach ($dataResidentCourse as $key) {
                # code...
                $user_id_moodle = $key->user_moodle_id;
                if ($user_id_moodle == null || $user_id_moodle == '') {
                    # code...
                    continue;
                } else {
                    # code...
                    $id_first = $user_id_moodle;
                    break;
                }
            }



            $functionname = 'gradereport_user_get_grade_items';

            $serverurl = $url_moodle . '&wsfunction=' . $functionname;

            $params = '&courseid=' . $get_id_moodle->Course_Moodle_Id . '&userid=' . $id_first;
            $params = str_replace(" ", "%20", $params);
            $params = str_replace("-", "%2D", $params);
            $params = str_replace("#", "%23", $params);
            $restformat = '&moodlewsrestformat=json';
            $url = $serverurl . $params . $restformat;

            $response = Curl::to($url)->withTimeout(60000)->get();
            $response = json_decode($response, true);

            if (isset($response['errorcode'])) {
                return response()->json([
                    "success" => false,
                    "code" => $response['errorcode'],
                    "message" => $response['message'] ?? 'Unknown error',
                ]);
            }
            if ($response['usergrades'] == null || $response['usergrades'][0]['gradeitems'][0]['itemname'] == '') {
                return response()->json([
                    "success" => false,
                    "message" => 'Presensi Tidak Ditemukan',
                ]);
            }

            foreach ($response['usergrades'][0]['gradeitems'] as $key) {
                if (strpos(strtolower($key['itemmodule']), 'attendance') !== false) {
                    # code...
                    $where = [
                        ['Course_Offered_Id', '=', $request->Course_Offered_Id],
                        ['Description_Id', '=', $key['id']],
                        ['Thajaran_Id', '=', $request->Thajaran_Id],
                        ['Term_Id', '=', $request->Term_Id],
                        ['Index_Class_Id', '=', $request->Index_Class_Id],
                    ];
                    $get_presence = Myklass_Sched::where($where)->first();

                    date_default_timezone_set('ASIA/Jakarta');

                    $gradedate = isset($key['gradedategraded'])
                        ? Carbon::createFromTimestamp($key['gradedategraded'])->toDateTimeString()
                        : now();

                    if (!$get_presence) {
                        $users_create = Myklass_Sched::create([
                            'Course_Offered_Id' => $request->Course_Offered_Id,
                            'Description_Id' => $key['id'],
                            'Description' => $key['itemname'],
                            'Thajaran_Id' => $request->Thajaran_Id,
                            'Term_Id' => $request->Term_Id,
                            'Index_Class_Id' => $request->Index_Class_Id,
                            'Tanggal' => $gradedate,
                            'created_by' => Session::get('user_data')['name'],
                        ]);
                    } else {
                        if ($get_presence->Description != $key['itemname']) {
                            $users_update = Myklass_Sched::where([
                                ['Course_Offered_Id', '=', $request->Course_Offered_Id],
                                ['Description_Id', '=', $key['id']],
                                ['Thajaran_Id', '=', $request->Thajaran_Id],
                                ['Term_Id', '=', $request->Term_Id],
                                ['Index_Class_Id', '=', $request->Index_Class_Id],
                            ])->update([
                                'Description' => $key['itemname'],
                            ]);
                        }
                    }
                }
            }

            return response()->json([
                "success" => true,
                "message" => "Sync Pertemuan Berhasil",
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "success" => false,
                "message" => $th->getMessage(),
            ]);
        }
    }

    public function getofferedcoursepresence(Request $request)
    {
        try {
            $get_datas = Course_Offered::join('Index_Class as ic', 'ic.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
                ->join('Usroh_Offered_Class as uoc', 'uoc.Index_Class_Id', '=', 'ic.Index_Class_Id')
                ->join('v_kamar as vk', 'vk.usroh_id', '=', 'uoc.Usroh_Id')
                ->join('v_resident as vr', 'vr.kamar_id', '=', 'vk.id')
                ->join('v_mahasiswa as vm', 'vm.id', '=', 'vr.mahasiswa_id')
                ->where('Mstr_Course_Offered.Course_Offered_Id', $request->Course_Offered_Id)
                ->where('vr.tahun_ajaran_id', $request->Angkatan_Id)
                ->where('vr.status_resident', 1)
                ->whereNotNull('vm.user_moodle_id')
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
            $pertemuans = Myklass_Sched::where('Course_Offered_Id', $request->Course_Offered_Id)
                ->orderBy('Description_Id', 'asc')
                ->orderBy('Description', 'asc')
                ->get();
            if (count($pertemuans) <= 0) {
                # code...
                return response()->json([
                    "success" => false,
                    "message" => 'Belum Ada Pertemuan, Silakan Sync Pertemuan',
                ]);
            }

            $s = 0;
            $pertemuan = [];
            $l = 0;

            $org_kelas = [];
            foreach ($get_datas as $key) {
                $org_kelas[$l] = $key->nim;
                $l++;
            }

            foreach ($pertemuans as $key) {
                $get_total_std = Myklass_Sched_Detail::where('Myklass_Sched_Id', $key->Myklass_Sched_Id)
                    ->wherein('nim', $org_kelas)
                    ->get();

                $pertemuan[$s]['Course_Offered_Id'] = $key->Course_Offered_Id;
                $pertemuan[$s]['Description_Id'] = $key->Description_Id;
                $pertemuan[$s]['Description'] = $key->Description;
                $pertemuan[$s]['Myklass_Sched_Id'] = $key->Myklass_Sched_Id;
                $pertemuan[$s]['Short_Name_Moodle'] = $request->Short_Name_Moodle;
                $pertemuan[$s]['Thajaran_Id'] = $request->Thajaran_Id;
                $pertemuan[$s]['Term_Id'] = $request->Term_Id;
                $pertemuan[$s]['Index_Class_Id'] = $request->Index_Class_Id;
                $pertemuan[$s]['Tanggal'] = $key->Tanggal;
                $pertemuan[$s]['total_std'] = count($get_total_std);
                $pertemuan[$s]['Angkatan_Id'] = $request->Angkatan_Id;
                $pertemuan[$s]['Course_Moodle_Id'] = $request->Course_Moodle_Id;
                $pertemuan[$s]['no'] = $s + 1;
                $s++;
            }


            return response()->json([
                "data" => $pertemuan,
                "recordsTotal" => count($pertemuan)
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "success" => false,
                "message" => $th->getMessage(),
            ]);
        }
    }

    public function syncpertemuandetail(Request $request)
    {
        try {
            //code...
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
            $q = 0;
            $message = '';
            foreach ($get_datas as $key) {
                $user_id_moodle = $key->user_moodle_id;
                if ($user_id_moodle != null) {

                    $params = '&courseid=' . $get_id_moodle->Course_Moodle_Id . '&userid=' . $user_id_moodle;
                    $params = str_replace(" ", "%20", $params);
                    $params = str_replace("-", "%2D", $params);
                    $params = str_replace("#", "%23", $params);
                    $restformat = '&moodlewsrestformat=json';
                    $url = $serverurl . $params . $restformat;
                    $response = Curl::to($url)->withTimeout(60000)->get();
                    $response = json_decode($response, true);
                    if (isset($response['usergrades'])) {
                        foreach ($response['usergrades'][0]['gradeitems'] as $key_grade)
                            if (
                                strpos(strtolower($key_grade['itemmodule']), 'attendance') !== false
                            ) {
                                if ($key_grade['id'] == $request->Description_Id) {
                                    $pertemuan_detail = Myklass_Sched_Detail::where('Myklass_Sched_Id', $request->Myklass_Sched_Id)
                                        ->where('nim', $key->nim)
                                        ->get();
                                    if (count($pertemuan_detail) == 0) {
                                        if ($key_grade['graderaw'] > 0) {
                                            date_default_timezone_set('ASIA/Jakarta');
                                            $gradedate = Date("Y-m-d H:i:s", $key_grade['gradedategraded']);
                                            $user_create = Myklass_Sched_Detail::create([
                                                'Myklass_Sched_Id' => $request->Myklass_Sched_Id,
                                                'nim' => $key->nim,
                                                'TIME_IN' => $gradedate,
                                            ]);
                                        }
                                    } else {
                                        if ($key_grade['graderaw'] == 0) {
                                            $users_delete = Myklass_Sched_Detail::where('Myklass_Sched_Id', $request->Myklass_Sched_Id)
                                                ->where('nim', $key->nim)
                                                ->delete();
                                        }
                                    }
                                }
                            }
                    }
                } else {
                    $message = $message . ' ' . $key->nim . ',';
                    $q++;
                }
            }

            if ($message != '') {
                $message = 'Nim' . $message . ' Tidak Aktif di MyKlass / Belum disinkronisasi oleh Admin';
            }

            return response()->json([
                "success" => true,
                "message" => $message
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "success" => false,
                "message" => $th->getMessage()
            ]);
        }
    }

    public function getofferedcoursepresencedetail(Request $request)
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

            $pertemuan_details = Myklass_Sched_Detail::where('Myklass_Sched_Id', $request->Myklass_Sched_Id)
                ->get();

            $w = 0;
            $user_id_all = [];
            foreach ($pertemuan_details as $user_1) {
                $user_id_all[$w] = $user_1->nim;
                $w++;
            }

            $c = 0;
            $get_data_mhs = [];
            foreach ($get_datas as $key) {
                if (in_array($key->nim, $user_id_all)) {
                    $get_data_mhs[$c]['Nim'] =  $key->nim;
                    $get_data_mhs[$c]['Name'] =  $key->nama;
                    $get_data_mhs[$c]['Kehadiran'] =  1;
                    $get_data_mhs[$c]['Myklass_Sched_Id'] =  $request->Myklass_Sched_Id;
                } else {
                    $get_data_mhs[$c]['Nim'] =  $key->nim;
                    $get_data_mhs[$c]['Name'] =  $key->nama;
                    $get_data_mhs[$c]['Kehadiran'] =  0;
                    $get_data_mhs[$c]['Myklass_Sched_Id'] =  $request->Myklass_Sched_Id;
                }
                $c++;
            }

            return response()->json([
                'data' => $get_data_mhs,
                "recordsTotal" => count($get_data_mhs)
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "success" => false,
                "message" => $th->getMessage()
            ]);
        }
    }
}
