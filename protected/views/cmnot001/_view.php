
<?php
$this->breadcrumbs=array(
	'Note'=>array('index'),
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
		'rdid',
		'ntyp',
		'note',
	),
            )); ?>
        </fieldset>
    </div>
</div>
