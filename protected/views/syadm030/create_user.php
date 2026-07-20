<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'User Setting'=>array('index'),
	'Create',
);


?>


<?php echo $this->renderPartial('_form_user', array('model'=>$model)); ?>