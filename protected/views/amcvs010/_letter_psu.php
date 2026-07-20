<?php
$attach_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$p_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
?>
<page style="font-family:thsarabun; font-size: 20px; line-height: 150%;"  backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/psu-logo.png" style="width: 100px;">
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
                ภาควิชาจักษุวิทยา คณะแพทยศาสตร์<br>
                มหาวิทยาลัยสงขลานครินทร์ <br>
                อ.หาดใหญ่ จ. สงขลา ๙๐๑๑๐<br>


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
    <?php echo $attach_inden; ?>ภาควิชาจักษุวิทยา คณะแพทยศาสตร์ มหาวิทยาลัยสงขลานครินทร์  ขอขอบคุณท่านที่ให้ความสนใจและยื่น 
    แบบแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน 
    สาขาจักษุวิทยา ประจำปีการศึกษา ๒๕๕๘  ผ่านระบบ online ของราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย  
    ทั้งนี้สถาบันขอแจ้งกำหนดการสอบสัมภาษณ์ ในวันพฤหัสบดีที่ ๒ ตุลาคม ๒๕๕๗  ให้ท่านทราบดังนี้
    <table style="width: 80%">
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>๑.	เวลา ๑๒.๐๐ น.  
            </td>
            <td style="width: 99%">
                รายงานตัว ณ ห้องธุรการ ชั้น ๔ ภาควิชาจักษุวิทยา คณะแพทยศาสตร์ 

            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>๒.	เวลา ๑๒.๓๐ น. 
            </td>
            <td>
                ผู้สมัครพร้อมกัน ณ ห้องประชุมกลาง ภาควิชาจักษุวิทยา
            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>๓.	เวลา ๑๓.๐๐ น. 
            </td>
            <td>
                เริ่มสอบสัมภาษณ์ 

            </td>
        </tr>
    </table>
    <table style="width: 80%">
        <tr>
            <td  style="width: 60px; vertical-align: top;">
                <?php echo $p_inden; ?>
            </td>
            <td>
                หากมีการเปลี่ยนแปลงหรือข้อสงสัยประการใด ท่านสามารถสอบถามข้อมูลเพิ่มเติมได้ที่ภาควิชา
จักษุวิทยา คณะแพทยศาสตร์ มหาวิทยาลัยสงขลานครินทร์ โทร. ๐๗๔-๔๕๑๓๘๐ ในวันและเวลาราชการ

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
                    (ผู้ช่วยศาสตราจารย์นายแพทย์ธวัช  ตันติสารศาสน์)<br>
หัวหน้าภาควิชาจักษุวิทยา <br>
คณะแพทศาสตร์ มหาวิทยาลัยสงขลานครินทร์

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

