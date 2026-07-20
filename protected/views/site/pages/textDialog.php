<?php
if(!isset($isView)){
    $isView = 0;
}
if(!isset($text)){
    $text="";
}
$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => $dialogId,
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Text Attachment',
        'autoOpen' => false,
        //After dialog is closed, copy value from this textArea to the real 'textArea' in the form
        'close' => 'js:function(){
                       var txtaTemp = $("#txtaTemp").val();
                       $("#'.$receiverId.'").val(txtaTemp);
                       }'//end function
    ),
));
echo CHtml::textArea('txta', $text, array('rows' => 15, 'cols' => 150, 
    'placeholder' => 'Enter your text here', 'id' => 'txtaTemp','disabled'=>$isView));
$this->endWidget('zii.widgets.jui.CJuiDialog');
?>
<script type="text/javascript">
    $(document).ready(function(){
        $("#<?php echo $trigger; ?>").click(function(){
           $("#<?php echo $dialogId; ?>").dialog("open"); 
        });
    });
</script>