<div class="full-box page-header">
	<h3 class="text-left">
		<i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE CLIENTES
	</h3>
	<p class="text-justify">
		Listado general de clientes registrados en el sistema de préstamos.
	</p>
</div>

<div class="container-fluid">
	<ul class="full-box list-unstyled page-nav-tabs">
		<li>
			<a href="<?php echo SERVERURL; ?>client-new/"><i class="fas fa-plus fa-fw"></i> &nbsp; AGREGAR CLIENTE</a>
		</li>
		<li>
			<a class="active" href="<?php echo SERVERURL; ?>client-list/"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; LISTA DE CLIENTES</a>
		</li>
		<li>
			<a href="<?php echo SERVERURL; ?>client-search/"><i class="fas fa-search fa-fw"></i> &nbsp; BUSCAR CLIENTE</a>
		</li>
	</ul>
</div>

<div class="container-fluid">
	<?php
		require_once "./controladores/clienteControlador.php";
		$ins_cliente = new clienteControlador();
		$pag_actual = isset($pagina[1]) ? $pagina[1] : 1;
		echo $ins_cliente->paginador_cliente_controlador($pag_actual,15,$_SESSION['privilegio_spm'],$pagina[0],"");
	?>
</div>
