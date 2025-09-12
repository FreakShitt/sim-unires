<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Angkatan;
use App\Models\Course;
use App\Models\Course_Offered;
use App\Models\Dosen;
use App\Models\Gedung;
use App\Models\Gender;
use App\Models\Index_Class;
use App\Models\Kegiatan;
use App\Models\Lantai;
use App\Models\Pembinaan;
use App\Models\Term;
use App\Models\Thajaran;
use App\Models\Usroh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MasterController extends Controller
{
    public function getThajaranTerm()
    {
        $getThajaran = Thajaran::select('Thajaran_Id', 'Name')->orderBy('Name', 'desc')->get();
        $getTerm = Term::select('Term_Id', 'Name')->get();

        $result = [];

        foreach ($getThajaran as $thajaran) {
            foreach ($getTerm as $term) {
                $result[] = [
                    'label' => $thajaran->Name . '/' . $term->Name,
                    'value' => $thajaran->Name . '/' . $term->Term_Id
                ];
            }
        }

        return response()->json($result);
    }

    public function getGender()
    {
        $gender = Gender::select('Gender', 'Name_Gender')->get();

        return response()->json($gender);
    }

    public function getCourse()
    {
        $course = Course::select('Course_Id', 'Name_Of_Course')->get();
        return response()->json($course);
    }

    public function getKelas(Request $request)
    {
        $kelas = Index_Class::select('Index_Class_Id', 'Name_Class')
            ->where('Gender', $request->Gender)->get();
        return response()->json($kelas);
    }

    public function getAngkatan()
    {
        $angkatan = Angkatan::select('id', 'tahun_ajaran')
            ->OrderBy('tahun_ajaran', 'desc')->get();
        return response()->json($angkatan);
    }

    public function getDosen(Request $request)
    {
        $dosen = Dosen::select('Dosen_Id', 'Nama')
            ->where('Gender', $request->Gender)->get();
        return response()->json($dosen);
    }

    public function getDosenNew(Request $request)
    {
        $dosen = Dosen::select('Dosen_Id', 'Nama')->get();
        return response()->json($dosen);
    }

    public function getCourseOffered(Request $request)
    {
        if ($request->termyear != null && $request->Angkatan_Id != null && $request->Index_Class_Id != null && $request->Gender != null) {
            # code...
            $explode = explode('/', $request->termyear);
            $year = $explode[0];
            $term = $explode[1];
            $course = Course_Offered::select('Course_Offered_Id', 'Mstr_Course.Name_Of_Course')
                ->join('Mstr_Course', 'Mstr_Course.Course_Id', '=', 'Mstr_Course_Offered.Course_Id')
                ->join('Index_Class', 'Index_Class.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
                ->where('Mstr_Course_Offered.Thajaran_Id', $year)
                ->where('Mstr_Course_Offered.Term_Id', $term)
                ->where('Mstr_Course_Offered.Angkatan_Id', $request->Angkatan_Id)
                ->where('Mstr_Course_Offered.Index_Class_Id', $request->Index_Class_Id)
                ->where('Index_Class.Gender', $request->Gender)
                ->get();
        }

        return response()->json($course);
    }


    public function getGedung(Request $request)
    {
        if ($request->angkatan_id != null) {
            # code...
            $data =  Gedung::select('id', 'gedung')
                ->where('tahun_ajaran_id', $request->angkatan_id)
                ->get();
            return response()->json($data);
        }
    }

    public function getLantai(Request $request)
    {

        if ($request->gedung_id != null) {
            # code...
            $data = Lantai::select('id', 'nomor')
                ->where('gedung_id', $request->gedung_id)
                ->get();

            return response()->json($data);
        }
    }

    public function getUsroh(Request $request)
    {
        if (session('user_data')['role_name'] == 'Admin' || session('user_data')['role_name'] == 'panitia') {
            $usroh = Usroh::select('usroh', 'v_usroh.id')
                ->join('v_lantai', 'v_usroh.lantai_id', '=', 'v_lantai.id')
                ->join('v_gedung', 'v_lantai.gedung_id', '=', 'v_gedung.id')
                ->where('v_gedung.tahun_ajaran_id', $request->Angkatan_Id)
                ->where('jenis_kelamin', $request->Gender)
                ->get();
        } else {
            $usrohIds = collect(session('user_data')['usroh_list'])->pluck('usroh_id');
            $usroh = Usroh::select('usroh', 'v_usroh.id')
                ->join('v_lantai', 'v_usroh.lantai_id', '=', 'v_lantai.id')
                ->join('v_gedung', 'v_lantai.gedung_id', '=', 'v_gedung.id')
                ->where('v_gedung.tahun_ajaran_id', $request->Angkatan_Id)
                ->where('jenis_kelamin', $request->Gender)
                ->whereIn('v_usroh.id', $usrohIds)
                ->get();
        }

        return response()->json($usroh);
    }

    public function typeDosen()
    {
        $typeDosen = [
            [
                'label' => 'UMY',
                'value' => '1'
            ],
            [
                'label' => 'NON UMY',
                'value' => '0'
            ]
        ];
        return response()->json($typeDosen);
    }

    public function getPembinaan()
    {
        $dataPembinaan = Pembinaan::select('Pembinaan_Id', 'Nama')->get();
        return response()->json($dataPembinaan);
    }

    public function getPresensiBy()
    {
        $data = [
            [
                'label' => 'Staff',
                'value' => 'staff'
            ],
            [
                'label' => 'Panitia',
                'value' => 'panitia'
            ],
            [
                'label' => 'Senior',
                'value' => 'senior'
            ]
        ];
        return response()->json($data);
    }

    public function getResidentRole($angkatan_id)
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
            ->where('ta.tahun_ajaran', $angkatan_id)
            ->whereIn('ro.name', ['Senior', 'Assistant Senior', 'Supervisor', 'Sub ASR'])
            ->select(
                'r.id',
                'm.nama',
            )
            ->get();

        return response()->json($data);
    }

    public function getResidentRoleNim(Request $request)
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
            ->where('ta.id', $request->angkatan_id)
            ->whereIn('ro.name', ['Senior', 'Assistant Senior', 'Supervisor', 'Sub ASR'])
            ->select(
                'm.nama',
                'm.nim'
            )
            ->get();

        return response()->json($data);
    }

    public function getResidentNoRole($angkatan_id)
    {
        $data = DB::table('v_resident as r')
            ->join('v_kamar as k', 'r.kamar_id', '=', 'k.id')
            ->join('v_usroh as u', 'k.usroh_id', '=', 'u.id')
            ->join('v_mahasiswa as m', 'r.mahasiswa_id', '=', 'm.id')
            ->join('v_tahun_ajaran as ta', 'r.tahun_ajaran_id', '=', 'ta.id')
            ->leftJoin('v_model_has_roles as mr', function ($join) {
                $join->on('r.id', '=', 'mr.model_id')
                    ->where('mr.model_type', '=', 'App\\Models\\Resident');
            })
            ->leftJoin('v_roles as ro', 'mr.role_id', '=', 'ro.id')
            ->where('ta.tahun_ajaran', $angkatan_id)
            ->where(function ($q) {
                $q->whereNull('ro.name')
                    ->orWhereNotIn('ro.name', ['Senior', 'Assistant Senior', 'Supervisor', 'Sub ASR']);
            })
            ->select(
                'r.id',
                'm.nama',
            )
            ->get();

        return response()->json($data);
    }

    public function getResident(Request $request)
    {
        if ($request->type == 'staff') {
            # code...
            return $this->getResidentRole($request->angkatan);
        } else {
            return $this->getResidentNoRole($request->angkatan);
        }
    }

    public function getTypeResident()
    {
        $data = [
            [
                'label' => 'Staff',
                'value' => 'staff'
            ],
            [
                'label' => 'Non Staff',
                'value' => 'non_staff'
            ]
        ];
        return response()->json($data);
    }

    public function getKegiatan()
    {
        $data = Kegiatan::all();
        return response()->json($data);
    }
}
