<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
     Yii::app()->user->name => array('/users/profile', 'id' => Yii::app()->user->id),
    'Professional Experience',
);


?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>