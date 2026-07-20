<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
        'หลักสูตรต่อยอดอนุสาขา'=>array('index'),
	'Manage',
);


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('uredu030-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage หลักสูตรต่อยอดอนุสาขา</h1>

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
        'label' => 'Add หลักสูตรต่อยอดอนุสาขา',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . $myclass . '/create',
    ));
    ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'uredu030-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
		'uredu012_id' => array(
                		'name' => 'uredu012_id',
                		'header' => $model->getAttributeLabel('uredu012_id'),
                		'value' => '$data->uredu012->dsca',
                		'filter' => CHtml::listData(Uredu012::model()->findAll(), 'id', 'dsca'),
            		),
		'urprf011_id' => array(
                		'name' => 'urprf011_id',
                		'header' => $model->getAttributeLabel('urprf011_id'),
                		'value' => '$data->urprf011->dsca',
                		'filter' => CHtml::listData(Urprf011::model()->findAll(), 'id', 'dsca'),
            		),
		'gdyr',
		'dsca',
		'crby_tbl_users',
		'urpms010_id' => array(
                		'name' => 'urpms010_id',
                		'header' => $model->getAttributeLabel('urpms010_id'),
                		'value' => '$data->urpms010->dsca',
                		'filter' => CHtml::listData(Urpms010::model()->findAll(), 'id', 'dsca'),
            		),
		/*
		'oaop',
		'osub',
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
                    'url' => 'Yii::app()->createUrl("Uredu030/view", array("id"=>$data->id))',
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
                    'url' => 'Yii::app()->createUrl("Uredu030/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("Uredu030/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
