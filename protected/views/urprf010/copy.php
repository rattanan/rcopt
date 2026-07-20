<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Practice of Interest'=>array('index'),
	'Copy',
);


?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>