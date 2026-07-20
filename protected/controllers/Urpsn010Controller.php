<?php

class Urpsn010Controller extends Controller {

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
                'actions' => array('index', 'view', 'update', 'add', 'otherPosition', 'OtherNationality'),
                'users' => array('@'),
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => array('admin', 'delete', 'deleteAll', 'create', 'copy', 'prev', 'next', 'export', 'exportSearch'),
                'users' => Helpers::getAdminUsers(),
            ),
            array('deny', // deny all users
                'users' => array('*'),
            ),
        );
    }

    public function actionOtherPosition() {
        if ($_POST['Urpsn010']['urpsn011_id'] == 6)
            echo '<div class="control-group ">
                <label class="control-label" for="opos">โปรดระบุ</label>
                <div class="controls">
                    ' . CHtml::textField("Urpsn010[opos]", '', array('maxlength' => 45)) . '
                        <span class="help-inline error" id="Urpsn010_opos_em_" style="display: none;"></span>
                </div>
            </div>';
    }

    public function actionOtherNationality() {
        if ($_POST['Urpsn010']['naty'] == 'อื่น ๆ')
            echo '<div class="control-group ">
                <label class="control-label" for="opos">โปรดระบุ</label>
                <div class="controls">
                    ' . CHtml::textField("Urpsn010[onty]", '', array('maxlength' => 45)) . '
                        <span class="help-inline error" id="Urpsn010_onty_em_" style="display: none;"></span>
                </div>
            </div>';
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
        $model = new Urpsn010;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Urpsn010'])) {
            $model->attributes = $_POST['Urpsn010'];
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

    public function actionAdd() {
        $id = Urpsn010::model()->findbyattributes(array('crby_tbl_users' => Yii::app()->user->id))->id;
        if ($id > 0) {
            $model = $this->loadModel($id);
        } else {
            $model = new Urpsn010;
        }

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);
        $profile = Profile::model()->findbyattributes(array('user_id' => Yii::app()->user->id));

        if (isset($_POST['Urpsn010'])) {
            $model->attributes = $_POST['Urpsn010'];
            if (isset($_POST['brdt_day'])) {
                $brdt= $_POST['brdt_year'] . '-'. $_POST['brdt_month']  . '-'. $_POST['brdt_day'];
                
                if ((strtotime($myDateString)))
                $model->brdt = $brdt;
            }
            if ($model->urpsn011_id <> 6) {
                $model->opos = '';
            }
            if ($model->naty <> 'อื่น ๆ') {
                $model->onty = '';
            }
            if ($model->save()) {
                $prcm = $profile->prcm;
                if ($prcm < 100) {
                    $count = Urcon010::model()->countByAttributes(array('crby_tbl_users' => Yii::app()->user->id));
                    if ($count == 1) {
                        $command = Yii::app()->db->createCommand();
                        $command->update('tbl_profiles', array(
                            'prcm' => $prcm + 10,
                                ), 'user_id=:id', array(':id' => Yii::app()->user->id));
                    }
                }
                Yii::app()->user->setFlash('success', 'Your request has been saved.');
                $this->redirect(array('/users/profile', 'id' => Yii::app()->user->id));
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('add', array(
            'model' => $model,
            'profile' => $profile
        ));
    }

    public function actionCopy($id) {
        $model = new Urpsn010;
        $model->attributes = $this->loadModel($id)->attributes;
        $model->id = null;
        $model->isNewRecord = true;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Urpsn010'])) {
            $model->attributes = $_POST['Urpsn010'];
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

        if (isset($_POST['Urpsn010'])) {
            $model->attributes = $_POST['Urpsn010'];
            if ($model->urpsn011_id <> 6) {
                $model->opos = '';
            }
            if ($model->naty <> 'อื่น ๆ') {
                $model->onty = '';
            }
            if ($model->save()) {
                Yii::app()->user->setFlash('success', 'Your request has been saved.');
                $this->redirect(array('/users/profile', 'id' => $model->crby_tbl_users));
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
                $result = Urpsn010::model()->deleteAll('id in (' . $allIds . ')');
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
        $model = new Urpsn010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Urpsn010']))
            $model->attributes = $_GET['Urpsn010'];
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
        $model = new Urpsn010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Urpsn010']))
            $model->attributes = $_GET['Urpsn010'];
        if (isset($_GET['table'])) { //if this is the ajax request from zoomDialog.php
            $model->attributes = $_GET['Urpsn010'];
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
                        ->from('urpsn010')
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
                        ->from('urpsn010')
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
                ->setCellValue('A2', 'Model: Urpsn010')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));


        $model = $this->loadModel($id);
        $cell = 3;


        $modelAttributes = $model->getAttributes();
        foreach ($modelAttributes as $i => $attribute) {
            $cell +=1;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A' . ($cell ), $model->getattributelabel($i))->setCellValue('B' . ($cell ), $attribute);
        }
        $objPHPExcel->getActiveSheet()->setTitle('Urpsn010');

        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Urpsn010-' . date('Y-m-d') . '.xls"');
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
                ->setCellValue('A2', 'Model: Urpsn010')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));

        $model = new Urpsn010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Urpsn010']))
            $model->attributes = $_GET['Urpsn010'];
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
        $objPHPExcel->getActiveSheet()->setTitle('Urpsn010');
        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Urpsn010-' . date('Y-m-d') . '.xls"');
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
        $model = Urpsn010::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    /**
     * Performs the AJAX validation.
     * @param CModel the model to be validated
     */
    protected function performAjaxValidation($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'urpsn010-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

}
