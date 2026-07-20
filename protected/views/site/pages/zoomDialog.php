
<?php
/* This will render the Dialog with onSelect event. If the record is selected then CGridview will 
 * return the value of the selected record.
 * 
 * Return : 1.CGridview (Inside Dialog)
 *          2.CJuiDialog 
 * 
 * @params String $table name of the table
 * @params String $trigger ID of the trigger element
 * @params String $title title of the dialog, default is "untitled"
 * @params String width of the dialog, default is 400px
 * This must be in the format "@number" follow by "px" or "%"
 * @params Array $columns the column to be display in CGridview
 * @params Array $receiverId = ID of the element that will receive 
 * the return value(id of selected row of the passed table) of the zoom function 
 * @params String $dummyId the ID of the element that is show the dummy value, 
 * default is the first element of $receivers
 * @params Array $field name of the returned field name such as ‘cwar’ =>this will return cwar to the dummy
 * @params String $ctrlId ID of the element that will be the condition that used to 
 * decide which dialog should be call.
 * How to use :
 * 
 * Yii::app()->controller->renderPartial('//site/pages/zoomDialog',array(
  'table' => 'Tczcm100',
  'trigger' => 'sfcoZoomBtn',
  'title' => 'Business Partner',
  'width' => '400px',
  'columns' => array('bpid', 'Name'),
  'receiverId' => array('Whzin200_sfco','sfco_id'),
  'field' => array('bpid','id'),
  'ctrlId' => 'shipFromType',
  ));
 */




/* Set default Value to each parameters */
if (!empty($table)) {
    $table = strtolower($table);
    $table = ucfirst($table);
}
else
    throw new CException(Yii::t('zoomDialog', 'missing  $table aggrument.'));
if (empty($trigger))
    throw new CException(Yii::t('zoomDialog', 'missing  $trigger aggrument.'));
if (empty($columns))
    throw new CException(Yii::t('zoomDialog', 'missing  $columns aggrument.'));
if (empty($model)) {
    $model = $table::model();
}
if (empty($width)) {
    $width = '400px';
}
if (empty($title)) {
    $title = "untitled";
}
if (empty($ctrlId)) {
    $ctrlId = '';
}
if (empty($receiverId))
    throw new CException(Yii::t('zoomDialog', 'missing some $receiverId aggrument.'));
else {
    if (!is_array($receiverId)) {
        $arr_receivers = array();
        array_push($arr_receivers, $receiverId);
    } else {
        $arr_receivers = $receiverId;
    }
}
if (empty($field)) {
    throw new CException(Yii::t('zoomDialog', 'missing some $field aggrument.'));
} else {
    if (!is_array($field)) {
        $arr_fields = array();
        array_push($arr_fields, $field);
    } else {
        $arr_fields = $field;
    }
}
if (empty($dummyId)) {
    //If $dummyId is not set, then the returned field will be returned to the receiverId insteadly.
    $dummyId = $arr_receivers[0];
}
?>
<?php
/*Old Modal Dialog*/
//$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
//    'id' => $table . 'Dialog_' . $arr_receivers[0],
//    // additional javascript options for the dialog plugin
//    'options' => array(
//        'title' => $title,
//        'autoOpen' => false,
//        'width' => $width,
//    ),
//));
/*New Modal Dialog*/
$this->beginWidget('bootstrap.widgets.TbModal', array(
    'id'=>$table.'Dialog_'.$arr_receivers[0],
    'autoOpen'=>false,
    ));
?>
<div class="modal-header">
    <a class="close" data-dismiss="modal">&times;</a>
    <h4><?php echo $title; ?></h4>
</div>
<div class="modal-body" style = "height:500px;">
<?php
/* Gridview Bootstrap */
$selectBtn = array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{select}',
            'buttons' => array
                (
                'select' => array
                    (
                    'label' => 'Select',
                    'icon'=>'ok',
                    'url'=>'$data->id',
                    'click'=>'js:function(e){'
                        . 'e = e || window.event;'
                        . 'e.preventDefault();'
                        . 'var id = $(this).attr("href");'
                    
                    . 'var fields = ' . CJavaScript::encode($arr_fields) . ';'
                    . 'var receivers= ' . CJavaScript::encode($arr_receivers) . ';'
                    . '$.ajax({'
                    . 'type:"get",'
                    . 'url:"index.php?r=zoom/getZoom&table=' . $table . '&fields="+fields+"&id="+id,'
                    . 'success:function(data){
                                   var filledFields = $.parseJSON(data);
                                   for(var i=0;i<filledFields.length;i++){
                                        if($("#"+receivers[i]).is("input")){
                                        $("#"+receivers[i]).val(filledFields[i]);
                                        $("#"+receivers[i]).focus();
                                        }
                                        else{
                                        console.log(receivers[i]);
                                        $("#"+receivers[i]).text(filledFields[i]);
                                        }
                                        
                                        
                                     }
                              /*Old Trigger Script*/
                              //$("#' . $table . 'Dialog_' . $arr_receivers[0] . '").dialog("close");
                                $("#' . $table . 'Dialog_' . $arr_receivers[0] . '").modal("toggle");
                       }'
                    . '});'
                        . '}'
                ),
            ),
        );
