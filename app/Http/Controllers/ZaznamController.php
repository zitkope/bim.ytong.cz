<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\Zaznam;

class ZaznamController extends Controller
{
  public function __construct() {
		
	}
	
	public function zaznam_pridat($modul, $popis) {		
		$zaznam = new Zaznam();
		$zaznam->user_id = Auth::id();
		$zaznam->tech_info = $_SERVER["HTTP_USER_AGENT"];
		$zaznam->ip = $_SERVER["REMOTE_ADDR"]." ". gethostbyaddr($_SERVER["REMOTE_ADDR"]);
		$zaznam->url = url()->current();
		$zaznam->modul = $modul;
		$zaznam->chyba = null;
		$zaznam->popis = $popis;		
		$zaznam->save();
		return back();
	}
	
	public function zaznam_pridat_chyba($modul, $popis) {		
		$zaznam = new Zaznam();
		$zaznam->user_id = Auth::id();
		$zaznam->tech_info = $_SERVER["HTTP_USER_AGENT"];
		$zaznam->ip = $_SERVER["REMOTE_ADDR"]." ". gethostbyaddr($_SERVER["REMOTE_ADDR"]);
		$zaznam->url = url()->current();
		$zaznam->modul = $modul;
		$zaznam->chyba = 'A';
		$zaznam->popis = $popis;		
		$zaznam->save();
		return back();
	}
}