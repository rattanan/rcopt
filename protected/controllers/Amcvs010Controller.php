<?php

class Amcvs010Controller extends Controller {

    /**
     * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
     * using two-column layout. See 'protected/views/layouts/column2.php'.
     */
    public $layout = '//layouts/column2';

    /**
     * @return array action filters
     */
    public function filters() {
        return array(
            'accessControl', // perform access control for CRUD operations
        );
    }

    /**
     * Specifies the access control rules.
     * This method is used by the 'accessControl' filter.
     * @return array access control rules
     */
    public function accessRules() {
        return array(
            array('allow', // allow authenticated user to perform 'create' and 'update' actions
                'actions' => array( 'regist', 'receipt', 'getDurj', 'getDuat',
                    'getSpyr', 'getAffil', 'getOtherInsititute', 'letter', 'email',
                    'letterSiriraj', 'letterChula', 'letterRama', 'letterKku',
                    'letterRajvi', 'letterRaikhing', 'letterTu', 'letterPcm',
                    'letterCmu', 'letterPsu'),
                'users' => array('*'),
            ),
            array('allow', // allow authenticated user to perform 'create' and 'update' actions
                'actions' => array('index', 'view', 'export', 'exportSearch', 'pdf'
                   ),
                'users' => array('@'),
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => array('admin', 'delete', 'deleteAll', 'create', 'update', 'copy', 'prev', 'next'
                    ),
                'users' => Helpers::getAdminUsers(),
            ),
            array('deny', // deny all users
                'users' => array('*'),
            ),
        );
    }

    public function actionEmail($id) {
        $model = $this->loadModel($id);

        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('storage/confirmation_' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);

        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_pdf', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('storage/application_' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);


        //send confirmation email to registant
        $body = '<p>เรียนคุณ ' . $model->frnm . ' ' . $model->lsnm . '</p>'
                . '<p> ท่านได้รับอีเมลฉบับนี้เนื่องจากท่านได้ส่งข้อมูลแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้านสาขาจักษุวิทยา ประจำปีการศึกษา ' . $model->year . ' ผ่านเวปไซต์ของราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย<br>'
                . ' ขอให้ท่านอ่านเอกสาร 2 ฉบับที่แนบมาพร้อมด้วยนี้อย่างละเอียด หากมีข้อสงสัยประการใด ท่านสามารถติดต่อเพื่อสอบถามข้อมูลเพิ่มเติมได้ที่ : ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย โทร. 02 718 0715 - 6 ในวันและเวลาราชการ</p>'
                . '<p>จึงเรียนมาเพื่อทราบ<br>'
                . 'ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย</p>';


        $mail = new YiiMailer();
        $mail->setFrom('noreply@rcopt.org', 'RCOPT');

        $sendto = array();
        $sendto = explode(',', 'rattanan@gmail.com');
        for ($i = 0; $i < count($sendto); $i++) {
            $mail->AddAddress(trim($sendto[$i]));
        }
        $mail->setSubject('แจ้งผลการยื่นแบบแสดงความจำนงเพื่อรับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา ปีการศึกษา ' . $model->year);
        $mail->setBody($body);
        $mail->AddAddress($model->uredu012->emal, $model->uredu012->name);
        $mail->AddAttachment('storage/application_' . $model->id . '.pdf', 'application_' . $model->id . '.pdf');
        $mail->AddAttachment('storage/confirmation_' . $model->id . '.pdf', 'confirmation_' . $model->id . '.pdf');
        $mail->IsSMTP();
        $mail->Host = "smtp-gw.totisp.net";
        if ($mail->send()) {
            echo "OK";
            unlink('storage/application_' . $model->id . '.pdf');
            unlink('storage/confirmation_' . $model->id . '.pdf');
        } else {
            echo print_r($mail->getError(), true);
        }
    }

    public function actionGetOtherInsititute() {
        if ($_POST['Amcvs010']['uredu011_id'] == 41)
            echo '<div class="control-group ">
                <label class="control-label" for="oins">โปรดระบุสถาบัน</label>
                <div class="controls">
                    ' . CHtml::textField("Amcvs010[oins]", '', array('maxlength' => 100)) . '
                        <span class="help-inline error" id="Amcvs010_oins_em_" style="display: none;"></span>
                </div>
            </div>';
    }

    public function actionGetDurj() {
        if ($_POST['Amcvs010']['urjt'] == 'เคย')
            echo '<div class="control-group ">
                <label class="control-label" for="durj">โปรดระบุเหตุผลและปี พ.ศ.ที่เคยถูกตัดสิทธิในการสมัคร</label>
                <div class="controls">
                    ' . CHtml::textField("Amcvs010[durj]", '', array('maxlength' => 255)) . '
                        <span class="help-inline error" id="Amcvs010_durj_em_" style="display: none;"></span>
                </div>
            </div>';
    }

    public function actionGetDuat() {
        if ($_POST['Amcvs010']['uatn'] == 'เคย')
            echo '<div class="control-group ">
                <label class="control-label" for="duat">โปรดระบุสาขาและปี พ.ศ. ที่จบ หรือจะจบ</label>
                <div class="controls">
                    ' . CHtml::textField("Amcvs010[duat]", '', array('maxlength' => 255)) . '
                        <span class="help-inline error" id="Amcvs010_duat_em_" style="display: none;"></span>
                </div>
            </div>';
    }

    public function actionGetSpyr() {
        if ($_POST['Amcvs010']['spay'] == 'มี') {
            $readonly = false;
        } else {
            $readonly = true;
        }

        echo '<div class="control-group ">
                <label class="control-label" for="spyr">โปรดระบุจำนวนปีที่ปฏิบัติมาแล้ว</label>
                <div class="controls">
                    ' . CHtml::textField("Amcvs010[spyr]", '', array('maxlength' => 1, 'readonly' => $readonly)) . '
                        <span class="help-inline error" id="Amcvs010_spyr_em_" style="display: none;"></span>
                </div>
            </div>';
    }

