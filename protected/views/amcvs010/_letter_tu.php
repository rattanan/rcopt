<?php
$attach_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$p_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
?>
<page style="font-family:thsarabun; font-size: 20px; line-height: 150%;"  backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/tu-logo.jpg" style="width: 100px;">
    </div>
    <br>
    <table style="width: 100%">
        <tr style="width: 100%">
            <td style="width: 40%; vertical-align: top">
                ที่
                <?php
                echo $model->year . str_pad($model->id, 4, "0", STR_PAD_LEFT);
                ?>
            </td>
            <td  style="width: 60%; vertical-align: top; text-align: right;">
                คณะแพทยศาสตร์ มหาวิทยาลัยธรรมศาสตร์<br>
                ศูนย์รังสิต ตำบลคลองหนึ่ง อำเภอคลองหลวง<br> 
                จังหวัดปทุมธานี ๑๒๑๒๐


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
    <?php echo $attach_inden; ?>ภาควิชาจักษุวิทยา คณะแพทยศาสตร์ มหาวิทยาลัยธรรมศาสตร์ ขอแจ้งกำหนดตรวจร่างกาย
    และสอบสัมภาษณ์ผู้สมัครแพทย์ประจำบ้าน สาขาจักษุวิทยา ประจำปีการศึกษา ๒๕๕๘ ดังนี้  
    <table style="width: 80%">
        <tr>
            <td  style="width:210px; vertical-align: top;">
                <?php echo $p_inden; ?>๑.  วันที่ ๒๖ กันยายน ๒๕๕๗ 
            </td>
            <td style="width: 99%">
                -  เวลา ๐๙.๐๐ น. ตรวจสุขภาพจิต ณ ห้อง ๔๓๑๑ <br>
                ชั้น ๓ อาคารคุณากร 
                คณะแพทยศาสตร์ มธ.ศูนย์รังสิต <br>
                -  เวลา ๑๐.๐๐ น. ตรวจตา ที่ OPD สาขาจักษุวิทยา ชั้น ๑ อาคาร ม.ร.ว.สุวพรรณ  <br>
                สนิทวงศ์ ณ อยุธยา โรงพยาบาลธรรมศาสตร์เฉลิมพระเกียรติ <br>
                -  เวลา ๑๓.๐๐ น. ร่วมงาน Open House ณ ห้องประชุมศูนย์ตา ชั้น ๑  <br>
                อาคาร ม.ร.ว.สุวพรรณ   สนิทวงศ์ ณ อยุธยา โรงพยาบาลธรรมศาสตร์เฉลิมพระเกียรติ <br>


            </td>
        </tr>
        <tr>
            <td  style="width:210px; vertical-align: top;">
                <?php echo $p_inden; ?>๒.  วันที่ ๒ ตุลาคม ๒๕๕๗ 
            </td>
            <td>
                -  เวลา ๑๓.๐๐ น. รายงานตัวเพื่อเข้ารับการสอบสัมภาษณ์ ณ ห้องประชุมงานบริการ<br>
                การศึกษา ชั้น ๓ อาคารคุณากร คณะแพทยศาสตร์ มธ.ศูนย์รังสิต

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
                งานบริการการศึกษา โทรศัพท์ ๐๒-๙๒๖๙๖๗๘-๙ 
                โทรสาร ๐๒-๙๒๖๙๖๗๖
                ในวันและเวลาราชการ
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
                    (ผู้ช่วยศาสตราจารย์ นายแพทย์พิศิษฐ วัฒนเรืองโกวิท)<br>
                    รองคณบดีฝ่ายวิชาการ<br>
                    ปฎิบัติราชการแทนคณบดีคณะแพทยศาสตร์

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

