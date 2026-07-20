
<page style="font-family:thsarabun;font-size: 20px;line-height: 150%;"  backtop="7mm" backbottom="7mm" backleft="20mm" backright="15mm">
    <div style="text-align: center">
        <img src="images/rcopt.jpg" style="width: 100px;">
        <h1>แบบแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน<br>
            สาขาจักษุวิทยา ปีการศึกษา <?php echo $model->year; ?></h1>
    </div>
    <div style="text-align: left">
        <h2>ก. ชื่อ-สกุลผู้สมัคร</h2>

        <table style="width: 100%; vertical-align: top;" >
            <tr>
                <td style="width: 70%; vertical-align: top;">
                    <?php
                    $date = new DateTime($model->brdt);

                    echo '<b>' . $model->getAttributeLabel('id') . '</b> ' . $model->year . str_pad($model->id, 4, "0", STR_PAD_LEFT);
                    echo ' <b>' . $model->getAttributeLabel('crdt') . '</b> ' . Thaidate::setDateFormat(date('Y-m-d', strtotime($model->crdt)), 2) . '<br>';
                    echo ' <b>ชื่อ-สกุล</b> ' . $model->tite . ' ' . $model->frnm . ' ' . $model->lsnm . '<br>'
                    . ' <b>ชื่อ-สกุล (ภาษาอังกฤษ)</b> ' . $model->fren . ' ' . $model->lsen . '<br>'
                    . '<b>' . $model->getAttributeLabel('brdt') . '</b> ' . Thaidate::setDateFormat( $date->format('Y-m-d'), 2) . ' <b>' . $model->getAttributeLabel('onti') . '</b> ' . $model->onti . ' <b>' . $model->getAttributeLabel('nati') . '</b> ' . $model->nati . '<br>'
                    . '<b>' . $model->getAttributeLabel('ctzn') . '</b> ' . $model->ctzn;
                    ?>
                </td>
                <td style="width: 30%; vertical-align: top; text-align: center">
                    <?php
                    ?>
                    <img src="images/admission/<?php echo $model->pict; ?>" style="width: 120px;">
                </td>
            </tr>

        </table>

        <h2>ข. ที่อยู่ของผู้สมัครที่สามารถติดต่อได้รวดเร็ว</h2>
        <?php
        echo ' <b>' . $model->getAttributeLabel('addr') . '</b> ' . $model->addr
        . ' <b>' . $model->getAttributeLabel('amoo') . '</b> ' . $model->amoo
        . ' <b>' . $model->getAttributeLabel('asoi') . '</b> ' . $model->asoi
        . ' <b>' . $model->getAttributeLabel('road') . '</b> ' . $model->road
        . ' <b>' . $model->getAttributeLabel('tumb') . '</b> ' . $model->tumb
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('ampr') . '</b> ' . $model->ampr
        . ' <b>' . $model->getAttributeLabel('cmcom010_id') . '</b> ' . $model->cmcom010->name
        . ' <b>' . $model->getAttributeLabel('zip') . '</b> ' . $model->zip
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('phon') . '</b> ' . $model->phon
        . ' <b>' . $model->getAttributeLabel('mobl') . '</b> ' . $model->mobl
        . ' <b>' . $model->getAttributeLabel('emal') . '</b> ' . $model->emal;
        ?>

        <h2>ค. ชื่อสถาบันฝึกอบรมที่ต้องการสมัครเข้าคัดเลือกเป็นแพทย์ประจำบ้าน</h2>
        <?php
        echo $model->uredu012->name . '<br>';
        echo $model->uredu0121->name . '<br>';
        echo $model->uredu0122->name . '<br>';
        ?>

        <h2>ง. คุณวุฒิทางการศึกษา</h2>
        <?php
        echo '<b>' . $model->getAttributeLabel('uredu011_id') . '</b> ' . $model->uredu011->name
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('gdyr') . '</b> ' . $model->gdyr
        . ' <b>' . $model->getAttributeLabel('grad') . '</b> ' . $model->grad;
        ?>
    </div>

    <page_footer>
        <hr style="border:0.5px; color: silver">
        <table style="width: 100%;text-align: left">
            <tr style="width: 100%;">
                <td style="width: 80%;font-size: 12px;color:#4d4d4d">
                    Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b>
                </td>
                <td style="width: 20%;text-align: right">
                    Date :&nbsp;<?php echo date('Y-m-d'); ?>
                </td>
            </tr>
        </table>
    </page_footer>
