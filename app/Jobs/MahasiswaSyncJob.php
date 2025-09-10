<?php

namespace App\Jobs;

use App\Models\Mahasiswa;
use App\Models\Myklass_Moodle;
use App\Models\Resident;
use App\Models\SyncJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Ixudra\Curl\Facades\Curl;

class MahasiswaSyncJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $jobId;
    protected $angkatanId;


    /**
     * Create a new job instance.
     */
    public function __construct($jobId, $angkatanId)
    {
        $this->jobId = $jobId;
        $this->angkatanId = $angkatanId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $syncJob = SyncJob::where('job_id', $this->jobId)->first();

            if (!$syncJob) {
                return;
            }

            $functionname_create_user = 'core_user_create_users';
            $functionname_get_user = 'core_user_get_users';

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
                ->where('resident.tahun_ajaran_id', $this->angkatanId)
                ->where('resident.status_resident', 1)
                ->get();

            $moodleUrl = Myklass_Moodle::where('id', 1)->first();
            $url_moodle = $moodleUrl->url . $moodleUrl->token;
            $x = 1;
            $log = [];
            $log['NOTFOUND'] = [];

            foreach ($dataMahasiswa as $value) {
                if ($value->email == null || $value->email == '') {
                    $log['NOTFOUND'][$x] = $value->nim;
                } else {
                    $serverurl = $url_moodle . '&wsfunction=' . $functionname_get_user;
                    $params = '&criteria[0][key]=username&criteria[0][value]=' . $value->email;
                    $restformat = '&moodlewsrestformat=json';
                    $url = str_replace(' ', '%20', $serverurl . $params . $restformat);
                    $response = Curl::to($url)->get();
                    $response = json_decode($response, true);

                    if ($response['users'] != null) {
                        $update_data_mhs = Mahasiswa::where([
                            ['nim', '=', $value->nim],
                        ])->update([
                            'user_moodle_id' => $response['users'][0]['id'],
                        ]);
                    } else {
                        if ($value->email != null || $value->email != '') {
                            $serverurl_new = $url_moodle . '&wsfunction=' . $functionname_create_user;
                            $params_new = '&users[0][username]=' . $value->email . '&users[0][auth]=ldap&users[0][password]=UMY-' . $value->nim . '&users[0][firstname]=' . $value->nama . '&users[0][lastname]=' . $value->nim . '&users[0][email]=' . $value->email;
                            $restformat_new = '&moodlewsrestformat=json';
                            $url_new = str_replace(" ", "%20", $serverurl_new . $params_new . $restformat_new);
                            $response_new = Curl::to($url_new)->get();
                            $response_new = json_decode($response_new, true);

                            if (is_array($response_new) && count($response_new) == 3) {
                                // Email already used - update log and continue
                                $log['EMAIL_USED'][$x] = $value->email . ' (' . $value->nim . ')';
                            } elseif (is_array($response_new) && isset($response_new[0]['id'])) {
                                $update_data_mhs = Mahasiswa::where([
                                    ['nim', '=', $value->nim],
                                ])->update([
                                    'user_moodle_id' => $response_new[0]['id'],
                                ]);
                                $log['TERISI'][$x] = $value->nim;
                            } else {
                                $log['FAILED'][$x] = [
                                    'nim'   => $value->nim,
                                    'email' => $value->email,
                                    'raw'   => $response_new
                                ];
                            }
                        } else {
                            $log['NOTFOUND'][$x] = $value->nim;
                        }
                    }
                }
                $x++;
            }

            $total = $x - 1;

            // Update job status to completed
            $syncJob->update([
                'status' => 'completed',
                'result' => [
                    'success' => true,
                    'message' => 'Data berhasil disinkronkan',
                    'total' => $total,
                    'log' => $log
                ]
            ]);
        } catch (\Throwable $th) {
            Log::error('MahasiswaSyncJob failed: ' . $th->getMessage());
            Log::warning('Moodle create_user response kosong', [
                'nim' => $value->nim,
                'email' => $value->email,
                'response_raw' => $response_new
            ]);
            $syncJob = SyncJob::where('job_id', $this->jobId)->first();
            if ($syncJob) {
                $syncJob->update([
                    'status' => 'failed',
                    'error' => $th->getMessage()
                ]);
            }
        }
    }
}
