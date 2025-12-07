@extends('template.main')
@section('breadcrumb', 'DAFTAR DATA EVALUASI TENGAH SEMESTER ANAK BERKEBUTUHAN KHUSUS')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-10 card p-4 shadow">
            <h4 class="text-center">Edit Data!</h4>
            <form action="/pages/laporanevaluasitengahsemester/{{$laporanevaluasitengahsemester->id}}" enctype="multipart/form-data" method="post">
                @method('patch')
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control @error ('nama') is-invalid @enderror"
                        value="{{$laporanevaluasitengahsemester->nama}}" placeholder="Enter Nama Lengkap" required
                        autocomplete="nama" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Nama Lengkap nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tgl" class="form-control @error ('tgl') is-invalid @enderror"
                        value="{{$laporanevaluasitengahsemester->tgl}}" placeholder="Enter Tanggal" required
                        autocomplete="tgl" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Tanggal nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Program</label>
                    <select name="program" class="form-control" id="">
                        <option value="{{$laporanevaluasitengahsemester->program}}">{{$laporanevaluasitengahsemester->program}}</option>
                        <option value="Bina Wicara">Bina Wicara</option>
                        <option value="Bina Perilaku">Bina Perilaku</option>
                        <option value="Bina Diri">Bina Diri</option>
                        <option value="Fisik Motorik">Fisik Motorik</option>
                        <option value="Pra Akademik">Pra Akademik</option>
                        <option value="Akademik">Akademik</option>
                    </select>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Program nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Indikator</label>
                    <input type="text" name="indikator" class="form-control @error ('indikator') is-invalid @enderror"
                        value="{{$laporanevaluasitengahsemester->indikator}}"  placeholder="Enter Indikator" required
                        autocomplete="indikator" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Indikator nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control @error ('deskripsi') is-invalid @enderror"
                        value="{{$laporanevaluasitengahsemester->deskripsi}}"  placeholder="Enter Deskripsi" required
                        autocomplete="deskripsi" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Deskripsi nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kesimpulan</label>
                    <input type="text" name="kesimpulan" class="form-control @error ('kesimpulan') is-invalid @enderror"
                        value="{{$laporanevaluasitengahsemester->kesimpulan}}" placeholder="Enter Kesimpulan" required
                        autocomplete="kesimpulan" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Kesimpulan nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto</label> <br>
                    <img src="{{Storage::url($laporanevaluasitengahsemester->foto)}}" width="200px" alt="">
                    <input type="file" name="foto" class="form-control @error ('foto') is-invalid @enderror"
                        value="{{ old('foto')}}" placeholder="Enter Foto"
                        autocomplete="foto" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Foto nya!
                    </div>
                </div>
                
                <a href="/pages/laporanevaluasitengahsemester" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Edit</button>
            </form>


        </div>
    </div>
</div>
@endsection
