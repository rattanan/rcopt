<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'หลักสูตรต่อยอดอนุสาขา'=>array('index'),
	'List',
);
?>
<div class="btn-toolbar" align="right">
    <?php
    $this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'type' => 'info',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Add',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-white icon-plus',
                'url' => '?r=Uredu030/create',
            ),
            array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Delete',
                'data-container'=>'body',
                'onclick' => new CJavaScriptExpression(" var idList = $('input[type=checkbox]:checked').serialize();
                                                                        if (!idList) {
                                                                                alert('Please select at least one record to delete');
                                                                        }
                                                                        else if (window.confirm('Are you sure you want to delete these records?')) {
                                                                                $.post('?r=Uredu030/deleteAll',idList, function() {window.location.href = '?r=Uredu030';});
                                                                        }"),

             ),
                'type' => 'danger',
                'icon' => 'icon-white icon-trash',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Advance Search',
                    'data-container' => 'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#searchModal',
                ),
                'icon' => 'icon-search',
            ),
            array(
                'htmlOptions' => array(
                    'id'=>'export-button',
                    'rel' => 'tooltip',
                    'title' => 'Export',
                    'data-container' => 'body',
                   'onclick' => new CJavaScriptExpression('window.location.href =  "?" + $("#search-form").serialize() +"&export=true";'),
                ),
                'icon' => 'icon-download-alt',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Help',
                    'data-container'=>'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#helpModal',
                ),
                'icon' => 'icon-question-sign',
            ),
        ),
    )); ?></div>
<?php $this->widget('bootstrap.widgets.TbGridView', array(
    	'id'=>'uredu030-grid',
    	'dataProvider'=>$model->search(),
    	'filter'=>$model,
    'type' => 'striped bordered condensed hover',
    'selectableRows'=>2,
    	'columns'=>array(
		 array(
            'value' => '$data->id',
            'class' => 'CCheckBoxColumn',
            'checkBoxHtmlOptions' => array('name' => 'idList[]')),		 array(
                        'name' => 'uredu012_id',
                        'value' => '$data->uredu012->name',
                         'filter' => CHtml::listData(Uredu012::model()->findAll(), 'id', 'name'),
                        ),
//		'subs',
		'gdyr',
//		'honr',
		'dsca',
		 array(
                        'name' => 'crby_tbl_users',
                        'value' => 'Users::model()->findbypk($data->crby_tbl_users)->username',
                        ),
		 array(
                        'name' => 'urpms010_id',
                        'value' => '$data->urpms010->name',
                         'filter' => CHtml::listData(Urpms010::model()->findAll(), 'id', 'name'),
                        ),
    array(
    'class' => 'bootstrap.widgets.TbButtonColumn',
    'template' => '{view}',
    'buttons' => array(
    'view' => array(
    'label' => 'View',
    'icon' => 'search',
    'url' => 'Yii::app()->createUrl("Uredu030/view", array("id"=>$data->id))',
    ),
    ),
    ),
    ),
    )); ?>

<?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'helpModal')); ?>
    <div class="modal-header">
        <a class="close" data-dismiss="modal">&times;</a>
        <h4>Help</h4>
    </div>

    <div class="modal-body" style="height:400px">
        <iframe width="99%" frameBorder="0" height="390px" src="?r=Syadm050/find&mdel=Uredu030"></iframe>
    </div>

    <div class="modal-footer">
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '#',
        'icon' => 'icon-off',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    )); ?>
</div>

<?php $this->endWidget(); ?><?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'searchModal')); ?>
    <div class='modal-header'>
        <a class='close' data-dismiss='modal'>&times;</a>
        <h4>Advance Search</h4>
    </div>

    <div class='modal-body' style='height:400px'>
        <p><?php
    $this->renderpartial('_search', array(
        'model' => $model,
    ));
?></p>
</div>

<?php $this->endWidget(); ?>