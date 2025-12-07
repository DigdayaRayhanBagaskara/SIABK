<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});


Auth::routes();

Route::prefix('pages')
    ->middleware(['auth'])
    ->group(function(){

        //Dashboard
        Route::get('/', 'DashboardController@index');
        
        //Perkembangan Harian
        Route::resource('/perkembanganharian', 'PerkembanganHarianController');
        Route::patch('/p_ph_orangtua', 'PerkembanganHarianController@p_orangtua');
        Route::patch('/p_ph_tpk', 'PerkembanganHarianController@p_tpk');
        
        //Laporan Evaluasi Bulanan
        Route::resource('/laporanevaluasibulanan', 'LaporanEvaluasiBulananController');
        Route::patch('/p_leb_tpk', 'LaporanEvaluasiBulananController@p_tpk');
        Route::patch('/p_leb_koor', 'LaporanEvaluasiBulananController@p_koor');
        Route::patch('/p_leb_ks', 'LaporanEvaluasiBulananController@p_ks');
        
        //Laporan Evaluasi Tengah Semester
        Route::resource('/laporanevaluasitengahsemester', 'LaporanEvaluasiTengahSemesterController');
        Route::patch('/p_lets_tpk', 'LaporanEvaluasiTengahSemesterController@p_tpk');
        Route::patch('/p_lets_koor', 'LaporanEvaluasiTengahSemesterController@p_koor');
        Route::patch('/p_lets_ks', 'LaporanEvaluasiTengahSemesterController@p_ks');
        
        //Laporan Evaluasi Akhir Semester
        Route::resource('/laporanevaluasiakhirsemester', 'LaporanEvaluasiAkhirSemesterController');
        Route::patch('/p_leas_tpk', 'LaporanEvaluasiAkhirSemesterController@p_tpk');
        Route::patch('/p_leas_koor', 'LaporanEvaluasiAkhirSemesterController@p_koor');
        Route::patch('/p_leas_ks', 'LaporanEvaluasiAkhirSemesterController@p_ks');
    });
