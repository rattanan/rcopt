<?php
$this->breadcrumbs = array(
    'Form A1 แบบฟอร์มประเมินภาพรวมงานประชุมวิชาการ',
);
if (isset($_GET['mtmet010_id'])) {
    $mtmet010_id = $_GET['mtmet010_id'];
    $mtmet010 = Mtmet010::model()->findbypk($mtmet010_id);
} else {
    die('ข้อมูลกาาเข้าถึงไม่ถูกต้องกรุณาระบุ ID ของการประชุม');
}
?>
<div align="center">
    <h3>แบบประเมินผล</h3>
    <h4><?php echo $mtmet010->name; ?></h4>
        <h4><?php echo $mtmet010->intro; ?></h4>
   
</div>

<div class="mute">
    โปรดร่วมพัฒนางานประชุมราชวิทยาลัย ด้วยการทำแบบประเมิน
</div>
<hr>
<?php echo $this->renderPartial('_form_respond', array('model' => $model)); ?>

