
<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Articles'=>array('index'),
	$model->name,
);?>


<div class="btn-toolbar" align="right">
<?php
$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'buttons' => array(
        
        array(
            'type' => 'primary',
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Edit',
                'data-container'=>'body',
            ),
            'icon' => 'icon-white icon-pencil',
            'url' => '?r=Arart010/update&id=' . $model->id),
        array(
                'type' => 'info',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Add',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-white icon-plus',
                'url' => '?r=Arart010/create',
            ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Copy',
                'data-container'=>'body',
            ),
            'type' => 'info',
            'icon' => 'icon-white icon-share',
            'url' => '?r=Arart010/copy&id=' . $model->id,
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Delete',
                'data-container'=>'body',
                'data-toggle' => 'modal',
                'data-target' => '#ConfirmModal',
            ),
            'type' => 'danger',
            'icon' => 'icon-white icon-trash',
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Detail',
                'data-container'=>'body',
            ),
            'icon' => 'icon-search',
            'url' => '?r=Arart010/detail&id=' . ($model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Preview',
                'data-container'=>'body',
            ),
            'icon' => 'icon-eye-open',
            'url' => '?r=Arart010/preview&id=' . ($model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Print',
                'data-container'=>'body',
                'onclick' => new CJavaScriptExpression('window.print();'),
            ),
            'icon' => 'icon-print',
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Export',
                'data-container'=>'body',
            ),
            'icon' => 'icon-download-alt',
            'url' => '?r=Arart010/export&id=' . ($model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Previous',
                'data-container'=>'body',
            ),
            'icon' => 'icon-backward',
            'url' => '?r=Arart010/prev&id=' . ($model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Next',
                'data-container'=>'body',
            ),
            'icon' => 'icon-forward',
            'url' => '?r=Arart010/next&id=' . ($model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Close',
                'data-container'=>'body',
            ),
            'icon' => 'icon-off',
            'url' => '?r=Arart010'
        ),
    ),
)); ?></div>

<?php

$note_id = Cmnot001::model()->findbyattributes(array(
            'mdel' => 'Arart010',
            'rdid' => $model->id,
            'ntyp' => 'Header',
        ));

if (count($note_id) == 0) {
    $model_note_header = new Cmnot001;
    $model_note_header->mdel = 'Arart010';
    $model_note_header->rdid = $model->id;
} else {
   $model_note_header = $note_id;
}

$note_id = Cmnot001::model()->findbyattributes(array(
            'mdel' => 'Arart010',
            'rdid' => $model->id,
            'ntyp' => 'Footer',
        ));

if (count($note_id) == 0) {
    $model_note_footer = new Cmnot001;
    $model_note_footer->mdel = 'Arart010';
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
            ),
            true),
);
$model_tabs = Syadm031::model()->findallbyattributes(array(
                'mdel' => 'Arart010',
                'tbl_user_id' => Yii::app()->user->id));

    foreach ($model_tabs as $t) {
        $tabs[] = array(
            'id' => $t->id,
            'label' => $t->dsca,
            'content' => $this->renderPartial('_view', array(
                'model' => $model,
                'tab_id' => $t->id,
                    ),
                    true),
        );
    }
$specifics =  Helpers::getSpecificMenu('Arart010');
 if (count($specifics) >0)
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
                    ),
                    true),
        ),
        array(
            'id' => 'Footer',
            'label' => 'Footer',
            'content' => $this->renderPartial('/cmnot001/_form_view', array(
                'model' => $model_note_footer,
                'ntyp' => 'Footer',
                    ),
                    true),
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
        'url' => '?r=Arart010/delete&id=' . $model->id,
        'icon' => 'icon-white icon-trash',
    )); ?>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Cancel',
        'url' => '#',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    )); ?>
</div>
<?php $this->endWidget(); ?>