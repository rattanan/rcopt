<?php
if (!Yii::app()->user->isGuest)
    Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');

$this->breadcrumbs = array(
    'ค้นหาจักษุแพทย์'  => array('users/find'),
    'ผลการค้นหา'
);
?>
<div class="row-fluid">
    <div class="span12">

        <?php
        $this->widget('zii.widgets.CListView', array(
            'dataProvider' => $model->search(),
            'itemView' => '_result',
            'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
            'template' => '{summary} {sorter} {items} {pager}',
        ));
        ?>
    </div>
</div>
