<?php
if (!Yii::app()->user->isGuest)
    Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');

$this->breadcrumbs = array(
    'ค้นหาจักษุแพทย์',
);
?>
<script language="javascript" src="fusioncharts/FusionCharts.js"></script>
<div class="row-fluid">
    
    <div class="span5">
        <div class="row-fluid">
            <div class="span12 well">
                <h4>ค้นหาจักษุแพทย์</h4>
                <form class="form-search" id="searchForm" action="" method="get">
                    <input type="hidden" name="r" value="users/find" />
                    <div class="span12">
                        <table class="table">
                            <tr>
                                <td>ชื่อ</td>
                                <td><input class="input-large" placeholder="ชื่อ" name="CombinedSearch[firstname]" id="Search_firstname" type="text"></td>
                            </tr>
                            <tr>
                                <td>นามสกุล</td>
                                <td><input class="input-large" placeholder="นามสกุล" name="CombinedSearch[lastname]" id="Search_lastname" type="text"></td>
                            </tr>
                            <tr>
                                <td>สาขาที่สนใจ</td>
                                <td>
                                    <?php
                                    $list = CHtml::listData(Urprf011::model()->findAll(), 'id', 'name');
                                    echo CHtml::dropDownList('CombinedSearch[practice]', $select, $list, array('empty' => '--Select--', 'class' => 'input-large'));
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td>จังหวัด</td>
                                <td>
                                    <?php
                                    $list = CHtml::listData(Cmcom010::model()->findAll(), 'id', 'name');
                                    echo CHtml::dropDownList('CombinedSearch[province]', $select, $list, array('empty' => '--Select--', 'class' => 'input-large'));
                                    ?>
                                </td>
                            </tr>
                        </table>
                        <button class="btn btn-primary span4" type="submit" name="yt3">ค้นหา</button>
                    </div>



                </form>

            </div>


        </div>
        <div class="row-fluid">
            <div class="span12">
                <?php
                                    $this->widget('bootstrap.widgets.TbGridView', array(
                                        'id' => 'urprf011-grid',
                                        'dataProvider' => $model->search(),
                                        'filter' => null,
                                        'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
                                        'type' => 'striped bordered condensed hover',
                                        'columns' => array(
                                            array(
                                                'name' => 'name',
                                                'header' => 'ค้นหาตามสาขาที่สนใจ'
                                            ),
                                            array(
                                                'class' => 'bootstrap.widgets.TbButtonColumn',
                                                'template' => '{view}',
                                                'buttons' => array(
                                                    'view' => array(
                                                        'label' => 'View',
                                                        'icon' => 'search',
                                                        'url' => 'Yii::app()->createUrl("Users/findbyPractice", array("id"=>$data->id))',
                                                    ),
                                                ),
                                            ),
                                        ),
                                    ));
                ?>

            </div>
        </div>
    </div>
    <div class="span7">
        <?php
//        include("fusioncharts/FusionCharts.php");
//        $dataURL = "?r=Users/getMapData";
//        print renderChart("fusioncharts/FCMap_Thailand.swf", $dataURL, "", "ThailandMaps", 700, 968, 0, 0);
        ?>
    </div>
</div>