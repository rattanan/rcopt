<?php
$cate = Wbcat010::model()->findbypk($_GET['id']);
$this->breadcrumbs = array(
    $cate->name,
);
?>

<div class="row-fluid">
    <div class="span7">
        <h2>
            <?php
            $cate = Wbcat010::model()->findbypk($_GET['id']);
            echo $cate->name;
            ?>
        </h2>
        <?php echo $cate->dsca; ?>
        </div>
        <div class="span2" align="right">
        <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'label' => 'เขียนข้อความ',
                'type' => 'primary',
                'size' => 'medium',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'สร้างหัวข้อใหม่',
                    'style' => Yii::app()->user->isGuest == 1 ? "visibility:hidden" : "visibility:visible",
                ),
                'icon' => 'icon-white icon-plus',
                'url' => array('wbtpc010/createtopic', 'catid' => $_GET['id']),
            ));
        ?>
        </div>

    <?php if (isset($_GET['id'])) {
    ?>
                <div class="span3" align="right">
                    <form class="form-search" id="searchForm" action="?r=Wbtpc010/list&id=<?php echo $_GET['id']; ?>" method="post">
                        <div class="input-prepend"><span class="add-on"><i class="icon-search"></i></span>
                            <input class="input-medium" placeholder="หัวข้อ" name="Search[textField]" id="Search_textField" type="text">
                        </div>
                        <button class="btn" type="submit" name="yt3">ค้นหา</button>
                    </form>
                </div>
    <?php } ?>
        </div>

        <div class="row-fluid">
            <div class="span12">
        <?php

            function isnew($lmdt) {
                $date1 = date_create($lmdt);
                $date2 = date_create(date('Y-m-d'));
                $diff = date_diff($date1, $date2);
                if ($diff->format("%a") <= 7) {
                    $new = '<img src="images/new3.gif">';
                } else {
                    $new = '';
                }
                return $new;
            }

            $this->widget('bootstrap.widgets.TbGridView', array(
                'id' => 'wbtpc010-grid',
                'dataProvider' => $model->search(),
                'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
//                'filter' => $model,
                'type' => 'striped bordered condensed hover',
                'columns' => array(
                    array(
                        'name' => 'name',
                        'value' => 'CHtml::link($data->name,Yii::app()->createUrl("Wbtpc010/detail",array("id"=>$data->id))) . isnew($data->lmdt)',
                        'type' => 'raw',
                        'header' => 'หัวข้อ',
                    ),
                    array(
                        'name' => 'crdt',
                        'header' => 'เมื่อ',
                        'value' => '$data->crdt',
                    ),
                    array(
                        'name' => 'crby_tbl_users',
                        'header' => 'โดย',
                        'value' => 'CHtml::link(Users::model()->findbypk($data->crby_tbl_users)->username,Yii::app()->createUrl("Users/profile",array("id"=>$data->crby_tbl_users)))',
                        'type' => 'raw',
                    ),
                    array(
                        'name' => 'hits',
                        'header' => 'อ่าน/ตอบ',
                        'value' => '$data->hits . "/" . $data->nmmg',
                        'htmlOptions' => array('style' => 'text-align: center;'),
                    ),
                    array(
                        'class' => 'bootstrap.widgets.TbButtonColumn',
                        'template' => '{view}',
                        'buttons' => array(
                            'view' => array(
                                'label' => 'View',
                                'icon' => 'search',
                                'url' => 'Yii::app()->createUrl("Wbtpc010/detail", array("id"=>$data->id))',
                            ),
                        ),
                    ),
                ),
            ));
        ?>

        <?php
//            $this->widget('zii.widgets.CListView', array(
//                'dataProvider' => $dataProvider,
//                'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
//                'itemView' => '_list',
//            ));
        ?>
    </div>
</div>