if(!empty($columns)){
    $gridColumns = $columns;
    array_unshift($gridColumns,$selectBtn);
}
    
$this->widget('bootstrap.widgets.TbGridView', array(
    'ajaxUrl' => Yii::app()->controller->createUrl($table . "/admin", array(
        'table' => $table,
        'trigger' => $trigger,
        'title' => $title,
        'width' => $width,
        'columns' => $columns,
        'receiverId' => $arr_receivers,
        'field' => $arr_fields,
        'ctrlId' => $ctrlId,
    )),
    'columns' => $gridColumns,
    'dataProvider' => $model->search(empty($searchConditions)?null:$searchConditions),
    'filter' => $model,
    'id' => $table . 'GridView_' . $arr_receivers[0],
    'selectionChanged' => 'function(id){
        var id = $.fn.yiiGridView.getSelection(id);
        var fields = ' . CJavaScript::encode($arr_fields) . ';
        var receivers= ' . CJavaScript::encode($arr_receivers) . ';
        $.ajax({
                    type:"get",
                    url:"index.php?r=zoom/getZoom&table=' . $table . '&fields="+fields+"&id="+id,
                    success:function(data){
                                   var filledFields = $.parseJSON(data);
                                   for(var i=0;i<filledFields.length;i++){
                                        $("#"+receivers[i]).val(filledFields[i]);
                                        $("#"+receivers[i]).focus();
                                     }
                              /*Old Trigger Script*/
                              //$("#' . $table . 'Dialog_' . $arr_receivers[0] . '").dialog("close");
                                $("#' . $table . 'Dialog_' . $arr_receivers[0] . '").modal("toggle");
                       }
            });//end $.ajax
            }',
    'type' => 'striped bordered condensed',
));
/* Gridview Aboud Theme */
/* $this->widget('zii.widgets.grid.CGridView', array(
  'id' => $table . 'GridView_' . $arr_receivers[0],
  'dataProvider' => $model->search(),
  'itemsCssClass' => 'table table-hover table-striped table-bordered',
  'ajaxUrl' => Yii::app()->controller->createUrl($table . "/admin", array(
  'table' => $table,
  'trigger' => $trigger,
  'title' => $title,
  'width' => $width,
  'columns' => $columns,
  'receiverId' => $arr_receivers,
  'field' => $arr_fields,
  'ctrlId' => $ctrlId,
  )),
  'filter' => $model,
  'selectionChanged' => 'function(id){
  var id = $.fn.yiiGridView.getSelection(id);
  var fields = ' . CJavaScript::encode($arr_fields) . ';
  var receivers= ' . CJavaScript::encode($arr_receivers) . ';
  $.ajax({
  type:"get",
  url:"index.php?r=zoom/getZoom&table=' . $table . '&fields="+fields+"&id="+id,
  success:function(data){
  var filledFields = $.parseJSON(data);
  for(var i=0;i<filledFields.length;i++){
  $("#"+receivers[i]).val(filledFields[i]);
  $("#"+receivers[i]).focus();
  }
  $("#' . $table . 'Dialog_' . $arr_receivers[0] . '").dialog("close");
  }
  });//end $.ajax
  }',
  'columns' => $columns,
  )); */
?>
    </div> <!--End modal-body-->
<?php
$this->endWidget();
?>
<!---------------Generate Trigger Script------------------>
<?php
if (empty($ctrlId)) {
    $scriptStr= 
      '$("#' . $trigger . '").click(function(){
      /*Old Trigger Script*/
      //$("#' . $table . 'Dialog_' . $arr_receivers[0] . '").dialog("open");
      /*New Trigger Script*/
      $("#' . $table . 'Dialog_' . $arr_receivers[0] . '").modal("toggle");
      });//end click()';
    Yii::app()->clientScript->registerScript($table.'-zoomScript',$scriptStr,CClientScript::POS_READY);
} else {
    $scriptStr= 
      '$("#' . $trigger . '").click(function(){
      var rawItem = $("#' . $ctrlId . '").val();
      var dialogName;
      switch(rawItem){
      case "Business Partner":
      var table = "Tczcm100";
      break;
      case "Warehouse":
      var table = "Tczms003";
      break;
      }
      dialogName = table+"Dialog_' . $arr_receivers[0] . '";
      $("#"+dialogName).dialog("open");
      });//end click()
      ';
    Yii::app()->clientScript->registerScript($table.'-zoomScript',$scriptStr,CClientScript::POS_READY);
}
?>