
<?php
$this->breadcrumbs=array(
	'Districts'=>array('index'),
	$model->name,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'code',
		'name',
		'cmcom010_id',
	),
            )); ?>
        </fieldset>
    </div>
</div>
