<?php

$column[] = array(
    'name' => 'title',
    'type' => 'raw',
    'htmlOptions' => array('class' => 'span10'),
    'value' => '$data->url <> "" ? CHtml::link($data->title, "http://".$data->url, array("target"=>"_blank")) : $data->title',
);
$column[] = array('name' => 'year',
    'htmlOptions' => array('class' => 'span1'));
$column[] = array(
    'class' => 'bootstrap.widgets.TbButtonColumn',
    'template' => '{url}',
    'header' => 'Link',
    'buttons' => array
        (
        'url' => array
            (
            'label' => 'Link',
            'icon' => 'share',
            'url' => '"http://".$data->url',
            'options' => array('target' => '_blank'),
            'visible' => '$data->url <> "" ? 1 : 0 '
        ),
    ),
);

//$column[] = array('name' => 'pubc');
if (Yii::app()->user->id == $_GET['id']) {
    $column[] = array(
        'class' => 'bootstrap.widgets.TbButtonColumn',
        'header' => "<a href='?r=/urprf040/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
        'template' => '{update}{delete}',
        'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
        'buttons' => array
            (
            'update' => array
                (
                'label' => 'Update',
                'url' => 'Yii::app()->createUrl("urprf040/update", array("id"=>$data->id))',
            ),
            'delete' => array
                (
                'label' => 'Delete',
                'url' => 'Yii::app()->createUrl("urprf040/delete", array("id"=>$data->id))',
            ),
        ),
    );
}
$pub = $model->search();
$pub->setPagination(false);

$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'urprf040-grid',
    'dataProvider' => $pub,
    'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
    'filter' => null,
    'type' => 'striped bordered condensed hover',
    'columns' => $column,
));
?>
<?php

$column = array();
$column[] = array(
    'name' => 'title',
    'type' => 'raw',
    'htmlOptions' => array('class' => 'span6'),
    'value' => '$data->url <> "" ? CHtml::link($data->title, "http://".$data->url, array("target"=>"_blank")) : $data->title',
);
$column[] = array(
    'name' => 'dsca',
    'type' => 'raw',
    'htmlOptions' => array('class' => 'span3'));
$column[] = array('name' => 'stdt',
    'htmlOptions' => array('class' => 'span1'));
$column[] = array('name' => 'endt',
    'htmlOptions' => array('class' => 'span1'));
$column[] = array(
    'class' => 'bootstrap.widgets.TbButtonColumn',
    'template' => '{url}',
    'header' => 'Link',
    'buttons' => array
        (
        'url' => array
            (
            'label' => 'Link',
            'icon' => 'share',
            'url' => '"http://".$data->url',
            'options' => array('target' => '_blank'),
            'visible' => '$data->url <> "" ? 1 : 0 '
        ),
    ),
);

if (Yii::app()->user->id == $_GET['id']) {
    $column[] = array(
        'class' => 'bootstrap.widgets.TbButtonColumn',
        'header' => "<a href='?r=/urprf045/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
        'template' => '{update}{delete}',
        'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
        'buttons' => array
            (
            'update' => array
                (
                'label' => 'Update',
                'url' => 'Yii::app()->createUrl("urprf045/update", array("id"=>$data->id))',
            ),
            'delete' => array
                (
                'label' => 'Delete',
                'url' => 'Yii::app()->createUrl("urprf045/delete", array("id"=>$data->id))',
            ),
        ),
    );
}
$rsh = $model_rsh->search();
$rsh->setPagination(false);

$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'urprf045-grid',
    'dataProvider' => $rsh,
    'filter' => null,
    'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
    'type' => 'striped bordered condensed hover',
    'columns' => $column,
));
?>

<?php

$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'pub-urprf060-grid',
    'dataProvider' => $model_oacm->search(),
    'filter' => null,
    'type' => 'striped bordered condensed hover',
    'selectableRows' => 2,
    'columns' => array(
        array(
            'name' => 'dsca',
            'type' => 'raw',
            'htmlOptions' => array('class' => 'span11')),
        array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{update}{delete}',
            'header' => "<a href='?r=/urprf060/add&type=academic' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
            'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
            'buttons' => array
                (
                'update' => array
                    (
                    'label' => 'Update',
                    'url' => 'Yii::app()->createUrl("urprf060/update", array("id"=>$data->id, "type" => "academic"))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("urprf060/delete", array("id"=>$data->id, "type" => "academic"))',
                ),
            ),
        ),
    ),
));
?>
