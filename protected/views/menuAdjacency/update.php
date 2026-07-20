<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Menu'=>array('index'),
	$model->title=>array('view','id'=>$model->id),
	'Update',
);


?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>