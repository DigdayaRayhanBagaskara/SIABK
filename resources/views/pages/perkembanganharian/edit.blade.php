@extends('template.main')
@section('breadcrumb', 'DAFTAR DATA PERKEMBANGAN HARIAN ANAK BERKEBUTUHAN KHUSUS')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-10 card p-4 shadow">
            <h4 class="text-center">Edit Data!</h4>
            <form action="/pages/perkembanganharian/{{$perkembanganharian->id}}" method="post">
                @method('patch')
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control @error ('nama') is-invalid @enderror"
                        value="{{$perkembanganharian->nama}}" placeholder="Enter Nama Lengkap" required
                        autocomplete="nama" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Nama Lengkap nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tgl" class="form-control @error ('tgl') is-invalid @enderror"
                        value="{{$perkembanganharian->tgl}}" placeholder="Enter Tanggal" required
                        autocomplete="tgl" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Tanggal nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Program</label>
                    <select name="program" class="form-control" id="">
                        <option value="{{$perkembanganharian->program}}">{{$perkembanganharian->program}}</option>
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
                    <label class="form-label">Materi</label>
                    <input type="text" name="materi" class="form-control @error ('materi') is-invalid @enderror"
                        value="{{$perkembanganharian->materi}}" placeholder="Enter Materi" required
                        autocomplete="materi" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Materi nya!
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <input type="text" name="catatan" class="form-control @error ('catatan') is-invalid @enderror"
                        value="{{$perkembanganharian->catatan}}" placeholder="Enter Catatan" required
                        autocomplete="catatan" autofocus>
                        
                    <div class="invalid-feedback">
                        Tolong masukkan Catatan nya!
                    </div>
                </div>
                
                <a href="/pages/perkembanganharian" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Edit</button>
            </form>


        </div>
    </div>
</div>
@endsection
