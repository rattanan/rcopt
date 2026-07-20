
<?php
$this->breadcrumbs=array(
	'Practice of Interest'=>array('index'),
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
                        'name' => 'urprf011_id',
                        'value' => $model->getRelated('urprf011')->name,
                        ),
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
		'dsca',
	),
            )); ?>
        </fieldset>
    </div>
</div>
