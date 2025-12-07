<?php

namespace App\Http\Controllers;

use App\LaporanEvaluasiBulanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanEvaluasiBulananController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $laporanevaluasibulanan = LaporanEvaluasiBulanan::orderBy('created_at', 'DESC')->get();
        return view('pages.laporanevaluasibulanan.index', compact('laporanevaluasibulanan'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.laporanevaluasibulanan.create');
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
        $data['foto'] = $request->file('foto')->store('assets/laporanevaluasibulanan','public');
        LaporanEvaluasiBulanan::create($data);
        return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\LaporanEvaluasiBulanan  $laporanEvaluasiBulanan
     * @return \Illuminate\Http\Response
     */
    public function show(LaporanEvaluasiBulanan $laporanEvaluasiBulanan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\LaporanEvaluasiBulanan  $laporanEvaluasiBulanan
     * @return \Illuminate\Http\Response
     */
    public function edit(LaporanEvaluasiBulanan $laporanevaluasibulanan)
    {
        return view('pages.laporanevaluasibulanan.edit', compact('laporanevaluasibulanan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\LaporanEvaluasiBulanan  $laporanEvaluasiBulanan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, LaporanEvaluasiBulanan $laporanevaluasibulanan)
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
            Storage::delete($laporanevaluasibulanan->foto);
            $data['foto'] = $request->file('foto')->store('assets/laporanevaluasibulanan','public');
        }
        LaporanEvaluasiBulanan::find($laporanevaluasibulanan->id)->update($data);
        return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil disimpan!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\LaporanEvaluasiBulanan  $laporanEvaluasiBulanan
     * @return \Illuminate\Http\Response
     */
    public function destroy(LaporanEvaluasiBulanan $laporanevaluasibulanan)
    {
        LaporanEvaluasiBulanan::destroy($laporanevaluasibulanan->id);
        return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil dihapus!');
    }
    public function p_tpk(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiBulanan::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiBulanan::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil diubah!');
        }
    }
    public function p_ks(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiBulanan::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiBulanan::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil diubah!');
        }
    }
    public function p_koor(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            LaporanEvaluasiBulanan::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil diubah!');
        }else{
            LaporanEvaluasiBulanan::find($data['id'])->update($data);
            return redirect('/pages/laporanevaluasibulanan')->with('status', 'Data berhasil diubah!');
        }
    }
}
