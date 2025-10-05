<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Models\Portafolio;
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
    return view('home');
})->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/sobre-mi', function () {
    return view('sobre');
})->name('sobre');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

Route::post('/contacto', function (Illuminate\Http\Request $request) {
    Mail::raw($request->mensaje, function($msg) use ($request){
        $msg->to('tucorreo@ejemplo.com')
            ->subject('Nuevo mensaje de contacto de '.$request->nombre);
    });

    return back()->with('success','Mensaje enviado con éxito');
});

Route::get('/portafolios', function () {
    $portafolios = Portafolio::all();
    return view('portafolios.index', compact('portafolios'));
});

Route::get('/portafolios', function () {
    $portafolios = Portafolio::all();
    return view('portafolios.index', compact('portafolios'));
})->name('portafolios.index');


