<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Profile'=>array('users/profile','id'=>Yii::app()->user->id),
	'หลักสูตรต่อยอดอนุสาขา',
);


?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>