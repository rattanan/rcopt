
<?php
$this->breadcrumbs=array(
	'Provinces'=>array('index'),
	$model->name,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'regn',
		'code',
		'name',
		'nmen',
	),
            )); ?>
        </fieldset>
    </div>
</div>
