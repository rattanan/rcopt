<?php

class TablesController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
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


			array('allow', // allow admin user to perform 'admin' and 'delete' actions
				'actions'=>array('index', 'columnslist'),
				'users'=>Helpers::getAdminUsers(),
			),

		);
	}

	
	public function actionIndex()
	{
		$model=new Tables('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Tables']))
			$model->attributes=$_GET['Tables'];

		$this->render('index',array(
			'model'=>$model,
		));
	}
        public function actionColumnslist() {
        if (Yii::app()->request->isAjaxRequest) {
             $curdb = explode('=', Yii::app()->db->connectionString);
             $column = Yii::app()->db->createCommand()
                            ->select('COLUMN_NAME, COLUMN_COMMENT')
                            ->from('INFORMATION_SCHEMA.COLUMNS')
                            ->where('TABLE_SCHEMA=:table_schema', array(':table_schema' => $curdb[2]))
                            ->andwhere('table_name=:table_name', array(':table_name' => strtolower( $_POST['table_name'])))
                            ->andwhere('COLUMN_NAME<>:column_name', array(':column_name' => 'id'))
                            ->queryAll();

            $columns_result = CHtml::listData($column, 'COLUMN_NAME', 'COLUMN_COMMENT');
            echo "<option value='0'>--Select--</option>";
            foreach ($columns_result as $value => $name)
                echo CHtml::tag('option', array('value' => $value), CHtml::encode($name), true);
        } else {
            throw new CHttpException(400, 'Invalid request.');
        }
    }

	
}
