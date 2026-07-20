<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	''=>array('index'),
	$model->name=>array('view','id'=>$model->name),
	'Update',
);


?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>