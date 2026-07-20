<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'cmban020-form',
    'enableAjaxValidation' => true,
    'type' => 'horizontal',
    'htmlOptions' => array('enctype' => 'multipart/form-data'),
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
                'url' => '?r=Cmban020'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo $form->textFieldRow($model, 'name', array('maxlength' => 45)); ?>

            <?php echo $form->dateRow($model, 'stdt', array('maxlength' => 45)); ?>

            <?php echo $form->dateRow($model, 'endt', array('maxlength' => 45)); ?>

            <?php $listData = Helpers::enumItem($model, 'stat');
            echo $form->radioButtonListInlineRow($model, 'stat', $listData);
            ?>

            <?php echo $form->fileFieldRow($model, 'pimg', array('maxlength' => 45)); ?>

<?php echo $form->textFieldRow($model, 'widt'); ?>

<?php echo $form->textFieldRow($model, 'heig'); ?>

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
    ));
    ?>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '?r=Cmban020',
        'icon' => 'icon-off',
    ));
    ?>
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
