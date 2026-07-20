<?php
$attach_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$p_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
?>
<page style="font-family:thsarabun; font-size: 20px; line-height: 150%;"  backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/raikhing.jpg" style="width: 100px;">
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
            <td  style="width: 40%; vertical-align: top; text-align: right;">
                โรงพยาบาลเมตตาประชารักษ์ (วัดไร่ขิง)<br>
                กรมการแพทย์  อำเภอสามพราน<br>
                จังหวัดนครปฐม  ๗๓๒๑๐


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
    </p>
    <?php echo $attach_inden; ?>ศูนย์การแพทย์เฉพาะทางด้านจักษุวิทยา โรงพยาบาลเมตตาประชารักษ์ (วัดไร่ขิง) 
    ขอขอบคุณท่านที่ให้ความสนใจและยื่น 
    แบบแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน 
    สาขาจักษุวิทยา ประจำปีการศึกษา ๒๕๕๘  ผ่านระบบ online ของราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย  
    ทั้งนี้สถาบันขอแจ้งกำหนดการสอบสัมภาษณ์ ในวันพฤหัสบดีที่  ๒   ตุลาคม  ๒๕๕๗  ให้ท่านทราบดังนี้
    <table style="width: 80%">
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>เวลา  ๐๘.๓๐  น. 
            </td>
            <td style="width: 99%">
                รายงานตัว ณ ห้องสำนักงานการศึกษา <br>
                ศูนย์การแพทย์เฉพาะทางด้านจักษุวิทยา อาคารบริการ ชั้น ๔


            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>เวลา  ๐๙.๓๐ น.
            </td>
            <td>
                ตรวจร่างกาย และสภาวะทางจิตใจ
            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>เวลา  ๑๑.๐๐ น.
            </td>
            <td>
                ทำแบบทดสอบวัดความรู้ทั่วไปทางด้านจักษุวิทยา

            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>เวลา  ๑๓.๐๐  น.
            </td>
            <td>
                เริ่มสัมภาษณ์ (ใช้เวลาสัมภาษณ์ ๑๐ นาที/ คน โดยประมาณ) <br>
                ลำดับการสอบสัมภาษณ์ใช้วิธีจับสลาก 


            </td>
        </tr>
    </table>
    <table style="width: 80%">
        <tr>
            <td  style="width: 60px; vertical-align: top;">
                <?php echo $p_inden; ?>
            </td>
            <td>
                หากมีการเปลี่ยนแปลงหรือข้อสงสัยประการใด ท่านสามารถสอบถามข้อมูลเพิ่มเติมได้ที่ 
                งานการศึกษา ศูนย์การแพทย์เฉพาะทางด้านจักษุวิทยา เบอร์โทรศัพท์ ๐๓๔-๓๘๘๗๐๐ ต่อ ๗๑๗๔
            </td>
        </tr>
    </table>

    <p><?php echo $attach_inden; ?>จึงเรียนมาเพื่อทราบ</p>
    <table style="text-align: right; width: 100%;">
        <tr>
            <td style="text-align: right; width: 40%;">

            </td>
            <td style="text-align: right; width: 60%;">
                <p style='text-align: center;'>
                    (นายปานเนตร  ปางพุฒิพงศ์)<br>
                    ผู้อำนวยการ<br>
                    โรงพยาบาลเมตตาประชารักษ์ (วัดไร่ขิง)

                </p>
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

