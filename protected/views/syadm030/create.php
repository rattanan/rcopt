<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Field Setting by User'=>array('index'),
	'Create',
);


?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>