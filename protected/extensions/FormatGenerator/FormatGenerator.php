<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * You can create format by this widget. It will render 5 rows which are text,year,month,day,sequence. You can
 * sort the order of the row(by drag and drop) to create your own format.
 *@params String $target the input tag that you want this widget to return after save button is clicked if this
 * is not set the widget will render the hiddenField named "format-format" which you can retrieve its values in
 * your controller after form is submitted by $_POST['format-format']
 * @params CModel $model the current model that this widget is resides in the form. This will be used to retrieve
 * the old values when edit the record.
 * 
 * How to use : $this->widget('ext.FormatGenerator.FormatGenerator',array('target'=>'example_id',
 * 'model'=>$model));
 * @author ppetp_000
 */
Yii::import('zii.widgets.jui.CJuiSortable');

class FormatGenerator extends CJuiSortable {

    //put your code here
    public $target;
    public $model;
    public $items = array(
        'format-text' => 'Text',
        'format-year' => 'Year',
        'format-month' => 'Month',
        'format-day' => 'Date',
        'format-hour'=>'Hour',
        'format-minute'=>'Minute',
        'format-second'=>'Second',
        'format-sequence' => 'Sequence',
    );

    public function run() {
        $id = $this->getId();
        if (isset($this->htmlOptions['id']))
            $id = $this->htmlOptions['id'];
        else
            $this->htmlOptions['id'] = $id;

        $this->htmlOptions['class'] = $this->htmlOptions['class'] . ' ' . 'nav navlist format-list';
        $options = CJavaScript::encode($this->options);
        Yii::app()->clientScript->registerScript(__CLASS__ . '#' . $id, '$("#' . $id . '").sortable(' . $options . ');');
        $oldValues = $this->getOldValue();
        $this->generateHtmlTag($oldValues);


        $this->registerCoreScript();
    }

    private function getOldValue() {
        if (!$this->model->isNewRecord) {
            $format = $this->model->fmat;
            $arr = explode('%', $format);
            foreach ($arr as $elem) {
                if (strpos($elem, '{') !== false)
                    $oldValues['text'] = substr($elem, 1, strlen($elem) - 2);
                elseif ($elem == 'YYYY')
                    $oldValues['year'] = 4;
                elseif ($elem == 'yy')
                    $oldValues['year'] = 2;
                elseif (strpos($elem, 's') !== false)
                    $oldValues['sequence'] = strlen($elem);
            }
            return $oldValues;
        } else
            return null;
    }

