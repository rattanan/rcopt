
<?php
$this->breadcrumbs=array(
	'Logs by Models'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'mdel',
		'logs',
	),
            )); ?>
        </fieldset>
    </div>
</div>
