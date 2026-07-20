<?php
$attach_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$p_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
?>
<page style="font-family:thsarabun; font-size: 20px; line-height: 150%;"  backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/kku-logo.jpg" style="width: 100px;">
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
                มหาวิทยาลัยขอนแก่น 40002<br>
                โทรศัพท์ 043-363010, 043-363011<br>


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
    <?php echo $attach_inden; ?>ภาควิชาจักษุวิทยา  คณะแพทยศาสตร์  มหาวิทยาลัยขอนแก่น   ขอขอบคุณท่านที่ให้ความสนใจและยื่น 
    แบบแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน 
    สาขาจักษุวิทยา ประจำปีการศึกษา 2558 ผ่านระบบ online ของราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย  
    ทั้งนี้สถาบันขอแจ้งกำหนดการสอบสัมภาษณ์ ในวันพฤหัสบดีที่   2  ตุลาคม  2557 ให้ท่านทราบดังนี้
    <table style="width: 80%">
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>1.	เวลา  11.00 น. 
            </td>
            <td style="width: 99%">
                ผู้สมัครให้ไปตรวจตาที่หน่วยตรวจทางจักษุวิทยา<br>
                ตึกผู้ป่วยนอกชั้น 1 
                โรงพยาบาลศรีนครินทร์

            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>2.	เวลา  12.00 น.
            </td>
            <td>
                รายงานตัว  ณ ภาควิชาจักษุวิทยา ชั้น 3 อาคาร 89 พรรษาสมเด็จย่า 
            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>3.	เวลา  12.30 น.
            </td>
            <td>
                ผู้สมัครมาพร้อมกัน  ณ  ภาควิชาจักษุวิทยา

            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>4.	เวลา  13.00 น.
            </td>
            <td>
                เริ่มสัมภาษณ์  (ใช้เวลาสัมภาษณ์ 8 นาที/คน โดยประมาณ) <br>
                ลำดับการสอบสัมภาษณ์ใช้วิธีจับฉลาก  หากผู้สมัครท่านใดที่มาจากต่างจังหวัด<br>
                และต้องเดินทางกลับเร็ว กรุณาแจ้งหลังจากจับฉลากเสร็จแล้ว

            </td>
        </tr>
    </table>
    <table style="width: 80%">
        <tr>
            <td  style="width: 60px; vertical-align: top;">
                <?php echo $p_inden; ?>5.
            </td>
            <td>
                หากมีการเปลี่ยนแปลงหรือข้อสงสัยประการใด ท่านสามารถสอบถามข้อมูลเพิ่มเติมได้ที่ 
                ฝ่ายการศึกษาภาควิชาจักษุวิทยา  เบอร์โทรศัพท์ 043-363010 หรือ 043-363011  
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
                    (รองศาสตราจารย์โอฬาร  สุวรรณอภิชน)<br>
                    หัวหน้าภาควิชาจักษุวิทยา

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

