
<div class="row-fluid">
    <div class="span12">
        <table class="table table-striped table-bordered table-hover ">

            <tr>
                <td class="span3">
                    <b>แพทยศาสตร์บัณฑิต</b>

                </td>
                <td  class="span5">
                    <?php
                    if ($model_oph->uredu011_id == 41) {
                        $inst = $model_oph->oint;
                    } else {
                        $inst = $model_oph->uredu011->name;
                    }

                    echo $inst;
                    if ($model_oph->honr <> '') {
                        echo ' ' . $model_oph->honr;
                    }
                    ?>
                </td>

                <td  class="span3">
                    <?php
                    if ($model_oph->yrgd <> '') {
                        echo ' ปี ' . $model_oph->yrgd;
                    }
                    ?>
                </td>

                <?php if (Yii::app()->user->id == $_GET['id']) {
                ?>
                        <td  class="span1">
                    <?php
                        if ($model_oph->id > 0) {
                            echo '<a href="?r=/uredu005/update&id=' . $model_oph->id . '" rel="tooltip" title="Update"><i class="icon icon-pencil"></i></a>';
                        } else {
                            echo '<a href="?r=/uredu005/add" rel="tooltip" title="Update"><i class="icon icon-pencil"></i></a>';
                        }
                    ?>
                    </td>
                <?php } ?>


                </tr>
                <tr>
                    <td>
                        <b>ผู้เชี่ยวชาญสาขาจักษุวิทยา</b>

                    </td>
                    <td>
                    <?php
                    if ($model_oph->uredu012_id == 11) {
                        $oph = $model_oph->ooph;
                    } else {
                        $oph = $model_oph->uredu012->name;
                    }
                    echo $oph;
                    ?>
                </td>
                <td>
                    <?php
                    if ($model_oph->yrop <> '') {
                        echo ' ปี ' . $model_oph->yrop;
                    }
                    ?>
                </td>
                <?php if (Yii::app()->user->id == $_GET['id']) {
                ?>
                        <td  class="span1">
                    <?php
                        if ($model_oph->id > 0) {
                            echo '<a href="?r=/uredu005/update&id=' . $model_oph->id . '" rel="tooltip" title="Update"><i class="icon icon-pencil"></i></a>';
                        } else {
                            echo '<a href="?r=/uredu005/add" rel="tooltip" title="Update"><i class="icon icon-pencil"></i></a>';
                        }
                    ?>

                    </td>
                <?php } ?>

                </tr>

            </table>
        </div>
    </div>
    <div class="row-fluid">
        <div class="span12">
        <?php
                    $column = array();

                    $column[] = array(
                        'name' => 'uredu031_id',
                        'value' => '$data->uredu031_id == 8 ?  $data->osub : $data->uredu031->name',
                        'htmlOptions' => array('class' => 'span3'),
                    );
                    $column[] = array(
                        'name' => 'uredu012_id',
                        'value' => '$data->uredu012_id == 11 ? $data->oaop : $data->uredu012->name',
                        'htmlOptions' => array('class' => 'span3'),
                    );

                    $column[] = array(
                        'name' => 'dsca',
                        'htmlOptions' => array('class' => 'span4'),
                    );
                    $column[] = array(
                        'name' => 'gdyr',
                        'htmlOptions' => array('class' => 'span1'),
                    );
                    if (Yii::app()->user->id == $_GET['id']) {
                        $column[] = array(
                            'class' => 'bootstrap.widgets.TbButtonColumn',
                            'header' => "<a href='?r=/uredu030/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
                            'template' => '{update}{delete}',
                            'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
                            'buttons' => array
                                (
                                'update' => array
                                    (
                                    'label' => 'Update',
                                    'url' => 'Yii::app()->createUrl("uredu030/update", array("id"=>$data->id))',
                                ),
                                'delete' => array
                                    (
                                    'label' => 'Delete',
                                    'url' => 'Yii::app()->createUrl("uredu030/delete", array("id"=>$data->id))',
                                ),
                            ),
                        );
                    }

                    $this->widget('bootstrap.widgets.TbGridView', array(
                        'id' => 'uredu010-grid',
                        'dataProvider' => $model_aop->search(),
                        'filter' => null,
                        'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
                        'type' => 'striped bordered condensed hover',
                        'columns' => $column,
                    ));
        ?>

                </div>
            </div>
            <div class="row-fluid">
                <div class="span12">
        <?php
                    $column = array();

                    $column[] = array(
                        'name' => 'subs',
                        'htmlOptions' => array('class' => 'span3'),
                    );
//                    $column[] = array(
//                        'name' => 'uredu020_id',
//                        'value' => '$data->uredu020->name',
//                    );
                    $column[] = array(
                        'name' => 'insi',
                        'htmlOptions' => array('class' => 'span3'),
                    );
                    $column[] = array(
                        'name' => 'dsca',
                        'htmlOptions' => array('class' => 'span4'),
                    );

                    $column[] = array(
                        'name' => 'gdyr',
                        'htmlOptions' => array('class' => 'span1'),
                    );
                    if (Yii::app()->user->id == $_GET['id']) {
                        $column[] = array(
                            'class' => 'bootstrap.widgets.TbButtonColumn',
                            'header' => "<a href='?r=/uredu010/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
                            'template' => '{update}{delete}',
                            'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
                            'buttons' => array
                                (
                                'update' => array
                                    (
                                    'label' => 'Update',
                                    'url' => 'Yii::app()->createUrl("uredu010/update", array("id"=>$data->id))',
                                ),
                                'delete' => array
                                    (
                                    'label' => 'Delete',
                                    'url' => 'Yii::app()->createUrl("uredu010/delete", array("id"=>$data->id))',
                                ),
                            ),
                        );
                    }

                    $this->widget('bootstrap.widgets.TbGridView', array(
                        'id' => 'uredu010-grid',
                        'dataProvider' => $model->search(),
                        'filter' => null,
                        'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
                        'type' => 'striped bordered condensed hover',
                        'columns' => $column,
                    ));
        ?>

                </div>
            </div>

            <div class="row-fluid">
                <div class="span12">
        <?php
                    $column = array();

                    $column[] = array(
                        'name' => 'dsca',
                        'type' => 'raw',
                        'htmlOptions' => array('class' => 'span11'));
                    if (Yii::app()->user->id == $_GET['id']) {
                        $column[] = array(
                            'class' => 'bootstrap.widgets.TbButtonColumn',
                            'template' => '{update}{delete}',
                            'header' => "<a href='?r=/urprf060/add&type=Education' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
                            'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
                            'buttons' => array
                                (
                                'update' => array
                                    (
                                    'label' => 'Update',
                                    'url' => 'Yii::app()->createUrl("urprf060/update", array("id"=>$data->id, "type" => "Education"))',
                                ),
                                'delete' => array
                                    (
                                    'label' => 'Delete',
                                    'url' => 'Yii::app()->createUrl("urprf060/delete", array("id"=>$data->id, "type" => "profession"))',
                                ),
                            ),
                        );
                    }


                    $this->widget('bootstrap.widgets.TbGridView', array(
                        'id' => 'edu-urprf060-grid',
                        'dataProvider' => $model_oedu->search(),
                        'filter' => null,
                        'type' => 'striped bordered condensed hover',
                        'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
                        'selectableRows' => 2,
                        'columns' => $column,
                    ));
        ?>
    </div>
</div>