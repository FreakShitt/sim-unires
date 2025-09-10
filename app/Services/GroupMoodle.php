<?php

namespace App\Services;

use App\Models\Course_Offered;
use App\Models\Index_Class;
use App\Models\Myklass_Moodle;
use Session;
use DB;
use Illuminate\Support\Facades\Log;
use Ixudra\Curl\Facades\Curl;


class GroupMoodle
{
    public static function check_group($Class_Id, $COURSE_MOODLE_ID, $Course_Offered_Id)
    {
        try {
            $get_kelas = Index_Class::where('Index_Class_Id', $Class_Id)->first();
            if (!$get_kelas) {
                throw new \Exception("Kelas dengan ID $Class_Id tidak ditemukan");
            }

            $moodleUrl  = Myklass_Moodle::where('id', 1)->first();
            $url_moodle = $moodleUrl->url . $moodleUrl->token;
            $restformat = '&moodlewsrestformat=json';

            // 1. Cek apakah group sudah ada di Moodle
            $url_findgroup = $url_moodle . '&wsfunction=core_group_get_course_groups'
                . '&courseid=' . $COURSE_MOODLE_ID . $restformat;

            $response_findgroup = Curl::to($url_findgroup)->withTimeout(60)->get();
            $response_findgroup = json_decode($response_findgroup, true);

            $groupName = $get_kelas->Name_Class . ' ' . ($get_kelas->Gender == 'M' ? 'Putra' : 'Putri');

            $groupId   = null;

            if (!empty($response_findgroup)) {
                foreach ($response_findgroup as $value) {
                    if ($value['name'] == $groupName) {
                        $groupId = $value['id'];
                        break;
                    }
                }
            }

            // 2. Jika group belum ada → buat group baru
            if (!$groupId) {
                $params_creategroup = http_build_query([
                    'groups' => [[
                        'courseid'    => $COURSE_MOODLE_ID,
                        'idnumber'    => $Class_Id . rand(1, 100),
                        'description' => $groupName,
                        'name'        => $groupName
                    ]],
                    'moodlewsrestformat' => 'json'
                ]);
                $url_creategroup = $url_moodle . '&wsfunction=core_group_create_groups' . '&' . $params_creategroup;

                $response_creategroup = Curl::to($url_creategroup)->withTimeout(60)->get();
                $response_creategroup = json_decode($response_creategroup, true);

                if (isset($response_creategroup[0]['id'])) {
                    $groupId = $response_creategroup[0]['id'];
                } else {
                    throw new \Exception("Gagal membuat group di Moodle: " . json_encode($response_creategroup));
                }
            }

            // 3. Update DB dengan Group Moodle ID
            Course_Offered::where('Course_Offered_Id', $Course_Offered_Id)->update([
                'Group_Moodle_Id' => $groupId
            ]);

            return true;
        } catch (\Throwable $th) {
            Log::error('check_group error', ['error' => $th->getMessage()]);
            return false;
        }
    }
}
