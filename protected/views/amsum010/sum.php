<?php
$this->breadcrumbs = array(
    'การคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา' => array('sum'),
    'ปีการศึกษา ' . $year,
);
?>
<div class="row-fluid">
    <div class="span12">
        <h4>ข้อมูลผู้แสดงความจำนงเพื่อขอเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา ปีการศึกษา <?php echo $year; ?></h4>
        <h5> <?php 
        $dateTH = new Thaidate();
//        echo 'ปรับปรุงล่าสุด ณ ' . $dateTH->setDateFormat(date('Y-m-d'), '3');
        ?></h5>
    </div>
    
</div>



<?php
$provider = $model->search();
$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'amsum010-grid',
    'dataProvider' => $provider,
    'filter' => null,
     'enableSorting' => false,
    'type' => 'striped bordered condensed hover',
    'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
    'columns' => array(
        array(
            'name' => 'uredu012_id',
            'value' => '$data->uredu012->name',
                'footer' => '<strong>รวม</strong>',

        ),
        array(
            'header' => '<center><strong>'.$model->getattributelabel('amnt').'</strong></center>',
            'name' => 'amnt',
            'htmlOptions' => array('style' => 'text-align: center;'),
            'footer' => '<center><strong>' . $model->getTotals($provider) . '</strong></center>',
        ),
        array(
            'header' => '<center><strong>'.$model->getattributelabel('regs').'</strong></center>',
            'name' => 'regs',
            'htmlOptions' => array('style' => 'text-align: center;'),
            'footer' => '<center><strong>' . $model->getTotalRegistants($provider) . '</strong></center>',
        ),
        array(
            'header' => '<center><strong>'.$model->getattributelabel('orgn').'</strong></center>',
            'name' => 'orgn',
            'htmlOptions' => array('style' => 'text-align: center;'),
            'footer' => '<center><strong>' . $model->getTotalOrigins($provider) . '</strong></center>',
        ),
        array(
            'header' => '<center><strong>'.$model->getattributelabel('norg').'</strong></center>',
            'name' => 'norg',
            'htmlOptions' => array('style' => 'text-align: center;'),
            'footer' => '<center><strong>' . $model->getTotalNoOrigins($provider) . '</strong></center>',
        ),

//        array(
//            'header' => '<center><strong>จำนวนผู้สมัครทั้งหมด (คน)</strong></center>',
//            'htmlOptions' => array('style' => 'text-align: center;'),
//            'value' => 'Amcvs010::model()->countbyattributes(array("uredu012_id" => $data->uredu012_id, "year" =>  ' . $year . '))',
//            'footer' => '<center><strong>'.Amcvs010::model()->countbyattributes(array("year" => $year )).'</strong></center>',
//        ),
//        array(
//            'header' => '<center><strong>มีต้นสังกัด (คน)</strong></center>',
//            'htmlOptions' => array('style' => 'text-align: center;'),
//            'value' => 'Amcvs010::model()->countbyattributes(array("uredu012_id" => $data->uredu012_id, "year" =>  ' . $year . ', "affi" => "มีต้นสังกัด"))',
//            'footer' => '<center><strong>'.Amcvs010::model()->countbyattributes(array("year" => $year, "affi" => "มีต้นสังกัด" )).'</strong></center>',
//        ),
//        array(
//            'header' => '<center><strong>ไม่มีต้นสังกัด (คน)</strong></center>',
//            'htmlOptions' => array('style' => 'text-align: center;'),
//            'value' => 'Amcvs010::model()->countbyattributes(array("uredu012_id" => $data->uredu012_id, "year" =>  ' . $year . ', "affi" => "ไม่มีต้นสังกัด"))',
//            'footer' => '<center><strong>'.Amcvs010::model()->countbyattributes(array("year" => $year, "affi" => "ไม่มีต้นสังกัด" )).'</strong></center>',
//        ),
    ),
)); ?>
<div class="row-fluid">
<div class="span12 well">
    <h5>คุณสมบัติของผู้มีสิทธิสมัครแพทย์ประจำบ้านสาขาจักษุวิทยา</h5> ตามประกาศของสำนักงานเลขาธิการแพทยสภา<br>
    <ul>
        <li>จะต้องได้รับใบอนุญาตประกอบวิชาชีพเวชกรรม และผ่านการปฏิบัติงานตามโครงการเพิ่มพูนทักษะครบถ้วนแล้ว</li>
        <li>สำหรับผู้สมัครที่มีต้นสังกัด(ราชการ) ต้องปฏิบัติงานชดใช้ทุนเพิ่มอีก 1 ปี หลังการปฏิบัติงานตามโครงการเพิ่มพูนทักษะ</li>
        <li>สำหรับผู้สมัครที่ไม่มีต้นสังกัดต้องปฏิบัติงานชดใช้ทุนเพิ่มอีก 2 ปี หลังการปฏิบัติงานตามโครงการเพิ่มพูนทักษะ</li>
        <li>แพทยสภาขอให้พิจารณาคัดเลือกผู้สมัครที่มีต้นสังกัดก่อนผู้สมัครอิสระ และให้ความสำคัญเป็นลำดับต้นต่อผู้ที่ปฏิบัติงานชดใช้ทุนมานานไม่น้อยกว่า 3 ปีหลังจากได้รับใบอนุญาตประกอบวิชาชีพเวชกรรม  ก่อนผู้ที่ปฏิบัติงานชดใช้ทุนไม่น้อยกว่า 2  ปี</li>
        <li>แพทยสภา ขอความอนุเคราะห์ ให้ราชวิทยาลัยขอความร่วมมือกับสถาบันฝึกอบรมพิจารณาสนับสนุนแพทย์ที่ปฏิบัติงานในพื้นที่ 3 จังหวัดชายแดนภาคใต้ (ยะลา,ปัตตานี และนราธิวาส) เพื่อเข้าฝึกอบรมแพทย์ประจำบ้าน ณ สถาบันต่างๆตามประสงค์ ทั้งนี้ขึ้นอยู่กับความเหมาะสมและดุลยพินิจของแต่ละสถาบันฯ</li>
    </ul>

    <h5>ประกาศ เกณฑ์การฝึกอบรมแพทย์ประจำบ้านต่อยอด สำหรับแพทย์ประจำบ้านที่มีต้นสังกัด</h5>
    ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย ได้ประกาศเกณฑ์เกี่ยวกับคุณสมบัติของผู้ที่จบการฝึกอบรมแพทย์ประจำบ้าน และต้องการที่จะสมัครเข้าฝึกอบรมแพทย์ประจำบ้านต่อยอด อนุสาขาต่างๆ  ดังนี้<br>
    1.  กรณีมีต้นสังกัด แพทย์ประจำบ้านที่จบการฝึกอบรมแล้ว ต้องปฏิบัติงานชดใช้ทุนที่โรงพยาบาลต้นสังกัดอย่างน้อย 1 ปี จึงจะเข้ารับการฝึกอบรมแพทย์ประจำบ้านต่อยอดได้<br>
    2.  ผู้ได้รับทุนจากต้นสังกัดมาฝึกอบรมแพทย์ประจำบ้าน ถ้าลาออกหลังจบการฝึกอบรมแพทย์ประจำบ้านโดยไม่กลับไปปฏิบัติงานชดใช้ทุน ต้องรอ 3 ปีเป็นอย่างน้อย จึงจะสมัครเข้าฝึกอบรมเป็นแพทย์ประจำบ้านต่อยอดได้<br>
</div>
</div>
<div class="row-fluid">
    <div class="span12" align="center">
        <a href="?r=amcvs010/regist&year=<?php echo $year; ?>" class="btn btn-primary btn-large" target='_blank'><i class="icon-white icon-plus-sign"></i> สมัครเข้ารับการคัดเลือก</a>

    </div>
</div>
