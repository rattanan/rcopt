
<?php
$this->breadcrumbs=array(
	'Tab Setting by User'=>array('index'),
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
		'tabs',
		'dsca',
		'tbl_user_id',
		'ordr',
	),
            )); ?>
        </fieldset>
    </div>
</div>
