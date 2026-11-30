@extends('layouts.ytong')

@section('content')


<div class="container-fluid">
		
	
	
	
	<div class="row mt-4">
		<div class="col-12">
			<form action="{{asset('/prihlaseni')}}" method="post">
				@csrf
			
				<div class="form-group row mb-3">
          <label for="username" class="col-md-4 col-form-label text-md-right">Uživatelské jméno</label>

            <div class="col-md-6">
              <input id="username" type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>

              @error('username')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
              @enderror
            </div>
          </div>

          <div class="form-group row mb-3">
            <label for="password" class="col-md-4 col-form-label text-md-right">Heslo</label>

              <div class="col-md-6">
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                @error('password')
                  <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                  </span>
                @enderror
              </div>
          </div>
				
					<div class="form-group row mb-3">
            <div class="col-md-6 offset-md-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                  <label class="form-check-label" for="remember">
                    Pamatovat si mne trvale
                  </label>
                </div>
              </div>
          </div>
				
					<div class="form-group row mb-0">
            <div class="col-md-8 offset-md-4">
              <button type="submit" class="btn btn-primary">
                Přihlásit
              </button>

              <a class="btn btn-link" href="https://app.xella.cz/users/zapomenute_heslo" target="app_xella">Zapomenuté heslo</a>
							<a class="btn btn-link" href="https://app.xella.cz/users/registrace" target="app_xella">Registrace</a>
                                
            </div>
          </div>
				
			</form>
		</div>		
		
	</div>
	
	
</div>

@endsection