<?php

namespace App\Http\Controllers;

use App\LaporanEvaluasiTengahSemester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanEvaluasiTengahSemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $laporanevaluasitengahsemester = LaporanEvaluasiTengahSemester::orderBy('created_at', 'DESC')->get();
        return view('pages.laporanevaluasitengahsemester.index', compact('laporanevaluasitengahsemester'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.laporanevaluasitengahsemester.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tgl' => 'required',
            'program' => 'required',
            'indikator' => 'required',
            'deskripsi' => 'required',
            'kesimpulan' => 'required',
            'foto' => 'required',
        ]);
        $data = $request->all();
        $data['foto'] = $request->file('foto')->store('assets/laporanevaluasitengahsemester','public');
        LaporanEvaluasiTengahSemester::create($data);
        return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\LaporanEvaluasiTengahSemester  $laporanEvaluasiTengahSemester
     * @return \Illuminate\Http\Response
     */
    public function show(LaporanEvaluasiTengahSemester $laporanEvaluasiTengahSemester)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\LaporanEvaluasiTengahSemester  $laporanEvaluasiTengahSemester
     * @return \Illuminate\Http\Response
     */
    public function edit(LaporanEvaluasiTengahSemester $laporanevaluasitengahsemester)
    {
        return view('pages.laporanevaluasitengahsemester.edit', compact('laporanevaluasitengahsemester'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\LaporanEvaluasiTengahSemester  $laporanEvaluasiTengahSemester
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LaporanEvaluasiTengahSemester $laporanevaluasitengahsemester)
    {
        $request->validate([
            'nama' => 'required',
            'tgl' => 'required',
            'program' => 'required',
            'indikator' => 'required',
            'deskripsi' => 'required',
            'kesimpulan' => 'required',
        ]);
        $data = $request->all();
        if($request->file('foto') != NULL){
            Storage::delete($laporanevaluasitengahsemester->foto);
            $data['foto'] = $request->file('foto')->store('assets/laporanevaluasitengahsemester','public');
        }
        LaporanEvaluasiTengahSemester::find($laporanevaluasitengahsemester->id)->update($data);
        return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil disimpan!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\LaporanEvaluasiTengahSemester  $laporanEvaluasiTengahSemester
     * @return \Illuminate\Http\Response
     */
    public function destroy(LaporanEvaluasiTengahSemester $laporanevaluasitengahsemester)
    {
        LaporanEvaluasiTengahSemester::destroy($laporanevaluasitengahsemester->id);
        return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil dihapus!');
    }
    public function p_tpk(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiTengahSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiTengahSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil diubah!');
        }
    }
    public function p_koor(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiTengahSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiTengahSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil diubah!');
        }
    }
    public function p_ks(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiTengahSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiTengahSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasitengahsemester')->with('status', 'Data berhasil diubah!');
        }
    }
}
