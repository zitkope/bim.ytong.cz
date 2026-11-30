@extends('layouts.ytong')
@section('header')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
@endsection

@section('content')


<div class="container-fluid mt-4 mb-4">
	<div class="col-12">
		<div class="card border-danger">
			<div class="card-header bg-danger">
				<h3 class="card-title">Zeď nám spadla, kdopak nám to postaví??? Chyba 404</h3>
			</div>
			<div class="card-body">
				<div class="container-fluid">
					<div class="row">
						<div class="col-12 col-md-6">
							<strong>Jak je to možné ?!?!?!?</strong><br>
							<ul>
								<li>došlo ke změně URL adresy stránky, kterou jste měli uloženou v záložkách či emailu nebo z výsledků vyhledávání</li>
								<li>tato stránka již nexistuje</li>
								<li>chybný zápis adresy</li>
								<li>Nebyl nalezen požadovaný záznam</li>
								<li>nebo nějaká další chyba</li>
								
							</ul>
							<a href='/' class="btn btn-lg btn-success">Přejít na hlavní stránku</a>
						</div>
						<div class="col-12 col-md-6 text-center">
							<img src="/img/wall.jpg" class="img-fluid" alt="zeď nám spadla">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection