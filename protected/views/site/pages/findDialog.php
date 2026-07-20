<?php

$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'findDialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Find',
        'autoOpen' => false,
    ),
));
//=========== dialog content ==================
echo CHtml::beginForm($this->createUrl('find/index'), 'post');
echo CHtml::label('Order Origin', false);
echo CHtml::dropDownList('find_oorgList', '', Helpers::enumItem($model, 'oorg'));
echo CHtml::label('Order', false);
echo CHtml::textField('find_orno', '');
echo CHtml::button('zoom', array('id' => 'ornoZoomBtn'));
echo CHtml::submitButton('OK', array('id' => 'find_okBtn'));
echo CHtml::button('Cancel', array('id' => 'find_cancelBtn'));
echo CHtml::hiddenField('request', 'whsingOrder');
echo CHtml::endForm();
//=================================================
$this->endWidget('zii.widgets.jui.CJuiDialog');
?>
