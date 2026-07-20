
<?php
$this->breadcrumbs=array(
	'หลักสูตรต่อยอดอนุสาขา'=>array('index'),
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
                        'name' => 'uredu012_id',
                        'value' => $model->getRelated('uredu012')->name,
                        ),
		 array(
                        'name' => 'urprf011_id',
                        'value' => $model->getRelated('urprf011')->name,
                        ),
		'gdyr',
		'dsca',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
		 array(
                        'name' => 'urpms010_id',
                        'value' => $model->getRelated('urpms010')->name,
                        ),
		'oaop',
		'osub',
	),
            )); ?>
        </fieldset>
    </div>
</div>
