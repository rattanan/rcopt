<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	Wbcat010::model()->findbypk($_GET['catid'])->name => array('list', 'id' =>  $_GET['catid']),
	'Create',
);


?>

<?php echo $this->renderPartial('_form_topic', array('model'=>$model)); ?>