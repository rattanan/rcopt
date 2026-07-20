
<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
    'รายชื่อแพทย์ที่สมัคร เข้าเรียนแพทย์ประจำบ้าน สาขาจักษุวิทยา ' => array('index'),
    $model->id,
);
?>


<div class="btn-toolbar" align="right">
    <?php
    if ($model->uredu012_id == 1) {
        $url = '?r=Amcvs010/letterChula&id=';
    } elseif ($model->uredu012_id == 2) {
        $url = '?r=Amcvs010/letterKku&id=';
    } elseif ($model->uredu012_id == 3) {
        $url = '?r=Amcvs010/letterTu&id=';
    } elseif ($model->uredu012_id == 4) {
        $url = '?r=Amcvs010/letterPsu&id=';
    } elseif ($model->uredu012_id == 5) {
        $url = '?r=Amcvs010/letterCmu&id=';
    } elseif ($model->uredu012_id == 6) {
        $url = '?r=Amcvs010/letterSiriraj&id=';
    } elseif ($model->uredu012_id == 7) {
        $url = '?r=Amcvs010/letterRama&id=';
    } elseif ($model->uredu012_id == 8) {
        $url = '?r=Amcvs010/letterPcm&id=';
    } elseif ($model->uredu012_id == 9) {
        $url = '?r=Amcvs010/letterRajvi&id=';
    } elseif ($model->uredu012_id == 10) {
        $url = '?r=Amcvs010/letterRaikhing&id=';
    }
    $this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'type' => 'primary',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Edit',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-white icon-pencil',
                'url' => '?r=Amcvs010/update&id=' . $model->id),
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
                    'title' => 'Copy',
                    'data-container' => 'body',
                ),
                'type' => 'info',
                'icon' => 'icon-white icon-share',
                'url' => '?r=Amcvs010/copy&id=' . $model->id,
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Delete',
                    'data-container' => 'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#ConfirmModal',
                ),
                'type' => 'danger',
                'icon' => 'icon-white icon-trash',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Print',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-print',
                'url' => '?r=Amcvs010/pdf&id=' . ($model->id ),
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'จดหมาย RCOPT',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-list-alt',
                'url' => '?r=Amcvs010/letter&id=' . ($model->id ),
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'จดหมายจากสถาบัน',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-list',
                'url' => $url . ($model->id ),
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Export',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-download-alt',
                'url' => '?r=Amcvs010/export&id=' . ($model->id ),
            ),
//        array(
//            'htmlOptions' => array(
//                'rel' => 'tooltip',
//                'title' => 'Previous',
//                'data-container'=>'body',
//            ),
//            'icon' => 'icon-backward',
//            'url' => '?r=Amcvs010/prev&id=' . ($model->id ),
//        ),
//        array(
//            'htmlOptions' => array(
//                'rel' => 'tooltip',
//                'title' => 'Next',
//                'data-container'=>'body',
//            ),
//            'icon' => 'icon-forward',
//            'url' => '?r=Amcvs010/next&id=' . ($model->id ),
//        ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Close',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-off',
                'url' => '?r=Amcvs010'
            ),
        ),
    ));
    ?></div>

<?php
$note_id = Cmnot001::model()->findbyattributes(array(
    'mdel' => 'Amcvs010',
    'rdid' => $model->id,
    'ntyp' => 'Header',
        ));

if (count($note_id) == 0) {
    $model_note_header = new Cmnot001;
    $model_note_header->mdel = 'Amcvs010';
    $model_note_header->rdid = $model->id;
} else {
    $model_note_header = $note_id;
}

$note_id = Cmnot001::model()->findbyattributes(array(
    'mdel' => 'Amcvs010',
    'rdid' => $model->id,
    'ntyp' => 'Footer',
        ));

if (count($note_id) == 0) {
    $model_note_footer = new Cmnot001;
    $model_note_footer->mdel = 'Amcvs010';
    $model_note_footer->rdid = $model->id;
} else {
    $model_note_footer = $note_id;
}
$tabs = array();

$tabs[] = array(
    'id' => 'General',
    'active' => 1,
    'label' => 'General',
    'content' => $this->renderPartial('_view', array(
        'model' => $model,
        'name' => 'General',
            ), true),
);
$model_tabs = Syadm031::model()->findallbyattributes(array(
    'mdel' => 'Amcvs010',
    'tbl_user_id' => Yii::app()->user->id));

foreach ($model_tabs as $t) {
    $tabs[] = array(
        'id' => $t->id,
        'label' => $t->dsca,
        'content' => $this->renderPartial('_view', array(
            'model' => $model,
            'tab_id' => $t->id,
                ), true),
    );
}
$specifics = Helpers::getSpecificMenu('Amcvs010');
if (count($specifics) > 0)
    $tabs[] = array(
        'id' => 'Specific',
        'label' => 'Specific',
        'items' => $specifics,
    );
$tabs[] = array(
    'id' => 'Note',
    'label' => 'Note',
    'items' => array(
        array(
            'id' => 'Header',
            'label' => 'Header',
            'content' => $this->renderPartial('/cmnot001/_form_view', array(
                'model' => $model_note_header,
                'ntyp' => 'Header',
                    ), true),
        ),
        array(
            'id' => 'Footer',
            'label' => 'Footer',
            'content' => $this->renderPartial('/cmnot001/_form_view', array(
                'model' => $model_note_footer,
                'ntyp' => 'Footer',
                    ), true),
        ),
    ),
);

$this->widget('bootstrap.widgets.TbTabs', array(
    'tabs' => $tabs,
));
?><?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ConfirmModal')); ?>

<div class='modal-header'>
    <a class='close' data-dismiss='modal'>&times;</a>
    <h4>Confirmation</h4>
</div>

<div class='modal-body' style='height:100px'>
    <p>Are you sure to delete this record? Your record will be permanently deleted.</p>
</div>

<div class='modal-footer'>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'type' => 'danger',
        'label' => 'Delete',
        'url' => '?r=Amcvs010/delete&id=' . $model->id,
        'icon' => 'icon-white icon-trash',
    ));
    ?>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Cancel',
        'url' => '#',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    ));
    ?>
</div>
<?php $this->endWidget(); ?>