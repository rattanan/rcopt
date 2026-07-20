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
class ZoomController extends CExtController {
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
				'actions'=>array('index','view','getzoom'),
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
        public function actionGetzoom(){
            //$request is identify that which data that the zoom is searching for
            $request = $_GET['request'];
            //$id is the id column of the $request table
            $id = $_GET['id'];
            switch($request){
                case 'bp'://Business Partner
                    $bpModel = Tczcm100::model()->findByPk($id);
                    echo $bpModel->bpid;//Return Business Partner code
                    break;
                case 'wh'://Warehouse
                    $whModel = Tczms003::model()->findbyPk($id);
                    echo $whModel->cwar;//Return Warehouse Code
                    break;
            }
        }
}

?>
