<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AppController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSouboryController;
use App\Http\Controllers\PrihlaseniController;
use App\Http\Controllers\StazeniController;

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

Route::get('/',[AppController::class,'uvod'])->name('home');
Route::get('/admin', function() {
	return redirect()->away('https://app.xella.cz/users');
});
/*
 * PRIHLASOVANI A REGISTRACE
 */
Route::get('/prihlasovaci_okno',[PrihlaseniController::class,'prihlasovaci_okno'])->name('login');
Route::get('/login',[PrihlaseniController::class,'prihlasovaci_okno']);
Route::post('/prihlaseni',[PrihlaseniController::class,'prihlaseni']);
Route::get('/logout',[PrihlaseniController::class,'logout']);
Route::get('/api_login/{user_id}/{token}',[PrihlaseniController::class,'api_login']);
Route::get('/moje_udaje',[PrihlaseniController::class,'moje_udaje']);

/*
 * SOUBORY KE STAZENI
 */
Route::get('/soubory_ke_stazeni',[StazeniController::class,'soubory_ke_stazeni']);
Route::get('/soubor_stahnout/{typ}/{soubor}',[StazeniController::class,'soubor_stahnout']);
Route::get('/soubor_stahnout_storage/{soubor}',[StazeniController::class,'soubor_stahnout_storage']);
