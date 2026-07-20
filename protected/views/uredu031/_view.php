
<?php
$this->breadcrumbs=array(
	'หลักสูตรต่อยอดอนุสาขา'=>array('index'),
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
	),
            )); ?>
        </fieldset>
    </div>
</div>
