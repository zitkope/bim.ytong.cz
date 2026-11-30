<!DOCTYPE html>
<html lang="cs" prefix="og: https://ogp.me/ns# fb: https://ogp.me/ns/fb#">
  <head>
		
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   
    <title>Administrace BIM knihoven</title>
		<meta name="description" content="">
		<meta name="keywords" content="">
		
		<meta name="author" content="Animatec (c) <?php date("Y") ?>">
		<meta name="web_author" content="Petr Zitko">
		<meta name="robots" content="index,follow">
		
		
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

   
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
	
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
		
    <link href="{{asset('/css/administrace.css')}}" rel="stylesheet">
		
		
			<!-- datatables -->
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.18/rr-1.2.4/datatables.min.css"/>
 
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.18/rr-1.2.4/datatables.min.js"></script>
	
	
	

 
</head>
<body>

	<div class="okno">
		
		

	<main class="container-fluid">
	<!-- ***************************************************** -->
	<!-- *  Horní navigační lišta   * -->
	<!-- ***************************************************** -->
	
	<div class="row">
		<div class="col-12">
			
			<ul class="nav nav-tabs">
				<li class="nav-item">
					<a class="nav-link" href="/">Přehled</a>
				</li>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">Soubory ke stažení</a>
						<div class="dropdown-menu">
							<a class="dropdown-item" href="/admin_soubory_ke_stazeni_CZ">Soubory CZ</a>							
				      <div class="dropdown-divider"></div>      
							<a class="dropdown-item" href="/admin_soubory_cz_statistika">Statistika stažení CZ</a>
							<a class="dropdown-item" href="/admin_soubory_cz_uzivatele">Statistika dle uživatelů</a>
							<a class="dropdown-item" href="/admin_soubory_cz_stahnout">Statistika ke stažení</a>
						</div>
				</li>
				
			</ul>
		</div>
	</div>
	
		
	<div class="row">

		@if(Session::has('chyba'))
      <div class="alert alert-danger alert-dismissable fade show" role="alert">
				<strong>Upozornění:</strong> {{ Session::get('chyba') }}
				<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
    @endif

    @if(Session::has('zprava'))
      <div class="alert alert-success alert-dismissable fade show" role="alert">
        <strong>Informace:</strong> {{ Session::get('zprava') }}
				<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
 
</body>
</html>