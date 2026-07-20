
<?php
$this->breadcrumbs=array(
	'Field Setting by User'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'mdel',
		'syadm031_id',
		 array(
                        'name' => 'tbl_user_id',
                        'value' => $model->getRelated('tbl_users')->username,
                        ),
		'coln',
		'hviw',
		'hgrd',
		'hfom',
		'ordr',
	),
            )); ?>
        </fieldset>
    </div>
</div>
