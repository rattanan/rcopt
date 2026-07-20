<?php

class Arart010Controller extends Controller {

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
                'actions' => array('list', 'detail', 'thumb', 'find', 'preview', 'updateimage'),
                'users' => array('*'),
            ),
            array('allow', // allow authenticated user to perform 'create' and 'update' actions
                'actions' => array('index', 'create', 'view'),
                'users' => array('@'),
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => array('admin', 'delete', 'deleteAll', 'update', 'copy', 'prev', 'next', 'export', 'exportSearch'),
                'users' => Helpers::getAdminUsers(),
            ),
            array('deny', // deny all users
                'users' => array('*'),
            ),
        );
    }

    public function actionFind() {
        if (isset($_POST['Search'])) {
            $model = new CActiveDataProvider('Arart010', array(
                'criteria' => array(
                    'condition' => '(name like \'%' . $_POST['Search']['textField'] . '%\' or intro like \'%' . $_POST['Search']['textField'] . '%\' or body like \'%' . $_POST['Search']['textField'] . '%\') ',
                ),
            ));

            $model_wb = new CActiveDataProvider('Wbtpc010', array(
                'criteria' => array(
                    'condition' => 'name like \'%' . $_POST['Search']['textField'] . '%\'',
                ),
            ));
            $this->render('list', array(
                'model' => $model,
                'model_wb' => $model_wb
            ));
        } else {
            $this->redirect(array('/site/index'));
        }
    }

    public function actionThumb($id) {
        $model = new CActiveDataProvider('Arart010', array(
            'criteria' => array(
                'condition' => 'arcat010_id=:id',
                'params' => array(':id' => $id),
            ),
            'pagination' => array(
                'pageSize' => 12,
            ),
        ));
        $this->render('thumb', array(
            'model' => $model,
        ));
    }

    public function actionList($id) {

        if (isset($_POST['Search'])) {
            $model = new CActiveDataProvider('Arart010', array(
                'criteria' => array(
                    'condition' => 'arcat010_id=:id and pubd="Yes"' .
                    '(name like \'%' . $_POST['Search']['textField'] . '%\' or intro like \'%' . $_POST['Search']['textField'] . '%\' or body like \'%' . $_POST['Search']['textField'] . '%\') ',
                    'params' => array(':id' => $id,),
                    'order' => 'lmdt desc'
                ),
            ));
        } else {
            $model = new CActiveDataProvider('Arart010', array(
                'criteria' => array(
                    'condition' => 'arcat010_id=:id and pubd="Yes"',
                    'params' => array(':id' => $id),
                    'order' => 'lmdt desc'
                ),
            ));
        }


        $this->render('list', array(
            'model' => $model,
        ));
    }

    public function actionUpdateimage() {
        $sql = "select * from arart010 where pimg is null order by id desc";
        $arart010 = Arart010::model()->findAllBySql($sql, $params);
        $dir = '/var/www/rcoptwww/images/uploads';
        $files = scandir($dir);

        foreach ($arart010 as $a) {
            $id = (string) $a->id;
            echo $id;
            foreach ($files as $key => $f) {
                if (substr($f, 0, strlen($id)) == $id) {
                    Yii::app()->db->createCommand("update arart010 set pimg='".$f."' where id=" .$id )->query();
                     echo $a->id . ":" . $f . "<br>";
                     
                }  
               
            }
        }
    }

    public function actionDetail($id) {
        $model = $this->loadModel($id);
//        $model->hits = $model->hits + 1;
//        $pimg = CUploadedFile::getInstance($model, 'pimg');
//        if (isset($pimg)) {
//            $model->pimg = $pimg;
//        }
//
//        if ($model->save()) {
////                Yii::app()->user->setFlash('success', 'Your request has been saved.');
//        } else {
//            Yii::app()->user->setFlash('error', 'Your request cannot be completed. ' . print_r($model->getErrors(), true));
//        }
        $this->render('detail', array(
            'model' => $model,
        ));
    }

    public function actionPreview($id) {
        $this->layout = '//layouts/column1';
        $model = $this->loadModel($id);
//        $model->hits = $model->hits + 1;
//        $pimg = CUploadedFile::getInstance($model, 'pimg');
//        if (isset($pimg)) {
//            $model->pimg = $pimg;
//        }
//
//        if ($model->save()) {
////                Yii::app()->user->setFlash('success', 'Your request has been saved.');
//        } else {
//            Yii::app()->user->setFlash('error', 'Your request cannot be completed. ' . print_r($model->getErrors(), true));
//        }
        $this->render('detail', array(
            'model' => $model,
        ));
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
        $model = new Arart010;

        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_GET['catid']))
            $model->arcat010_id = $_GET['catid'];
        if (isset($_POST['Arart010'])) {
            $model->attributes = $_POST['Arart010'];
            $model->pimg = CUploadedFile::getInstance($model, 'pimg');
            if ($model->save()) {
                if ($model->pimg <> null) {
                    //move file to directory
                    $model->pimg->saveAs('images/uploads/' . $model->id . $model->pimg);
                    $model->pimg = $model->id . $model->pimg;
                    $model->save();
                }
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
        $model = new Arart010;
        $model->attributes = $this->loadModel($id)->attributes;
        $model->id = null;
        $model->isNewRecord = true;


        // Uncomment the following line if AJAX validation is needed
        $this->performAjaxValidation($model);

        if (isset($_POST['Arart010'])) {
            $model->attributes = $_POST['Arart010'];
            $model->pimg = CUploadedFile::getInstance($model, 'pimg');
            if ($model->save()) {
                if ($model->pimg <> null) {
                    //move file to directory
                    $model->pimg->saveAs('images/uploads/' . $model->pimg);
                }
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

        if (isset($_POST['Arart010'])) {
            $model->attributes = $_POST['Arart010'];
            $pimg = CUploadedFile::getInstance($model, 'pimg');
            if (isset($pimg)) {
                $model->pimg = $pimg;
            }

            if ($model->save()) {
                if (isset($pimg)) {
                    //move file to directory
                    $model->pimg->saveAs('images/uploads/' . $model->pimg);
                }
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
                $result = Arart010::model()->deleteAll('id in (' . $allIds . ')');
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
        $model = new Arart010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Arart010']))
            $model->attributes = $_GET['Arart010'];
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
        $model = new Arart010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Arart010']))
            $model->attributes = $_GET['Arart010'];
        if (isset($_GET['table'])) { //if this is the ajax request from zoomDialog.php
            $model->attributes = $_GET['Arart010'];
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
                ->from('arart010')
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
                ->from('arart010')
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
                ->setCellValue('A2', 'Model: Arart010')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));


        $model = $this->loadModel($id);
        $cell = 3;


        $modelAttributes = $model->getAttributes();
        foreach ($modelAttributes as $i => $attribute) {
            $cell += 1;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A' . ($cell ), $model->getattributelabel($i))->setCellValue('B' . ($cell ), $attribute);
        }
        $objPHPExcel->getActiveSheet()->setTitle('Arart010');

        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Arart010-' . date('Y-m-d') . '.xls"');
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
                ->setCellValue('A2', 'Model: Arart010')
                ->setCellValue('A3', 'Date: ' . date('Y-m-d'));

        $model = new Arart010('search');
        $model->unsetAttributes();  // clear any default values
        if (isset($_GET['Arart010']))
            $model->attributes = $_GET['Arart010'];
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
                $cell += 1;
                $col = 'A';
                foreach ($modelAttributes as $i => $attribute) {
                    $headers[] = $i;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue($col . ($cell ), $model->getattributelabel($i));
                    $col++;
                }
                $count += 1;
            }
            $cell += 1;
            $col = 'A';
            foreach ($headers as $head) {
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue($col . ($cell ), CHtml::value($model, $head));
                $col++;
            }
        }
        $objPHPExcel->getActiveSheet()->setTitle('Arart010');
        $objPHPExcel->setActiveSheetIndex(0);

        ob_end_clean();
        ob_start();

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Arart010-' . date('Y-m-d') . '.xls"');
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
        $model = Arart010::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    /**
     * Performs the AJAX validation.
     * @param CModel the model to be validated
     */
    protected function performAjaxValidation($model) {
        if (isset($_POST['ajax']) && $_POST['ajax'] === 'arart010-form') {
            echo CActiveForm::validate($model);
            Yii::app()->end();
        }
    }

}
