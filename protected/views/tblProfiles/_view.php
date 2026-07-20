
<?php
$this->breadcrumbs=array(
	''=>array('index'),
	$model->user_id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'lastname',
		'firstname',
		'lang',
	),
            )); ?>
        </fieldset>
    </div>
</div>
