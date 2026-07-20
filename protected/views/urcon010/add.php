<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
     Yii::app()->user->name => array('/users/profile', 'id' => Yii::app()->user->id),
    'Contact',
);
?>

<div class="row-fluid">
    <div class="span3">
        <?php
        $id = 17;
        if ($_GET['type'] == 'rcopt') {
           $id = 18; 
        } elseif ($_GET['type'] == 'work') {
            $id = 16; 
        }
        
        $this->widget('bootstrap.widgets.TbMenu', array(
            'type' => 'list',
            'items' => MenuGen::getProfileMenu($id),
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

