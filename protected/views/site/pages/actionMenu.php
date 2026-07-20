<?php
//This file will enabled all buttons, you can pass parameters to disable any buttons you want

if (!isset($disableSet)) {
    //Enable all buttons
    $disableSet = array(1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1);
    
}
if(!isset($formId)){
    $formId="";
}
$buttonSet = array('saveExitBtn','saveBtn','detailBtn','printBtn','deleteBtn','copyBtn','undoBtn','refreshBtn',
        'findBtn','firstBtn','prevBtn','nextBtn','lastBtn','txtBtn','attachBtn'
        );
if(!isset($model)){
   $this->widget('ext.JuiButtonSet.JuiButtonSet', array(
    'items' => array(
        array(
            'label' => 'Save Exit',
            'icon' => 'close',
            'icon-position' => 'left',
            'url' => array('create'),
            'itemOptions' => array(
                'id' => 'saveExitBtn',
                ),
        ),
        array(
            'label' => 'Save',
            'icon' => 'disk',
            'icon-position' => 'left',
            'itemOptions' => array(
                'id' => 'saveBtn',
                'disabled'=>false,
            ),
        ),
        array(
            'label' => 'Detail',
            'icon' => 'script',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'detailBtn'),
        ),
        array(
            'label' => 'Print',
            'icon' => 'print',
            'icon-position' => 'left',
            'url' => array('create'),
            'itemOptions' => array('id' => 'printBtn'),
        ),
        array(
            'label' => 'Delete',
            'icon' => 'trash',
            'icon-position' => 'left',
            //set id of the button so that it can notify jquery to prompt msg before delete
            'itemOptions' => array('id' => 'deleteBtn'),
        ),
        array(
            'label' => 'Copy',
            'icon' => 'copy',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'copyBtn'),
//            'url'=>array('index','id'=>'new','copy'=>$dataset->id)
        ),
        array(
            'label' => 'Undo',
            'icon' => 'arrowreturnthick-1-w',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'undoBtn'),
        ),
        array(
            'label' => 'Refresh',
            'icon' => 'refresh',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'refreshBtn'),
        ),
        array(
            'label' => 'Find',
            'icon' => 'search',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'findBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'seek-first',
            'icon-position' => 'top',
            'itemOptions' => array('id' => 'firstBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'triangle-1-w',
            'icon-position' => 'top',
            'itemOptions' => array('id' => 'prevBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'triangle-1-e',
            'icon-position' => 'top',
            'itemOptions' => array('id' => 'nextBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'seek-end',
            'icon-position' => 'top',
            'itemOptions' => array('id' => 'lastBtn'),
        ),
        array(
            'label' => 'Note',
            'icon' => 'pencil',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'txtBtn'),
        ),
        array(
            'label' => 'Attach',
            'icon' => 'suitcase',
            'icon-position' => 'left',
            'url' => array('create'),
            'itemOptions' => array('id' => 'attachBtn'),
        ),
    ),
    'htmlOptions' => array('style' => 'clear: both;'),
)); 
}
else{
    $this->widget('ext.JuiButtonSet.JuiButtonSet', array(
    'items' => array(
        array(
            'label' => 'Save Exit',
            'icon' => 'close',
            'icon-position' => 'left',
            'url' => array('create'),
            'itemOptions' => array(
                'id' => 'saveExitBtn',
                ),
        ),
        array(
            'label' => 'Save',
            'icon' => 'disk',
            'icon-position' => 'left',
            'itemOptions' => array(
                'id' => 'saveBtn',
                'disabled'=>false,
            ),
        ),
        array(
            'label' => 'Detail',
            'icon' => 'script',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'detailBtn'),
        ),
        array(
            'label' => 'Print',
            'icon' => 'print',
            'icon-position' => 'left',
            'url' => array('create'),
            'itemOptions' => array('id' => 'printBtn'),
        ),
        array(
            'label' => 'Delete',
            'icon' => 'trash',
            'icon-position' => 'left',
            //set id of the button so that it can notify jquery to prompt msg before delete
            'itemOptions' => array('id' => 'deleteBtn'),
        ),
        array(
            'label' => 'Copy',
            'icon' => 'copy',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'copyBtn'),
//            'url'=>array('index','id'=>'new','copy'=>$dataset->id)
        ),
        array(
            'label' => 'Undo',
            'icon' => 'arrowreturnthick-1-w',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'undoBtn'),
        ),
        array(
            'label' => 'Refresh',
            'icon' => 'refresh',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'refreshBtn'),
        ),
        array(
            'label' => 'Find',
            'icon' => 'search',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'findBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'seek-first',
            'icon-position' => 'top',
            'url' => array('view', 'id' => $this->getMinID()),
            'itemOptions' => array('id' => 'firstBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'triangle-1-w',
            'icon-position' => 'top',
           'url'=>array('view','id'=>$this->getPrevID($model->id)),
            'itemOptions' => array('id' => 'prevBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'triangle-1-e',
            'icon-position' => 'top',
            'url'=>array('view','id'=>$this->getNextID($model->id)),
            'itemOptions' => array('id' => 'nextBtn'),
        ),
        array(
            'label' => '',
            'icon' => 'seek-end',
            'icon-position' => 'top',
            'url' => array('view', 'id' => $this->getMaxID()),
            'itemOptions' => array('id' => 'lastBtn'),
        ),
        array(
            'label' => 'Note',
            'icon' => 'pencil',
            'icon-position' => 'left',
            'itemOptions' => array('id' => 'txtBtn'),
        ),
        array(
            'label' => 'Attach',
            'icon' => 'suitcase',
            'icon-position' => 'left',
            'url' => array('create'),
            'itemOptions' => array('id' => 'attachBtn'),
        ),
    ),
    'htmlOptions' => array('style' => 'clear: both;'),
));
}

?>
<script type="text/javascript">
    function validateDelete() {
        var tableCode = getTableCode();
        var id = $("#id").val();
        var code = $("#runningCode").text();
        var aggree = confirm('Do you want to delete ' + code + " ?");
        if (aggree) {
            //if Ok button is cliked then delete it
            window.location.replace("index.php?r=" + tableCode + "/delete&id=" + id);
        }
        else
            return;
    }
    function refreshPage() {

        window.location.replace(document.URL);
    }
    $(document).ready(function() {
        //Navigation Menu button Script
        $("#saveBtn").click(function() {
            $("#<?php echo $formId; ?>").submit();
        });
        $("#deleteBtn").click(validateDelete);
        $("#undoBtn").click(refreshPage);
        $("#refreshBtn").click(refreshPage);
        
    });
</script>