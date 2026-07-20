
<?php
$this->breadcrumbs=array(
	'Menu'=>array('index'),
	$model->title,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            	array(
                        'name' => 'parent_id',
                        'value' => Syadm001::model()->findbypk($model->parent_id)->title,
                        ),
		'title',
		'position',
		'tooltip',
		'url',
		'icon',
		'visible',
		'task',
		'options',
	),
            )); ?>
        </fieldset>
    </div>
</div>
