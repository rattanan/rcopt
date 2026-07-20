<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id'=>'menu-adjacency-form',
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
                'url' => '?r=MenuAdjacency'
            ),
        ),
    )); ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $listData = CHtml::listData(MenuAdjacency::model()->findAll(), 'id', 'title');
            echo $form->dropDownListRow($model, 'parent_id', $listData, array('prompt' => '--Select--'));
            ?>
            
            <?php echo $form->textFieldRow($model,'title',array('maxlength'=>35 )); ?>

            <?php echo $form->textFieldRow($model,'position'); ?>

            <?php echo $form->textFieldRow($model,'tooltip',array('maxlength'=>100 )); ?>

            <?php echo $form->textFieldRow($model,'url',array('maxlength'=>255 )); ?>

            <?php echo $form->textFieldRow($model,'icon',array('maxlength'=>50 )); ?>

            <?php echo $form->textFieldRow($model,'visible'); ?>

            <?php echo $form->textFieldRow($model,'task',array('maxlength'=>64 )); ?>

            <?php echo $form->textFieldRow($model,'options',array('maxlength'=>100 )); ?>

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
                    'url' => '?r=MenuAdjacency',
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
