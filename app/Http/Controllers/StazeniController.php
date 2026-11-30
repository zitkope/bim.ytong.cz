<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\User;

class StazeniController extends Controller implements HasMiddleware
{
	public function __construct() {
		
	}

	public static function middleware(): array
		{
				return ['auth'];
		}

	public function soubory_ke_stazeni() {

		$uz = User::find(Auth::id());

		if(is_null($uz)) {
			return redirect('/')->with('chyba','Platnost přihlášeného uživatele vypršela');
		}

		$uzivatel['id'] = $uz->id;
		$uzivatel['firma'] = $uz->firma ? Crypt::decrypt($uz->firma)   : null;
		$uzivatel['jmeno'] = $uz->jmeno ? Crypt::decrypt($uz->jmeno) : null;
		$uzivatel['prijmeni'] = $uz->prijmeni ? Crypt::decrypt($uz->prijmeni) : null;


		return view('soubory_ke_stazeni',compact('uzivatel'));
	}


	public function soubor_stahnout($typ, $soubor) {
		$adresa = "https://data.bimproject.cz/xella/".$typ.'/cs/'.$soubor;


		$obsah = file_get_contents($adresa);
		Storage::put($typ.'/cs/'.$soubor,$obsah);


		$post = [
				'soubor'	=> $adresa,
				'aplikace' => 'BIM YTONG CZ',
				'user_id'	=> Auth::id(),
				'url'	=> url()->current(),
				];		
		$ch = curl_init('https://app.xella.cz/users/zaznam_stahovani');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		$response = curl_exec($ch);
		curl_close($ch);

		return Storage::download($typ.'/cs/'.$soubor);

	}

	public function soubor_stahnout_storage($soubor) {
		if(!Storage::exists($soubor)) {
			return back()->with('chyba','Došlo k chybě - soubor nebyl nalezen');
		}

		$post = [
				'soubor'	=> $soubor,
				'aplikace' => 'BIM YTONG CZ',
				'user_id'	=> Auth::id(),
				'url'	=> url()->current(),
				];		
		$ch = curl_init('https://app.xella.cz/users/zaznam_stahovani');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		$response = curl_exec($ch);
		curl_close($ch);


		return Storage::download($soubor);

	}


}
