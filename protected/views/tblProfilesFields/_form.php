<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id'=>'tbl-profiles-fields-form',
	'enableAjaxValidation'=>true,
        'type' => 'horizontal',
));
?>


<?php echo $form->errorSummary($model); ?>
<div class="btn-toolbar" align="right">
    <?php
    $this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'buttonType' => 'submit',
                'type' => 'success',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Save & Close',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-white icon-check',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Close',
                    'data-container'=>'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#ConfirmModal',
                ),
                'icon' => 'icon-off',
                'url' => '?r=TblProfilesFields'
            ),
        ),
    )); ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
                        <?php echo $form->textFieldRow($model,'varname',array('maxlength'=>50 )); ?>

            <?php echo $form->textFieldRow($model,'title',array('maxlength'=>255 )); ?>

            <?php echo $form->textFieldRow($model,'field_type',array('maxlength'=>50 )); ?>

            <?php echo $form->textFieldRow($model,'field_size',array('maxlength'=>15 )); ?>

            <?php echo $form->textFieldRow($model,'field_size_min',array('maxlength'=>15 )); ?>

            <?php echo $form->textFieldRow($model,'required'); ?>

            <?php echo $form->textFieldRow($model,'match',array('maxlength'=>255 )); ?>

            <?php echo $form->textFieldRow($model,'range',array('maxlength'=>255 )); ?>

            <?php echo $form->textFieldRow($model,'error_message',array('maxlength'=>255 )); ?>

            <?php echo $form->textFieldRow($model,'other_validator',array('maxlength'=>5000 )); ?>

            <?php echo $form->textFieldRow($model,'default',array('maxlength'=>255 )); ?>

            <?php echo $form->textFieldRow($model,'widget',array('maxlength'=>255 )); ?>

            <?php echo $form->textFieldRow($model,'widgetparams',array('maxlength'=>5000 )); ?>

            <?php echo $form->textFieldRow($model,'position'); ?>

            <?php echo $form->textFieldRow($model,'visible'); ?>

        </fieldset>
    </div>
</div>
<?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ConfirmModal')); ?>

                <div class='modal-header'>
                    <a class='close' data-dismiss='modal'>&times;</a>
                    <h4>Confirmation</h4>
                </div>

                <div class='modal-body' style='height:100px'>
                    <p>Are you sure to close this form? Your unsaved data maybe lost.</p>
                </div>

                <div class='modal-footer'>
    <?php
                $this->widget('bootstrap.widgets.TbButton', array(
                    'buttonType' => 'submit',
                    'type' => 'success',
                    'label' => 'Save & Close',
                    'icon' => 'icon-white icon-check',
                )); ?>
    <?php
                $this->widget('bootstrap.widgets.TbButton', array(
                    'label' => 'Close',
                    'url' => '?r=TblProfilesFields',
                    'icon' => 'icon-off',
                )); ?>
    <?php
                $this->widget('bootstrap.widgets.TbButton', array(
                    'label' => 'Cancel',
                    'url' => '#',
                    'htmlOptions' => array('data-dismiss' => 'modal'),
                ));
    ?>
            </div>
<?php $this->endWidget(); ?>
<?php $this->endWidget(); ?>
