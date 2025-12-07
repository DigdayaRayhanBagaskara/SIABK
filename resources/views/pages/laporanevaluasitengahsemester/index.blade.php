@extends('template.main')
@section('breadcrumb', 'DAFTAR DATA EVALUASI TENGAH SEMESTER ANAK BERKEBUTUHAN KHUSUS')
@section('content')
<div class="container">
    <!-- Small boxes (Stat box) -->
    <div class="row col-sm-12">
        <div class="card p-4 shadow table-responsive">
            @if(session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{session('status')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif
            @if(Auth::user()->level == 'tepenkhu')
            <table>
                <tr>
                    <td class="align-middle" style="float: left;">
                        <a href="/pages/laporanevaluasitengahsemester/create" style="border-radius:10px;"
                            class=" btn btn-primary mb-3">Tambah Data</a>
                    </td>
                </tr>
            </table>
            @endif
            <table id="dataTable" class="table">
                <thead class="table-dark">
                    <tr>
                        <td class="align-middle text-center">No</td>
                        <td class="align-middle text-center">Nama Lengkap</td>
                        <td class="align-middle text-center">Tanggal</td>
                        <td class="align-middle text-center">Program</td>
                        <td class="align-middle text-center">Indikator</td>
                        <td class="align-middle text-center">Deskripsi</td>
                        <td class="align-middle text-center">Kesimpulan</td>
                        <td class="align-middle text-center">Foto</td>
                        <td class="align-middle text-center">Persetujuan Tenaga Pendidik Khusus</td>
                        <td class="align-middle text-center">Persetujuan Koordinator</td>
                        <td class="align-middle text-center">Persetujuan Kepala Sekolah</td>
                        @if(Auth::user()->level == 'tepenkhu')
                        <td class="align-middle text-center">Aksi</td>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporanevaluasitengahsemester as $row)
                    <tr>
                        <td class="align-middle">{{$loop->iteration}}</td>
                        <td class="align-middle">{{$row->nama}}</td>
                        <td class="align-middle text-center">{{\Carbon\Carbon::create($row->tgl)->format('d/m/Y')}}</td>
                        <td class="align-middle">{{$row->program}}</td>
                        <td class="align-middle">{{$row->indikator}}</td>
                        <td class="align-middle">{{$row->deskripsi}}</td>
                        <td class="align-middle">{{$row->kesimpulan}}</td>
                        <td class="align-middle text-center"><img src="{{Storage::url($row->foto)}}" width="100px" alt=""></td>
                        @if(Auth::user()->level == 'tepenkhu')
                        <td class="align-middle text-center">
                            @if($row->p_tpk == 'diproses')

                            <form action="/pages/p_lets_tpk" method="POST">
                                @method('patch')
                                @csrf
                                <input type="hidden" name="id" value="{{$row->id}}">
                                <input type="hidden" name="p_tpk" value="disetujui">
                                <button class="btn btn-success"
                                    onclick="return confirm('Anda yakin ubah persetujuan?')">disetujui</button>
                            </form>
                        
                            <form action="/pages/p_lets_tpk" class="mt-1" method="POST">
                                @method('patch')
                                @csrf
                                <input type="hidden" name="p_tpk" value="tidak disetujui">
                                <input type="hidden" name="id" value="{{$row->id}}">
                                <button class="btn btn-danger "
                                    onclick="return confirm('Anda yakin ubah persetujuan?')">tidak disetujui</button>
                            </form>
                            @else
                            {{$row->p_tpk}}
                            @endif
                        </td>
                        @else
                        <td class="text-center align-middle">
                        {{$row->p_tpk}}
                        </td>
                        @endif
                        @if(Auth::user()->level == 'koor')
                        <td class="align-middle text-center">
                            @if($row->p_koor == 'diproses')

                            <form action="/pages/p_lets_koor" method="POST">
                                @method('patch')
                                @csrf
                                <input type="hidden" name="id" value="{{$row->id}}">
                                <input type="hidden" name="p_koor" value="disetujui">
                                <button class="btn btn-success"
                                    onclick="return confirm('Anda yakin ubah persetujuan?')">disetujui</button>
                            </form>
                        
                            <form action="/pages/p_lets_koor" class="mt-1" method="POST">
                                @method('patch')
                                @csrf
                                <input type="hidden" name="p_koor" value="tidak disetujui">
                                <input type="hidden" name="id" value="{{$row->id}}">
                                <button class="btn btn-danger "
                                    onclick="return confirm('Anda yakin ubah persetujuan?')">tidak disetujui</button>
                            </form>
                            @else
                            {{$row->p_koor}}
                            @endif
                        </td>
                        @else
                        <td class="text-center align-middle">
                        {{$row->p_koor}}
                        </td>
                        @endif
                        @if(Auth::user()->level == 'kepsek')
                        <td class="align-middle text-center">
                            @if($row->p_ks == 'diproses')

                            <form action="/pages/p_lets_ks" method="POST">
                                @method('patch')
                                @csrf
                                <input type="hidden" name="id" value="{{$row->id}}">
                                <input type="hidden" name="p_ks" value="disetujui">
                                <button class="btn btn-success"
                                    onclick="return confirm('Anda yakin ubah persetujuan?')">disetujui</button>
                            </form>
                        
                            <form action="/pages/p_lets_ks" class="mt-1" method="POST">
                                @method('patch')
                                @csrf
                                <input type="hidden" name="p_ks" value="tidak disetujui">
                                <input type="hidden" name="id" value="{{$row->id}}">
                                <button class="btn btn-danger "
                                    onclick="return confirm('Anda yakin ubah persetujuan?')">tidak disetujui</button>
                            </form>
                            @else
                            {{$row->p_ks}}
                            @endif
                        </td>
                        @else
                        <td class="text-center align-middle">
                        {{$row->p_ks}}
                        </td>
                        @endif
                        @if(Auth::user()->level == 'tepenkhu')
                        <td class="align-middle text-center">
                            <form action="/pages/laporanevaluasitengahsemester/{{$row->id}} " method="post">
                                @method('delete')
                                @csrf
                                <a href="/pages/laporanevaluasitengahsemester/{{$row->id}}/edit" style="border-radius:10px;"
                                    data-toogle="tooltip" title="edit" class="btn btn-warning"><i
                                        class="fas fa-edit"></i></a>
                                <button class="btn btn-danger" style="border-radius:10px;" type="submit"
                                    data-toggle="tooltip" title="Hapus!"
                                    onclick="return confirm('Yakin data ini ingin di hapus?')"><i
                                        class="fas fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- /.row -->
</div>
@endsection
