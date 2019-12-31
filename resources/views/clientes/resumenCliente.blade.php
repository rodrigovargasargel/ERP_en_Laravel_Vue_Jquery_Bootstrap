@extends('layouts.app')
@section('title', 'Resumen Cliente')
@section('content')

<?php
	$id_usuario = @Auth::user()->id;
    require_once('../public/class/methods_global/Method.php'); 
	require_once('../public/ajax/cliente/listaResumenCliente.php');
?>
	<div id="container" class="effect aside-float aside-bright mainnav-sm">
		<div class="containerHeader"><?php require('../public/ajax/header/mainHeader.php') ?></div>
		<div class="boxed">
			<div id="content-container">
				<div id="page-title">
					<!-- <h1>Bienvenidos a ERP Teledata</h1> -->
				</div>
				<div id="page-content">

					<div class="row">
						<?php
							include '../resources/views/clientes/resumen/cliente-info.php';
							include '../resources/views/clientes/resumen/documentos-extras.php';
						?>
						<div class="col-md-3">
							<?php 
								include '../resources/views/clientes/resumen/documentos-vencidos.php';
								include '../resources/views/clientes/resumen/servicios.php';
								include '../resources/views/clientes/resumen/saldo.php';
								// include 'resumen/cliente-estado.php'
							?>
						</div>
						
					</div>
					<div class="row">
						<?php
							include '../resources/views/clientes/resumen/documentos-emitidos.php';
							include '../resources/views/clientes/resumen/documentos-pagados.php';
						?>
					</div>
				</div>
			</div>
		</div>
		<nav id='mainnav-container'>
			<div id='mainnav'>
				<div id='mainnav-shortcut'>
					<ul class='list-unstyled'>
						<li class='col-xs-4' data-content='Page Alerts'></li>
					</ul>
				</div>
				<div id='mainnav-menu-wrap'>
					<div class='nano'>
						<div class='nano-content'>
							<ul id='mainnav-menu' class='list-group'>
								<?php include('../public/ajax/menu/mainMenu.php') ?>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</nav>
	</div>
		<?php include("../resources/views/layouts/footer.blade.php"); ?>
	</div>
@endsection

@section('mijava')
	<script src="{!! asset('plugins/moment/moment.js') !!}"></script>
	<script src="{!! asset('js/resumenCliente/resumenCliente.js') !!}"></script>
@endsection
