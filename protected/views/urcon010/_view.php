
<?php
$this->breadcrumbs=array(
	'Contact Data'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'dsca',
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
		'teln',
		'mobl',
		'emal',
		 array(
                        'name' => 'urcon011_id',
                        'value' => $model->getRelated('urcon011')->name,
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
