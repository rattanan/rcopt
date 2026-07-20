<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
    'รายชื่อแพทย์ที่สมัคร เข้าเรียนแพทย์ประจำบ้าน สาขาจักษุวิทยา ' => array('index'),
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
                    'data-container' => 'body',
                ),
                'icon' => 'icon-white icon-plus',
                'url' => '?r=Amcvs010/create',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Delete',
                    'data-container' => 'body',
                    'onclick' => new CJavaScriptExpression(" var idList = $('input[type=checkbox]:checked').serialize();
                                                                        if (!idList) {
                                                                                alert('Please select at least one record to delete');
                                                                        }
                                                                        else if (window.confirm('Are you sure you want to delete these records?')) {
                                                                                $.post('?r=Amcvs010/deleteAll',idList, function() {window.location.href = '?r=Amcvs010';});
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
                    'id' => 'export-button',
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
                    'data-container' => 'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#helpModal',
                ),
                'icon' => 'icon-question-sign',
            ),
        ),
    ));
    ?></div>
<?php
$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'amcvs010-grid',
    'dataProvider' => $model->search(),
    'filter' => $model,
    'type' => 'striped bordered condensed hover',
    'selectableRows' => 2,
    'columns' => array(
        
        array(
            'value' => '$data->id',
            'class' => 'CCheckBoxColumn',
            'checkBoxHtmlOptions' => array('name' => 'idList[]')),
        'crdt',
        'year',
        'frnm',
        'lsnm',
        array(
            'name' => 'uredu012_id',
            'value' => '$data->uredu012->name',
            'filter' => CHtml::listData(Uredu012::model()->findAll(), 'id', 'name'),
        ),
//        array(
//            'name' => 'uredu011_id',
//            'value' => '$data->uredu011->name',
//            'filter' => CHtml::listData(Uredu011::model()->findAll(), 'id', 'name'),
//        ),
//        'grad',
        'hosp',

        array(
            'name' => 'resu1',
            'value' => '$data->resu1',
            'filter' => Helpers::enumItem($model,'resu1'),
        ),
        array(
            'name' => 'resu2',
            'value' => '$data->resu2',
            'filter' => Helpers::enumItem($model,'resu2'),
        ),
        array(
            'name' => 'resu3',
            'value' => '$data->resu3',
            'filter' => Helpers::enumItem($model,'resu3'),
        ),
        /*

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

          'gdyr',

          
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
            'buttons' => array(
                'view' => array(
                    'label' => 'View',
                    'icon' => 'search',
                    'url' => 'Yii::app()->createUrl("Amcvs010/view", array("id"=>$data->id))',
                ),
            ),
        ),
    ),
));
?>

<?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'helpModal')); ?>
<div class="modal-header">
    <a class="close" data-dismiss="modal">&times;</a>
    <h4>Help</h4>
</div>

<div class="modal-body" style="height:400px">
    <iframe width="99%" frameBorder="0" height="390px" src="?r=Syadm050/find&mdel=Amcvs010"></iframe>
</div>

<div class="modal-footer">
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '#',
        'icon' => 'icon-off',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    ));
    ?>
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