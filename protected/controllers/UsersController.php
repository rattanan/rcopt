<?php

class UsersController extends Controller {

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
            array('deny',
                'actions' => array('profile'),
                'ips' => array('128.220.117.*', '164.132.161.*','192.243.55.*','51.255.65.*','207.46.13.*', '66.249.71.*', 
                    '157.55.39.*', '66.249.*', '180.76.15.*', '163.172.*', '216.244.66.*'),
            ),
            array('allow', // allow authenticated user to perform 'create' and 'update' actions
                'actions' => array('profile', 'find', 'getMapData', 'pdf', 'map', 'FindbyPractice', 'FindbyProvince', 'email'),
                'users' => array('*'),
            ),
            array('allow', // allow authenticated user to perform 'create' and 'update' actions
                'actions' => array('index', 'view',),
                'users' => array('@'),
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => array('admin', 'delete', 'deleteAll', 'create', 'update', 'copy', 'prev', 'next', 'export', 'exportSearch', 'pdf', 'newPage'),
                'users' => Helpers::getAdminUsers(),
            ),
            array('deny', // deny all users
                'users' => array('*'),
            ),
        );
    }

    public function actionEmail() {


        if (isset($_POST['sendtoemail'])) {

            $id = $_POST['id'];
            $email = $_POST['sendtoemail'];

            $pic = Yii::app()->db->createCommand()
                            ->select(array('ursoc020.pict'))
                            ->from('ursoc020')
                            ->where("ursoc020.crby_tbl_users = " . $id . " and ursoc020.pfpt = 'Yes'")
                            ->order('ursoc020.crdt desc')
                            ->queryAll();
            $data = Yii::app()->db->createCommand()
                            ->select(array('tbl_profiles.title', 'tbl_profiles.firstname', 'tbl_profiles.lastname', 'tbl_profiles.sex',
                                'urprf011.name'))
                            ->from('tbl_profiles')
                            ->join('urprf010', 'urprf010.crby_tbl_users = tbl_profiles.user_id')
                            ->join('urprf011', 'urprf011.id = urprf010.urprf011_id')
                            ->where('tbl_profiles.user_id = ' . $id)
                            ->queryAll();
            $data2 = Yii::app()->db->createCommand()
                            ->select(array('urpsn010.dsca', 'urpsn010.lana', 'urpsn010.sbnm'))
                            ->from('urpsn010')
                            ->where('urpsn010.crby_tbl_users = ' . $id)
                            ->queryAll();
            $educ = Uredu010::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $educ2 = Yii::app()->db->createCommand()
                            ->select(array('uredu011.name', 'uredu005.yrgd', 'uredu005.honr', 'uredu005.yrop', 'uredu012.name as name2'))
                            ->from('uredu005')
                            ->join('uredu011', 'uredu011.id = uredu005.uredu011_id')
                            ->join('uredu012', 'uredu012.id = uredu005.uredu012_id')
                            ->where('uredu005.crby_tbl_users = ' . $id)
                            ->queryAll();
            $prof = Urprf050::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $prof1 = Urprf020::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $prof2 = Urprf030::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $publ = Urprf040::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));

            $publ1 = Urprf045::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $cont = Urcon010::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $soci = Ursoc010::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));

            if ($data != null) {
                $dt = new DateTime();
                $dateTime = $dt->format('d-M-Y');
                $html2pdf = Yii::app()->ePdf->HTML2PDF();
                $html2pdf->WriteHTML($this->renderpartial('_pdf', array(
                            'dateTime' => $dateTime,
                            'pic' => $pic,
                            'data' => $data,
                            'data2' => $data2,
                            //Education
                            'educ' => $educ,
                            'educ2' => $educ2,
                            'checkEdu' => 1,
                            //Profression
                            'prof' => $prof,
                            'prof1' => $prof1,
                            'prof2' => $prof2,
                            'checkProf' => 1,
                            //Publisher
                            'publ' => $publ,
                            'publ1' => $publ1,
                            'checkPubl' => 1,
                            //Contact
                            'cont' => $cont,
                            'checkCont' => 1,
                            //Social
                            'soci' => $soci,
                            'checkSoci' => 1,
                                ), true));
                $html2pdf->Output('storage/profile_' . $id . '.pdf', EYiiPdf::OUTPUT_TO_FILE);
            }


            //send confirmation email to registant
            $body = '<p>เรียนท่านผู้ใช้งานเว็บไซด์ rcopt.org</p>'
                    . '<p> ท่านได้รับอีเมล์ฉบับนี้เนื่องจากท่านได้ร้องขอข้อมูลจักษุแพทย์ ผ่านเวปไซต์ของราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย<br>'
                    . ' ท่านสามารถดูข้อมูลจักษุแพทย์ที่ท่านร้องขอได้จากเอกสารที่แนบมาพร้อมด้วยนี้ หากมีข้อสงสัยประการใด ท่านสามารถติดต่อเพื่อสอบถามข้อมูลเพิ่มเติมได้ที่ : ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย โทร. 02 718 0715 - 6 ในวันและเวลาราชการ</p>'
                    . '<p>จึงเรียนมาเพื่อทราบ<br>'
                    . 'ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย</p>';
            $mail = new YiiMailer();
            $mail->setFrom('noreply@rcopt.org', 'RCOPT');
            $mail->setTo($email);
            $mail->setSubject('ข้อมูลจักษุแพทย์');
            $mail->setBody($body);
            $mail->AddAttachment('storage/profile_' . $id . '.pdf', 'profile_' . $id . '.pdf');
            $mail->IsSMTP();
            $mail->Host = "smtp-gw.totisp.net";
            if ($mail->send()) {
                unlink('storage/profile_' . $id . '.pdf');
                Yii::app()->user->setFlash('success', 'The requested profile email has been sent to ' . $email);
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }
        $this->actionProfile($id);
    }

    public function actionMap() {
        $model = Yii::app()->db->createCommand()
                        ->selectDistinct('u.id, title, firstname,lastname, f.name as hospital, addr, gpsc, pict, t.name as specialty, c.dsca')
                        ->from('tbl_users u')
                        ->leftjoin('tbl_profiles p', 'u.id=p.user_id')
                        ->leftjoin('urprf010 c', 'u.id=c.crby_tbl_users')
                        ->leftjoin('urprf011 t', 'c.urprf011_id=t.id')
                        ->leftjoin('urprf030 f', 'u.id=f.crby_tbl_users')
                        ->leftjoin('ursoc020 s', 'u.id=s.crby_tbl_users')
                        ->where("f.gpsc<>''")
                        ->andwhere("f.gpsc<>'(,)'")
                        ->andwhere("f.gpsc like '(%,%)'")
                        ->andwhere("s.pfpt='Yes'")
                        ->andwhere("f.urpms010_id=1")
                        ->andwhere("c.urpms010_id=1")
                        ->andwhere("s.urpms010_id=1")
//                ->limit(1)
                        ->queryAll();

        $this->render('map', array(
            'model' => $model
        ));
    }

    public function newPage() {
        echo '<page_footer style="text-align: left">';
        echo '<table style="width: 100%;text-align: left">';
        echo '<tr style="width: 100%;">';
        echo '<td style="width: 80%;font-size: 12px;color:#4d4d4d">';
        echo 'Copyright © 2014 <b>The Royal College of Ophthalmologists of Thailand</b>';
        echo '</td>';
        echo '<td style="width: 20%;text-align: right">';
        $dt = new DateTime();
        $dateTime = $dt->format('d-M-Y');
        echo 'Date :&nbsp;' . $dateTime;
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</page_footer>';
        echo '</page>';
        //++++++++++++++++++++New Page ++++++++++++++++++++
        echo '<page style="font-family:freeserif;width:100%;">';
        echo '<page_header style="text-align: left">';
        echo '<table style="width: 100%;text-align: left">';
        echo '<tr style="width: 100%;">';
        echo '<td style="width: 80%;font-size: 25px;color: #FBC2C4">';
        echo '<img src="images/rcoptapplogo.png"  align ="left" alt=""/>&nbsp;RCOPT';
        echo '</td>';
        echo '<td style="width: 20%;text-align: right">';
        echo 'Page : [[page_cu]]/[[page_nb]]';
        echo '</td>';
        echo '</tr>';
        echo '</table>';
        echo '</page_header>';
        echo '<table style="width: 100%">';
        echo '<tr><td><table style="width: 100%"><tr><td></td></tr><tr><td></td></tr><tr><td></td></tr><tr><td></td></tr></table></td></tr>';
        echo '<tr><td><table style="width: 100%"><tr><td></td></tr><tr><td></td></tr><tr><td></td></tr><tr><td></td></tr></table></td></tr>';
        echo '</table>';
    }

    //Export to Pdf
    public function actionPdf($id) {
        $pic = Yii::app()->db->createCommand()
                        ->select(array('ursoc020.pict'))
                        ->from('ursoc020')
                        ->where("ursoc020.crby_tbl_users = " . $id . " and ursoc020.pfpt = 'Yes'")
                        ->order('ursoc020.crdt desc')
                        ->queryAll();
        $data = Yii::app()->db->createCommand()
                        ->select(array('tbl_profiles.title', 'tbl_profiles.firstname', 'tbl_profiles.lastname', 'tbl_profiles.sex',
                            'urprf011.name'))
                        ->from('tbl_profiles')
                        ->join('urprf010', 'urprf010.crby_tbl_users = tbl_profiles.user_id')
                        ->join('urprf011', 'urprf011.id = urprf010.urprf011_id')
                        ->where('tbl_profiles.user_id = ' . $id)
                        ->queryAll();
        $data2 = Yii::app()->db->createCommand()
                        ->select(array('urpsn010.dsca', 'urpsn010.lana', 'urpsn010.sbnm'))
                        ->from('urpsn010')
                        ->where('urpsn010.crby_tbl_users = ' . $id)
                        ->queryAll();
        if ($_POST['Profiles']['educ'] != NULL) {
            $educ = Uredu010::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $educ2 = Yii::app()->db->createCommand()
                            ->select(array('uredu011.name', 'uredu005.yrgd', 'uredu005.honr', 'uredu005.yrop', 'uredu012.name as name2'))
                            ->from('uredu005')
                            ->join('uredu011', 'uredu011.id = uredu005.uredu011_id')
                            ->join('uredu012', 'uredu012.id = uredu005.uredu012_id')
                            ->where('uredu005.crby_tbl_users = ' . $id)
                            ->queryAll();
        }
        if ($_POST['Profiles']['prof'] != NULL) {
            $prof = Urprf050::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $prof1 = Urprf020::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
            $prof2 = Urprf030::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
        }
        if ($_POST['Profiles']['publ'] != NULL) {
            $publ = Urprf040::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));

            $publ1 = Urprf045::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
        }
        if ($_POST['Profiles']['cont'] != NULL) {
            $cont = Urcon010::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
        }
        if ($_POST['Profiles']['soci'] != NULL) {
            $soci = Ursoc010::model()->findAll(array(
                        'condition' => 'crby_tbl_users = ' . $id
                    ));
        }

        if ($data != null) {
            $dt = new DateTime();
            $dateTime = $dt->format('d-M-Y');
            $html2pdf = Yii::app()->ePdf->HTML2PDF();
            $html2pdf->WriteHTML($this->renderpartial('_pdf', array(
                        'dateTime' => $dateTime,
                        'pic' => $pic,
                        'data' => $data,
                        'data2' => $data2,
                        //Education
                        'educ' => $educ,
                        'educ2' => $educ2,
                        'checkEdu' => $_POST['Profiles']['educ'],
                        //Profression
                        'prof' => $prof,
                        'prof1' => $prof1,
                        'prof2' => $prof2,
                        'checkProf' => $_POST['Profiles']['prof'],
                        //Publisher
                        'publ' => $publ,
                        'publ1' => $publ1,
                        'checkPubl' => $_POST['Profiles']['publ'],
                        //Contact
                        'cont' => $cont,
                        'checkCont' => $_POST['Profiles']['cont'],
                        //Social
                        'soci' => $soci,
                        'checkSoci' => $_POST['Profiles']['soci'],
                            ), true));
            $html2pdf->Output('Profiles' . date('Ymd') . '.pdf', EYiiPdf::OUTPUT_TO_BROWSER);
        }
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
     * Displays a particular model.
     * @param integer $id the ID of the model to be displayed
     */
    public function actionProfile($id) {
	    throw new CHttpException(503, 'Temporarily unavailable');

        $model = $this->loadModel($id);
        $model_profile = Profiles::model()->findbyattributes(array('user_id' => $id));

        $model_psn = Urpsn010::model()->findbyattributes(array('crby_tbl_users' => $id));
        $model_oph = Uredu005::model()->findbyattributes(array('crby_tbl_users' => $id));

        $model_edu = new Uredu010('search');
        $model_edu->unsetAttributes();  // clear any default values
        $model_edu->crby_tbl_users = $id;

        $model_aop = new Uredu030('search');
        $model_aop->unsetAttributes();  // clear any default values
        $model_aop->crby_tbl_users = $id;

        $model_prf = Urprf010::model()->findallbyattributes(array('crby_tbl_users' => $id));
//        $model_prf = new Urprf010('search');
//        $model_prf->unsetAttributes();  // clear any default values
//        $model_prf->crby_tbl_users = $id;

        $model_mem = new Urprf020('search');
        $model_mem->unsetAttributes();  // clear any default values
        $model_mem->crby_tbl_users = $id;

        $model_work = new Urprf030('search');
        $model_work->unsetAttributes();  // clear any default values
        $model_work->crby_tbl_users = $id;


        $model_pub = new Urprf040('search');
        $model_pub->unsetAttributes();  // clear any default values
        $model_pub->crby_tbl_users = $id;

        $model_rsh = new Urprf045('search');
        $model_rsh->unsetAttributes();  // clear any default values
        $model_rsh->crby_tbl_users = $id;

        $model_awd = new Urprf050('search');
        $model_awd->unsetAttributes();  // clear any default values
        $model_awd->crby_tbl_users = $id;

        $model_con = new Urcon010('search');
        $model_con->unsetAttributes();  // clear any default values
        $model_con->crby_tbl_users = $id;


        $model_soc = new Ursoc010('search');
        $model_soc->unsetAttributes();  // clear any default values
        $model_soc->crby_tbl_users = $id;

        $model_oprf = new Urprf060('search');
        $model_oprf->unsetAttributes();  // clear any default values
        $model_oprf->crby_tbl_users = $id;
        $model_oprf->type = 'Profession';

        $model_oacm = new Urprf060('search');
        $model_oacm->unsetAttributes();  // clear any default values
        $model_oacm->crby_tbl_users = $id;
        $model_oacm->type = 'Academic';

        $model_oedu = new Urprf060('search');
        $model_oedu->unsetAttributes();  // clear any default values
        $model_oedu->crby_tbl_users = $id;
        $model_oedu->type = 'Education';


        $model_pic = new CActiveDataProvider('Ursoc020', array(
                    'criteria' => array(
                        'condition' => 'crby_tbl_users=:crby_tbl_users',
                        'params' => array(':crby_tbl_users' => $id),
                    ),
                ));

        if ($id <> Yii::app()->user->id) {
            if (Yii::app()->user->isGuest) {
                $model_edu->urpms010_id = '1';
//                $model_prf->urpms010_id = '1';
                $model_pub->urpms010_id = '1';
                $model_mem->urpms010_id = '1';
                $model_work->urpms010_id = '1';
                $model_con->urpms010_id = '1';
                $model_soc->urpms010_id = '1';
                $model_rsh->urpms010_id = '1';
                $model_awd->urpms010_id = '1';
                $model_oprf->urpms010_id = '1';
                $model_oacm->urpms010_id = '1';
            } else {
                $model_edu->urpms010_id = '<3';
//                $model_prf->urpms010_id = '<3';
                $model_pub->urpms010_id = '<3';
                $model_mem->urpms010_id = '<3';
                $model_work->urpms010_id = '<3';
                $model_con->urpms010_id = '<3';
                $model_soc->urpms010_id = '<3';
                $model_rsh->urpms010_id = '<3';
                $model_awd->urpms010_id = '<3';
                $model_oprf->urpms010_id = '<3';
                $model_oacm->urpms010_id = '<3';
            }
        }


        $this->render('profile', array(
            'model' => $model,
            'model_edu' => $model_edu,
            'model_prf' => $model_prf,
            'model_pub' => $model_pub,
            'model_mem' => $model_mem,
            'model_work' => $model_work,
            'model_con' => $model_con,
            'model_soc' => $model_soc,
            'model_pic' => $model_pic,
            'model_profile' => $model_profile,
            'model_rsh' => $model_rsh,
            'model_awd' => $model_awd,
            'model_oph' => $model_oph,
            'model_psn' => $model_psn,
            'model_aop' => $model_aop,
            'model_oprf' => $model_oprf,
            'model_oacm' => $model_oacm,
            'model_oedu' => $model_oedu,
        ));
    }

    /**
     * Displays a particular model.
     * @param integer $id the ID of the model to be displayed
     */
    public function actionFind() {
        $model = new Profiles('search');
        $model->unsetAttributes();  // clear any default values
        $model->memtype = 2;
        if (isset($_GET['Search']['textField'])) {
            $model->fullName = $_GET['Search']['textField'];
            Yii::app()->user->setFlash('info', 'ค้นหาจาก ชื่อ-สกุล: ' . $_GET['Search']['textField']);
            $this->render('result', array(
                'model' => $model,
            ));
        } elseif (isset($_GET['CombinedSearch'])) {
            $flash = 'ค้นหาจาก ';
            $model->isCombinedSearch = 1;
            if ($_GET['CombinedSearch']['firstname'] <> '') {
                $model->firstname = $_GET['CombinedSearch']['firstname'];
                $flash .= ' ชื่อ: ' . $_GET['CombinedSearch']['firstname'];
            }

            if ($_GET['CombinedSearch']['lastname'] <> '') {
                $model->lastname = $_GET['CombinedSearch']['lastname'];
                $flash .= ' นามสกุล: ' . $_GET['CombinedSearch']['lastname'];
            }

            if ($_GET['CombinedSearch']['practice'] > 0) {
                $model->practice = $_GET['CombinedSearch']['practice'];
                $flash .= ' สาขาที่สนใจ: ' . Urprf011::model()->findbypk($_GET['CombinedSearch']['practice'])->name;
            }

            if ($_GET['CombinedSearch']['province'] > 0) {
                $model->province = $_GET['CombinedSearch']['province'];
                $flash .= ' จังหวัด: ' . Cmcom010::model()->findbypk($_GET['CombinedSearch']['province'])->name;
            }
            Yii::app()->user->setFlash('info', $flash);
            $this->render('result', array(
                'model' => $model,
            ));


        } else {
            $model = new Urprf011('search');
            $model->unsetAttributes();
            $this->render('find', array(
                'model' => $model,
            ));
        }


    }

    public function actionFindbyProvince($id) {

        $model = new Profiles('search');
        $model->unsetAttributes();  // clear any default values
        $model->memtype = 2;
        $model->isCombinedSearch = 1;
        $model->province = $id;
        $this->render('result', array(
            'model' => $model,
        ));
    }

    public function actionFindbyPractice($id) {
        $model = new Profiles('search');
        $model->unsetAttributes();  // clear any default values
        $model->memtype = 2;
        $model->isCombinedSearch = 1;
        $model->practice = $id;
        $this->render('result', array(
            'model' => $model,
        ));
    }

    /**
     * Displays a particular model.
     * @param integer $id the ID of the model to be displayed
     */
    public function actiongetMapData() {

        $this->renderpartial('getMapData', array(
        ));
    }

    /**
     * Creates a new model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     */
    public function actionCreate() {
        $model = new Users;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Users'])) {
            $model->attributes = $_POST['Users'];
            if ($model->save()) {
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
        $model = new Users;
        $model->attributes = $this->loadModel($id)->attributes;
        $model->id = null;
        $model->isNewRecord = true;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Users'])) {
            $model->attributes = $_POST['Users'];
            if ($model->save()) {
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

        if (isset($_POST['Users'])) {
            $model->attributes = $_POST['Users'];
            if ($model->save()) {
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
                $result = Users::model()->deleteAll('id in (' . $allIds . ')');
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
        $model = new Users('search');
        $model->unsetAttributes();
        if (isset($_GET['Users']))
            $model->attributes = $_GET['Users'];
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
        $model = new Users('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Users']))
            $model->attributes = $_GET['Users'];
        if (isset($_GET['table'])) { //if this is the ajax request from zoomDialog.php
            $model->attributes = $_GET['Users'];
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
                        ->from('users')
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
                        ->from('users')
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
                ->setCellValue('A2', 'Model: Users')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));


        $model = $this->loadModel($id);
        $cell = 3;


        $modelAttributes = $model->getAttributes();
        foreach ($modelAttributes as $i => $attribute) {
            $cell +=1;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A' . ($cell ), $model->getattributelabel($i))->setCellValue('B' . ($cell ), $attribute);
        }
        $objPHPExcel->getActiveSheet()->setTitle('Users');

        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Users-' . date('Y-m-d') . '.xls"');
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
                ->setCellValue('A2', 'Model: Users')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));

        $model = new Users('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Users']))
            $model->attributes = $_GET['Users'];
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
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($col . ($cell ), CHtml::value($model, $head));
                $col++;
            }
        }
        $objPHPExcel->getActiveSheet()->setTitle('Users');
        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Users-' . date('Y-m-d') . '.xls"');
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
        $model = Users::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    /**
     * Performs the AJAX validation.
     * @param CModel the model to be validated
     */
    protected function performAjaxValidation($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'users-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

}
