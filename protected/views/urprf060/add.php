<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
     Yii::app()->user->name => array('/users/profile', 'id' => Yii::app()->user->id),
    $_GET['type'] =='profession' ? 'Other Profession Information' :  $_GET['type'] =='Education' ?'Other Education Information' : 'Other Academic Information' ,
);
?>

<div class="row-fluid">
    <div class="span3">
        <?php
        $this->widget('bootstrap.widgets.TbMenu', array(
            'type' => 'list',
            'items' => MenuGen::getProfileMenu( $_GET['type'] =='profession' ? 14 : $_GET['type'] =='Education' ? 19 : 15),
        ));
        ?>
        <hr>
        <p>
            Profile Completed 
            <?php
            $prcm = Profile::model()->findbyattributes(array('user_id' =>Yii::app()->user->id))->prcm;
            $this->widget('bootstrap.widgets.TbLabel', array(
                'type' => 'success', // 'success', 'warning', 'important', 'info' or 'inverse'
                'label' => $prcm.'%',
            ));
            ?>
            <?php
            $this->widget('bootstrap.widgets.TbProgress', array(
                'type' => 'success', // 'info', 'success' or 'danger'
                'percent' => $prcm, // the progress
                'striped' => true,
                'animated' => true,
            ));
            ?>
        </p>
    </div>
    <div class="span9">
<?php echo $this->renderPartial('_form', array('model' => $model)); ?>
    </div>
</div>

