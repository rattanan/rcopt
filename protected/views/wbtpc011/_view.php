
<?php
$this->breadcrumbs=array(
	'Webboard Topic Attachments'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'pict',
		 array(
                        'name' => 'wbtpc010_id',
                        'value' => $model->getRelated('wbtpc010')->name,
                        ),
	),
            )); ?>
        </fieldset>
    </div>
</div>
