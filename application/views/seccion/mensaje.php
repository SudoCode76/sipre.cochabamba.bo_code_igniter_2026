
<?php if ($this->session->flashdata('default')) : ?>
	<div class="callout secondary" data-closable="">
	    <h6><?php echo lang('mensaje.sesion') ?></h6>
	    <p><?php echo $this->session->flashdata('default') ?></p>
	    <button class="close-button" aria-label="Dismiss alert" type="button" data-close=""><span aria-hidden="true">&times;</span></button>
	</div>
<?php endif; ?>


<?php if ($this->session->flashdata('info')) : ?>
	<div class="primary callout" data-closable="">
        <h6><?php echo lang('actualizar.registro') ?></h6>
        <p><?php echo $this->session->flashdata('info') ?></p>
        <button class="close-button" aria-label="Dismiss alert" type="button" data-close=""><span aria-hidden="true">&times;</span></button>
    </div>
<?php endif; ?>


<?php if ($this->session->flashdata('success')) : ?>                                           
    <div class="success callout" data-closable="">
        <h6><?php echo lang('nuevo.registro') ?></h6>
        <p><?php echo $this->session->flashdata('success')?></p>
        <button class="close-button" aria-label="Dismiss alert" type="button" data-close=""><span aria-hidden="true">&times;</span></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('warning')) : ?> 
	<div class="warning callout" data-closable="">
        <h6> Registro Duplicado</h6>
        <p><?php echo $this->session->flashdata('warning')?></p>
        <button class="close-button" aria-label="Dismiss alert" type="button" data-close=""><span aria-hidden="true">&times;</span></button>
    </div>
<?php endif; ?>


<?php if ($this->session->flashdata('alert')) : ?>                                             
    <div class="alert callout" data-closable="">
        <h6><?php echo lang('error') ?></h6>
        <p><?php echo $this->session->flashdata('alert')?></p>
        <button class="close-button" aria-label="Dismiss alert" type="button" data-close=""> <span aria-hidden="true">&times;</span> </button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('large')) : ?>
	<div class="callout large" data-closable="">
    	<h5>This is a large callout</h5>
    	<p>It has an easy to override visual style, and is appropriately subdued.</p>
    	<button class="close-button" aria-label="Dismiss alert" type="button" data-close=""><span aria-hidden="true">&times;</span></button>
    </div>
<?php endif; ?>


                                            
