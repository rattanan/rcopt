
<?php
$this->breadcrumbs=array(
	'Language Translation'=>array('index'),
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
                        'name' => 'syadm011_id',
                        'value' => $model->getRelated('syadm011')->sysl,
                        ),
		'type',
		'sorc',
		'targ',
	),
            )); ?>
        </fieldset>
    </div>
</div>
