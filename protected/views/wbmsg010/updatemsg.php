<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'Messages'=>array('index'),
	$model->getRelated('wbtpc010')->name=>array('detail','id'=> $_GET['tpcid']),
	'Update',
);


?>

<?php echo $this->renderPartial('_form_msg',array('model'=>$model)); ?>