<?php
$attach_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
$p_inden = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
?>
<page style="font-family:thsarabun; font-size: 20px; line-height: 150%;"  backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/chula-logo.png" style="width: 100px;">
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
                ภาควิชาจักษุวิทยา คณะแพทยศาสตร์ จุฬาลงกรณ์มหาวิทยาลัย<br>
                ถนนพระราม 4 ปทุมวัน กรุงเทพฯ 10330 <br>
                โทร. 022564142
                0843336886, โทรสาร 022528290<br>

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
    <?php echo $attach_inden; ?>ตามที่ท่านได้สมัครเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา ภาควิชา จักษุวิทยา
                คณะแพทยศาสตร์ จุฬาลงกรณ์มหาวิทยาลัย ประจำปีการศึกษา 2558 ผ่านระบบ online ของราชวิทยาลัย
                จักษุแพทย์แห่ประเทศไทย แล้วนั้น<br>
    <?php echo $attach_inden; ?>ภาควิชาจักษุวิทยา มีความยินดีเป็นอย่างยิ่ง และขอแจ้งกาหนดการสอบสัมภาษณ์ ในวันพฤหัสบดีที่
                2 ตุลาคม 2557 ดังต่อไปนี้
                <table style="width: 80%">
                    <tr>
                        <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>1.	เวลา  12.00 น.
            </td>
            <td style="width: 99%">
                รายงานตัว ณ ห้องธุรการ ภาควิชาจักษุวิทยา ชั้นล่าง ตึกจุมภฏพงษ์บริพัตร<br>
                เพื่อตรวจตาคัดกรอง

            </td>
        </tr>
        <tr>
            <td  style="width: 170px; vertical-align: top;">
                <?php echo $p_inden; ?>2.	เวลา  13.00 น.
            </td>
            <td>
                เริ่มสอบสัมภาษณ์ (ใช้เวลาสัมภาษณ์ประมาณ 10 นาทีต่อท่าน) โดยจะทาการสอบ <br>
                สัมภาษณ์ผู้ที่มีสังกัดก่อน หากผู้สมัครท่านใดมีข้อสงสัยประการใด <br>
                สามารถติดต่อสอบถามข้อมูลเพิ่มเติม ที่ภาควิชาจักษุวิทยา <br>
                โทรศัพท์ 022564142, 0843336886 โทรสาร 02 2528290 <br>
                (คุณชลอ ชัยวิเศษ) ในวัน และเวลาราชการ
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
                    <img src="images/chula-sign.png" style="width: 100px;"><br>
                    (รองศาสตราจารย์ นายแพทย์ปริญญ์ โรจนพงศ์พันธุ์)<br>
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

