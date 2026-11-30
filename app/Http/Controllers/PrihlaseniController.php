<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cookie;

use Mail;

use App\Models\User;
use App\Models\Zaznam;

class PrihlaseniController extends Controller
{
 
	
	public function prihlasovaci_okno() {
		
		return view('auth.prihlaseni');
	}
	
	public function prihlaseni(Request $request) {
		if($request->has('remember')) {
			$remember = 1;
		} else {
			$remember = null;
		}
			
		if(Auth::attempt(['username'=>$request->get('username'), 'password'=>$request->get('password')],$remember)) {
			
			
			
			if(is_null(Auth::user()->email_verified_at)) {
				Auth::logout();
				
				return back()->with('chyba','Vaše registrace nebyla doposud ověřena, prosím klikněte na odkaz v potvrzovacím emailu. Děkujeme za pochopení.');
			}
			
			$zazn = new ZaznamController();
			$zazn->zaznam_pridat('AUTH', 'Úspěšné přihlášení uživatele ID='.Auth::id());
			
			return redirect('/')->with('zprava','Přihlášení proběhlo úspěšně.');
		
		} else {
			$zazn = new ZaznamController();
			$zazn->zaznam_pridat('AUTH', 'Neúspěšné přihlášení uživatele username='.$request->get('username').':'.$request->get('password'));
			return back()->with('chyba','Přihlášení nebylo úspěšné - chybné přihlašovací jméno nebo heslo!');
		}
	}

	
	public function logout() {
		$zazn = new ZaznamController();
		$zazn->zaznam_pridat('AUTH', 'Odhlášení uživatele ID='.Auth::id());
		
		Auth::logout();
		
		return redirect('/')->with('zprava','Odhlášení proběhlo úspěšně');
	}
	
	public function api_login($user_id, $token) {
		$user = \App\Models\User::findorfail($user_id);
		//dd($user,$user->token_valid, (int) date("U"));
		//if($user->token = $token && $user->token_valid >= (int) date("U")) {
			Auth::loginUsingId($user->id);
			//dd(Auth::user());
			return redirect('soubory_ke_stazeni');
		//}
		
		return redirect('/')->with('chyba','Neoprávněné přihlášení, chybný token nebo vypršená platnost.');
	}
	
	public function moje_udaje() {
		$uzivatel = User::find(Auth::id());
		$uzivatel->token = sha1(random_bytes(40));
		$uzivatel->token_valid = date("U",strtotime('+ 10 min'));
		$uzivatel->save();
		//return redirect('http://bim.ytongcz.local/api_login/'.$uzivatel->id.'/'.$uzivatel->token);
		return redirect('https://app.xella.cz/users/moje_udaje_api_login/'.$uzivatel->id.'/'.$uzivatel->token);
	}
}	//konec kontrolleru
