<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'รายชื่อแพทย์ที่สมัคร เข้าเรียนแพทย์ประจำบ้าน สาขาจักษุวิทยา '=>array('index'),
	$model->id=>array('view','id'=>$model->id),
	'Update',
);


?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>