<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 * Parameters =>
 * $columns
 * $id
 * $model
 * $itemCssClass
 */
$this->widget('zii.widgets.grid.CGridView', array(
//    'ajaxUrl'=>$this->getController()->createUrl(get_class($model).'/admin',array(
//        'zoomDialog'=>1,
//        'columns'=>$columns,
//        'id'=>$id,
//        'itemCssClass'=>$itemCssClass,
//    )),
    'ajaxUrl'=>Yii::app()->baseUrl.'/index.php?r=Tczms003/admin&fromZoomDialog=true',
    'columns' => $columns,
    'dataProvider' => $model->search(),
    'filter' => $model,
    'id' => $id,
    'itemsCssClass' => $itemCssClass,
));
?>
