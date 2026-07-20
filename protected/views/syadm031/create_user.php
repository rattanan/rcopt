<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Tab Setting by User'=>array('index'),
	'Create',
);


?>

<?php echo $this->renderPartial('_form_user', array('model'=>$model)); ?>