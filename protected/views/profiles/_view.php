
<?php
$this->breadcrumbs=array(
	''=>array('index'),
	$model->title,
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
		'sex',
		'birthdate',
		'memtype',
		'title',
		'midname',
		'subfix',
		'license',
	),
            )); ?>
        </fieldset>
    </div>
</div>
