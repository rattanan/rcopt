
<?php
$this->breadcrumbs=array(
	''=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'type',
		'dsca',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
		 array(
                        'name' => 'urpms010_id',
                        'value' => $model->getRelated('urpms010')->name,
                        ),
	),
            )); ?>
        </fieldset>
    </div>
</div>
