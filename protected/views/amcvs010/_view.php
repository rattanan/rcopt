
<div class="row-fluid">

    <div class="span6">
        <fieldset>
            <legend>ก. ชื่อ-สกุลผู้สมัคร</legend>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    'tite',
                    'frnm',
                    'lsnm',
                    'fren',
                    'lsen',
                    'brdt',
                    'onti',
                    'nati',
                    'ctzn',
                ),
            ));
            ?>
        </fieldset>
    </div>
    <div class="span6">
        <fieldset>
            <legend>ข้อมูลใบสมัคร</legend>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    'id' => array(
                        'name' => 'id',
                        'value' => $model->year . str_pad($model->id, 4, "0", STR_PAD_LEFT)
                    ),
                    'year',
                    'crdt',
                    'pict' => array(
                        'name' => 'pict',
                        'value' => '<a href="images/admission/' . $model->pict . '" target="_blank"><img src="images/admission/' . $model->pict . '" width="150px"></a>',
                        'type' => 'raw'
                    ),
                ),
            ));
            ?>
        </fieldset>
    </div>

</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>ข. ที่อยู่ของผู้สมัครที่สามารถติดต่อได้รวดเร็ว</legend>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    'addr',
                    'amoo',
                    'asoi',
                    'road',
                    'tumb',
                    'ampr',
                    array(
                        'name' => 'cmcom010_id',
                        'value' => $model->cmcom010->name,
                    ),
                    'zip',
                    'phon',
                    'mobl',
                    'emal',
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>ค. ชื่อสถาบันฝึกอบรมที่ต้องการสมัครเข้าคัดเลือกเป็นแพทย์ประจำบ้าน </legend>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    array(
                        'name' => 'uredu012_id',
                        'value' => $model->getRelated('uredu012')->name,
                    ),
                ),
            ));
            ?>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    array(
                        'name' => 'uredu0121_id',
                        'value' => $model->getRelated('uredu0121')->name,
                    ),
                ),
            ));
            ?>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    array(
                        'name' => 'uredu0122_id',
                        'value' => $model->getRelated('uredu0122')->name,
                    ),
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>ง. คุณวุฒิทางการศึกษา</legend>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    array(
                        'name' => 'uredu011_id',
                        'value' => $model->getRelated('uredu011')->name,
                    ),
                    'gdyr',
                    'grad',
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>จ. ประสบการณ์การสมัคร/ การฝึกอบรมแพทย์ประจำบ้าน</legend>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    'urjt',
                    'durj',
                    'uatn',
                    'duat',
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>ฉ. ประสบการณ์การปฏิบัติงานหลังได้รับใบอนุญาตเป็นผู้ประกอบวิชาชีพเวชกรรม/ภาระการชดใช้ทุน</legend>

            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    'ehos',
                    'esdt',
                    'eedt',
                    'spay',
                    'spyr',
                    'lnyr',
                    'wkpl',
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>รายชื่อผู้ที่สามารถให้ข้อมูลการปฏิบัติงานของผู้สมัคร จำนวน 2 คน (ขอให้เป็นผู้บังคับบัญชา และ/หรือ ผู้ที่เคยปฏิบัติงานใกล้ชิด)</legend>
            <div class="row-fluid">
                <div class="span6">
                    <h5>ผู้ให้ข้อมูลคนที่ 1</h5>
                    <?php
                    $this->widget('bootstrap.widgets.TbDetailView', array(
                        'data' => $model,
                        'type' => 'striped bordered hover',
                        'attributes' => array(
                            'cfnm1',
                            'clnm1',
                            'cpos1',
                            'cadr1',
                            'cphn1',
                        ),
                    ));
                    ?>

                </div>
                <div class="span6">
                    <h5>ผู้ให้ข้อมูลคนที่ 2</h5>
                    <?php
                    $this->widget('bootstrap.widgets.TbDetailView', array(
                        'data' => $model,
                        'type' => 'striped bordered hover',
                        'attributes' => array(
                            'cfnm2',
                            'clnm2',
                            'cpos2',
                            'cadr2',
                            'cphn2',
                        ),
                    ));
                    ?>
                </div>
            </div>

        </fieldset>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>ช. สิทธิ์ในการสมัคร</legend>
            <?php
                    $this->widget('bootstrap.widgets.TbDetailView', array(
                        'data' => $model,
                        'type' => 'striped bordered hover',
                        'attributes' => array(
                            'affi',
                            'hosp',
                        ),
                    ));
            ?>
                </fieldset>
            </div>
        </div>
        <div class="row-fluid">
            <div class="span12">
                <fieldset>
                    <legend>ซ. เอกสารหลักฐาน</legend>
                    <div class="row-fluid">
                        <div class="span6">
                    <?php
                    $this->widget('bootstrap.widgets.TbDetailView', array(
                        'data' => $model,
                        'type' => 'striped bordered hover',
                        'attributes' => array(
                            'trns' => array(
                                'name' => 'trns',
                                'value' => '<a href="images/admission/' . $model->trns . '" target="_blank">' . $model->trns . '</a>',
                                'type' => 'raw',
                            ),
                            'lncs' => array(
                                'name' => 'lncs',
                                'value' => '<a href="images/admission/' . $model->lncs . '" target="_blank">' . $model->lncs . '</a>',
                                'type' => 'raw'
                            ),
                            'cert' => array(
                                'name' => 'cert',
                                'value' => '<a href="images/admission/' . $model->cert . '" target="_blank">' . $model->cert . '</a>',
                                'type' => 'raw'
                            ),
                            'ackl' => array(
                                'name' => 'ackl',
                                'value' => '<a href="images/admission/' . $model->ackl . '" target="_blank">' . $model->ackl . '</a>',
                                'type' => 'raw'
                            ),
                        ),
                    ));
                    ?>

                </div>
                <div class="span6">

                    <?php
                    $this->widget('bootstrap.widgets.TbDetailView', array(
                        'data' => $model,
                        'type' => 'striped bordered hover',
                        'attributes' => array(
                            'renm' => array(
                                'name' => 'renm',
                                'value' => '<a href="images/admission/' . $model->renm . '" target="_blank">' . $model->renm . '</a>',
                                'type' => 'raw'
                            ),
                            'ocer' => array(
                                'name' => 'ocer',
                                'value' => '<a href="images/admission/' . $model->ocer . '" target="_blank">' . $model->ocer . '</a>',
                                'type' => 'raw'
                            ),
                            'idcp' => array(
                                'name' => 'idcp',
                                'value' => '<a href="images/admission/' . $model->idcp . '" target="_blank">' . $model->idcp . '</a>',
                                'type' => 'raw'
                            ),
                            'chnm' => array(
                                'name' => 'chnm',
                                'value' => '<a href="images/admission/' . $model->chnm . '" target="_blank">' . $model->chnm . '</a>',
                                'type' => 'raw'
                            ),
                        ),
                    ));
                    ?>
                </div>
            </div>

        </fieldset>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>ฌ.   ค่าธรรมเนียมในการยื่นใบสมัคร/แบบคำขอ</legend>
            <div class="row-fluid">
                <div class="span12">
                    <?php
                    $this->widget('bootstrap.widgets.TbDetailView', array(
                        'data' => $model,
                        'type' => 'striped bordered hover',
                        'attributes' => array(
                            'tslp' => array(
                                'name' => 'tslp',
                                'value' => '<a href="images/admission/' . $model->tslp . '" target="_blank">' . $model->tslp . '</a>',
                                'type' => 'raw'
                            ),
                           
                        ),
                    ));
                    ?>
                </div>
            </div>
        </fieldset>
    </div>
</div>

<?php
if (!Yii::app()->user->isGuest)
                    $uredu012 = Yii::app()->getModule('user')->user()->profile->getAttribute('uredu012_id');
                    if ($uredu012 > 0 or Yii::app()->getModule('user')->isAdmin()) {
?>
                        <div class="row-fluid">
                            <div class="span12">
                                <fieldset>
                                    <legend>ผลการสอบ</legend>
            <?php
                        $this->widget('bootstrap.widgets.TbDetailView', array(
                            'data' => $model,
                            'type' => 'striped bordered hover',
                            'attributes' => array(
                                'resu1',
                                'resu2',
                                'resu3',
                            ),
                        ));
            ?>
                    </fieldset>
                </div>
            </div>
<?php
                    }
?>