</page>
<page style="font-family:thsarabun;font-size: 20px;line-height: 150%;"  backtop="7mm" backbottom="7mm" backleft="20mm" backright="15mm">

    <div style="text-align: left">
        <h2>จ. ประสบการณ์การสมัคร/ การฝึกอบรมแพทย์ประจำบ้าน</h2>
        <?php
        $durj = $model->durj;
        if ($durj == '')
            $durj = ' - ';

        $duat = $model->duat;
        if ($duat == '')
            $duat = ' - ';

        echo '&bull; <b>' . $model->getAttributeLabel('urjt') . '</b> ' . $model->urjt
        . '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
        . $model->getAttributeLabel('durj') . ' ' . $durj
        . '<br>'
        . '&bull; <b>' . $model->getAttributeLabel('uatn') . '</b> ' . $model->uatn
        . '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
        . $model->getAttributeLabel('duat') . ' ' . $duat;
        ?>

        <h2>ฉ. ประสบการณ์การปฏิบัติงานหลังได้รับใบอนุญาตเป็นผู้ประกอบวิชาชีพเวชกรรม /ภาระการชดใช้ทุน</h2>
        <?php
        $spyr = $model->spyr;
        if ($spyr == '')
            $spyr = ' - ';

        echo '&bull; <b>' . $model->getAttributeLabel('ehos') . '</b> ' . $model->ehos
        . '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
        . ' <b>' . $model->getAttributeLabel('esdt') . '</b> ' . $model->esdt
        . ' <b>' . $model->getAttributeLabel('eedt') . '</b> ' . $model->eedt
        . '<br>';
        echo '&bull; <b>' . $model->getAttributeLabel('spay') . '</b> <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $model->spay
        . '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
        . $model->getAttributeLabel('spyr') . $spyr
        . '<br>'
        . '&bull; <b>' . $model->getAttributeLabel('lnyr') . '</b> ' . $model->lnyr
        . '<br>'
        . '&bull; <b>' . $model->getAttributeLabel('wkpl') . '</b> ' . $model->wkpl . '<br>';
        ?>

        &bull; <b>รายชื่อผู้ที่สามารถให้ข้อมูลการปฏิบัติงานของผู้สมัคร จำนวน 2 คน <br>&nbsp;&nbsp;(ขอให้เป็นผู้บังคับบัญชา และ/หรือ ผู้ที่เคยปฏิบัติงานใกล้ชิด)</b><br>

        <?php
        echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1. <b>' . $model->getAttributeLabel('cfnm1') . '</b> ' . $model->cfnm1
        . ' <b>' . $model->getAttributeLabel('clnm1') . '</b> ' . $model->clnm1
        . ' <b>' . $model->getAttributeLabel('cpos1') . '</b> ' . $model->cpos1
        . '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
        . ' <b>' . $model->getAttributeLabel('cadr1') . '</b> ' . $model->cadr1
        . ' <b>' . $model->getAttributeLabel('cphn1') . '</b> ' . $model->cphn1
        . '<br>';

        echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2. <b>' . $model->getAttributeLabel('cfnm2') . '</b> ' . $model->cfnm2
        . ' <b>' . $model->getAttributeLabel('clnm2') . '</b> ' . $model->clnm2
        . ' <b>' . $model->getAttributeLabel('cpos2') . '</b> ' . $model->cpos2
        . '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
        . ' <b>' . $model->getAttributeLabel('cadr2') . '</b> ' . $model->cadr2
        . ' <b>' . $model->getAttributeLabel('cphn2') . '</b> ' . $model->cphn2;
        ?>
        <h2>ช. สิทธิ์ในการสมัคร</h2>
        <?php
        $apos = $model->apos;
        if ($apos == '')
            $apos = ' - ';
        echo ' <b>' . $model->getAttributeLabel('affi') . '</b> ' . $model->affi
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('hosp') . '</b> ' . $model->hosp
        . ' <b>' . $model->getAttributeLabel('apos') . '</b> ' . $apos;
        ?>
    </div>
    <page_footer>
        <hr style="border:0.5px; color: silver">
        <table style="width: 100%;text-align: left">
            <tr style="width: 100%;">
                <td style="width: 80%;font-size: 12px;color:#4d4d4d">
                    Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b>
                </td>
                <td style="width: 20%;text-align: right">
                    Date :&nbsp;<?php echo date('Y-m-d'); ?>
                </td>
            </tr>
        </table>
    </page_footer>
</page>
<page style="font-family:thsarabun;font-size: 20px;line-height: 150%;"  backtop="7mm" backbottom="7mm" backleft="20mm" backright="15mm">
    <div style="text-align: left">            
        <h2>ซ. เอกสารหลักฐาน</h2>
        <?php
        echo '<b>' . $model->getAttributeLabel('trns') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->trns . '" target="_blank">' . $model->trns . '</a>'
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('lncs') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->lncs . '" target="_blank">' . $model->lncs . '</a>'
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('cert') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->cert . '" target="_blank">' . $model->cert . '</a>'
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('ackl') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->ackl . '" target="_blank">' . $model->ackl . '</a>'
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('renm') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->renm . '" target="_blank">' . $model->renm . '</a>'
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('ocer') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->ocer . '" target="_blank">' . $model->ocer . '</a>'
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('idcp') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->idcp . '" target="_blank">' . $model->idcp . '</a>'
        . '<br>'
        . ' <b>' . $model->getAttributeLabel('chnm') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->chnm . '" target="_blank">' . $model->chnm . '</a>'
        ;
        ?>
    </div>
    <div style="text-align: left">    
        <h2>ฌ. ค่าธรรมเนียมในการยื่นใบสมัคร/แบบคำขอ</h2>
        <?php
        echo '<b>' . $model->getAttributeLabel('tslp') . '</b> <a href="http://www.rcopt.org/images/admission/' . $model->tslp . '" target="_blank">' . $model->tslp . '</a>';
        ?>
     </div>   
    <page_footer>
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
