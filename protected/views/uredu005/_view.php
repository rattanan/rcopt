
<?php
$this->breadcrumbs=array(
	'Ophthalmologist Education Data'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		 array(
                        'name' => 'uredu011_id',
                        'value' => $model->getRelated('uredu011')->name,
                        ),
		'honr',
		'yrgd',
		 array(
                        'name' => 'uredu012_id',
                        'value' => $model->getRelated('uredu012')->name,
                        ),
		'yrop',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
	),
            )); ?>
        </fieldset>
    </div>
</div>
