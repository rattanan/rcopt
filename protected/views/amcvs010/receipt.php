
<?php
$this->breadcrumbs=array(
	'การคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา '=>array('/amsum010/sum'),
	'เลขที่ใบสมัคร #' . $model->id,
);

?>


<div class="btn-toolbar" align="right">
<?php
$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'buttons' => array(

        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Print',
                'data-container'=>'body',
            ),
            'icon' => 'icon-print',
            'url' => '?r=Amcvs010/pdf&id=' . ($model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Close',
                'data-container'=>'body',
            ),
            'icon' => 'icon-off',
            'url' => '?r=Amsum010/sum'
        ),
    ),
)); ?></div>

<?php

$tabs = array();

$tabs[] = array(
    'id' => 'General',
    'active' => 1,
    'label' => 'เลขที่ใบสมัคร #' . $model->id,
    'content' => $this->renderPartial('_view', array(
        'model' => $model,
        'name' => 'General',
            ),
            true),
);

$this->widget('bootstrap.widgets.TbTabs', array(
    'tabs' => $tabs,
));
?>