    private function generateHtmlTag($oldValues) {
        $position = 0;
        echo CHtml::openTag('span',array('class'=>'nav-header'));
        echo 'Create Your Format Here';
        echo CHtml::closeTag('span');
        echo CHtml::openTag($this->tagName, $this->htmlOptions) . "\n";
        $liOptions = array('class' => 'control-group format-list-child', 'style' => 'cursor:move;');
        foreach ($this->items as $id => $label) {
            $liOptions['id'] = $id;
            echo CHtml::openTag('li', $liOptions);
            echo CHtml::label($label, $id, array(
                'class' => 'control-label',
                'style' => 'cursor:move;',
            ));
            echo CHtml::openTag('div', array('class' => 'controls'));
            echo CHtml::openTag('div', array('class' => 'input-append'));
            $textFieldOptions = array();
            if ($id != 'format-year') {
                $textFieldOptions['id'] = $id . '-input';
                if ($id!='format-text' && $id!='format-sequence' && $id!='format-year')
                    $textFieldOptions['readOnly'] = true;
                if ($id == 'format-text' && !empty($oldValues))
                    $value = $oldValues['text'];
                elseif ($id == 'format-sequence' && !empty($oldValues))
                    $value = $oldValues['sequence'];
                elseif($id=='format-month'||$id=='format-day')
                    $value = '2';
                echo CHtml::textField(
                        $id, $value, $textFieldOptions);
            }
            else {
                if (!empty($oldValues) && $oldValues['year'] == 4)
                    $checked = true;
                else
                    $checked = false;
                echo CHtml::openTag('label', array('class' => 'radio inline'));
                echo CHtml::radioButton('format-year-input', $checked, array('id' => 'format-year-4', 'value' => 4, 'class' => 'year-radioBtn'));
                echo CHtml::openTag('label', array('for' => 'format-year-4'));
                echo '4';
                echo CHtml::closeTag('label');
                echo CHtml::closeTag('label');
                echo CHtml::openTag('label', array('class' => 'radio inline'));
                echo CHtml::radioButton('format-year-input', !$checked, array('id' => 'format-year-2', 'value' => 2, 'class' => 'year-radioBtn'));
                echo CHtml::openTag('label', array('for' => 'format-year-2'));
                echo '2';
                echo CHtml::closeTag('label');
                echo CHtml::closeTag('label');
            }
            if ($id != 'format-year' && $id != 'format-text') {
                echo CHtml::openTag('span', array('class' => 'add-on'));
                echo 'Digits';
                echo CHtml::closeTag('span');
            }
            echo CHtml::closeTag('div');
            echo '<a class="close" data-dismiss="format-list-child">&times;</a>';
            echo CHtml::closeTag('div');
            echo CHtml::closeTag('li');
            $position++;
        }
        if (empty($this->target)) {
            echo CHtml::hiddenField('format-format', '', array('id' => 'format-format'));
            $this->target = 'format-format';
        }

        echo CHtml::closeTag($this->tagName);
    }

    private function registerCoreScript() {

        $baseScript = 'function submitFormat(){'
                . 'var prefix = "format-";'
                . 'var format="";'
                . '$("#' . $this->getId() . '").find("li").each(function(index){'
                . 'var id = this.id;'
                . 'switch(id){'
                . 'case prefix+"text":'
                . 'format += "%{"+$("#"+id+"-input").val()+"}";'
                . 'break;'
                . 'case prefix+"year":'
                . 'var yearDigit = $(".year-radioBtn:checked").val();'
                . 'if(yearDigit==4){'
                . 'format += "%YYYY";'
                . '}else{format += "%yy";}'
                . 'break;'
                . 'case prefix+"month":'
                . 'format += "%MM";'
                . 'break;'
                . 'case prefix+"day":'
                . 'format += "%dd";'
                . 'break;'
                . 'case prefix+"sequence":'
                . 'var count = $("#"+id+"-input").val();'
                . 'format += "%";'
                . 'for(i=0;i<count;i++){'
                . 'format += "s";'
                . '}'
                . 'break;'
                . 'case prefix+"hour":'
                . 'format += "%HH";'
                . 'break;'
                . 'case prefix+"minute":'
                . 'format += "%ii";'
                . 'break;'
                . 'case prefix+"second":'
                . 'format += "%ee";'
                . 'break;'
                . ''
                . '}'
                . '});'
                . '$("#' . $this->target . '").val(format);'
                . '}';
        Yii::app()->clientScript->registerScript(__CLASS_ . '-baseScript', $baseScript, CClientScript::POS_END);
        $formatGeneratorScript = '$("button, input[type=button]").click(function(e){submitFormat();});'
                . '$(".close[data-dismiss=\'format-list-child\']").click(function(){console.log($(this).parent().parent().remove());});';
        Yii::app()->clientScript->registerScript(__CLASS__ . '-Script', $formatGeneratorScript, CClientScript::POS_READY);
        $assetFolder = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'assets';
        Yii::app()->assetManager->forceCopy = true;
        $publishedAssetsPath = Yii::app()->assetManager->publish($assetFolder);
        Yii::app()->clientScript->registerScriptFile($publishedAssetsPath . '/js/FormatGenerator.js');
        Yii::app()->clientScript->registerCssFile($publishedAssetsPath . '/css/formatGenerator.css');
    }

}
