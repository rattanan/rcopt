<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of sidrMenu
 *
 * @author Turbo
 */

/*Every @param except for the three attributes below is based on the sidr options
 * see more detail http://www.berriart.com/sidr/#documentation
 *  */
/*There are 3 additional attributes that has been added(Customization)
     *@param string $theme  you can choose theme btw 'light'(default) and 'dark' 
     *@param string $action action that trigger sidr ,'onClick','onHover'
     *@param mixed  $trigger the trigger that will be use to trigger the sidr
     *array('text'=>'trigger's text','type'=>'area','side'=>'left','htmlOptions'=>array('id'=>'hello world'))
     *Where 'text' is the text value to show as a url link
     *      'type' is the type of the url link if this is set as "area" then it will be render as a transparent
     *panel on the "left/right" side (depend on 'side' you have set)
     *      'side' is the position of the panel (if set 'type' = area) the posiible values are 'left' and 'right'
     *      'htmlOptions' is the html options for the trigger 
     *      */
/*How to use : 
$this->beginWidget('ext.sidrMenu.sidrMenu',array(
                                     'trigger'=>array(
                                         'type'=>'area',
                                         'side'=>'left',
                                         ),
                                          'action'=>'onHover',
                                          'theme'=>'dark'
                                 ));
 * echo "This is the content in your sidr Panel. You can insert anything in btw of beginwidget() and endWidget()";
 * $this->endWidget();
 *  */
class sidrMenu extends CWidget {
    public $name='sidr',$speed='200',$side='left',$source='null',$renaming='true',
           $body='body',$displace='false',
           $onOpen='function(){}',$onClose='function(){}',$theme='light',$action='onClick';
    public $trigger;
    public $headerText;
    private $pinID='icon-wrapper';
    public function init() {
        empty($this->trigger['htmlOptions']['id'])?$this->trigger['htmlOptions']['id']='sidr-trigger':
            $this->trigger['htmlOptions']['id'];
        if( $this->trigger['type']=='area'){
                $this->trigger['text']='';
                empty($this->trigger['side'])?$this->trigger['side']='left':$this->trigger['side'];
                $this->trigger['htmlOptions']['style']=
        'display:block;height:100%;width:50px;position:fixed;top:0px;'.$this->trigger['side'].
                        ':0px';
                
        }
        echo CHtml::link($this->trigger['text'],'#'.$this->name,$this->trigger['htmlOptions']);
        echo CHtml::openTag('div',array('class'=>'sidr-wrapper','id'=>'sidr-wrapper'));
        echo CHtml::openTag('div',array(
            'id'=>$this->name,
        ));
        echo CHtml::openTag('div',array('class'=>'row-fluid','style'=>'background-color: #f5f5f5;'));
        echo CHtml::openTag('div',array('class'=>'span12',
            'style'=>'line-height:10px;padding:12px 3px;color:black;font-weight:bold;text-indent:10px;'
                ));
        echo $this->headerText;
        echo CHtml::openTag('span',array('id'=>'icon-wrapper','status'=>'notpinned','style'=>'margin-left:58%;'));
        echo CHtml::openTag('i',array('class'=>'icon-chevron-right cursor-pointer text-right','id'=>'sidr-pinBtn'));
        echo CHtml::closeTag('i');
        echo CHtml::closeTag('span');
        echo CHtml::closeTag('div');
        
        echo CHtml::closeTag('div');
        
    }
    public function run() {
        echo CHtml::closeTag('div');
        echo CHtml::closeTag('div');
        $this->registerCoreScript();
    }
    protected function registerCoreScript() {
        $assetFolder = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'assets';
        Yii::app()->assetManager->forceCopy=true;
        $publishedAssetsPath = Yii::app()->assetManager->publish($assetFolder);
        if ($this->theme == "light")
            Yii::app()->clientScript->registerCssFile($publishedAssetsPath . '/css/jquery.sidr.light.css');
        else
            Yii::app()->clientScript->registerCssFile($publishedAssetsPath . '/css/jquery.sidr.dark.css');
        Yii::app()->clientScript->registerCssFile($publishedAssetsPath . '/css/jquery.sidr.customize.css');
        $onCloseScript=$this->onClose;
//        $this->action=='onHover'?
//                $onOpenScript = "function(){\$('#$this->name').mouseleave(function(){\$.sidr('close','$this->name');});}"
//              : $onOpenScript=$this->onOpen;
        $onOpenScript=$this->onOpen;
        $script = "$('#".$this->trigger['htmlOptions']['id']."').sidr({"
                . "name:'$this->name',"
                . "speed:$this->speed,"
                . "side:'$this->side',"
                . "source:$this->source,"
                . "renaming:$this->renaming,"
                . "body:'$this->body',"
                . "displace:$this->displace,"
                . "onOpen:$onOpenScript,"
                . "onClose:$onCloseScript,"
                . "action:'$this->action',"
                . "pinID:'$this->pinID'"
                . "});";
        Yii::app()->clientScript->registerScript('sidrScript',$script,CClientScript::POS_READY);
//        $rezScript = '$("#sidr-wrapper").resizable({handles:"e"});';
//        Yii::app()->clientScript->registerScript('sidrResizableScript',$rezScript,CClientScript::POS_READY);
        $baseScriptFnc ='function btnDown(){if($("#'.$this->pinID.'").hasClass("border-inset")){console.log("has class");btnUp();return;}$("#'.$this->pinID.'").addClass("border-inset");$("#'.$this->pinID.'").attr("status","pinned");document.cookie="pinnedStatus=pinned"}'
                . 'function btnUp(){$("#'.$this->pinID.'").removeClass("border-inset");$("#'.$this->pinID.'").attr("status","notpinned");document.cookie="pinnedStatus=notpinned"}';
        Yii::app()->clientScript->registerScript('sidrBaseFunctionScript',$baseScriptFnc,CClientScript::POS_END);
        $pinScript = '$("#icon-wrapper").hover(function(){'
                . '$(this).addClass("border-outset");},'
                . 'function(){$(this).removeClass("border-outset")});'
                . '$("#icon-wrapper").click('
                . 'function(){if(!$(this).hasClass("border-inset")){btnDown();}else{btnUp();}}'
                . ');';
        Yii::app()->clientScript->registerScript('sidrPinnedScript',$pinScript,CClientScript::POS_READY);
//        Yii::app()->clientScript->registerCoreScript('jquery.ui');
        Yii::app()->clientScript->registerScriptFile($publishedAssetsPath . '/js/jquery.sidr.min.js',CClientScript::POS_END);
        
    }

   

}

?>
