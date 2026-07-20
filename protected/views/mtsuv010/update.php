<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Form B1 แบบฟอร์มประเมิน การบรรยายใน MAIN HALL '=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);


?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>