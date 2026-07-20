<?php
$attach_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$p_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
?>
<page style="font-family:thsarabun; font-size: 20px; line-height: 150%;"  backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/cmu-logo.jpg" style="width: 100px;">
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
               ภาควิชาจักษุวิทยา คณะแพทยศาสตร์ <br>
               มหาวิทยาลัยเชียงใหม่ 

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
<?php echo $attach_inden; ?>ภาควิชาจักษุวิทยา คณะแพทยศาสตร์ มหาวิทยาลัยเชียงใหม่ ขอขอบคุณท่านที่ให้ความสนใจและยื่น 
แบบแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน 
    สาขาจักษุวิทยา ประจำปีการศึกษา 2558 ผ่านระบบ online ของราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย  
    ทั้งนี้สถาบันขอแจ้งกำหนดการสอบสัมภาษณ์ ในวันพฤหัสบดีที่   2  ตุลาคม  2557  ให้ท่านทราบดังนี้
    <table style="width: 80%">
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>1.	เวลา  12.30 น. 
            </td>
            <td style="width: 99%">
                รายงานตัว ณ ห้องสำนักงานภาควิชาจักษุวิทยา ชั้น 9 อาคารสุจิณโณ 

            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>2.	เวลา  13.00 น.
            </td>
            <td>
                เริ่มสัมภาษณ์ (ใช้เวลาสัมภาษณ์ประมาณ 10 – 15 นาทีต่อคน) <br>
                ลำดับการสัมภาษณ์จะเรียงตามลำดับการยื่นเอกสารใบสมัคร <br>
                หากผู้สมัครท่านใดที่มาจากต่างจังหวัด และต้องการเดินทางกลับเร็วกรุณาแจ้งที่ภาควิชาฯ <br>
                ก่อนการเริ่มสัมภาษณ์
            </td>
        </tr>
       
        </table>
        <table style="width: 80%">
            <tr>
            <td  style="width: 60px; vertical-align: top;">
                <?php echo $p_inden; ?>3.
            </td>
            <td>
               ผู้สมัครท่านใดยังไม่ได้ตรวจตา ให้ไปตรวจตาที่หน่วยตรวจตาผู้ป่วยนอก ชั้น 7 อาคารศรีพัฒน์ 
                ตั้งแต่เวลา 09.00 น. และนำเอกสารการตรวจมายื่นที่ภาควิชาฯ ก่อนเริ่มสัมภาษณ์
            </td>
        </tr>
        <tr>
            <td  style="width: 60px; vertical-align: top;">
                <?php echo $p_inden; ?>4.
            </td>
            <td>
                หากมีการเปลี่ยนแปลงหรือข้อสงสัยประการใด ท่านสามารถสอบถามข้อมูลเพิ่มเติมได้ที่
                คุณธัญญารัตน์ ไชยชนะ ภาควิชาจักษุวิทยา หมายเลขโทรศัพท์ 053 945 512 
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
                    <img src="images/cmu-sign.jpg" style="width: 100px;"><br>
                    (รองศาสตราจารย์ นายแพทย์วินัย ชัยดรุณ)<br>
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

