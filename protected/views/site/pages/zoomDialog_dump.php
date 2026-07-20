
 <?php

 if(empty($model)){
     $model = $table::model();
 }
 if(empty($width)){
     $width='400px';
 }
 if(empty($title)){
     $title = "untitled";
 }
 if(empty($dummyId)){ //If $dummyId is not set, then the returned field will be returned to the receiverId insteadly.
     $dummyId = $receiverId;
 }
 if(empty($ctrlId)){
     $ctrlId='';
 }
 ?>
  <?php
        $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
        'id'=>$table.'Dialog_'.$receiverId,
        // additional javascript options for the dialog plugin
        'options'=>array(
                'title'=>$title,
                'autoOpen'=>false,
                'width'=>$width,
                ),
        ));
    $this->widget('zii.widgets.grid.CGridView',array(
        'id'=>$table.'GridView'.$receiverId,
        'dataProvider'=>  $model->search(),
        'itemsCssClass' => 'table table-hover table-striped table-bordered',
        'ajaxUrl'=>Yii::app()->controller->createUrl($table."/admin",array(
                                        'table'=>$table,
                                        'trigger'=>$trigger,
                                        'title'=>$title,
                                        'width'=>$width,
                                        'columns'=>$columns,
                                        'receiverId'=>$receiverId,
                                        'field'=>$field,
                                        'ctrlId'=>$ctrlId,
                                 )),
	'filter'=>$model,
        'selectionChanged'=>'function(id){
        var id = $.fn.yiiGridView.getSelection(id);
        $.ajax({
                    type:"get",
                    url:"index.php?r=zoom/getzoom&table='.$table.'&field='.$field.'&id="+id,
                    success:function(data){
                             
                                 $("#'.$receiverId.'").val(id);
                                 $("#'.$receiverId.'").focus();
                                 $("#'.$dummyId.'").val(data);
                             
                              $("#'.$table.'Dialog_'.$receiverId.'").dialog("close");
                       }
            });//end $.ajax
            }',
        'columns'=>$columns,
    ));
    
    $this->endWidget('zii.widgets.jui.CJuiDialog');
    
?>
<!---------------Generate Trigger Script------------------>
<?php

if(empty($ctrlId)){
echo '<script type=text/javascript>
      $(document).ready(function(){
      $("#'.$trigger.'").click(function(){
      $("#'.$table.'Dialog_'.$receiverId.'").dialog("open");
      });//end click()
      });//end ready()
      </script>
';
}
else{
echo '<script type=text/javascript>
      $(document).ready(function(){
      $("#'.$trigger.'").click(function(){
      var rawItem = $("#'.$ctrlId.'").val();
      var dialogName;
      switch(rawItem){
      case "Business Partner":
      var table = "Tczcm100";
      break;
      case "Warehouse":
      var table = "Tczms003";
      break;
      }
      dialogName = table+"Dialog_'.$receiverId.'";
      $("#"+dialogName).dialog("open");
      });//end click()
      });//end ready()
      </script>
';
}
?>
 <!---------------- END Warehouse Dialog ---------------->   