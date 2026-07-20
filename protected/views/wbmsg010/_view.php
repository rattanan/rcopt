
<?php
$this->breadcrumbs=array(
	'Messages'=>array('index'),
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
		 array(
                        'name' => 'wbtpc010_id',
                        'value' => $model->getRelated('wbtpc010')->name,
                        ),
		'crdt',
		'lmdt',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
		 array(
                        'name' => 'lmby_tbl_users',
                        'value' => Users::model()->findbypk($model->lmby_tbl_users)->username,
                        ),
		'ipad',
	),
            )); ?>
        </fieldset>
    </div>
</div>
