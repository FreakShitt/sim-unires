<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Course_Moodle;
use App\Models\Course_Offered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{

    public function pageCourse()
    {
        return view('pages.admin.master.course');
    }

    public function pageMstrCourse()
    {
        $dataMstrCourse = Course::select('Course_Id', 'Course_Code', 'Name_Of_Course', 'Name_Of_English')
            ->get();
        $no = 1;
        foreach ($dataMstrCourse as $key => $value) {
            # code...
            $dataMstrCourse[$key]->no = $no++;
        }
        return response()->json([
            'data' => $dataMstrCourse,
            'recordsTotal' => count($dataMstrCourse)
        ]);
    }

    public function storeMstrCourse(Request $request)
    {
        try {
            $request->validate([
                'Course_Code' => 'required',
                'Name_Of_Course' => 'required',
                'Name_Of_English' => 'required',
            ]);

            $codeExist = Course::where('Course_Code', $request->Course_Code)->first();
            if ($codeExist) {
                # code...
                return response()->json([
                    'success' => false,
                    'message' => 'Kode Matakuliah sudah ada',
                ], 200);
            }

            $course = Course::create([
                'Course_Code' => $request->Course_Code,
                'Name_Of_Course' => $request->Name_Of_Course,
                'Name_Of_English' => $request->Name_Of_English,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data gagal ditambahkan',
            ]);
        }
    }

    public function updateMstrCourse(Request $request)
    {
        try {
            $request->validate([
                'Course_Id' => 'required',
                'Course_Code' => 'required',
                'Name_Of_Course' => 'required',
                'Name_Of_English' => 'required',
            ]);

            $codeExist = Course::where('Course_Code', $request->Course_Code)->where('Course_Id', '!=', $request->Course_Id)->first();
            if ($codeExist) {
                # code...
                return response()->json([
                    'success' => false,
                    'message' => 'Kode Matakuliah sudah ada',
                ], 200);
            }

            $course = Course::where('Course_Id', $request->Course_Id)->update([
                'Course_Code' => $request->Course_Code,
                'Name_Of_Course' => $request->Name_Of_Course,
                'Name_Of_English' => $request->Name_Of_English,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diupdate',
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data gagal diupdate',
            ]);
        }
    }

    public function deleteMstrCourse(Request $request)
    {
        try {
            $course = Course::find($request->id);
            $course->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data yang berkaitan perlu di hapus',
            ]);
        }
    }


    public function index()
    {
        return view('pages.admin.master.course-offered');
    }

    public function getDataCourse(Request $request)
    {
        try {
            if ($request->termyear != null && $request->angkatan_id != null) {
                # code...
                $explode = explode('/', $request->termyear);
                $year = $explode[0];
                $term = $explode[1];

                $dataCourse = Course_Offered::select('Course_Offered_Id', 'Mstr_Course.Course_Code', 'Mstr_Course.Name_Of_Course', 'Mstr_Course.Name_Of_English', 'Thajaran_Id', 'Term_Id', 'Jml_Pertemuan', 'Mstr_Course_Offered.Course_Id', 'Mstr_Gender.Gender', 'Index_Class.Index_Class_Id', 'Index_Class.Name_Class', 'Mstr_Gender.Name_Gender', 'Mstr_Course_Offered.Angkatan_Id')
                    ->join('Mstr_Course', 'Mstr_Course.Course_Id', '=', 'Mstr_Course_Offered.Course_Id')
                    ->join('Index_Class', 'Index_Class.Index_Class_Id', '=', 'Mstr_Course_Offered.Index_Class_Id')
                    ->join('Mstr_Gender', 'Mstr_Gender.Gender', '=', 'Index_Class.Gender')
                    ->where('Mstr_Course_Offered.Thajaran_Id', $year)
                    ->where('Mstr_Course_Offered.Term_Id', $term)
                    ->where('Mstr_Course_Offered.Angkatan_Id', $request->angkatan_id)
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

    public function createDataCourse(Request $request)
    {
        try {
            //code...
            $validated = $request->validate([
                'Course_Id' => 'required',
                'Index_Class_Id' => 'required',
                'Jml_Pertemuan' => 'nullable',
                'termyear' => 'required',
                'angkatan_id' => 'required'
            ]);
            $explode = explode('/', $request->termyear);
            $year = $explode[0];
            $term = $explode[1];
            $course = Course_Offered::create([
                'Course_Id' => $request->Course_Id,
                'Index_Class_Id' => $request->Index_Class_Id,
                'Jml_Pertemuan' => $request->Jml_Pertemuan,
                'Thajaran_Id' => $year,
                'Term_Id' => $term,
                'Angkatan_Id' => $request->angkatan_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
            ], 200);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data gagal ditambahkan',
            ], 500);
        }
    }

    public function updateDataCourse(Request $request)
    {
        try {
            //code...
            $validated = $request->validate([
                'Course_Id' => 'required',
                'Index_Class_Id' => 'required',
                'termyear' => 'required',
                'Jml_Pertemuan' => 'nullable',
                'angkatan_id' => 'required'
            ]);
            $explode = explode('/', $request->termyear);
            $year = $explode[0];
            $term = $explode[1];
            $course = Course_Offered::where('Course_Offered_Id', $request->id)->update([
                'Course_Id' => $request->Course_Id,
                'Index_Class_Id' => $request->Index_Class_Id,
                'Jml_Pertemuan' => $request->Jml_Pertemuan,
                'Thajaran_Id' => $year,
                'Term_Id' => $term,
                'Angkatan_Id' => $request->angkatan_id
            ]);
            if ($course) {
                # code...
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil diupdate',
                ]);
            } else {
                # code...
                return response()->json([
                    'success' => false,
                    'message' => 'Data gagal diupdate',
                ]);
            }
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data gagal diupdate',
            ], 500);
        }
    }

    public function deleteDataCourse(Request $request)
    {
        try {
            //code...
            $course = Course_Offered::find($request->id);
            $course->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'success' => false,
                'message' => 'Data yang berkaitan perlu di hapus',
            ], 500);
        }
    }
}
