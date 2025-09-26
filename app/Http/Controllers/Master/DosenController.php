<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Course_Offered;
use App\Models\Dosen;
use App\Models\Dosen_Course;
use App\Models\Myklass_Dosen_Enroll;
use App\Models\Myklass_Moodle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Ixudra\Curl\Facades\Curl;

class DosenController extends Controller
{
    public function index()
    {
        return view('pages.admin.master.dosen');
    }

    public function getDataDosen()
    {
        $data = Dosen::select('Dosen_Id', 'Nama', 'NoHp', 'Mstr_Dosen.Gender', 'Name_Gender as GenderName', 'Email', 'Username', 'Password', 'Is_Umy', 'Dosen_Moodle_Id')
            ->join('Mstr_Gender', 'Mstr_Gender.Gender', '=', 'Mstr_Dosen.Gender')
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

    public function storeDosen(Request $request)
    {
        $validated = $request->validate([
            'Nama' => 'required',
            'NoHp' => 'required',
            'Gender' => 'required',
            'Is_Umy' => 'required',
            'Email' => 'required',
        ]);

        $dosen = Dosen::create([
            'Nama' => $request->Nama,
            'NoHp' => $request->NoHp,
            'Gender' => $request->Gender,
            'Is_Umy' => $request->Is_Umy,
            'Email' => $request->Email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
        ]);
    }

    public function updateDosen(Request $request)
    {
        $validated = $request->validate([
            'Dosen_Id' => 'required',
            'Nama' => 'required',
            'NoHp' => 'required',
            'Gender' => 'required',
            'Is_Umy' => 'required',
            'Email' => 'required',
        ]);

        $dosen = Dosen::find($request->Dosen_Id);
        $dosen->update([
            'Nama' => $request->Nama,
            'NoHp' => $request->NoHp,
            'Gender' => $request->Gender,
            'Is_Umy' => $request->Is_Umy,
            'Email' => $request->Email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupdate',
        ]);
    }

    public function deleteDosen(Request $request)
    {
        $dosen = Dosen::find($request->id);
        $dosen->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ]);
    }

    public function indexCourseDosen()
    {
        return view('pages.admin.master.course-dosen');
    }

    public function getDataCourseDosen(Request $request)
    {
        if ($request->termyear != null && $request->angkatan_id != null && $request->gender != null) {
            # code...
            $explode = explode('/', $request->termyear);
            $year = $explode[0];
            $term = $explode[1];
            $data = Dosen_Course::select('Dosen_Course_Id', 'Dosen_Course.Dosen_Id', 'Mstr_Dosen.Nama', 'Mstr_Course_Offered.Course_Offered_Id', 'Mstr_Course.Name_Of_Course as CourseName', 'Index_Class.Name_Class', 'Index_Class.Index_Class_Id', 'Mstr_Course_Offered.Course_Moodle_Id', 'Mstr_Course_Offered.Short_Name_Moodle', 'Mstr_Course_Offered.Group_Moodle_Id')
                ->join('Mstr_Dosen', 'Mstr_Dosen.Dosen_Id', '=', 'Dosen_Course.Dosen_Id')
                ->join('Mstr_Course_Offered', 'Mstr_Course_Offered.Course_Offered_Id', '=', 'Dosen_Course.Course_Offered_Id')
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

    public function storeCourseDosen(Request $request)
    {
        $validated = $request->validate([
            'Dosen_Id' => 'required',
            'Course_Offered_Id' => 'required',
        ]);

        $dosen = Dosen_Course::create([
            'Dosen_Id' => $request->Dosen_Id,
            'Course_Offered_Id' => $request->Course_Offered_Id,
            'created_by' => Session::get('user_data')['name'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
        ]);
    }

    public function deleteCourseDosen(Request $request)
    {
        try {
            //code...
            $dosen = Dosen_Course::find($request->id);
            $dosen->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus',
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data gagal dihapus, data yang berkaitan perlu dihapus',
            ]);
        }
    }

    public function syncDosen(Request $request)
    {
        try {

            $functionname_create_user = 'core_user_create_users';
            $functionname_get_user = 'core_user_get_users';

            $dataDosen = Dosen::select('Dosen_Id', 'Nama', 'Email', 'NoHp', 'Gender', 'Is_Umy')
                ->where('Dosen_Id', $request->Dosen_Id)
                ->orderBy('Dosen_Id', 'asc')
                ->first();
            if ($dataDosen == null) {
                return response()->json([
                    "success" => false,
                    "code" => '1',
                    "message" => 'Data dosen tidak ditemukan'
                ], 200);
            }
            $moodleUrl = Myklass_Moodle::where('id', 1)->first();
            $url_moodle = $moodleUrl->url . $moodleUrl->token;
            $x = 1;
            $log = [];
            $log['NOTFOUND'] = '';

            if ($dataDosen->Email == null || $dataDosen->Email == '') {
                # code...;
                $log['EMAILNULL'][$x] = $dataDosen->Email;
                return response()->json([
                    "success" => false,
                    "code" => '1',
                    "message" => 'Email dosen tidak ditemukan',
                    "log" => $log
                ]);
            } else {
                $serverurl = $url_moodle . '&wsfunction=' . $functionname_get_user;
                $params = '&criteria[0][key]=username&criteria[0][value]=' . $dataDosen->Email;
                $restformat = '&moodlewsrestformat=json';
                $url = str_replace(" ", "%20", $serverurl . $params . $restformat);
                $response = Curl::to($url)->get();
                $response = json_decode($response, true);

                if ($response['users'] != null) {
                    # code...
                    $update_data_dosen = Dosen::where([
                        ['Dosen_Id', '=', $dataDosen->Dosen_Id],
                    ])->update([
                        'Dosen_Moodle_Id' => $response['users'][0]['id'],
                    ]);
                } else {
                    if ($dataDosen->Email != null || $dataDosen->Email != '') {
                        if ($dataDosen->Is_Umy == 1) {
                            $password = 'UMY-' . rand(1000, 9999);
                            $lastname = rand(1000, 9999);
                            $serverurl_new = $url_moodle . '&wsfunction=' . $functionname_create_user;
                            $params_new = '&users[0][username]=' . $dataDosen->Email . '&users[0][auth]=ldap&users[0][password]=' . $password . '&users[0][firstname]=' . $dataDosen->Nama . '&users[0][lastname]=' . $lastname . '&users[0][email]=' . $dataDosen->Email;
                            $restformat_new = '&moodlewsrestformat=json';
                            $url_new = str_replace(" ", "%20", $serverurl_new . $params_new . $restformat_new);
                            $response_new = Curl::to($url_new)->get();
                            $response_new = json_decode($response_new, true);

                            if (count($response_new) == 3) {
                                return response()->json([
                                    "success" => false,
                                    "code" => '2',
                                    "message" => 'Email ' . $dataDosen->Email . ' (' . $dataDosen->NoHp . ') Sudah digunakan'
                                ], 200);
                            } else {
                                $update_data_dosen = Dosen::where([
                                    ['Dosen_Id', '=', $dataDosen->Dosen_Id],
                                ])->update([
                                    'Dosen_Moodle_Id' => $response_new[0]['id'],
                                ]);
                            }
                        } else {
                            $password = 'UMY-' . rand(1000, 9999);
                            $lastname = rand(1000, 9999);
                            $serverurl_new = $url_moodle . '&wsfunction=' . $functionname_create_user;
                            $params_new = '&users[0][username]=' . $dataDosen->Email . '&users[0][auth]=manual&users[0][password]=' . $password  . '&users[0][firstname]=' . $dataDosen->Nama . '&users[0][lastname]=' . $lastname . '&users[0][email]=' . $dataDosen->Email;
                            $restformat_new = '&moodlewsrestformat=json';
                            $url_new = str_replace(" ", "%20", $serverurl_new . $params_new . $restformat_new);

                            $response_new = Curl::to($url_new)->get();
                            $response_new = json_decode($response_new, true);

                            if (count($response_new) == 3) {
                                return response()->json([
                                    "success" => false,
                                    "code" => '2',
                                    "message" => 'Email ' . $dataDosen->Email . ' (' . $dataDosen->NoHp . ') Sudah digunakan'
                                ], 200);
                            } else {
                                $update_data_dosen = Dosen::where([
                                    ['Dosen_Id', '=', $dataDosen->Dosen_Id],
                                ])->update([
                                    'Dosen_Moodle_Id' => $response_new[0]['id'],
                                    'Password' => $password,
                                    'Username' => $dataDosen->Email
                                ]);
                            }
                        }
                    }
                }
            }

            return response()->json([
                "success" => true,
                "message" => 'Data berhasil disinkronkan',
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                "success" => false,
                "message" => $th->getMessage(),
            ]);
        }
    }

    public function enrollDosen(Request $request)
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
                $get_datas = Dosen::where('Dosen_Id', $request->Dosen_Id)->first();

                $log = [];
                $x = 0;

                if ($get_datas->Dosen_Moodle_Id != null) {
                    # code...
                    $user_moodle_id = $get_datas->Dosen_Moodle_Id;
                    if (in_array($user_moodle_id, $datas)) {
                        $get_dosen_enroll = Myklass_Dosen_Enroll::where([
                            ['Course_Offered_Id', $course_moodle->Course_Offered_Id],
                            ['Dosen_Id', $request->Dosen_Id],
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

                            $users_insert = Myklass_Dosen_Enroll::create([
                                'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                'Index_Class_Id' => $request->Index_Class_Id,
                                'Dosen_Id' => $request->Dosen_Id,
                                'created_by' => Session::get('user_data')['name'],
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

                                $delete = Myklass_Dosen_Enroll::where([
                                    ['Course_Offered_Id', $course_moodle->Course_Offered_Id],
                                    ['Dosen_Id', $request->Dosen_Id],
                                ])->delete();

                                $serverurl_enroll_group = $url_moodle . '&wsfunction=' . $functionname_group_member;
                                $params_enroll_group =   '&members[0][userid]=' . $user_moodle_id .
                                    '&members[0][groupid]=' . $course_moodle->Group_Moodle_Id;
                                $restformat = '&moodlewsrestformat=json';
                                $url_enroll_group = $serverurl_enroll_group . $params_enroll_group . $restformat;
                                $response_enroll_group = Curl::to($url_enroll_group)->withTimeout(60000)->get();
                                $response_enroll_group = json_decode($response_enroll_group, true);

                                $users_insert = Myklass_Dosen_Enroll::create([
                                    'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                    'Index_Class_Id' => $request->Index_Class_Id,
                                    'Dosen_Id' => $request->Dosen_Id,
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
                        $users_exist = Myklass_Dosen_Enroll::where([
                            'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                            'Dosen_Id' => $request->Dosen_Id
                        ])->first();
                        if ($users_exist == null) {
                            $users_delete = Myklass_Dosen_Enroll::where([
                                'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                                'Dosen_Id' => $request->Dosen_Id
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

                        $users_insert = Myklass_Dosen_Enroll::create([
                            'Course_Offered_Id' => $course_moodle->Course_Offered_Id,
                            'Index_Class_Id' => $request->Index_Class_Id,
                            'Dosen_Id' => $request->Dosen_Id,
                            'created_by' => Session::get('user_data')['name'],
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
                    'message' => $th->getMessage(),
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
}
