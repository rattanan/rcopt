<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Professional Memberships'=>array('index'),
	'Create',
);


?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>