<?php

/*
 * This widget is the wrapper of bootstrap-datepicker at http://tarruda.github.io/bootstrap-datetimepicker/
 * 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of bootstrapDateTimePicker
 *
 * @author Turbo
 */
class bootstrapDateTimePicker extends CWidget{
    //put your code here
    public $htmlOptions;
    public $model;
    public $attribute;
    public $datePickerID;
    public function init(){
        $this->htmlOptions['autocomplete']='off';
        $this->htmlOptions['data-format']=isset($this->htmlOptions['data-format'])?
                $this->htmlOptions['data-format']:'yyyy/MM/dd hh:mm:ss';
        
        echo CHtml::activeTextField($this->model,$this->attribute,$this->htmlOptions);
        
       
        
        $this->registerScript();
    }
    private function registerScript(){
        $assetFolder = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'assets';
        Yii::app()->assetManager->forceCopy=true;
        $publishedAssetsPath = Yii::app()->assetManager->publish($assetFolder);
        $scriptStr = '$("#'.$this->datePickerID.'").datetimepicker({
                language: "pt-BR"
                });';
        Yii::app()->clientScript->registerScriptFile($publishedAssetsPath.'/js/bootstrap-datetimepicker.min.js',CClientScript::POS_END);
        Yii::app()->clientScript->registerCssFile($publishedAssetsPath . '/css/bootstrap-datetimepicker.min.css');
        Yii::app()->clientScript->registerCssFile($publishedAssetsPath . '/css/bootstrap-datetimepicker.customize.css');
        Yii::app()->clientScript->registerScript($this->datePickerID.'-Script',$scriptStr,CClientScript::POS_READY);
    }
}
