<?php
$this->breadcrumbs = array(
    'Form B1 แบบฟอร์มประเมิน การบรรยายใน MAIN HALL ',
);
if (isset($_GET['mtprg010_id'])) {
    $mtprg010_id = $_GET['mtprg010_id'];
    $mtprg010 = Mtprg010::model()->findbypk($mtprg010_id);
} else {
    die('ข้อมูลกาาเข้าถึงไม่ถูกต้องกรุณาระบุ ID ของการประชุม');
}
?>
<div align="center">
    <h3>แบบประเมินผล</h3>
    <h4><?php echo $mtprg010->mtmet010->name; ?></h4>
    <h4><?php
        $dateTH = new Thaidate();
        echo $dateTH->setDateFormat( date('Y-m-d', strtotime($mtprg010->stdt)) , '3') . ' ห้อง ' . $mtprg010->room;
        ?></h4>


    <div class="well">
        <div style="font-weight: bold; color: darkblue;">
            <?php
            echo $model->mtprg010->topc;
            ?>
        </div>
        <div>
            <?php
            if ($model->mtprg010->chrm <> '')
                echo 'Chair: ' . $model->mtprg010->chrm . '<br>';
            echo $model->mtprg010->dsca;
            ?>
        </div>
    </div>
</div>

<div class="mute">
    โปรดร่วมพัฒนางานประชุมราชวิทยาลัย ด้วยการทำแบบประเมิน
</div>
<hr>
<?php echo $this->renderPartial('_form_respond', array('model' => $model)); ?>
