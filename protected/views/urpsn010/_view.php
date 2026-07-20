
<?php
$this->breadcrumbs=array(
	'Personal Data'=>array('index'),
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
                        'name' => 'urpsn011_id',
                        'value' => $model->getRelated('urpsn011')->name,
                        ),
		'opos',
		'rank',
		'mdnm',
		'sbnm',
		'brdt',
		'naty',
		'onty',
		'licn',
		'lana',
		'dsca',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
	),
            )); ?>
        </fieldset>
    </div>
</div>
