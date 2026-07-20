
<?php
$this->breadcrumbs=array(
	'Education Data'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'insi',
		'subs',
		'gdyr',
		'honr',
		 array(
                        'name' => 'uredu020_id',
                        'value' => $model->getRelated('uredu020')->name,
                        ),
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
	),
            )); ?>
        </fieldset>
    </div>
</div>
