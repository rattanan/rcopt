<?php
$attach_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$attach_count = 0;
if ($model->trns <> '') $attach_count+=1;
if ($model->lncs <> '') $attach_count+=1;
if ($model->cert <> '') $attach_count+=1;
if ($model->ackl <> '') $attach_count+=1;
if ($model->renm <> '') $attach_count+=1;
if ($model->ocer <> '') $attach_count+=1;

?>
<page style="font-family:thsarabun; font-size: 20px; line-height: 150%;"  backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/rcopt.jpg" style="width: 100px;">
    </div>
    <br>
    <table style="width: 100%">
        <tr style="width: 100%">
            <td style="width: 60%; vertical-align: top">
                ที่
                <?php
                echo $model->year . str_pad($model->id, 4, "0", STR_PAD_LEFT);
                ?>
            </td>
            <td  style="width: 40%; vertical-align: top">
                ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย<br>
                ซอยศูนย์วิจัย บางกะปิ<br>
                ห้วยขวาง กทม. 10310
            </td>
        </tr>
    </table>
    <br>


    <div style="text-align: center">
        <?php
                $dateTH = new Thaidate();
                echo $dateTH->setDateFormat(date('Y-m-d'), '3');
        ?>
            </div>
            <p>

                เรื่อง แจ้งผลการยื่นแบบแสดงความจำนงเพื่อรับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา<br>
                เรียน <?php
                if ($model->tite == 'นาย') {
                    $title = 'นายแพทย์';
                } else {
                    $title = 'แพทย์หญิง';
                }
                echo $title . ' ' . $model->frnm . ' ' . $model->lsnm;
        ?><br>
        สิ่งที่ส่งมาด้วย 1. เอกสารแบบแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน<br>
	<?php echo $attach_inden;?>2. เอกสารหลักฐานการสมัคร จำนวน <?php echo $attach_count;?> ไฟล์<br>
	
            </p>
            <?php echo $attach_inden;?>ในนามของอนุกรรมการฝึกอบรมและสอบ ฯ สาขาจักษุวิทยา ขอขอบคุณที่ท่าน
            ได้ให้ความสนใจ และทำการยื่นแบบแสดงความจำนง เพื่อรับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา ผ่านระบบ online มายังราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย 
            และขอเรียน ให้ท่านทราบว่า
            <table style="width: 90%">
                <tr>
                    <td  style="width: 20px; vertical-align: top;">
                        1.
                    </td>
                    <td style="width: 99%">
                        ทางอนุกรรมการ ฯ กำลังดำเนินการตรวจสอบข้อมูลของท่านตามหลักเกณฑ์ และจะทำการปรับยอดรวมผู้สมัครในเวปไซต์หลังจากที่ราชวิทยาลัย  ฯ ได้ตรวจสอบข้อมูลของท่านเรียบร้อยแล้ว ในวันทำการถัดไป
                    </td>
                </tr>
                <tr>
                    <td  style="width: 20px; vertical-align: top;">
                        2.
                    </td>
                    <td>
                        กำหนดวันสอบสัมภาษณ์แพทย์ประจำบ้านสาขาจักษุวิทยา ให้ผู้สมัครติดต่อสอบถาม วัน-เวลา กับสถาบันที่ที่านสมัคร ด้วยตนเอง
                    </td>
                </tr>
                <tr>
                    <td  style="width: 20px; vertical-align: top;">
                        3.
                    </td>
                    <td>
                        ขอให้ท่านตรวจสอบข้อมูลที่ท่านได้ส่งมายังราชวิทยาลัย ฯ ตามไฟล์เอกสารที่แนบมาด้วยนี้อย่างละเอียด
                    </td>
                </tr>
                <tr>
                    <td  style="width: 20px; vertical-align: top;">
                        4.
                    </td>
                    <td>
                        หากมีการเปลี่ยนแปลงหรือข้อสงสัยประการใด ท่านสามารถสอบถามข้อมูลเพิ่มเติมได้ที่ :<br> 
                        ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย <i>โทร. 02 718 0715 - 6</i> ในวันและเวลาราชการ
                    </td>
                </tr>
            </table>

            <p><?php echo $attach_inden;?>จึงเรียนมาเพื่อทราบ</p>
            <table style="text-align: right; width: 100%;">
                <tr>
                    <td style="text-align: right; width: 50%;">

                    </td>
                    <td style="text-align: right; width: 50%;">
                        <p style='text-align: center;'>รองศาสตราจารย์นายแพทย์ภฤศ  หาญอุตสาหะ <br>
                            ประธานคณะอนุกรรมการฝึกอบรมและสอบฯ <br>
                            ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย</p>
                    </td>
                </tr>

            </table>
            <page_footer style="text-align: left">
                <hr style="border:0.5px; color: silver">
                <table style="width: 100%;text-align: left">
                    <tr style="width: 100%;">
                        <td style="width: 80%;font-size: 12px;color:#4d4d4d">
                            Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b>
                        </td>
                        <td style="width: 20%;text-align: right">
                            
                </td>
            </tr>
        </table>
    </page_footer>
</page>

