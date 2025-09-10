<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Index_Class;
use App\Models\Usroh_Offered_Class;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KelasController extends Controller
{
    public function index()
    {
        return view('pages.admin.master.kelas');
    }

    public function getDataKelas()
    {
        $kelas = Index_Class::select('Index_Class_Id', 'Name_Class', 'v_lantai.nomor', 'v_gedung.gedung', 'Index_Class.Gender', 'Mstr_Gender.Name_Gender as GenderName', 'Angkatan_Id', 'Index_Class.Gedung', 'Index_Class.Lantai')
            ->join('Mstr_Gender', 'Mstr_Gender.Gender', '=', 'Index_Class.Gender')
            ->join('v_gedung', 'Index_Class.Gedung', '=', 'v_gedung.id')
            ->join('v_lantai', 'Index_Class.Lantai', '=', 'v_lantai.id')
            ->orderBy('Name_Class', 'asc')
            ->get();

        $no = 1;
        foreach ($kelas as $value) {
            $value->no = $no++;
        }

        return response()->json([
            'data' => $kelas,
            'recordsTotal' => $kelas->count(),
        ]);
    }

    public function storeKelas(Request $request)
    {
        $validated = $request->validate([
            'Name_Class' => 'required',
            'Gedung' => 'required',
            'Lantai' => 'required',
            'Gender' => 'required',
            'Angkatan_Id' => 'required'
        ]);

        $kelas = Index_Class::create([
            'Name_Class' => $request->Name_Class,
            'Gedung' => $request->Gedung,
            'Lantai' => $request->Lantai,
            'Gender' => $request->Gender,
            'Angkatan_Id' => $request->Angkatan_Id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
        ]);
    }

    public function updateKelas(Request $request)
    {
        $validated = $request->validate([
            'Name_Class' => 'required',
            'Gedung' => 'required',
            'Lantai' => 'required',
            'Gender' => 'required',
            'Angkatan_Id' => 'required'
        ]);

        $kelas = Index_Class::find($request->id);
        $kelas->update([
            'Name_Class' => $request->Name_Class,
            'Gedung' => $request->Gedung,
            'Lantai' => $request->Lantai,
            'Gender' => $request->Gender,
            'Angkatan_Id' => $request->Angkatan_Id
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupdate',
        ]);
    }

    public function deleteKelas(Request $request)
    {
        $kelas = Index_Class::find($request->id);
        $kelas->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }

    public function getDataUsroh(Request $request)
    {
        $dataUsroh = Usroh_Offered_Class::select('Usroh_Offered_Class.Usroh_Offered_Class_Id', 'Usroh_Offered_Class.Usroh_Id', 'v_usroh.usroh')
            ->where('Usroh_Offered_Class.Index_Class_Id', $request->Index_Class_Id)
            ->join('v_usroh', 'Usroh_Offered_Class.Usroh_Id', '=', 'v_usroh.id')
            ->get();
        $no = 1;
        foreach ($dataUsroh as $value) {
            $value->no = $no++;
        }
        return response()->json([
            'data' => $dataUsroh,
            'recordsTotal' => count($dataUsroh)
        ]);
    }

    public function storeUsroh(Request $request)
    {
        $usroh = Usroh_Offered_Class::create([
            'Usroh_Id' => $request->Usroh_Id,
            'Index_Class_Id' => $request->Index_Class_Id
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
        ]);
    }

    public function deleteUsroh(Request $request)
    {
        $usroh = Usroh_Offered_Class::find($request->id);
        $usroh->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
