<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
     Yii::app()->user->name => array('/users/profile', 'id' => Yii::app()->user->id),
    $_GET['type'] =='profession' ? 'Other Profession Information' : 'Other Academic Information' ,
);

?>

<?php echo $this->renderPartial('_form',array('model'=>$model)); ?>