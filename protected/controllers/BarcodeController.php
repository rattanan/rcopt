<?php

class BarcodeController extends Controller {
    /**
     * Displays a particular model.
     */

    /**
     * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
     * using two-column layout. See 'protected/views/layouts/column2.php'.
     */
    public function init() {
        require_once( Yii::getPathOfAlias('application.components') . DIRECTORY_SEPARATOR . 'phpqrcode/qrlib.php');
    }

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
                'actions' => array( 'sms', 'qr'),
                'users' => array('*'),
            ),
            array('allow', // allow admin user to perform 'admin' and 'delete' actions
                'actions' => array(),
                'users' => Helpers::getAdminUsers(),
            ),
            array('deny', // deny all users
                'users' => array('*'),
            ),
        );
    }

    public function actionSms() {
        $result = sendsms::send($_GET['to'], $_GET['msg']);
        if ($result == 1) {
            echo "SENT: " . date('Y-m-d H:i:s');
        } else {
            echo "FAIL: " . $result . " " .date('Y-m-d H:i:s');
        }
        
    }
    public function actionQr($text) {
//        if (isset(Yii::app()->session['text']))
//            $text = Yii::app()->session['text'];
        QRcode::png($text);
        
    }
    

}

?>
