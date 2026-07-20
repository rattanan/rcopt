<?php
$this->pageTitle = Yii::app()->name . ' - ' . UserModule::t("Profile");
$this->breadcrumbs = array(
    UserModule::t("Profile") => array('profile'),
    UserModule::t("Edit"),
);
$this->menu = array(
    ((UserModule::isAdmin()) ? array('label' => UserModule::t('Manage Users'), 'url' => array('/user/admin')) : array()),
    array('label' => UserModule::t('List User'), 'url' => array('/user')),
    array('label' => UserModule::t('Profile'), 'url' => array('/user/profile')),
    array('label' => UserModule::t('Change password'), 'url' => array('changepassword')),
    array('label' => UserModule::t('Logout'), 'url' => array('/user/logout')),
);
?><h1><?php echo UserModule::t('Edit profile'); ?></h1>

<?php if (Yii::app()->user->hasFlash('profileMessage')): ?>
    <div class="success">
    <?php echo Yii::app()->user->getFlash('profileMessage'); ?>
</div>
<?php endif; ?>
    <div class="form">
        <?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id'=>'profile-form',
	'enableAjaxValidation'=>true,
        'type' => 'horizontal',
        'htmlOptions' => array('enctype' => 'multipart/form-data'),
));
?>
    <p class="note"><?php echo UserModule::t('Fields with <span class="required">*</span> are required.'); ?></p>

    <?php echo $form->errorSummary(array($model, $profile)); ?>

    <?php
    $profileFields = $profile->getFields();
    if ($profileFields) {
        foreach ($profileFields as $field) {
    ?>

            <?php

            if ($widgetEdit = $field->widgetEdit($profile)) {
                echo '<div class="control-group ">
                        <label class="control-label" for="Profile_title">'.$field->title.'</label>'
                        . '<div class="controls">'
                        .  $widgetEdit
                        . '<span class="help-inline error" id="Profile_title_em_" style="display: none"></span>'
                        . '</div>'
                        . '</div>';
            } elseif ($field->range) {
                echo $form->dropDownListRow($profile, $field->varname, Profile::range($field->range));
            } elseif ($field->field_type == "TEXT") {
                echo $form->textAreaRow($profile, $field->varname, array('rows' => 6, 'cols' => 50));
            } else {
                echo $form->textFieldRow($profile, $field->varname, array('size' => 60, 'maxlength' => (($field->field_size) ? $field->field_size : 255)));
            }
            ?>
            <?php
        }
    }
            ?>
            <?php echo $form->textFieldRow($model, 'username', array('size' => 20, 'maxlength' => 20)); ?>
            <?php echo $form->textFieldRow($model, 'email', array('size' => 60, 'maxlength' => 128, 'readonly' => 1)); ?>
        </div>
    </div>

    <div class="form-actions">
        <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'submit',
                'type' => 'primary',
                'label' => 'Save',
            )); ?>
        <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'reset',
                'label' => 'Reset',
            ));
        ?>
        </div>
    <?php $this->endWidget(); ?>

</div><!-- form -->
