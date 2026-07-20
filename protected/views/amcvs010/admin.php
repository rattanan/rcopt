<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
        'รายชื่อแพทย์ที่สมัคร เข้าเรียนแพทย์ประจำบ้าน สาขาจักษุวิทยา '=>array('index'),
	'Manage',
);


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('amcvs010-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage รายชื่อแพทย์ที่สมัคร เข้าเรียนแพทย์ประจำบ้าน สาขาจักษุวิทยา </h1>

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
        'label' => 'Add รายชื่อแพทย์ที่สมัคร เข้าเรียนแพทย์ประจำบ้าน สาขาจักษุวิทยา ',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . $myclass . '/create',
    ));
    ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'amcvs010-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
		'tite',
		'frnm',
		'lsnm',
		'brdt',
		'onti',
		'nati',
		/*
		'ctzn',
		'uredu012_id' => array(
                		'name' => 'uredu012_id',
                		'header' => $model->getAttributeLabel('uredu012_id'),
                		'value' => '$data->uredu012->dsca',
                		'filter' => CHtml::listData(Uredu012::model()->findAll(), 'id', 'dsca'),
            		),
		'hosp',
		'affi',
		'addr',
		'amoo',
		'asoi',
		'road',
		'tumb',
		'cmcom011_id',
		'cmcom010_id',
		'zip',
		'phon',
		'mobl',
		'emal',
		'uredu011_id' => array(
                		'name' => 'uredu011_id',
                		'header' => $model->getAttributeLabel('uredu011_id'),
                		'value' => '$data->uredu011->dsca',
                		'filter' => CHtml::listData(Uredu011::model()->findAll(), 'id', 'dsca'),
            		),
		'gdyr',
		'grad',
		'year',
		'crdt',
		'urjt',
		'durj',
		'uatn',
		'duat',
		'ehos',
		'esdt',
		'eedt',
		'spay',
		'spyr',
		'lnyr',
		'wkpl',
		'cfnm1',
		'clnm1',
		'cpos1',
		'cadr1',
		'cphn1',
		'cfnm2',
		'clnm2',
		'cpos2',
		'cadr2',
		'cphn2',
		'pict',
		'trns',
		'lncs',
		'cert',
		'ackl',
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
                    'url' => 'Yii::app()->createUrl("Amcvs010/view", array("id"=>$data->id))',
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
                    'url' => 'Yii::app()->createUrl("Amcvs010/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("Amcvs010/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
