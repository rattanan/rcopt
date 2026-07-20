<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
        'Social Data'=>array('index'),
	'Manage',
);


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('ursoc010-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Social Data</h1>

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
        'label' => 'Add Social Data',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . $myclass . '/create',
    ));
    ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'ursoc010-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
		'ursoc011_id' => array(
                		'name' => 'ursoc011_id',
                		'header' => $model->getAttributeLabel('ursoc011_id'),
                		'value' => '$data->ursoc011->name',
                		'filter' => CHtml::listData(Ursoc011::model()->findAll(), 'id', 'name'),
            		),
		'name',
		'dsca',
		'crby_tbl_users',
		array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{view}',
            'buttons' => array
                (
                'view' => array
                    (
                    'label' => 'View',
                    'icon'=>'search',
                    'url' => 'Yii::app()->createUrl("Ursoc010/view", array("id"=>$data->id))',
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
                    'url' => 'Yii::app()->createUrl("Ursoc010/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("Ursoc010/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
