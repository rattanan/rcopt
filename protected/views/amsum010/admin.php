<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
        'ข้อมูลผู้แสดงความจำนงเพื่อขอเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา'=>array('index'),
	'Manage',
);


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('amsum010-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage ข้อมูลผู้แสดงความจำนงเพื่อขอเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา</h1>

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
        'label' => 'Add ข้อมูลผู้แสดงความจำนงเพื่อขอเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . $myclass . '/create',
    ));
    ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'amsum010-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
		'year',
		'uredu012_id' => array(
                		'name' => 'uredu012_id',
                		'header' => $model->getAttributeLabel('uredu012_id'),
                		'value' => '$data->uredu012->dsca',
                		'filter' => CHtml::listData(Uredu012::model()->findAll(), 'id', 'dsca'),
            		),
		'amnt',
		'dsca',
		array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{view}',
            'buttons' => array
                (
                'view' => array
                    (
                    'label' => 'View',
                    'icon'=>'search',
                    'url' => 'Yii::app()->createUrl("Amsum010/view", array("id"=>$data->id))',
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
                    'url' => 'Yii::app()->createUrl("Amsum010/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("Amsum010/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
