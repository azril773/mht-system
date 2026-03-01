<?php

use App\Http\Controllers\Dashboard;
use App\Http\Controllers\Login;
use App\Http\Controllers\TugasTeknisi;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name("home");


Route::middleware(['auth', 'role:operational|admin'])->group(function () {
    Route::get("/tugas-teknisi", [TugasTeknisi::class, "tugasTeknisi"])->name("tugas-teknisi");
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post("/tugas-teknisi", [TugasTeknisi::class, "store"])->name("tugas-teknisi.store");
    Route::put("/tugas-teknisi/{id}", [TugasTeknisi::class, "update"])->name("tugas-teknisi.update");
    Route::delete("/tugas-teknisi/{id}", [TugasTeknisi::class, "destroy"])->name("tugas-teknisi.destroy");
});

Route::middleware(['auth'])->group(function () {
    Route::post("/logout", [Login::class, "logout"])->name("logout");
});


// Route::group(["prefix" => "auth"], function() {
//     Route::get("/login", [Dashboard::class, "index"])->name("login");
//     // Route::post("/login", [Login::class, "ProcesLogin"])->name("login.proses");
// })->name("auth");
Route::get("/login", [Login::class, "LoginView"])->name("login");
Route::post("/login", [Login::class, "ProcesLogin"])->name("login.proses");
