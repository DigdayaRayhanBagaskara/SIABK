@extends('template.main')

@section('breadcrumb', 'Dashboard')
@section('content')
<div class="container">
    <!-- Small boxes (Stat box) -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <a href="/pages/perkembanganharian" class="small-box" style="background-color: #717D7E; text-decoration:none;color:white;">
                <div class="inner">
                    <h3>{{$ph}}</h3>

                    <p>Perkembangan <br> Harian</p>
                </div>
                <div class="icon">
                    <i class="nav-icon fas fa-calendar-day" style="color:white;"></i>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <a href="/pages/laporanevaluasibulanan" class="small-box" style="background-color: #5DADE2 ; text-decoration:none;color:white;">
                <div class="inner">
                    <h3>{{$leb}}</h3>

                    <p>Laporan Evaluasi <br> Bulanan</p>
                </div>
                <div class="icon">
                <i class="nav-icon fas fa-calendar-alt" style="color:white;"></i>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <a href="/pages/laporanevaluasitengahsemester" class="small-box" style="background-color: #F1C40F; text-decoration:none;color:white;">
                <div class="inner">
                    <h3>{{$lets}}</h3>

                    <p>Laporan Evaluasi <br> Tengah Semester</p>
                </div>
                <div class="icon">
                <i class="nav-icon fas fa-calendar-week" style="color:white;"></i>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <a href="/pages/laporanevaluasiakhirsemester" class="small-box" style="background-color: #E74C3C; text-decoration:none;color:white;">
                <div class="inner">
                    <h3>{{$leas}}</h3>

                    <p>Laporan Evaluasi <br> Akhir Semester</p>
                </div>
                <div class="icon">
                <i class="nav-icon fas fa-calendar-check" style="color:white;"></i>
                </div>
            </a>
        </div>
        <!-- ./col -->
    </div>
    <!-- /.row -->
</div>
@endsection
