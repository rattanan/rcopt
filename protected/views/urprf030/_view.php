
<?php
$this->breadcrumbs=array(
	'Workplace'=>array('index'),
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
		'addr',
		 array(
                        'name' => 'cmcom011_id',
                        'value' => $model->getRelated('cmcom011')->code,
                        ),
		 array(
                        'name' => 'cmcom010_id',
                        'value' => $model->getRelated('cmcom010')->regn,
                        ),
		'zip',
		'gpsc',
		'teln',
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
