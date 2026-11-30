<!DOCTYPE html>
<html lang="cs" prefix="og: https://ogp.me/ns# fb: https://ogp.me/ns/fb#">
  <head>
		
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>BIM knihovna</title>
		<meta name="description" content="">
		<meta name="keywords" content="">
		
		<meta name="author" content="Animatec (c) <?php date("Y") ?>">
		<meta name="web_author" content="Petr Zitko">
		<meta name="robots" content="index,follow">
		
		

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
		
		
		
    <link href="{{asset('/css/styly.css')}}" rel="stylesheet">
		
		
		
	
	
	

 
</head>
<body>

	<div class="okno">
		
		<header id="header" >
			
		
		@if(Auth::check())
		<nav class="navbar navbar-expand-lg navbar-light">
			<div class="container-fluid">
				
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#uzivatel" aria-controls="uzivatel" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="ms-auto collapse navbar-collapse" id="uzivatel">
					<ul class="navbar-nav ms-auto">
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" id="navbarDarkDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
								@if($uzivatel['firma'] != '')
								{{$uzivatel['firma']}}
								@else
								{{$uzivatel['jmeno']}} {{$uzivatel['prijmeni']}}
								@endif
							</a>
							<ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDarkDropdownMenuLink">
								<li><a class="dropdown-item" href="{{asset('/moje_udaje')}}" title="POZOR: dojde o otevření nového okna a přesměrování na app.xella.cz" target="xellausers">Moje údaje</a></li>
								<hr>
								<li><a class="dropdown-item" href="{{asset('/logout')}}">Odhlášení</a></li>
								
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</nav>
		@endif
	</header>
	<main class="container-fluid">
	<div class="row">

		@if(Session::has('chyba'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
				<strong>Upozornění:</strong> {{ Session::get('chyba') }}
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if(Session::has('zprava'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Informace:</strong> {{ Session::get('zprava') }}
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
			
	</div>
	
	
<!-- ***************************************************** -->
<!-- *     Vlastní tělo stránky pod navigační lištou     * -->
<!-- ***************************************************** --> 


	<div class="row">

		@yield('content')

	</div>
		
		
</main>



    


</div>	<!-- konec kontejneru TELO -->










<br>

<br>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

 
<script type="text/javascript" src="{{asset('/js/iframeResizer.contentWindow.min.js')}}"></script>

</body>
</html>