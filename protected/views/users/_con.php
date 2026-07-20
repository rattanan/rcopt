
<b>Official Contact</b>
<?php
$column = array();
$column[] = array('name' => 'name');
$column[] = array('name' => 'addr');
$column[] = array(
    'name' => 'cmcom010_id',
    'value' => '$data->cmcom010->name',
);
$column[] = array('name' => 'zip');
$column[] = array('name' => 'emal');
$column[] = array('name' => 'teln');
$column[] = array(
    'class' => 'bootstrap.widgets.TbButtonColumn',
    'template' => '{url}{map}',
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
        'map' => array
            (
            'label' => 'Map',
            'icon' => 'map-marker',
            'url' => 'strpos($data->gpsc, "http") !== false ? $data->gpsc : Yii::app()->createUrl("urcon010/detail", array("id"=>$data->id))',
            'options' => array('target' => '_blank'),
            'visible' => '$data->gpsc <> "" ? 1 : 0 '
        ),
    ),
);
//$column[] = array(
//    'class' => 'bootstrap.widgets.TbButtonColumn',
//    'template' => '{map}',
//    'header' => 'Map',
//    'buttons' => array
//        (
//        'map' => array
//            (
//            'label' => 'Map',
//            'icon' => 'map-marker',
//            'url' => 'strpos($data->gpsc, "http") !== false ? $data->gpsc : Yii::app()->createUrl("urcon010/detail", array("id"=>$data->id))',
//            'options' => array('target' => '_blank'),
//            'visible' => '$data->gpsc <> "" ? 1 : 0 '
//        ),
//    ),
//);
$model->urcon011_id = 2;
$model_office = $model;
$count = Urcon010::model()->countbyattributes(array('urcon011_id' => 2, 'crby_tbl_users' => $model->crby_tbl_users));

if (Yii::app()->user->id == $_GET['id']) {
    $column[] = array(
        'class' => 'bootstrap.widgets.TbButtonColumn',
        'header' => $count > 0 ? "" : "<a href='?r=/urcon010/add&type=office' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
        'template' => '{update}{delete}',
        'buttons' => array
            (
            'update' => array
                (
                'label' => 'Update',
                'url' => 'Yii::app()->createUrl("urcon010/update", array("id"=>$data->id))',
            ),
            'delete' => array
                (
                'label' => 'Delete',
                'url' => 'Yii::app()->createUrl("urcon010/delete", array("id"=>$data->id))',
            ),
        ),
    );
}

$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'urcon010-office-grid',
    'dataProvider' => $model_office->search(),
    'filter' => null,
    'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
    'template' => '{items}{pager}',
    'type' => 'striped bordered condensed hover',
    'selectableRows' => 2,
    'columns' => $column,
));
?>
<b>Present Workplace </b>
<?php
$column = array();
$column[] = array('name' => 'name');
$column[] = array('name' => 'dsca');
$column[] = array('name' => 'addr');
$column[] = array(
    'name' => 'cmcom010_id',
    'value' => '$data->cmcom010->name',
);
$column[] = array('name' => 'zip');
$column[] = array('name' => 'emal');
$column[] = array('name' => 'teln');
$column[] = array(
    'class' => 'bootstrap.widgets.TbButtonColumn',
    'template' => '{url}{map}',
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
        'map' => array
            (
            'label' => 'Map',
            'icon' => 'map-marker',
            'url' => 'strpos($data->gpsc, "http")  !== false ? $data->gpsc : Yii::app()->createUrl("urcon010/detail", array("id"=>$data->id))',
            'options' => array('target' => '_blank'),
            'visible' => '$data->gpsc <> "" ? 1 : 0 '
        ),
    ),
);
//$column[] = array(
//    'class' => 'bootstrap.widgets.TbButtonColumn',
//    'template' => '{map}',
//    'header' => 'Map',
//    'buttons' => array
//        (
//        'map' => array
//            (
//            'label' => 'Map',
//            'icon' => 'map-marker',
//            'url' => 'strpos($data->gpsc, "http")  !== false ? $data->gpsc : Yii::app()->createUrl("urcon010/detail", array("id"=>$data->id))',
//            'options' => array('target' => '_blank'),
//            'visible' => '$data->gpsc <> "" ? 1 : 0 '
//        ),
//    ),
//);


