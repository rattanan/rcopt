
<?php
$this->breadcrumbs=array(
	'Modal Banners'=>array('index'),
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
		'stdt',
		'endt',
		'stat',
		array(
                        'name' => 'pimg',
                        'value' => CHtml::image(Yii::app()->baseUrl . "/images/uploads/" . $model->pimg),
                        'type' => 'raw',
                    ),
		'widt',
		'heig',
	),
            )); ?>
        </fieldset>
    </div>
</div>
