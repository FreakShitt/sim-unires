<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Course_Offered;
use App\Models\Mahasiswa;
use App\Models\Myklass_Moodle;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Ixudra\Curl\Facades\Curl;

class PembinaController extends Controller
{
    public function index()
    {
        return view('pages.admin.master.pembina');
    }

    public function getResidentRole(Request $request)
    {
        $data = DB::table('v_resident as r')
            ->join('v_kamar as k', 'r.kamar_id', '=', 'k.id')
            ->join('v_usroh as u', 'k.usroh_id', '=', 'u.id')
            ->join('v_mahasiswa as m', 'r.mahasiswa_id', '=', 'm.id')
            ->join('v_tahun_ajaran as ta', 'r.tahun_ajaran_id', '=', 'ta.id')
            ->join('v_model_has_roles as mr', function ($join) {
                $join->on('r.id', '=', 'mr.model_id')
                    ->where('mr.model_type', '=', 'App\\Models\\Resident');
            })
            ->join('v_roles as ro', 'mr.role_id', '=', 'ro.id')
            ->where('ta.id', '=', $request->angkatan_id)
            ->whereIn('ro.name', ['Senior', 'Assistant Senior', 'Supervisor', 'Sub ASR'])
            ->select(
                'r.id',
                'm.nama',
                'm.email',
                'm.user_moodle_id',
                'm.nim',
                'ro.name as role_name',
                'u.usroh as usroh',
            )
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

    public function pagePembinaCourse(Request $request)
    {
        return view('pages.admin.master.course-pembina');
    }

    public function getDataCoursePembina(Request $request)
    {
        if ($request->termyear != null && $request->angkatan_id != null && $request->gender != null) {
            # code...
            $explode = explode('/', $request->termyear);
            $year = $explode[0];
            $term = $explode[1];
            $data = DB::table('Pembina_Course')->select('Pembina_Course.Pembina_Course_Id', 'Pembina_Course.nim', 'v_mahasiswa.nama', 'Mstr_Course_Offered.Course_Offered_Id', 'Mstr_Course.Name_Of_Course as CourseName', 'Index_Class.Name_Class', 'Index_Class.Index_Class_Id', 'Mstr_Course_Offered.Course_Moodle_Id', 'Mstr_Course_Offered.Short_Name_Moodle', 'Mstr_Course_Offered.Group_Moodle_Id')
                ->join('v_mahasiswa', function ($join) {
                    $join->on('v_mahasiswa.nim', '=', DB::raw("Pembina_Course.nim COLLATE utf8mb4_unicode_ci"));
                })
                ->join('Mstr_Course_Offered', 'Mstr_Course_Offered.Course_Offered_Id', '=', 'Pembina_Course.Course_Offered_Id')
                ->join('Mstr_Course', 'Mstr_Course.Course_Id', '=', 'Mstr_Course_Offered.Course_Id')
                ->join('Index_Class', 'Index_Class.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
                ->where('Mstr_Course_Offered.Thajaran_Id', $year)
                ->where('Mstr_Course_Offered.Term_Id', $term)
                ->where('Mstr_Course_Offered.Angkatan_Id', $request->angkatan_id)
                ->where('Index_Class.Gender', $request->gender)
                ->get();
            $no = 1;
            foreach ($data as $value) {
                $value->no = $no++;
            }
            return response()->json([
                'data' => $data,
                'recordsTotal' => count($data)
            ]);
        }
    }

    public function storeCoursePembina(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required',
            'Course_Offered_Id' => 'required',
        ]);

        DB::table('Pembina_Course')->insert([
            'nim' => $request->nim,
            'Course_Offered_Id' => $request->Course_Offered_Id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
        ]);
    }

    public function enrollPembina(Request $request)
    {

        try {
            //code...
            if ($request->Short_Name_Moodle == null) {
                # code...
                return response()->json([
                    'success' => false,
                    'message' => 'Shortname tidak ditemukan'
                ]);
            }

            $course_moodle = Course_Offered::where('Course_Offered_Id', $request->Course_Offered_Id)->first();
            if ($course_moodle->Group_Moodle_Id == null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Group Moodle tidak ditemukan, Update Shortname terlebih dahulu'
                ]);
            }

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
                    if ($role['roleid'] == 3) {
                        $datas[$s] = $key['id'];
                        $s++;
                    }
                }
            }

            try {
                $get_datas = Mahasiswa::where('nim', $request->Nim)->first();

                $log = [];
                $x = 0;

                if ($get_datas->user_moodle_id != null) {
                    # code...
                    $user_moodle_id = $get_datas->user_moodle_id;
                    if (in_array($user_moodle_id, $datas)) {
                        $get_dosen_enroll = DB::table('Myklass_Pembina_Enroll')->where([
                            ['Course_Offered_Id', $course_moodle->Course_Offered_Id],
                            ['nim', $request->Nim],
                        ])->first();

                        if (!$get_dosen_enroll) {
                            # code...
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

                            $users_insert = DB::table('Myklass_Pembina_Enroll')->insert([
                                'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                'Index_Class_Id' => $request->Index_Class_Id,
                                'nim' => $request->Nim,
                            ]);
                        } else {
                            if ($get_dosen_enroll->Index_Class_Id != $request->Index_Class_Id) {

                                $functionname_group_member_out = 'core_group_delete_group_members';
                                $serverurl_unenroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member_out;
                                $params_unenroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                    '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                $restformat = '&moodlewsrestformat=json';
                                $url_unenroll_group = $serverurl_unenroll_group . $params_unenroll_group . $restformat;
                                $response_unenroll_group = Curl::to($url_unenroll_group)->withTimeout(60000)->get();
                                $response_unenroll_group = json_decode($response_unenroll_group, true);
                                # code...

                                $delete = DB::table('Myklass_Pembina_Enroll')->where([
                                    ['Course_Offered_Id', $course_moodle->Course_Offered_Id],
                                    ['nim', $request->Nim],
                                ])->delete();

                                $serverurl_enroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member;
                                $params_enroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                    '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                $restformat = '&moodlewsrestformat=json';
                                $url_enroll_group = $serverurl_enroll_group . $params_enroll_group . $restformat;
                                $response_enroll_group = Curl::to($url_enroll_group)->withTimeout(60000)->get();
                                $response_enroll_group = json_decode($response_enroll_group, true);

                                $users_insert = DB::table('Myklass_Pembina_Enroll')->insert([
                                    'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                    'Index_Class_Id' => $request->Index_Class_Id,
                                    'nim' => $request->Nim,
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
                        $users_exist = DB::table('Myklass_Pembina_Enroll')->where([
                            'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                            'nim' => $request->Nim
                        ])->first();
                        if ($users_exist == null) {
                            $users_delete = DB::table('Myklass_Pembina_Enroll')->where([
                                'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                'nim' => $request->Nim
                            ])->delete();
                        }

                        $serverurl_enroll = $url_moodle . '&wsfunction=' . $functionname_enroll;
                        $params_enroll =   '&enrolments[0][roleid]=3' .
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

                        $users_insert = DB::table('Myklass_Pembina_Enroll')->insert([
                            'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                            'Index_Class_Id' => $request->Index_Class_Id,
                            'nim' => $request->Nim,
                        ]);
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil ditambahkan',
                ]);
            } catch (\Throwable $th) {
                //throw $th;
                return response()->json([
                    'success' => false,
                    'message' => 'Mahasiswa belum di sync, silahkan sync terlebih dahulu',
                ]);
            }
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ]);
        }
    }

    public function deletePembina(Request $request)
    {
        DB::table('Pembina_Course')
            ->where('Pembina_Course_Id', $request->id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
