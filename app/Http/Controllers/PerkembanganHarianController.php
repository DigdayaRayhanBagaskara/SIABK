<?php

namespace App\Http\Controllers;

use App\PerkembanganHarian;
use Illuminate\Http\Request;

class PerkembanganHarianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $perkembanganharian = PerkembanganHarian::orderBy('created_at', 'DESC')->get();
        return view('pages.perkembanganharian.index', compact('perkembanganharian'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.perkembanganharian.create');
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
            'materi' => 'required',
            'catatan' => 'required',
        ]);
        $data = $request->all();
        PerkembanganHarian::create($data);
        return redirect('/pages/perkembanganharian')->with('status', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\PerkembanganHarian  $perkembanganHarian
     * @return \Illuminate\Http\Response
     */
    public function show(PerkembanganHarian $perkembanganHarian)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\PerkembanganHarian  $perkembanganHarian
     * @return \Illuminate\Http\Response
     */
    public function edit(PerkembanganHarian $perkembanganharian)
    {
        return view('pages.perkembanganharian.edit', compact('perkembanganharian'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\PerkembanganHarian  $perkembanganHarian
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, PerkembanganHarian $perkembanganharian)
    {
        $request->validate([
            'nama' => 'required',
            'tgl' => 'required',
            'program' => 'required',
            'materi' => 'required',
            'catatan' => 'required',
        ]);
        $data = $request->all();
        PerkembanganHarian::find($perkembanganharian->id)->update($data);
        return redirect('/pages/perkembanganharian')->with('status', 'Data berhasil diedit!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\PerkembanganHarian  $perkembanganHarian
     * @return \Illuminate\Http\Response
     */
    public function destroy(PerkembanganHarian $perkembanganharian)
    {
        PerkembanganHarian::destroy($perkembanganharian->id);
        return redirect('/pages/perkembanganharian')->with('status', 'Data berhasil dihapus!');
    }
    public function p_orangtua(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            PerkembanganHarian::find($data['id'])->update($data);
            return redirect('/pages/perkembanganharian')->with('status', 'Data berhasil diubah!');
        }else{
            PerkembanganHarian::find($data['id'])->update($data);
            return redirect('/pages/perkembanganharian')->with('status', 'Data berhasil diubah!');
        }
    }
    public function p_tpk(Request $request)
    {   
        $data = $request->all();
        if($request->konfirmasi == 'disetujui'){
            PerkembanganHarian::find($data['id'])->update($data);
            return redirect('/pages/perkembanganharian')->with('status', 'Data berhasil diubah!');
        }else{
            PerkembanganHarian::find($data['id'])->update($data);
            return redirect('/pages/perkembanganharian')->with('status', 'Data berhasil diubah!');
        }
    }
}
