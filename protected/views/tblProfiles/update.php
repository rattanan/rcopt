<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	''=>array('index'),
	$model->user_id=>array('view','id'=>$model->user_id),
	'Update',
);


?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>