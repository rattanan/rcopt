<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Ophthalmologist Institutions'=>array('index'),
	'Copy',
);


?>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>