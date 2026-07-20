
<?php
$this->breadcrumbs=array(
	'Specific Menus'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'nama',
		'mdel',
		'posi',
		'fnam',
	),
            )); ?>
        </fieldset>
    </div>
</div>
