<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
            'id' => 'amsum010-form',
            'enableAjaxValidation' => true,
            'type' => 'horizontal',
            'htmlOptions' => array(
                'onsubmit' => 'javascript:disableBeforeUnload();',
            ),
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
                    'data-container' => 'body',
                ),
                'icon' => 'icon-white icon-check',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Close',
                    'data-container' => 'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#ConfirmModal',
                ),
                'icon' => 'icon-off',
                'url' => '?r=Amsum010'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo $form->textFieldRow($model, 'year'); ?>

            <?php
            $list = CHtml::listData(Uredu012::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'uredu012_id', $list, array(
                'empty' => '--Select--',
                'onchange' => 'javascript:enableBeforeUnload();',
            ));
            ?>


            <?php echo $form->textFieldRow($model, 'amnt'); ?>
            <?php echo $form->textFieldRow($model, 'regs'); ?>
            <?php echo $form->textFieldRow($model, 'orgn'); ?>
            <?php echo $form->textFieldRow($model, 'norg'); ?>

<?php echo $form->textAreaRow($model, 'dsca', array('rows' => 6, 'cols' => 50)); ?>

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
                'url' => '?r=Amsum010',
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
