
<?php
$this->breadcrumbs=array(
	'Log Details'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'crdt',
		'atyp',
		'mdel',
		'ipad',
		'logd',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
		'reid',
	),
            )); ?>
        </fieldset>
    </div>
</div>
