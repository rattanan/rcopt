
<?php
$this->breadcrumbs=array(
	'Users'=>array('index'),
	$model->username,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'username',
		'password',
		'email',
		'activkey',
		'create_at',
		'lastvisit_at',
		'superuser',
		'status',
	),
            )); ?>
        </fieldset>
    </div>
</div>
