<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of zoomDialog
 *
 * @author Turbo
 */
Yii::import('zii.widgets.jui.CJuiDialog');
Yii::import('zii.widgets.grid.CGridView');
class zoomDialog extends CJuiDialog{
    public $trigger;
    public $gridColumns = array('id');
    public $gridCssClass='table table-hover table-striped table-bordered';
    public $gridModel;
    //put your code here
    private $dialogId;
    private $scriptId;
    private $gridViewId;
    public function init(){
        $this->checkMandatory();
        $this->dialogId = 'dialog-'.$this->getId();
        $this->gridViewId = 'gridView-'.$this->getId();
        $this->scriptId = 'script-'.$this->getId();
        $this->htmlOptions['id'] = $this->dialogId;
          parent::init();
          $this->render('gridView',array(
              'columns'=>$this->gridColumns,
              'id'=>$this->gridViewId,
              'model'=>$this->gridModel,
              'itemCssClass'=>$this->gridCssClass,
              ));
//        $gridView = new CGridView();
//        $gridView->ajaxUrl=Yii::app()->controller->createUrl(get_class($this->gridModel)."/admin");
//        $gridView->columns = $this->gridColumns;
//        $gridView->dataProvider = $this->gridModel->search();
//        $gridView->filter = $this->gridModel;
//        $gridView->id = $this->gridViewId;
//        $gridView->itemsCssClass = $this->gridCssClass;
//        $gridView->init();
//        $gridView->run();
    }
    
    public function run(){
        parent::run();
        $scriptStr = '$("#'.$this->trigger.'").click(function(){
                        $("#'.$this->dialogId.'").dialog("open");
                     });';
        Yii::app()->clientScript->registerScript($this->scriptId,$scriptStr,CClientScript::POS_READY);
    }
    public function checkMandatory(){
        if(empty($this->gridModel)){
            throw new CHttpException(
                    '500 Internal Server Error',
                    '$gridModel is not passed as a parameters.In zoomDialog.php'
                    );
        }
        if(empty($this->trigger)){
            throw new CHttpException(
                    '500 Internal Server Error',
                    '$trigger is not passed as a parameters.In zoomDialog.php'
                    );
        }
    }
}

?>
