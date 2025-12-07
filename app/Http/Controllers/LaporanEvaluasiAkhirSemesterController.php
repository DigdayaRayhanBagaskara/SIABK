<?php

namespace App\Http\Controllers;

use App\LaporanEvaluasiAkhirSemester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanEvaluasiAkhirSemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $laporanevaluasiakhirsemester = LaporanEvaluasiAkhirSemester::orderBy('created_at', 'DESC')->get();
        return view('pages.laporanevaluasiakhirsemester.index', compact('laporanevaluasiakhirsemester'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.laporanevaluasiakhirsemester.create');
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
        $data['foto'] = $request->file('foto')->store('assets/laporanevaluasiakhirsemester','public');
        LaporanEvaluasiAkhirSemester::create($data);
        return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\LaporanEvaluasiAkhirSemester  $laporanEvaluasiAkhirSemester
     * @return \Illuminate\Http\Response
     */
    public function show(LaporanEvaluasiAkhirSemester $laporanEvaluasiAkhirSemester)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\LaporanEvaluasiAkhirSemester  $laporanEvaluasiAkhirSemester
     * @return \Illuminate\Http\Response
     */
    public function edit(LaporanEvaluasiAkhirSemester $laporanevaluasiakhirsemester)
    {
        return view('pages.laporanevaluasiakhirsemester.edit', compact('laporanevaluasiakhirsemester'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\LaporanEvaluasiAkhirSemester  $laporanEvaluasiAkhirSemester
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LaporanEvaluasiAkhirSemester $laporanevaluasiakhirsemester)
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
            Storage::delete($laporanevaluasiakhirsemester->foto);
            $data['foto'] = $request->file('foto')->store('assets/laporanevaluasiakhirsemester','public');
        }
        LaporanEvaluasiAkhirSemester::find($laporanevaluasiakhirsemester->id)->update($data);
        return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil disimpan!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\LaporanEvaluasiAkhirSemester  $laporanEvaluasiAkhirSemester
     * @return \Illuminate\Http\Response
     */
    public function destroy(LaporanEvaluasiAkhirSemester $laporanevaluasiakhirsemester)
    {
        LaporanEvaluasiAkhirSemester::destroy($laporanevaluasiakhirsemester->id);
        return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil dihapus!');
    }
    public function p_tpk(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiAkhirSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiAkhirSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil diubah!');
        }
    }
    public function p_koor(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiAkhirSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiAkhirSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil diubah!');
        }
    }
    public function p_ks(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiAkhirSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiAkhirSemester::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasiakhirsemester')->with('status', 'Data berhasil diubah!');
        }
    }
}
