<?php $this->load->view('seccion/cabeza'); ?>
<div class="row">
	<div class="large-12">
		<img src="<?php echo base_url('public/media/header.png') ?>" alt="" >
	</div>

	<p>
		<b>Nombre Completo:</b><span><?php echo $usuario->nombre_completo ?></span>
		<br>
		<b>Carnet Identidad:</b><span><?php echo $usuario->carnet_identidad ?></span>
		<br>
		<b>Contraseña:</b><span><?php echo $usuario->contrasenia_revelada ?></span>
		<br>
	</p>

	<div class="large-12">
		<img src="<?php echo base_url('public/media/header.png') ?>" alt="" >
	</div>
</div>

<script>
     $(document).foundation();
</script>