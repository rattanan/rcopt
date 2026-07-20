<?php

$column[] = array(
    'name' => 'ursoc011_id',
    'value' => '$data->ursoc011_id == 13 ?  $data->osoc : $data->ursoc011->name',
    'filter' => CHtml::listData(Ursoc011::model()->findAll(), 'id', 'name'),
);
$column[] = array('name' => 'name');
$column[] = array(
    'header' => 'Icon',
    'type' => 'raw',
    'value' => 'CHtml::link("<img src=\'images/social/" . strtolower($data->ursoc011->name).".png\' width=\'30px\'>","http://".$data->dsca, array("target"=>"_blank"))',
);
//$column[] = array(
//    'name' => 'dsca',
//    'value' => 'CHtml::link($data->dsca,"http://".$data->dsca)',
//    'type' => 'raw',
//    );

if (Yii::app()->user->id == $_GET['id']) {
    $column[] = array(
        'class' => 'bootstrap.widgets.TbButtonColumn',
        'header' => "<a href='?r=/ursoc010/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
        'template' => '{update}{delete}',
        'buttons' => array
            (
            'update' => array
                (
                'label' => 'Update',
                'url' => 'Yii::app()->createUrl("ursoc010/update", array("id"=>$data->id))',
            ),
            'delete' => array
                (
                'label' => 'Delete',
                'url' => 'Yii::app()->createUrl("ursoc010/delete", array("id"=>$data->id))',
            ),
        ),
    );
}
$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'ursoc010-grid',
    'dataProvider' => $model->search(),
    'filter' => null,
    'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
    'type' => 'striped bordered condensed hover',
    'selectableRows' => 2,
    'columns' => $column,
));
?>