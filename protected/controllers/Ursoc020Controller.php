<?php

class Ursoc020Controller extends Controller {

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
                'actions' => array('show'),
                'users' => array('*'),
            ),
            array('allow', // allow authenticated user to perform 'create' and 'update' actions
                'actions' => array('index', 'view', 'update', 'add', 'delete', 'makeProfilePicture'),
                'users' => array('@'),
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => array('admin', 'deleteAll', 'create', 'copy', 'prev', 'next', 'export', 'exportSearch', 'rename'),
                'users' => Helpers::getAdminUsers(),
            ),
            array('deny', // deny all users
                'users' => array('*'),
            ),
        );
    }

    public function actionRename() {
        $directory = '/var/www/html/boat/rcoptwww/images/member/';
        if ($handle = opendir($directory)) {
            while (false !== ($fileName = readdir($handle))) {
                $newName = str_replace(".JPG", ".jpg", $fileName);
                rename($directory . $fileName, $directory . $newName);
            }
            closedir($handle);
        }
        echo 'Done';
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

    public function actionShow($id) {
        $model = $this->loadModel($id);
        $model_profile = Profiles::model()->findbyattributes(array('user_id' => $model->crby_tbl_users));
        $this->render('show', array(
            'model' => $model,
            'model_profile' => $model_profile,
        ));
    }

    /**
     * Creates a new model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     */
    public function actionCreate() {
        $model = new Ursoc020;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Ursoc020'])) {
            $model->attributes = $_POST['Ursoc020'];
            dd($file);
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
        $model = new Ursoc020;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Ursoc020'])) {
            $model->attributes = $_POST['Ursoc020'];
            $model->dsca = str_replace('http://', '', $model->dsca);
            $model->dsca = str_replace('https://', '', $model->dsca);
            if ($model->pfpt == 'Yes') {
                $command = Yii::app()->db->createCommand();
                $command->update('ursoc020', array(
                    'pfpt' => 'No',
                        ), 'crby_tbl_users=:id', array(':id' => Yii::app()->user->id));
            }
            $model->pict = CUploadedFile::getInstance($model, 'pict');
            if ($model->save()) {
                if ($model->pict <> null) {
                    //move file to directory
                    $model->pict->saveAs('images/member/' . $model->id . $model->pict);
                    $model->pict = $model->id . $model->pict;
                    $model->save();
                }

                $prcm = Profile::model()->findbyattributes(array('user_id' => Yii::app()->user->id))->prcm;
                if ($prcm < 100) {
                    $count = Ursoc020::model()->countByAttributes(array('crby_tbl_users' => Yii::app()->user->id));
                    if ($count == 1) {
                        $command = Yii::app()->db->createCommand();
                        $command->update('tbl_profiles', array(
                            'prcm' => $prcm + 10,
                                ), 'user_id=:id', array(':id' => Yii::app()->user->id));
                    }
                }
                Yii::app()->user->setFlash('success', 'Your request has been saved.');
                $this->redirect(array('/users/profile', 'id' => Yii::app()->user->id, 'tabid' => 6));
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('add', array(
            'model' => $model,
        ));
    }

    public function actionCopy($id) {
        $model = new Ursoc020;
        $model->attributes = $this->loadModel($id)->attributes;
        $model->id = null;
        $model->isNewRecord = true;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Ursoc020'])) {
            $model->attributes = $_POST['Ursoc020'];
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

        if (isset($_POST['Ursoc020'])) {
            $model->attributes = $_POST['Ursoc020'];
            $pict = CUploadedFile::getInstance($model, 'pict');
            if (isset($pict)) {
                $model->pict = $pict;
            }
            
            if ($model->save()) {
                if (isset($pict)) {
                    //move file to directory
                    $model->pict->saveAs('images/uploads/' . $model->pict);
                }
                Yii::app()->user->setFlash('success', 'Your request has been saved.');
                $this->redirect(array('/users/profile', 'id' => Yii::app()->user->id, 'tabid' => 6));
            } else {
                Yii::app()->user->setFlash('error', 'Your request cannot be completed.');
            }
        }

        $this->render('update', array(
            'model' => $model,
        ));
    }

    public function actionMakeProfilePicture($id) {

        $command = Yii::app()->db->createCommand();
        $command->update('ursoc020', array(
            'pfpt' => 'No',
                ), 'crby_tbl_users=:id', array(':id' => Yii::app()->user->id));

        $command = Yii::app()->db->createCommand();
        $command->update('ursoc020', array(
            'pfpt' => 'Yes',
                ), 'crby_tbl_users=:userid and id=:id', array(':userid' => Yii::app()->user->id, ':id' => $id));


        Yii::app()->user->setFlash('success', 'Your request has been saved.');
        $this->redirect(array('/users/profile', 'id' => Yii::app()->user->id, 'tabid' => 6));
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
                $this->redirect(array('/users/profile', 'id' => Yii::app()->user->id));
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
                $result = Ursoc020::model()->deleteAll('id in (' . $allIds . ')');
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
        $model = new Ursoc020('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Ursoc020']))
            $model->attributes = $_GET['Ursoc020'];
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
        $model = new Ursoc020('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Ursoc020']))
            $model->attributes = $_GET['Ursoc020'];
        if (isset($_GET['table'])) { //if this is the ajax request from zoomDialog.php
            $model->attributes = $_GET['Ursoc020'];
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
                        ->from('ursoc020')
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
                        ->from('ursoc020')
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
                ->setCellValue('A2', 'Model: Ursoc020')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));


        $model = $this->loadModel($id);
        $cell = 3;


        $modelAttributes = $model->getAttributes();
        foreach ($modelAttributes as $i => $attribute) {
            $cell +=1;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A' . ($cell ), $model->getattributelabel($i))->setCellValue('B' . ($cell ), $attribute);
        }
        $objPHPExcel->getActiveSheet()->setTitle('Ursoc020');

        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Ursoc020-' . date('Y-m-d') . '.xls"');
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
                ->setCellValue('A2', 'Model: Ursoc020')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));

        $model = new Ursoc020('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Ursoc020']))
            $model->attributes = $_GET['Ursoc020'];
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
        $objPHPExcel->getActiveSheet()->setTitle('Ursoc020');
        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Ursoc020-' . date('Y-m-d') . '.xls"');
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
        $model = Ursoc020::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    /**
     * Performs the AJAX validation.
     * @param CModel the model to be validated
     */
    protected function performAjaxValidation($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'ursoc020-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

}
