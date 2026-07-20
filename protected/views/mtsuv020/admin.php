<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
        'Form A1 แบบฟอร์มประเมินภาพรวมงานประชุมวิชาการ'=>array('index'),
	'Manage',
);


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('mtsuv020-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Form A1 แบบฟอร์มประเมินภาพรวมงานประชุมวิชาการ</h1>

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
        'label' => 'Add Form A1 แบบฟอร์มประเมินภาพรวมงานประชุมวิชาการ',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . $myclass . '/create',
    ));
    ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'mtsuv020-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
		'crdt',
		'qest001',
		'qest002',
		'qest003',
		'qest004',
		'qest005',
		/*
		'qest006',
		'qest007',
		'qest008',
		'qest009',
		'weak',
		'stgh',
		'otpc',
		'note',
		'mtmet010_id' => array(
                		'name' => 'mtmet010_id',
                		'header' => $model->getAttributeLabel('mtmet010_id'),
                		'value' => '$data->mtmet010->name',
                		'filter' => CHtml::listData(Mtmet010::model()->findAll(), 'id', 'name'),
            		),
		'rspd',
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
                    'url' => 'Yii::app()->createUrl("Mtsuv020/view", array("id"=>$data->id))',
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
                    'url' => 'Yii::app()->createUrl("Mtsuv020/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("Mtsuv020/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