    public function actionGetAffil() {
        if ($_POST['Amcvs010']['affi'] == 'มีต้นสังกัด') {
            echo '<div class="control-group ">
                <label class="control-label" for="hosp">โปรดระบุต้นสังกัด <font color="red">*</font></label>
                <div class="controls">
                    ' . CHtml::textField("Amcvs010[hosp]", '', array('maxlength' => 100)) . '
                        <span class="help-inline error" id="Amcvs010_hosp_em_" style="display: none;"></span>
                </div>
            </div>';
            echo '<div class="control-group ">
                <label class="control-label" for="apos">ตำแหน่งของผู้บังคับบัญชาต้นสังกัด </label>
                <div class="controls">
                    ' . CHtml::textField("Amcvs010[apos]", '', array('maxlength' => 100)) . '
                        <span class="help-inline error" id="Amcvs010_apos_em_" style="display: none;"></span>
                </div>
            </div>';
        } else {
            echo '<input type="hidden" name="Amcvs010[hosp]" value="-">';
        }
    }

    public function actionReceipt($id) {
        $this->render('receipt', array(
            'model' => $this->loadModel($id),
        ));
    }

    public function actionRegist() {
        $model = new Amcvs010;

        if (isset($_GET['year'])) {
            $year = $_GET['year'];
        } else {
            $command = Yii::app()->db->createCommand('SELECT max(year) as maxyear FROM amsum010');
            $result = $command->query();
            $rows = $result->readAll();
            $year = $rows[0]['maxyear'];
        }
        $model->year = $year;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Amcvs010'])) {
            $model->attributes = $_POST['Amcvs010'];
            if (isset($_POST['brdt_day'])) {
                $brdt = $_POST['brdt_year'] . '-' . $_POST['brdt_month'] . '-' . $_POST['brdt_day'];
                $model->brdt = $brdt;
            }
            $model->esdt = $_POST['esdtm'] . '/' . $_POST['esdty'];
            if ($_POST['eedty'] == 'ปัจจุบัน') {
                $model->eedt = $_POST['eedty'];
            } else {
                $model->eedt = $_POST['eedtm'] . '/' . $_POST['eedty'];
            }

            $model->pict = CUploadedFile::getInstance($model, 'pict');
            $model->trns = CUploadedFile::getInstance($model, 'trns');
            $model->lncs = CUploadedFile::getInstance($model, 'lncs');
            $model->cert = CUploadedFile::getInstance($model, 'cert');
            $model->ackl = CUploadedFile::getInstance($model, 'ackl');
            $model->renm = CUploadedFile::getInstance($model, 'renm');
            $model->ocer = CUploadedFile::getInstance($model, 'ocer');
            $model->idcp = CUploadedFile::getInstance($model, 'idcp');
            $model->chnm = CUploadedFile::getInstance($model, 'chnm');
            $model->tslp = CUploadedFile::getInstance($model, 'tslp');
            
            if ($model->save()) {
                if ($model->pict <> null) {
                    $model->pict->saveAs('images/admission/' . $model->id . $model->pict);
                    $model->pict = $model->id . $model->pict;
                }
                if ($model->trns <> null) {
                    $model->trns->saveAs('images/admission/' . $model->id . $model->trns);
                    $model->trns = $model->id . $model->trns;
                }
                if ($model->lncs <> null) {
                    $model->lncs->saveAs('images/admission/' . $model->id . $model->lncs);
                    $model->lncs = $model->id . $model->lncs;
                }
                if ($model->cert <> null) {
                    $model->cert->saveAs('images/admission/' . $model->id . $model->cert);
                    $model->cert = $model->id . $model->cert;
                }
                if ($model->ackl <> null) {
                    $model->ackl->saveAs('images/admission/' . $model->id . $model->ackl);
                    $model->ackl = $model->id . $model->ackl;
                }
                if ($model->renm <> null) {
                    $model->renm->saveAs('images/admission/' . $model->id . $model->renm);
                    $model->renm = $model->id . $model->renm;
                }
                if ($model->ocer <> null) {
                    $model->ocer->saveAs('images/admission/' . $model->id . $model->ocer);
                    $model->ocer = $model->id . $model->ocer;
                }
                if ($model->idcp <> null) {
                    $model->idcp->saveAs('images/admission/' . $model->id . $model->idcp);
                    $model->idcp = $model->id . $model->idcp;
                }
                if ($model->chnm <> null) {
                    $model->chnm->saveAs('images/admission/' . $model->id . $model->chnm);
                    $model->chnm = $model->id . $model->chnm;
                }
                if ($model->tslp <> null) {
                    $model->tslp->saveAs('images/admission/' . $model->id . $model->tslp);
                    $model->tslp = $model->id . $model->tslp;
                }
                $model->save();
                Yii::app()->user->setFlash('success', 'ทางราชวิทยาลัยจักษุแพทย์แห่งประเทศไทยได้รับข้อมูลของท่านแล้ว ขอให้ท่านตรวจสอบอีเมลจากราชวิทยาลัย ฯ ในกล่องจดหมายอิเลคโทรนิคส์ของท่าน');
                try {


                    //create PDFs
                    $html2pdf = Yii::app()->ePdf->HTML2PDF();
                    $html2pdf->WriteHTML($this->renderpartial('_letter', array(
                                'model' => $model,
                                    ), true));
                    $html2pdf->Output('storage/confirmation_' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);

                    $html2pdf = Yii::app()->ePdf->HTML2PDF();
                    $html2pdf->WriteHTML($this->renderpartial('_pdf', array(
                                'model' => $model,
                                    ), true));
                    $html2pdf->Output('storage/application_' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);


                    //attach letter for chula
                    if ($model->uredu012_id == 1) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_chula', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_chula' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for kku
                    if ($model->uredu012_id == 2) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_kku', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_kku' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for TU
                    if ($model->uredu012_id == 3) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_tu', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_tu' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for psu
                    if ($model->uredu012_id == 4) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_psu', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_psu' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for cmu
                    if ($model->uredu012_id == 5) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_cmu', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_cmu' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for siriraj
                    if ($model->uredu012_id == 6) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_siriraj', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_siriraj' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for rama
                    if ($model->uredu012_id == 7) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_rama', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_rama' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for pra mongkut
                    if ($model->uredu012_id == 8) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_pcm', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_pcm' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for rajvidhee
                    if ($model->uredu012_id == 9) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_rajvi', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_rajvi' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }
                    //attach letter for raikhing
                    if ($model->uredu012_id == 10) {
                        $html2pdf = Yii::app()->ePdf->HTML2PDF();
                        $html2pdf->WriteHTML($this->renderpartial('_letter_raikhing', array(
                                    'model' => $model,
                                        ), true));
                        $html2pdf->Output('storage/letter_raikhing' . $model->id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
                    }

                    //send confirmation email to registant
                    $body = '<p>เรียนคุณ ' . $model->frnm . ' ' . $model->lsnm . '</p>'
                            . '<p> ท่านได้รับอีเมลฉบับนี้เนื่องจากท่านได้ส่งข้อมูลแสดงความจำนงเพื่อเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้านสาขาจักษุวิทยา ประจำปีการศึกษา ' . $model->year . ' ผ่านเวปไซต์ของราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย<br>'
                            . ' ขอให้ท่านอ่านเอกสาร 2 ฉบับที่แนบมาพร้อมด้วยนี้อย่างละเอียด หากมีข้อสงสัยประการใด ท่านสามารถติดต่อเพื่อสอบถามข้อมูลเพิ่มเติมได้ที่ : ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย โทร. 02 718 0715 - 6 ในวันและเวลาราชการ</p>'
                            . '<p>จึงเรียนมาเพื่อทราบ<br>'
                            . 'ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย</p>';
                    $mail = new YiiMailer();
                    $mail->setFrom('noreply@rcopt.org', 'RCOPT');
                    $mail->setTo($model->emal);
                    $mail->setSubject('แจ้งผลการยื่นแบบแสดงความจำนงเพื่อรับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา ปีการศึกษา ' . $year);
                    $mail->setBody($body);
                    if (isset($model->uredu012->emal)) {
                        $mail->AddAddress($model->uredu012->emal, $model->uredu012->name);
                    }

//                if ($model->uredu012_id == 1) {
//                    $mail->AddAttachment('storage/letter_chula' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 2) {
//                    $mail->AddAttachment('storage/letter_kku' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 3) {
//                    $mail->AddAttachment('storage/letter_tu' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 4) {
//                    $mail->AddAttachment('storage/letter_psu' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 5) {
//                    $mail->AddAttachment('storage/letter_cmu' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 6) {
//                    $mail->AddAttachment('storage/letter_siriraj' . $model->id . '.pdf', 'letter_siriraj' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 7) {
//                    $mail->AddAttachment('storage/letter_rama' . $model->id . '.pdf', 'letter_rama' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 8) {
//                    $mail->AddAttachment('storage/letter_pcm' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 9) {
//                    $mail->AddAttachment('storage/letter_rajvi' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }
//                if ($model->uredu012_id == 10) {
//                    $mail->AddAttachment('storage/letter_raikhing' . $model->id . '.pdf', 'letter_chula' . $model->id . '.pdf');
//                }

                    $mail->AddAttachment('storage/application_' . $model->id . '.pdf', 'application_' . $model->id . '.pdf');
                    $mail->AddAttachment('storage/confirmation_' . $model->id . '.pdf', 'confirmation_' . $model->id . '.pdf');
//                if (isset($model->trns))
//                    $mail->AddAttachment('images/admission/' . $model->trns, 'transcript_' . $model->id . '.pdf');
//                if (isset($model->lncs))
//                    $mail->AddAttachment('images/admission/' . $model->lncs, 'license_' . $model->id . '.pdf');
//                if (isset($model->cert))
//                    $mail->AddAttachment('images/admission/' . $model->cert, 'certificate_' . $model->id . '.pdf');
//                if (isset($model->ackl))
//                    $mail->AddAttachment('images/admission/' . $model->ackl, 'acknowledge_' . $model->id . '.pdf');
//                if (isset($model->renm))
//                    $mail->AddAttachment('images/admission/' . $model->renm, 'rename_' . $model->id . '.pdf');
//                if (isset($model->ocer))
//                    $mail->AddAttachment('images/admission/' . $model->ocer, 'other_cert_' . $model->id . '.pdf');

                    $mail->IsSMTP();
                    $mail->Host = "smtp.totisp.net";
                    $mail->send();
                    //send notification email to RCOPT admin
                    $body = '<p>เรียน ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย</p>'
                            . '<p>ท่านได้รับใบสมัครการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา รายละเอียดดังไฟล์แนบ หรือตรวจสอบข้อมูลเพิ่มเติมได้โดย <a href="http://www.rcopt.org/index.php?r=Amcvs010/view&id=' . $model->id . '">คลิ๊กที่นี่</a></p>';
                    $mail = new YiiMailer();
                    $mail->setFrom('noreply@rcopt.org', 'RCOPT');
                    $mail->AddAddress('eyeresident2557@gmail.com');

                    $sendto = array();
//                $sendto = explode(',', $model->uredu012->emal);
//                for ($i = 0; $i < count($sendto); $i++) {
//                    $mail->AddAddress(trim($sendto[$i]));
//                }

                    $mail->setSubject('ใบสมัครการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา เลขที่ใบสมัคร# ' . $model->id);
                    $mail->setBody($body);
                    $mail->AddAttachment('storage/application_' . $model->id . '.pdf', 'application_' . $model->id . '.pdf');
//                if (isset($model->trns))
//                    $mail->AddAttachment('images/admission/' . $model->trns, 'transcript_' . $model->id . '.pdf');
//                if (isset($model->lncs))
//                    $mail->AddAttachment('images/admission/' . $model->lncs, 'license_' . $model->id . '.pdf');
//                if (isset($model->cert))
//                    $mail->AddAttachment('images/admission/' . $model->cert, 'certificate_' . $model->id . '.pdf');
//                if (isset($model->ackl))
//                    $mail->AddAttachment('images/admission/' . $model->ackl, 'acknowledge_' . $model->id . '.pdf');
//                if (isset($model->renm))
//                    $mail->AddAttachment('images/admission/' . $model->renm, 'rename_' . $model->id . '.pdf');
//                if (isset($model->ocer))
//                    $mail->AddAttachment('images/admission/' . $model->ocer, 'other_cert_' . $model->id . '.pdf');

                    $mail->IsSMTP();
                    $mail->Host = "smtp-gw.totisp.net";
                    $mail->send();

                    //delete temp PDF files
                    unlink('storage/application_' . $model->id . '.pdf');
                    unlink('storage/confirmation_' . $model->id . '.pdf');
                    if ($model->uredu012_id == 1) {
                        unlink('storage/letter_chula' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 2) {
                        unlink('storage/letter_kku' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 3) {
                        unlink('storage/letter_tu' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 4) {
                        unlink('storage/letter_psu' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 5) {
                        unlink('storage/letter_cmu' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 6) {
                        unlink('storage/letter_siriraj' . $model->id . '.pdf');
                    }

                    if ($model->uredu012_id == 7) {
                        unlink('storage/letter_rama' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 8) {
                        unlink('storage/letter_pcm' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 9) {
                        unlink('storage/letter_rajvi' . $model->id . '.pdf');
                    }
                    if ($model->uredu012_id == 10) {
                        unlink('storage/letter_raikhing' . $model->id . '.pdf');
                    }
                } catch (Exception $ex) {
                    Yii::app()->user->setFlash('success', 'ทางราชวิทยาลัยจักษุแพทย์แห่งประเทศไทยได้รับข้อมูลของท่านแล้ว แต่ไม่สามารถส่งจดหมายอิเลคโทรนิคส์ออกได้ กรุณาติดต่อราชวิทยาลัยเพื่อตรวจสอบข้อมูล ' . $ex->getMessage());
                }


                $this->redirect(array('receipt', 'id' => $model->id));
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('regist', array(
            'model' => $model,
        ));
    }

    public function actionPdf($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_pdf', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Form_Registration_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_DOWNLOAD);
    }

    public function actionLetter($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_DOWNLOAD);
    }

    public function actionLetterSiriraj($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_siriraj', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_siriraj_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterChula($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_chula', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_chula_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterRama($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_rama', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_rama_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterKKu($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_kku', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_kku_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterRajvi($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_rajvi', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_rajvi_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterRaikhing($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_raikhing', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_raikhing_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterTu($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_tu', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_tu_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterPcm($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_pcm', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_pcm_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterCmu($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_cmu', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_cmu_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    public function actionLetterPsu($id) {
        $model = $this->loadModel($id);
        $html2pdf = Yii::app()->ePdf->HTML2PDF();
        $html2pdf->WriteHTML($this->renderpartial('_letter_psu', array(
                    'model' => $model,
                        ), true));
        $html2pdf->Output('Letter_psu_' . $model->id . '_' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
    }

    /**
     * Displays a particular model.
     * @param integer $id the ID of the model to be displayed
     */
    public function actionView($id) {
        if (isset($_POST['Cmnot001'])) {

            $note = Cmnot001::model()->findbyattributes(array(
                'mdel' => $_POST['Cmnot001']['mdel'],
                'rdid' => $_POST['Cmnot001']['rdid'],
                'ntyp' => $_POST['Cmnot001']['ntyp'],
            ));

            if (count($note) > 0) {
                $model_note = Cmnot001::model()->findbypk($note->id);
            } else {
                $model_note = new Cmnot001;
            }

            $model_note->attributes = $_POST['Cmnot001'];
            if ($model_note->save()) {
                Yii::app()->user->setFlash('success', 'Your request has been saved.');
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('view', array(
            'model' => $this->loadModel($id),
        ));
    }

    /**
     * Creates a new model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     */
    public function actionCreate() {
        $model = new Amcvs010;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Amcvs010'])) {
            $model->attributes = $_POST['Amcvs010'];
            if (isset($_POST['brdt_day'])) {
                $brdt = $_POST['brdt_year'] . '-' . $_POST['brdt_month'] . '-' . $_POST['brdt_day'];
                $model->brdt = $brdt;
            }
            $model->esdt = $_POST['esdtm'] . '/' . $_POST['esdty'];
            if ($_POST['eedty'] == 'ปัจจุบัน') {
                $model->eedt = $_POST['eedty'];
            } else {
                $model->eedt = $_POST['eedtm'] . '/' . $_POST['eedty'];
            }

            $model->pict = CUploadedFile::getInstance($model, 'pict');
            $model->trns = CUploadedFile::getInstance($model, 'trns');
            $model->lncs = CUploadedFile::getInstance($model, 'lncs');
            $model->cert = CUploadedFile::getInstance($model, 'cert');
            $model->ackl = CUploadedFile::getInstance($model, 'ackl');
            $model->renm = CUploadedFile::getInstance($model, 'renm');
            $model->ocer = CUploadedFile::getInstance($model, 'ocer');
            $model->idcp = CUploadedFile::getInstance($model, 'idcp');
            $model->chnm = CUploadedFile::getInstance($model, 'chnm');
            $model->tslp = CUploadedFile::getInstance($model, 'tslp');
            if ($model->save()) {
                if ($model->pict <> null) {
                    $model->pict->saveAs('images/admission/' . $model->id . $model->pict);
                    $model->pict = $model->id . $model->pict;
                }
                if ($model->trns <> null) {
                    $model->trns->saveAs('images/admission/' . $model->id . $model->trns);
                    $model->trns = $model->id . $model->trns;
                }
                if ($model->lncs <> null) {
                    $model->lncs->saveAs('images/admission/' . $model->id . $model->lncs);
                    $model->lncs = $model->id . $model->lncs;
                }
                if ($model->cert <> null) {
                    $model->cert->saveAs('images/admission/' . $model->id . $model->cert);
                    $model->cert = $model->id . $model->cert;
                }
                if ($model->ackl <> null) {
                    $model->ackl->saveAs('images/admission/' . $model->id . $model->ackl);
                    $model->ackl = $model->id . $model->ackl;
                }
                if ($model->renm <> null) {
                    $model->renm->saveAs('images/admission/' . $model->id . $model->renm);
                    $model->renm = $model->id . $model->renm;
                }
                if ($model->ocer <> null) {
                    $model->ocer->saveAs('images/admission/' . $model->id . $model->ocer);
                    $model->ocer = $model->id . $model->ocer;
                }
                if ($model->idcp <> null) {
                    $model->idcp->saveAs('images/admission/' . $model->id . $model->idcp);
                    $model->idcp = $model->id . $model->idcp;
                }
                if ($model->chnm <> null) {
                    $model->chnm->saveAs('images/admission/' . $model->id . $model->chnm);
                    $model->chnm = $model->id . $model->chnm;
                }
                if ($model->tslp <> null) {
                    $model->tslp->saveAs('images/admission/' . $model->id . $model->tslp);
                    $model->tslp = $model->id . $model->tslp;
                }
                $model->save();

                Yii::app()->user->setFlash('success', 'Your request has been saved.');
                $this->redirect(array('view', 'id' => $model->id));
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('create', array(
            'model' => $model,
        ));
    }

    public function actionCopy($id) {
        $model = new Amcvs010;
        $model->attributes = $this->loadModel($id)->attributes;
        $model->id = null;
        $model->isNewRecord = true;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Amcvs010'])) {
            $model->attributes = $_POST['Amcvs010'];
            if (isset($_POST['brdt_day'])) {
                $brdt = $_POST['brdt_year'] . '-' . $_POST['brdt_month'] . '-' . $_POST['brdt_day'];
                $model->brdt = $brdt;
            }
            $model->esdt = $_POST['esdtm'] . '/' . $_POST['esdty'];
            if ($_POST['eedty'] == 'ปัจจุบัน') {
                $model->eedt = $_POST['eedty'];
            } else {
                $model->eedt = $_POST['eedtm'] . '/' . $_POST['eedty'];
            }

            $model->pict = CUploadedFile::getInstance($model, 'pict');
            $model->trns = CUploadedFile::getInstance($model, 'trns');
            $model->lncs = CUploadedFile::getInstance($model, 'lncs');
            $model->cert = CUploadedFile::getInstance($model, 'cert');
            $model->ackl = CUploadedFile::getInstance($model, 'ackl');
            $model->renm = CUploadedFile::getInstance($model, 'renm');
            $model->ocer = CUploadedFile::getInstance($model, 'ocer');
            $model->idcp = CUploadedFile::getInstance($model, 'idcp');
            $model->chnm = CUploadedFile::getInstance($model, 'chnm');
            $model->tslp = CUploadedFile::getInstance($model, 'tslp');

            if ($model->save()) {
                if ($model->pict <> null) {
                    $model->pict->saveAs('images/admission/' . $model->id . $model->pict);
                    $model->pict = $model->id . $model->pict;
                }
                if ($model->trns <> null) {
                    $model->trns->saveAs('images/admission/' . $model->id . $model->trns);
                    $model->trns = $model->id . $model->trns;
                }
                if ($model->lncs <> null) {
                    $model->lncs->saveAs('images/admission/' . $model->id . $model->lncs);
                    $model->lncs = $model->id . $model->lncs;
                }
                if ($model->cert <> null) {
                    $model->cert->saveAs('images/admission/' . $model->id . $model->cert);
                    $model->cert = $model->id . $model->cert;
                }
                if ($model->ackl <> null) {
                    $model->ackl->saveAs('images/admission/' . $model->id . $model->ackl);
                    $model->ackl = $model->id . $model->ackl;
                }
                if ($model->renm <> null) {
                    $model->renm->saveAs('images/admission/' . $model->id . $model->renm);
                    $model->renm = $model->id . $model->renm;
                }
                if ($model->ocer <> null) {
                    $model->ocer->saveAs('images/admission/' . $model->id . $model->ocer);
                    $model->ocer = $model->id . $model->ocer;
                }
                 if ($model->idcp <> null) {
                    $model->idcp->saveAs('images/admission/' . $model->id . $model->idcp);
                    $model->idcp = $model->id . $model->idcp;
                }
                if ($model->chnm <> null) {
                    $model->chnm->saveAs('images/admission/' . $model->id . $model->chnm);
                    $model->chnm = $model->id . $model->chnm;
                }
                if ($model->tslp <> null) {
                    $model->tslp->saveAs('images/admission/' . $model->id . $model->tslp);
                    $model->tslp = $model->id . $model->tslp;
                }
                $model->save();

                Yii::app()->user->setFlash('success', 'Your request has been saved.');
                $this->redirect(array('view', 'id' => $model->id));
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('copy', array(
            'model' => $model,
        ));
    }

    /**
     * Updates a particular model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id the ID of the model to be updated
     */
    public function actionUpdate($id) {
        $model = $this->loadModel($id);

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Amcvs010'])) {
            $model->attributes = $_POST['Amcvs010'];
            if (isset($_POST['brdt_day'])) {
                $brdt = $_POST['brdt_year'] . '-' . $_POST['brdt_month'] . '-' . $_POST['brdt_day'];
                $model->brdt = $brdt;
            }
            $model->esdt = $_POST['esdtm'] . '/' . $_POST['esdty'];
            if ($_POST['eedty'] == 'ปัจจุบัน') {
                $model->eedt = $_POST['eedty'];
            } else {
                $model->eedt = $_POST['eedtm'] . '/' . $_POST['eedty'];
            }


            $pict = CUploadedFile::getInstance($model, 'pict');
            if (isset($pict))
                $model->pict = $pict;
            $trns = CUploadedFile::getInstance($model, 'trns');
            if (isset($trns))
                $model->trns = $trns;
            $lncs = CUploadedFile::getInstance($model, 'lncs');
            if (isset($lncs))
                $model->lncs = $lncs;
            $cert = CUploadedFile::getInstance($model, 'cert');
            if (isset($cert))
                $model->cert = $cert;
            $ackl = CUploadedFile::getInstance($model, 'ackl');
            if (isset($ackl))
                $model->ackl = $ackl;
            $renm = CUploadedFile::getInstance($model, 'renm ');
            if (isset($renm))
                $model->renm = $renm;
            $ocer = CUploadedFile::getInstance($model, 'ocer');
            if (isset($ocer))
                $model->ocer = $ocer;
            $idcp = CUploadedFile::getInstance($model, 'idcp');
            if (isset($idcp))
                $model->idcp = $idcp;
            $chnm = CUploadedFile::getInstance($model, 'chnm');
            if (isset($chnm))
                $model->chnm = $chnm;
            $tslp = CUploadedFile::getInstance($model, 'tslp');
            if (isset($tslp))
                $model->tslp = $tslp;

            if ($model->save()) {

                if (isset($pict)) {
                    $model->pict->saveAs('images/admission/' . $model->id . $model->pict);
                    $model->pict = $model->id . $model->pict;
                }
                if (isset($trns)) {
                    $model->trns->saveAs('images/admission/' . $model->id . $model->trns);
                    $model->trns = $model->id . $model->trns;
                }
                if (isset($lncs)) {
                    $model->lncs->saveAs('images/admission/' . $model->id . $model->lncs);
                    $model->lncs = $model->id . $model->lncs;
                }
                if (isset($cert)) {
                    $model->cert->saveAs('images/admission/' . $model->id . $model->cert);
                    $model->cert = $model->id . $model->cert;
                }
                if (isset($ackl)) {
                    $model->ackl->saveAs('images/admission/' . $model->id . $model->ackl);
                    $model->ackl = $model->id . $model->ackl;
                }
                if (isset($renm)) {
                    $model->renm->saveAs('images/admission/' . $model->id . $model->renm);
                    $model->renm = $model->id . $model->renm;
                }
                if (isset($ocer)) {
                    $model->ocer->saveAs('images/admission/' . $model->id . $model->ocer);
                    $model->ocer = $model->id . $model->ocer;
                }
                if (isset($idcp)) {
                    $model->idcp->saveAs('images/admission/' . $model->id . $model->idcp);
                    $model->idcp = $model->id . $model->idcp;
                }
                if (isset($chnm)) {
                    $model->chnm->saveAs('images/admission/' . $model->id . $model->chnm);
                    $model->chnm = $model->id . $model->chnm;
                }
                if (isset($tslp)) {
                    $model->tslp->saveAs('images/admission/' . $model->id . $model->tslp);
                    $model->tslp = $model->id . $model->tslp;
                }
                $model->save();


                Yii::app()->user->setFlash('success', 'Your request has been saved.');
                $this->redirect(array('view', 'id' => $model->id));
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    /**
     * Deletes a particular model.
     * If deletion is successful, the browser will be redirected to the 'admin' page.
     * @param integer $id the ID of the model to be deleted
     */
    public function actionDelete($id) {
        try {
            if ($this->loadModel($id)->delete()) {
                Yii::app()->user->setFlash('success', 'The record has been deleted.');
                $this->redirect(array('index'));
            }
        } catch (CDbException $e) {
            Yii::app()->user->setFlash('error', 'You cannot delete this record, because it is used in another model.');
            $this->render('view', array(
                'model' => $this->loadModel($id),
            ));
        }
    }

    public function actionDeleteAll() {

        if (isset($_POST['idList'])) {

            $idList = $_POST['idList'];
            try {
                $allIds = (is_array($idList)) ? implode(',', $idList) : $idLsit;
                $result = Amcvs010::model()->deleteAll('id in (' . $allIds . ')');
                Yii::app()->user->setFlash('success', 'The records have been deleted.');
            } catch (CDbException $e) {
                Yii::app()->user->setFlash('error', 'You cannot delete these records, because they might be used in another model.');
            }
        } else {
            Yii::app()->user->setFlash('error', 'Please select at least one record to delete.');
        }
    }

    /**
     * Lists all models.
     */
    public function actionIndex() {
        $model = new Amcvs010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Amcvs010']))
            $model->attributes = $_GET['Amcvs010'];

        $uredu012 = Yii::app()->getModule('user')->user()->profile->getAttribute('uredu012_id');
        if ($uredu012 > 0) {
            $model->uredu012_id = $uredu012;
        }

        if (isset($_GET['year'])) {
            $model->year = $_GET['year'];
        } else {
            $model->year = "2559";
        }
        if (Yii::app()->request->getParam('export')) {
            $this->actionExportSearch();
            Yii::app()->end();
        }

        $this->render('index', array(
            'model' => $model,
        ));
    }

    /**
     * Manages all models.
     */
    public function actionAdmin() {
        $model = new Amcvs010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Amcvs010']))
            $model->attributes = $_GET['Amcvs010'];
        if (isset($_GET['table'])) { //if this is the ajax request from zoomDialog.php
            $model->attributes = $_GET['Amcvs010'];
            $this->renderPartial('//site/pages/zoomDialog', array(//return all passed variable to the old page
                'model' => $model,
                'table' => $_GET['table'],
                'trigger' => $_GET['trigger'],
                'title' => $_GET['title'],
                'width' => $_GET['width'],
                'columns' => $_GET['columns'],
                'receiverId' => $_GET['receiverId'],
                'field' => $_GET['field'],
                'ctrlId' => $_GET['ctrlId'],
            ));
            return;
        }

        $this->render('admin', array(
            'model' => $model,
        ));
    }

    public function actionPrev($id) {
        $model = $this->loadModel($id);
        $first_column = UserSettings::getFirstColumn($model);
        $record = Yii::app()->db->createCommand()
                ->select('id')
                ->from('amcvs010')
                ->where($first_column . '<:id', array(':id' => $model->$first_column))
                ->limit(1)
                ->order($first_column . ' desc')
                ->queryRow();
        if ($record['id'] > 0) {
            $this->redirect(array('view', 'id' => $record['id']));
        } else {
            $this->redirect(array('index'));
        }
    }

    public function actionNext($id) {

        $model = $this->loadModel($id);
        $first_column = UserSettings::getFirstColumn($model);
        $record = Yii::app()->db->createCommand()
                ->select('id')
                ->from('amcvs010')
                ->where($first_column . '>:id', array(':id' => $model->$first_column))
                ->limit(1)
                ->order($first_column . ' asc')
                ->queryRow();
        if ($record['id'] > 0) {
            $this->redirect(array('view', 'id' => $record['id']));
        } else {
            $this->redirect(array('index'));
        }
    }

    public function actionExport($id) {

        $phpExcelPath = Yii::getPathOfAlias('ext.phpexcel.vendor.Classes');
        include($phpExcelPath . DIRECTORY_SEPARATOR . 'PHPExcel.php');
        $objPHPExcel = new PHPExcel();


        $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A1', Yii::app()->name)
                ->setCellValue('A2', 'การคัดเลือกแพทบ์ประจำบ้าน')
                ->setCellValue('A3', 'วันที่ ' . date('Y-m-d'));


        $model = $this->loadModel($id);
        $cell = 3;


        $modelAttributes = $model->getAttributes();
        foreach ($modelAttributes as $i => $attribute) {
            $cell +=1;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A' . ($cell ), $model->getattributelabel($i))->setCellValue('B' . ($cell ), $attribute);
        }
        $objPHPExcel->getActiveSheet()->setTitle('ใบสมัคร');

        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Amcvs010-' . date('Y-m-d') . '.xls"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');


        $objWriter->save('php://output');
    }

    public function actionExportSearch() {
        $phpExcelPath = Yii::getPathOfAlias('ext.phpexcel.vendor.Classes');
        include($phpExcelPath . DIRECTORY_SEPARATOR . 'PHPExcel.php');
        $objPHPExcel = new PHPExcel();

        $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A1', Yii::app()->name)
                ->setCellValue('A2', 'การคัดเลือกแพทบ์ประจำบ้าน')
                ->setCellValue('A3', 'วันที่ ' . date('Y-m-d'));

        $model = new Amcvs010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Amcvs010']))
            $model->attributes = $_GET['Amcvs010'];

        $uredu012 = Yii::app()->getModule('user')->user()->profile->getAttribute('uredu012_id');
        if ($uredu012 > 0) {
            $model->uredu012_id = $uredu012;
        }

        $cell = 3;
        $dp = $model->search();
        $dp->setPagination(false);

        /*
         * Get models, write to a file
         */

        $count = 0;
        $models = $dp->getData();
        foreach ($models as $model) {
            $row = array();
            if ($count == 0) {
                $modelAttributes = $model->getAttributes();
                $cell +=1;
                $col = 'A';
                $headers = array();
                foreach ($modelAttributes as $i => $attribute) {
                    $headers[] = $i;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue($col . ($cell ), $model->getattributelabel($i));
                    $col++;
                }
                $count +=1;
            }
            $cell +=1;
            $col = 'A';
            foreach ($headers as $head) {
                if ($head == 'uredu012_id') {
                    $value = $model->uredu012->name;
                } elseif ($head == 'uredu011_id') {
                    $value = $model->uredu011->name;
                } elseif ($head == 'uredu0121_id') {
                    $value = $model->uredu0121->name;
                } elseif ($head == 'uredu0122_id') {
                    $value = $model->uredu0122->name;
                } elseif ($head == 'cmcom010_id') {
                    $value = $model->cmcom010->name;
                } else {
                    $value = CHtml::value($model, $head);
                }
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($col . ($cell ), $value);
                $col++;
            }
        }
        $objPHPExcel->getActiveSheet()->setTitle('รายการใบสมัครทั้งหมด');


        //seperated by insititute
        if (Yii::app()->getModule('user')->isAdmin()) {
            $sheet_count = 0;
            $criteria = new CDbCriteria();
            $criteria->condition = "name <> 'อื่น ๆ'";
            $model_inst = Uredu012::model()->findall($criteria);
            foreach ($model_inst as $m) {
                $sheet_count++;
                $objWorkSheet = $objPHPExcel->createSheet($sheet_count); //Setting index when creating

                $model = new Amcvs010('search');
                $model->unsetAttributes();  // clear any default values
                if (isset($_GET['Amcvs010']))
                    $model->attributes = $_GET['Amcvs010'];
                $model->uredu012_id = $m['id'];

                $cell = 0;
                $dp = $model->search();
                $dp->setPagination(false);

                $count = 0;
                $models = $dp->getData();
                foreach ($models as $model) {
                    $row = array();
                    if ($count == 0) {
                        $modelAttributes = $model->getAttributes();
                        $cell +=1;
                        $col = 'A';
                        $headers = array();
                        foreach ($modelAttributes as $i => $attribute) {
                            $headers[] = $i;
                            $objWorkSheet->setCellValue($col . ($cell ), $model->getattributelabel($i));
                            $col++;
                        }
                        $count +=1;
                    }
                    $cell +=1;
                    $col = 'A';
                    foreach ($headers as $head) {
                        if ($head == 'uredu012_id') {
                            $value = $model->uredu012->name;
                        } elseif ($head == 'uredu011_id') {
                            $value = $model->uredu011->name;
                        } elseif ($head == 'uredu0121_id') {
                            $value = $model->uredu0121->name;
                        } elseif ($head == 'uredu0122_id') {
                            $value = $model->uredu0122->name;
                        } elseif ($head == 'cmcom010_id') {
                            $value = $model->cmcom010->name;
                        } else {
                            $value = CHtml::value($model, $head);
                        }
                        $objWorkSheet->setCellValue($col . ($cell ), $value);
                        $col++;
                    }
                }
                $objWorkSheet->setTitle($m['shnm']);
            }

            //exam result pass first round
            $sheet_count++;
            $objWorkSheet = $objPHPExcel->createSheet($sheet_count); //Setting index when creating

            $model = new Amcvs010('search');
            $model->unsetAttributes();  // clear any default values
            if (isset($_GET['Amcvs010']))
                $model->attributes = $_GET['Amcvs010'];
            $model->affi = 'มีต้นสังกัด';

            $cell = 0;
            $dp = $model->search();
            $dp->setPagination(false);

            $count = 0;
            $models = $dp->getData();
            foreach ($models as $model) {
                $row = array();
                if ($count == 0) {
                    $modelAttributes = $model->getAttributes();
                    $cell +=1;
                    $col = 'A';
                    $headers = array();
                    foreach ($modelAttributes as $i => $attribute) {
                        $headers[] = $i;
                        $objWorkSheet->setCellValue($col . ($cell ), $model->getattributelabel($i));
                        $col++;
                    }
                    $count +=1;
                }
                $cell +=1;
                $col = 'A';
                foreach ($headers as $head) {
                    if ($head == 'uredu012_id') {
                        $value = $model->uredu012->name;
                    } elseif ($head == 'uredu011_id') {
                        $value = $model->uredu011->name;
                    } elseif ($head == 'uredu0121_id') {
                        $value = $model->uredu0121->name;
                    } elseif ($head == 'uredu0122_id') {
                        $value = $model->uredu0122->name;
                    } elseif ($head == 'cmcom010_id') {
                        $value = $model->cmcom010->name;
                    } else {
                        $value = CHtml::value($model, $head);
                    }
                    $objWorkSheet->setCellValue($col . ($cell ), $value);
                    $col++;
                }
            }
            $objWorkSheet->setTitle('ผู้สมัครมีต้นสังกัด');
            //exam result pass second round
            $sheet_count++;
            $objWorkSheet = $objPHPExcel->createSheet($sheet_count); //Setting index when creating

            $model = new Amcvs010('search');
            $model->unsetAttributes();  // clear any default values
            if (isset($_GET['Amcvs010']))
                $model->attributes = $_GET['Amcvs010'];
            $model->affi = 'ไม่มีต้นสังกัด';

            $cell = 0;
            $dp = $model->search();
            $dp->setPagination(false);

            $count = 0;
            $models = $dp->getData();
            foreach ($models as $model) {
                $row = array();
                if ($count == 0) {
                    $modelAttributes = $model->getAttributes();
                    $cell +=1;
                    $col = 'A';
                    $headers = array();
                    foreach ($modelAttributes as $i => $attribute) {
                        $headers[] = $i;
                        $objWorkSheet->setCellValue($col . ($cell ), $model->getattributelabel($i));
                        $col++;
                    }
                    $count +=1;
                }
                $cell +=1;
                $col = 'A';
                foreach ($headers as $head) {
                    if ($head == 'uredu012_id') {
                        $value = $model->uredu012->name;
                    } elseif ($head == 'uredu011_id') {
                        $value = $model->uredu011->name;
                    } elseif ($head == 'uredu0121_id') {
                        $value = $model->uredu0121->name;
                    } elseif ($head == 'uredu0122_id') {
                        $value = $model->uredu0122->name;
                    } elseif ($head == 'cmcom010_id') {
                        $value = $model->cmcom010->name;
                    } else {
                        $value = CHtml::value($model, $head);
                    }
                    $objWorkSheet->setCellValue($col . ($cell ), $value);
                    $col++;
                }
            }
            $objWorkSheet->setTitle('ผู้สมัครไม่มีต้นสังกัด');

            //exam result pass first round
            $sheet_count++;
            $objWorkSheet = $objPHPExcel->createSheet($sheet_count); //Setting index when creating

            $model = new Amcvs010('search');
            $model->unsetAttributes();  // clear any default values
            if (isset($_GET['Amcvs010']))
                $model->attributes = $_GET['Amcvs010'];
            $model->resu1 = 'ผ่าน';

            $cell = 0;
            $dp = $model->search();
            $dp->setPagination(false);

            $count = 0;
            $models = $dp->getData();
            foreach ($models as $model) {
                $row = array();
                if ($count == 0) {
                    $modelAttributes = $model->getAttributes();
                    $cell +=1;
                    $col = 'A';
                    $headers = array();
                    foreach ($modelAttributes as $i => $attribute) {
                        $headers[] = $i;
                        $objWorkSheet->setCellValue($col . ($cell ), $model->getattributelabel($i));
                        $col++;
                    }
                    $count +=1;
                }
                $cell +=1;
                $col = 'A';
                foreach ($headers as $head) {
                    if ($head == 'uredu012_id') {
                        $value = $model->uredu012->name;
                    } elseif ($head == 'uredu011_id') {
                        $value = $model->uredu011->name;
                    } elseif ($head == 'uredu0121_id') {
                        $value = $model->uredu0121->name;
                    } elseif ($head == 'uredu0122_id') {
                        $value = $model->uredu0122->name;
                    } elseif ($head == 'cmcom010_id') {
                        $value = $model->cmcom010->name;
                    } else {
                        $value = CHtml::value($model, $head);
                    }
                    $objWorkSheet->setCellValue($col . ($cell ), $value);
                    $col++;
                }
            }
            $objWorkSheet->setTitle('ผ่านการคัดเลือกรอบแรก');
            //exam result pass second round
            $sheet_count++;
            $objWorkSheet = $objPHPExcel->createSheet($sheet_count); //Setting index when creating

            $model = new Amcvs010('search');
            $model->unsetAttributes();  // clear any default values
            if (isset($_GET['Amcvs010']))
                $model->attributes = $_GET['Amcvs010'];
            $model->resu2 = 'ผ่าน';

            $cell = 0;
            $dp = $model->search();
            $dp->setPagination(false);

            $count = 0;
            $models = $dp->getData();
            foreach ($models as $model) {
                $row = array();
                if ($count == 0) {
                    $modelAttributes = $model->getAttributes();
                    $cell +=1;
                    $col = 'A';
                    $headers = array();
                    foreach ($modelAttributes as $i => $attribute) {
                        $headers[] = $i;
                        $objWorkSheet->setCellValue($col . ($cell ), $model->getattributelabel($i));
                        $col++;
                    }
                    $count +=1;
                }
                $cell +=1;
                $col = 'A';
                foreach ($headers as $head) {
                    if ($head == 'uredu012_id') {
                        $value = $model->uredu012->name;
                    } elseif ($head == 'uredu011_id') {
                        $value = $model->uredu011->name;
                    } elseif ($head == 'uredu0121_id') {
                        $value = $model->uredu0121->name;
                    } elseif ($head == 'uredu0122_id') {
                        $value = $model->uredu0122->name;
                    } elseif ($head == 'cmcom010_id') {
                        $value = $model->cmcom010->name;
                    } else {
                        $value = CHtml::value($model, $head);
                    }
                    $objWorkSheet->setCellValue($col . ($cell ), $value);
                    $col++;
                }
            }
            $objWorkSheet->setTitle('ผ่านการคัดเลือกรอบสอง');
            //exam result pass third round
            $sheet_count++;
            $objWorkSheet = $objPHPExcel->createSheet($sheet_count); //Setting index when creating

            $model = new Amcvs010('search');
            $model->unsetAttributes();  // clear any default values
            if (isset($_GET['Amcvs010']))
                $model->attributes = $_GET['Amcvs010'];
            $model->resu3 = 'ผ่าน';

            $cell = 0;
            $dp = $model->search();
            $dp->setPagination(false);

            $count = 0;
            $models = $dp->getData();
            foreach ($models as $model) {
                $row = array();
                if ($count == 0) {
                    $modelAttributes = $model->getAttributes();
                    $cell +=1;
                    $col = 'A';
                    $headers = array();
                    foreach ($modelAttributes as $i => $attribute) {
                        $headers[] = $i;
                        $objWorkSheet->setCellValue($col . ($cell ), $model->getattributelabel($i));
                        $col++;
                    }
                    $count +=1;
                }
                $cell +=1;
                $col = 'A';
                foreach ($headers as $head) {
                    if ($head == 'uredu012_id') {
                        $value = $model->uredu012->name;
                    } elseif ($head == 'uredu011_id') {
                        $value = $model->uredu011->name;
                    } elseif ($head == 'uredu0121_id') {
                        $value = $model->uredu0121->name;
                    } elseif ($head == 'uredu0122_id') {
                        $value = $model->uredu0122->name;
                    } elseif ($head == 'cmcom010_id') {
                        $value = $model->cmcom010->name;
                    } else {
                        $value = CHtml::value($model, $head);
                    }
                    $objWorkSheet->setCellValue($col . ($cell ), $value);
                    $col++;
                }
            }
            $objWorkSheet->setTitle('ผ่านการคัดเลือกรอบสุดท้าย');
        }

        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Amcvs010-' . date('Y-m-d') . '.xls"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');


        $objWriter->save('php://output');
    }

    /**
     * Returns the data model based on the primary key given in the GET variable.
     * If the data model is not found, an HTTP exception will be raised.
     * @param integer the ID of the model to be loaded
     */
    public function loadModel($id) {
        $model = Amcvs010::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    /**
     * Performs the AJAX validation.
     * @param CModel the model to be validated
     */
    protected function performAjaxValidation($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'amcvs010-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

}
