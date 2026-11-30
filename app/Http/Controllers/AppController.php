<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AppController extends Controller
{

	public function uvod() {

		if(Auth::check()) {
			return redirect('/soubory_ke_stazeni');
		} else {
			return redirect('prihlasovaci_okno');
		}

	}





}	//konec kontrolleru
