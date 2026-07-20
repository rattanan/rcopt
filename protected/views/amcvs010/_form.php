<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'amcvs010-form',
    'enableAjaxValidation' => true,
//    'type' => 'horizontal',
    'htmlOptions' => array(
        'enctype' => 'multipart/form-data',
        'onsubmit' => 'javascript:disableBeforeUnload();',
    ),
        ));
for ($i = 1; $i <= 31; $i++) {
    $day[str_pad($i, 2, '0', STR_PAD_LEFT)] = str_pad($i, 2, '0', STR_PAD_LEFT);
}
for ($i = 1; $i <= 12; $i++) {
    $month[str_pad($i, 2, "0", STR_PAD_LEFT)] = substr(date('F', mktime(0, 0, 0, $i, 10)), 0, 3);
}
for ($i = 1950; $i <= date('Y'); $i++) {
    $year[$i] = $i + 543;
}
?>


<?php echo $form->errorSummary($model); ?>

<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>ก. ชื่อ-สกุลผู้สมัคร</legend>
            <div class="row-fluid">
                <div class="span6">
                    <?php echo $form->fileFieldRow($model, 'pict', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .png, .jpg, .gif ขนาดไม่เกิน 5MB')); ?>

                    <?php
                    $listData = Helpers::enumItem($model, 'tite');
                    echo $form->dropDownListRow($model, 'tite', $listData, array('prompt' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();',));
                    ?>

                    <?php echo $form->textFieldRow($model, 'frnm', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'lsnm', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'fren', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'lsen', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                </div>
                <div class="span6">
                    <?php
                    if ($model->brdt <> '') {
                        $sday = date('d', strtotime($model->brdt));
                        $smonth = str_pad(date('n', strtotime($model->brdt)), 2, "0", STR_PAD_LEFT);
                        $syear = date('Y', strtotime($model->brdt));
                    }
                    echo '<label>' . $model->getattributelabel('brdt') . '<font color="red"> *</font></label>';
                    echo '<div class="row-fluid">';
                    echo CHtml::dropDownList('brdt_day', $sday, $day, array(
                        'empty' => '- Day -',
                        'class' => 'input-small',
                        'onchange' => 'javascript:enableBeforeUnload();',
                    )) . ' ';
                    echo CHtml::dropDownList('brdt_month', $smonth, $month, array(
                        'empty' => '- Month--',
                        'class' => 'input-small',
                        'onchange' => 'javascript:enableBeforeUnload();',
                    )) . ' ';
                    echo CHtml::dropDownList('brdt_year', $syear, $year, array(
                        'empty' => '- Year -',
                        'class' => 'input-small',
                        'onchange' => 'javascript:enableBeforeUnload();',
                    )) . ' ';
                    echo '</div>';
                    ?>


                    <?php echo $form->textFieldRow($model, 'onti', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'nati', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'ctzn', array('maxlength' => 13, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                </div>
            </div>
        </fieldset>
        <fieldset>
            <legend>ข. ที่อยู่ของผู้สมัครที่สามารถติดต่อได้รวดเร็ว</legend>
            <div class="row-fluid">
                <div class="span6">
                    <?php echo $form->textFieldRow($model, 'addr', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'amoo', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'asoi', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'road', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'tumb', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'ampr', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                </div>
                <div class="span6">
                    <?php
                    $list = CHtml::listData(Cmcom010::model()->findAll(), 'id', 'name');
                    echo $form->DropDownListRow($model, 'cmcom010_id', $list, array('empty' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();'));
                    ?>
                    <?php echo $form->textFieldRow($model, 'zip', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'phon', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'mobl', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->textFieldRow($model, 'emal', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                </div>
            </div>
        </fieldset>
        <fieldset>
            <legend>ค. ชื่อสถาบันฝึกอบรมที่ต้องการสมัครเข้าคัดเลือกเป็นแพทย์ประจำบ้าน (สมัครได้เพียง 3 แห่งเท่านั้น)</legend>
            <div class="row-fluid">
                <div class="span4">
                    <?php
                    $criteria = new CDbCriteria();
                    $criteria->condition = "name <> 'อื่น ๆ'";
//                    $criteria->order = "name ASC";
                    $list = CHtml::listData(Uredu012::model()->findAll($criteria), 'id', 'name');
                    echo $form->DropDownListRow($model, 'uredu012_id', $list, array(
                        'empty' => '--Select--',
                        'onchange' => 'javascript:enableBeforeUnload();',
                    ));
                    ?>

                </div>
                <div class="span4">
                    <?php
                    echo $form->DropDownListRow($model, 'uredu0121_id', $list, array(
                        'empty' => '--Select--',
                        'onchange' => 'javascript:enableBeforeUnload();',
                    ));
                    ?>

                </div>
                <div class="span4">
                    <?php
                    echo $form->DropDownListRow($model, 'uredu0122_id', $list, array(
                        'empty' => '--Select--',
                        'onchange' => 'javascript:enableBeforeUnload();',
                    ));
                    ?>

                </div>

            </div>
        </fieldset>
        <fieldset>
            <legend>ง. คุณวุฒิทางการศึกษา</legend>
            <div class="row-fluid">
                <div class="span6">
                    <?php
                    $list = CHtml::listData(Uredu011::model()->findAll(), 'id', 'name');
                    echo $form->DropDownListRow($model, 'uredu011_id', $list, array(
                        'empty' => '--Select--',
                        'onchange' => 'javascript:enableBeforeUnload();',
                        'ajax' => array(
                            'type' => 'POST',
                            'url' => CController::createUrl('Amcvs010/getOtherInsititute'),
                            'update' => '#oins'
                        )
                    ));
                    ?>
                    <div id="oins">
                        <?php
                        if ($model->oins <> '') {
                            echo $form->textFieldRow($model, 'oins', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));
                        }
                        ?>
                    </div>
                    <?php echo $form->textFieldRow($model, 'gdyr', array('maxlength' => 4, 'onchange' => 'javascript:enableBeforeUnload();')); ?>
                </div>
                <div class="span6">
                    <?php echo $form->textFieldRow($model, 'grad', array('maxlength' => 4, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                </div>

            </div>
        </fieldset>
        <fieldset>
            <legend>จ. ประสบการณ์การสมัคร/ การฝึกอบรมแพทย์ประจำบ้าน</legend>
            <div class="row-fluid">
                <div class="span12">
                    <?php
                    $listData = Helpers::enumItem($model, 'urjt');
                    echo $form->radiobuttonListInlineRow($model, 'urjt', $listData, array(
                        'onclick' => CHtml::ajax(array(
                            "type" => "POST",
                            "url" => array("Amcvs010/getDurj"),
                            "update" => "#durj"
                        )),
                    ));
                    ?>
                    <div id="durj">
                        <?php
                        if ($model->durj <> '') {
                            echo $form->textFieldRow($model, 'durj', array('maxlength' => 255, 'onchange' => 'javascript:enableBeforeUnload();'));
                        }
                        ?>
                    </div>


                    <?php
                    $listData = Helpers::enumItem($model, 'uatn');
                    echo $form->radiobuttonListInlineRow($model, 'uatn', $listData, array(
                        'onchange' => 'javascript:enableBeforeUnload();',
                        'onclick' => CHtml::ajax(array(
                            "type" => "POST",
                            "url" => array("Amcvs010/getDuat"),
                            "update" => "#duat"
                        )),
                    ));
                    ?>
                    <div id="duat">
                        <?php
                        if ($model->duat <> '') {
                            echo $form->textFieldRow($model, 'duat', array('maxlength' => 255, 'onchange' => 'javascript:enableBeforeUnload();'));
                        }
                        ?>
                    </div>

                </div>
            </div>
        </fieldset>
        <fieldset>
            <legend>ฉ. ประสบการณ์การปฏิบัติงานหลังได้รับใบอนุญาตเป็นผู้ประกอบวิชาชีพเวชกรรม/ภาระการชดใช้ทุน</legend>
            <div class="row-fluid">
                <div class="span6">
                    <?php echo $form->textFieldRow($model, 'ehos', array('maxlength' => 255)); ?>
                    <?php
                    if (isset($model->esdt)) {
                        $esdt = explode('/', $model->esdt);
                    }
                    if (isset($model->eedt)) {
                        if ($model->eedt <> 'ปัจจุบัน') {
                            $eedt = explode('/', $model->eedt);
                        } else {
                            $eedt[0] = '';
                            $eedt[1] = 'ปัจจุบัน';
                        }
                    }

                    echo '<label>' . $model->getattributelabel('esdt') . '</label>';
                    echo '<div class="row-fluid">';
                    echo CHtml::dropDownList('esdty', $esdt[1], $year, array(
                        'empty' => '- Year -',
                        'onchange' => 'javascript:enableBeforeUnload();',
                        'class' => 'input-small',
                    )) . ' ';
                    echo CHtml::dropDownList('esdtm', $esdt[0], $month, array(
                        'empty' => '- Month -',
                        'onchange' => 'javascript:enableBeforeUnload();',
                        'class' => 'input-small',
                    ));
                    echo '</div>';

                    $year['ปัจจุบัน'] = 'ปัจจุบัน';

                    echo '<label>' . $model->getattributelabel('eedt') . '</label>';
                    echo '<div class="row-fluid">';
                    echo CHtml::dropDownList('eedty', $eedt[1], $year, array(
                        'empty' => '- Year -',
                        'onchange' => 'javascript:enableBeforeUnload();',
                        'class' => 'input-small',
                    )) . ' ';
                    echo CHtml::dropDownList('eedtm', $eedt[0], $month, array(
                        'empty' => '- Month -',
                        'onchange' => 'javascript:enableBeforeUnload();',
                        'class' => 'input-small',
                    ));
                    echo '</div>';
                    ?>

                    <?php echo $form->textFieldRow($model, 'wkpl', array('maxlength' => 255)); ?>
                </div>
                <div class="span6">
                    <?php echo $form->labelEx($model, 'spay', array('class' => 'control-label')); ?>
                    <div class="row-fluid">
                        <div class="span6">
                            <?php
                            $listData = Helpers::enumItem($model, 'spay');
                            echo $form->radiobuttonList($model, 'spay', $listData, array(
                                'onchange' => 'javascript:enableBeforeUnload();',
                                'onclick' => CHtml::ajax(array(
                                    "type" => "POST",
                                    "url" => array("Amcvs010/getSpyr"),
                                    "update" => "#spyr"
                                )),
                            ));
                            ?>
                        </div>
                        <div class="span6">
                            <div id="spyr">
                                <?php
                                $readonly = 'true';
                                if ($model->spyr <> '') {
                                    $readonly = 'false';
                                }
                                echo $form->textFieldRow($model, 'spyr', array(
                                    'maxlength' => 1,
                                    'onchange' => 'javascript:enableBeforeUnload();',
                                    'readonly' => $readonly,
                                ));
                                ?>
                            </div>
                        </div>
                    </div>

                    <?php echo $form->error($model, 'spay'); ?>



                    <?php echo $form->textFieldRow($model, 'lnyr', array('maxlength' => 2)); ?>
                </div>
            </div>
            <div class="row-fluid">
                <h5>รายชื่อผู้ที่สามารถให้ข้อมูลการปฏิบัติงานของผู้สมัคร จำนวน 2 คน (ขอให้เป็นผู้บังคับบัญชา และ/หรือ ผู้ที่เคยปฏิบัติงานใกล้ชิด)</h5>
                <hr>
            </div>

            <div class="row-fluid">
                <div class="span6">
                    <?php echo $form->textFieldRow($model, 'cfnm1', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'clnm1', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'cpos1', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                </div>
                <div class="span6">
                    <?php echo $form->textFieldRow($model, 'cadr1', array('maxlength' => 255, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'cphn1', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                </div>

            </div>
            <hr>
            <div class="row-fluid">
                <div class="span6">
                    <?php echo $form->textFieldRow($model, 'cfnm2', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'clnm2', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'cpos2', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                </div>
                <div class="span6">
                    <?php echo $form->textFieldRow($model, 'cadr2', array('maxlength' => 255, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->textFieldRow($model, 'cphn2', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                </div>
            </div>




        </fieldset>
        <fieldset>
            <legend>ช. สิทธิ์ในการสมัคร</legend>
            <div class="row-fluid">
                <div class="span12">
                    <?php
                    $listData = Helpers::enumItem($model, 'affi');
                    echo $form->radiobuttonListInlineRow($model, 'affi', $listData, array(
                        'onchange' => 'javascript:enableBeforeUnload();',
                        'onclick' => CHtml::ajax(array(
                            "type" => "POST",
                            "url" => array("Amcvs010/getAffil"),
                            "update" => "#hosp"
                        )),
                    ));
                    ?>
                    <div id="hosp">
                        <?php
                        if ($model->affi == 'มีต้นสังกัด') {
                            echo $form->textFieldRow($model, 'hosp', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));
                            echo $form->textFieldRow($model, 'apos', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));
                        }
                        ?>
                    </div>
                </div>
            </div>
        </fieldset>
        <fieldset>
            <legend>ซ. เอกสารหลักฐาน ต้องสแกนเป็นไฟล์ pdf  ที่มีความละเอียดไม่ต่ำกว่า 300 dpi  </legend>

            <div class="row-fluid">
                <div class="span6">
                    <?php echo $form->fileFieldRow($model, 'trns', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->fileFieldRow($model, 'lncs', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->fileFieldRow($model, 'cert', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->fileFieldRow($model, 'ackl', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                </div>
                <div class="span6">
                    <?php echo $form->fileFieldRow($model, 'renm', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                    <?php echo $form->fileFieldRow($model, 'ocer', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->fileFieldRow($model, 'idcp', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <?php echo $form->fileFieldRow($model, 'chnm', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>

                </div>
            </div>
        </fieldset>
        <fieldset>
            <legend>ฌ.   ค่าธรรมเนียมในการยื่นใบสมัคร/แบบคำขอ</legend>
            <div class="row-fluid">
                <div class="span12">
                    <?php echo $form->fileFieldRow($model, 'tslp', array('maxlength' => 45, 'hint' => 'เฉพาะไฟล์ .pdf ขนาดไม่เกิน 5MB', 'onchange' => 'javascript:enableBeforeUnload();',)); ?>
                    <div class="mute">ค่าธรรมเนียมการยื่นใบสมัคร/แบบคำขอ จำนวน 700 บาท (เจ็ดร้อยบาทถ้วน)<br>
-  โอนเข้าบัญชี “ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย” ธนาคารกสิกรไทย สาขาเพชรบุรีตัดใหม่ บัญชีออมทรัพย์ เลขที่ 028 -2-00851 -5 </div>
                </div>
            </div>
        </fieldset>

        <?php
        if (!Yii::app()->user->isGuest)
            $uredu012 = Yii::app()->getModule('user')->user()->profile->getAttribute('uredu012_id');
        if ($uredu012 > 0 or Yii::app()->getModule('user')->isAdmin()) {
            ?>
            <fieldset>
                <legend>ผลการสอบ</legend>
                <div class="row-fluid">
                    <div class="span12">
                        <?php
                        $listData = Helpers::enumItem($model, 'resu1');
                        echo $form->radiobuttonListInlineRow($model, 'resu1', $listData);
                        ?>
                        <?php
                        $listData = Helpers::enumItem($model, 'resu2');
                        echo $form->radiobuttonListInlineRow($model, 'resu2', $listData);
                        ?>
                        <?php
                        $listData = Helpers::enumItem($model, 'resu3');
                        echo $form->radiobuttonListInlineRow($model, 'resu3', $listData);
                        ?>

                    </div>
                </div>
            </fieldset>
            <?php
        }
        ?>

        <?php echo $form->hiddenField($model, 'year'); ?>

        <?php
        if ($model->isNewRecord) {
            $model->crdt = date('Y-m-d H:i');
            echo $form->hiddenField($model, 'crdt');
        }
        ?>

    </div>
</div>
<div class="btn-toolbar" align="center">
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'buttonType' => 'submit',
        'type' => 'success',
        'size' => 'large',
        'label' => 'Submit',
        'icon' => 'icon-white icon-check',
    ));
    $this->widget('bootstrap.widgets.TbButton', array(
        'buttonType' => 'submit',
        'label' => 'Cancel',
        'size' => 'large',
        'htmlOptions' => array(
            'rel' => 'tooltip',
            'title' => 'Close',
            'data-container' => 'body',
            'data-toggle' => 'modal',
            'data-target' => '#ConfirmModal',
        ),
        'icon' => 'icon-off',
        'url' => '?r=Amsum010/sum'
    ));
    ?>
</div>

<?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ConfirmModal')); ?>

<div class='modal-header'>
    <a class='close' data-dismiss='modal'>&times;</a>
    <h4>Confirmation</h4>
</div>

<div class='modal-body' style='height:100px'>
    <p>Are you sure to close this form? Your unsaved data maybe lost.</p>
</div>

<div class='modal-footer'>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'buttonType' => 'submit',
        'type' => 'success',
        'label' => 'Submit',
        'icon' => 'icon-white icon-check',
    ));
    ?>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '?r=Amsum010/sum',
        'icon' => 'icon-off',
    ));
    ?>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Cancel',
        'url' => '#',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    ));
    ?>
</div>
<?php $this->endWidget(); ?>
<?php $this->endWidget(); ?>
