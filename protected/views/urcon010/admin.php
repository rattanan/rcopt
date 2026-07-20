<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
        'Contact Data'=>array('index'),
	'Manage',
);


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('urcon010-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Contact Data</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo CHtml::link('Advanced Search','#',array('class'=>'search-button btn')); ?>
<div class="search-form" style="display:none">
<?php $this->renderPartial('_search',array(
	'model'=>$model,
)); ?>
</div><!-- search-form -->
<div align="right">
    <?php
    $myclass = get_class($model);
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Add Contact Data',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . $myclass . '/create',
    ));
    ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'urcon010-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
		'dsca',
		'addr',
		'cmcom011_id' => array(
                		'name' => 'cmcom011_id',
                		'header' => $model->getAttributeLabel('cmcom011_id'),
                		'value' => '$data->cmcom011->code',
                		'filter' => CHtml::listData(Cmcom011::model()->findAll(), 'id', 'code'),
            		),
		'cmcom010_id' => array(
                		'name' => 'cmcom010_id',
                		'header' => $model->getAttributeLabel('cmcom010_id'),
                		'value' => '$data->cmcom010->regn',
                		'filter' => CHtml::listData(Cmcom010::model()->findAll(), 'id', 'regn'),
            		),
		'zip',
		'teln',
		/*
		'mobl',
		'emal',
		'urcon011_id' => array(
                		'name' => 'urcon011_id',
                		'header' => $model->getAttributeLabel('urcon011_id'),
                		'value' => '$data->urcon011->name',
                		'filter' => CHtml::listData(Urcon011::model()->findAll(), 'id', 'name'),
            		),
		'crby_tbl_users',
		*/
		array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{view}',
            'buttons' => array
                (
                'view' => array
                    (
                    'label' => 'View',
                    'icon'=>'search',
                    'url' => 'Yii::app()->createUrl("Urcon010/view", array("id"=>$data->id))',
                ),
            ),
        ),
        array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{update}{delete}',
            'buttons' => array
                (
                'update' => array
                    (
                    'label' => 'Edit',
                    'url' => 'Yii::app()->createUrl("Urcon010/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("Urcon010/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
