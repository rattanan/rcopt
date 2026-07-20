<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
        'Help Details'=>array('index'),
	'Manage',
);


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('syadm050-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Help Details</h1>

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
        'label' => 'Add Help Details',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . $myclass . '/create',
    ));
    ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'syadm050-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
		'syadm011_id' => array(
                		'name' => 'syadm011_id',
                		'header' => $model->getAttributeLabel('syadm011_id'),
                		'value' => '$data->syadm011->dsca',
                		'filter' => CHtml::listData(Syadm011::model()->findAll(), 'id', 'dsca'),
            		),
		'mdel',
		'help',
		array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{view}',
            'buttons' => array
                (
                'view' => array
                    (
                    'label' => 'View',
                    'icon'=>'search',
                    'url' => 'Yii::app()->createUrl("Syadm050/view", array("id"=>$data->id))',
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
                    'url' => 'Yii::app()->createUrl("Syadm050/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("Syadm050/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
