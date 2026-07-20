<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs = array(
    $model->username => array('view', 'id' => $model->id),
    'Profile',
);
?>

<div class="row-fluid">
    <div class="span3">
        <?php
        $this->widget('bootstrap.widgets.TbMenu', array(
            'type' => 'list',
            'items' => array(
                array('label' => 'Your Profile'),
                array('label' => 'Education', 'icon' => 'book', 'url' => '?r=/uredu010/add', 'active' => true),
                array('label' => 'Profession', 'icon' => 'briefcase', 'url' => '?r=/urprf010/add'),
                array('label' => 'Publication', 'icon' => 'pencil', 'url' => '?r=/urprf040/add'),
                array('label' => 'Contact', 'icon' => 'envelope', 'url' => '?r=/urcon010/add'),
                array('label' => 'Social', 'icon' => 'thumbs-up', 'url' => '?r=/ursoc010/add'),
                array('label' => 'Gallery', 'icon' => 'picture', 'url' => '?r=/ursoc020/add'),

            ),
        ));
        ?>
        <hr>
        <p>
            Profile Completed 
            <?php
            $prcm = Profile::model()->findbyattributes(array('user_id' => $model->id))->prcm;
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