if (Yii::app()->user->id == $_GET['id']) {
    $column[] = array(
        'class' => 'bootstrap.widgets.TbButtonColumn',
        'header' => "<a href='?r=/urcon010/add&type=work' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
        'template' => '{update}{delete}',
        'buttons' => array
            (
            'update' => array
                (
                'label' => 'Update',
                'url' => 'Yii::app()->createUrl("urcon010/update", array("id"=>$data->id, "type"=>"work"))',
            ),
            'delete' => array
                (
                'label' => 'Delete',
                'url' => 'Yii::app()->createUrl("urcon010/delete", array("id"=>$data->id))',
            ),
        ),
    );
}
$model->urcon011_id = 1;
$model_work = $model;
$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'urcon010-work-grid',
    'dataProvider' => $model_work->search(),
    'filter' => null,
    'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
    'template' => '{items}{pager}',
    'type' => 'striped bordered condensed hover',
    'selectableRows' => 2,
    'columns' => $column,
));
?>

<?php
$column = array();
$column[] = array('name' => 'name');
$column[] = array('name' => 'addr');
$column[] = array(
    'name' => 'cmcom010_id',
    'value' => '$data->cmcom010->name',
);
$column[] = array('name' => 'zip');
$column[] = array('name' => 'emal');
$column[] = array('name' => 'teln');
//$column[] = array(
//    'class' => 'bootstrap.widgets.TbButtonColumn',
//    'template' => '{url}',
//    'header' => 'Link',
//    'buttons' => array
//        (
//        'url' => array
//            (
//            'label' => 'Link',
//            'icon' => 'share',
//            'url' => '"http://".$data->url',
//            'options' => array('target' => '_blank'),
//            'visible' => '$data->url <> "" ? 1 : 0 '
//        ),
//    ),
//);
//$column[] = array(
//    'class' => 'bootstrap.widgets.TbButtonColumn',
//    'template' => '{map}',
//    'header' => 'Map',
//    'buttons' => array
//        (
//        'map' => array
//            (
//            'label' => 'Map',
//            'icon' => 'map-marker',
//            'url' => 'strpos($data->gpsc, "http") ? $data->gpsc : Yii::app()->createUrl("urcon010/detail", array("id"=>$data->id))',
//            'options' => array('target' => '_blank'),
//            'visible' => '$data->gpsc <> "" ? 1 : 0 '
//        ),
//    ),
//);
$model->urcon011_id = 3;
$model_rcopt = $model;
$count = Urcon010::model()->countbyattributes(array('urcon011_id' => 3, 'crby_tbl_users' => $model->crby_tbl_users));
if (Yii::app()->user->id == $_GET['id']) {
    echo '<b>RCOPT Contact Info</b>';
    echo "<div class='mute'>ข้อมูลส่วนนี้ ราชวิทยาลัยใช้สำหรับติดต่อกับสมาชิกอย่างเป็นทางการเท่านั้น ไม่เปิดเผยต่อบุคคลภายนอกและสมาชิกท่านอื่น</div>";
    $column[] = array(
        'class' => 'bootstrap.widgets.TbButtonColumn',
        'header' => $count > 0 ? "" : "<a href='?r=/urcon010/add&type=rcopt' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
        'template' => '{update}{delete}',
        'buttons' => array
            (
            'update' => array
                (
                'label' => 'Update',
                'url' => 'Yii::app()->createUrl("urcon010/update", array("id"=>$data->id, "type"=>"rcopt"))',
            ),
            'delete' => array
                (
                'label' => 'Delete',
                'url' => 'Yii::app()->createUrl("urcon010/delete", array("id"=>$data->id))',
            ),
        ),
    );

    if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1)
        $this->widget('bootstrap.widgets.TbGridView', array(
            'id' => 'urcon010-rcopt-grid',
            'dataProvider' => $model_rcopt->search(),
            'filter' => null,
            'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
            'template' => '{items}{pager}',
            'type' => 'striped bordered condensed hover',
            'selectableRows' => 2,
            'columns' => $column,
        ));
}
?>