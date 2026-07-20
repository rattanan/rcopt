<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of FindController
 *
 * @author Turbo
 */
class FindController extends Controller{
    //put your code here
     public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
			'postOnly + delete', // we only allow deletion via POST request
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
				'actions'=>array('index','view'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create' and 'update' actions
				'actions'=>array('create','update'),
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
        public function actionIndex(){
            $oorg = $_POST['find_oorgList'];
            $orno = $_POST['find_orno'];
            $request = $_POST['request'];
            switch($request){
                case 'whsingOrder':
                    $sql = "select * from whzin200 where oorg='".$oorg."'";
                    if(!empty($orno)){
                        $sql = $sql." and orno LIKE '%".$orno."%'";
                    }
                    $model = Whzin200::model()->findBySql($sql);
                    if(empty($model)){
                        //if no result match then fetch only one condition 'oorg=$oorg'
                        $sql = "select * from whzin200 where oorg='".$oorg."'";
                        $model=  Whzin200::model()->findBySql($sql);
                        //if no result match again then show the first record
                        if(empty($model))
                        $model = Whzin200::model()->findBySql('select * from whzin200 LIMIT 0,1');
                    }
                    //if model still empty that mean no data in table so return '#'
                    if(empty($model))
                        $model->id="#";
                    $this->redirect(array('Whzin200/index','id'=>$model->id));
                    break;
                
            }
            
        }
}

?>
