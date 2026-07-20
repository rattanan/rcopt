<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of ZoomController
 *
 * @author Turbo
 */
class ZoomController extends RController {
    //put your code here
    public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
//                        'rights',
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('index','view','getzoom'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update','test'),
				'users'=>array('@'),
			),
			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('admin','delete'),
				'users'=>array('admin'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}
        public function actionGetzoom(){
            //$request is identify that which data that the zoom is searching for
            $table = $_GET['table'];
            $fields = array();
            $fields = split(',', $_GET['fields']);
            $fieldsValue = array();
            //$id is the id column of the $request table
            $id = $_GET['id'];
            $model = $table::model()->findByPk($id);
        foreach($fields as $field){
            if(strpos($field,'.')!==false){
                $relationField=array();
                $relationField = split('\.',$field);
                $field = $model->$relationField[0]->$relationField[1];
            }
            else
            $field = $model->$field;
            array_push($fieldsValue,$field);
        }
            echo CJSON::encode($fieldsValue);
        }
        
        public function actionTest(){
            /*
             * This action is used to test only(during developing).
             */
            //$request is identify that which data that the zoom is searching for
            $table = $_GET['table'];
            $fields = array();
            $fields = split(',', $_GET['fields']);
            $fieldsValue = array();
            //$id is the id column of the $request table
            $id = $_GET['id'];
            $model = $table::model()->findByPk($id);
        foreach($fields as $field){
            $field = $model->$field;
            array_push($fieldsValue,$field);
        }
            echo CJSON::encode($fieldsValue);
        }
       
}

?>
