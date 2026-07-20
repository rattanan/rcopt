
<?php
$this->breadcrumbs=array(
	'Publications'=>array('index'),
	$model->title,
);?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'title',
		'year',
		'pubc',
		'url',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                        ),
	),
            )); ?>
        </fieldset>
    </div>
</div>
