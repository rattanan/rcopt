
<?php
$this->breadcrumbs=array(
	'Banner'=>array('index'),
	$model->name,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'name',
		'dsca',
		'pimg',
		'href',
		'enbl',
	),
            )); ?>
        </fieldset>
    </div>
</div>
