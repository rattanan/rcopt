<?php
if (isset($_GET['id'])) {
    $cate = Arcat010::model()->findbypk($_GET['id']);
    $cate_name = $cate->name;
    $cate_dsca = $cate->dsca;
} else {
    $cate_name = "Search Result";
}

$this->breadcrumbs = array(
    $cate_name,
);
?>

<div class="row-fluid">
    <div class="span7">
        <h2>
            <?php
            echo $cate_name;
            ?>
        </h2>
        <?php echo $cate_dsca; ?>
    </div>
    <div class="span2" align="right">
        <?php
        $this->widget('bootstrap.widgets.TbButton', array(
            'label' => 'Submit an article',
            'type' => 'primary',
            'size' => 'medium',
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'สร้างบทความ',
                'style' => Yii::app()->user->isGuest == 1 ? "visibility:hidden" : "visibility:visible",
            ),
            'icon' => 'icon-white icon-plus',
            'url' => array('arart010/create', 'catid' => $_GET['id']),
        ));
        ?>
    </div>
        <?php if (isset($_GET['id'])) { ?>
        <div class="span3" align="right">
            <form class="form-search" id="searchForm" action="?r=arart010/list&id=<?php echo $_GET['id']; ?>" method="post">
                <div class="input-prepend"><span class="add-on"><i class="icon-search"></i></span>
                    <input class="input-medium" placeholder="Title, Content" name="Search[textField]" id="Search_textField" type="text">
                </div>
                <button class="btn" type="submit" name="yt3">ค้นหา</button>
            </form>
        </div>
<?php } ?>


</div>
<div class="row-fluid">
    <div class="span12">

<?php
$this->widget('zii.widgets.CListView', array(
    'dataProvider' => $model,
    'itemView' => '_list',
    'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
    'template' => '{summary} {sorter} {items} {pager}',
));
?>
        <?php
        if (count($model_wb) > 0)
            $this->widget('zii.widgets.CListView', array(
                'dataProvider' => $model_wb,
                'itemView' => '_list_wb',
                'template' => '{items}',
            ));
        ?>


    </div>
</div>