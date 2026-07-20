<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
            'id' => 'cmnot001-form',
            'enableAjaxValidation' => true,
            'type' => 'horizontal',
        ));

if (isset($ntyp)) {
    $model->ntyp = $ntyp;
}

?>


<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo $form->hiddenField($model, 'mdel'); ?>

            <?php echo $form->hiddenField($model, 'rdid'); ?>

            <?php echo $form->hiddenField($model, 'ntyp'); ?>

            <?php echo $form->textAreaRow($model, 'note', array('rows' => 6, 'cols' => 50, 'class' => 'span8')); ?>

        </fieldset>
    </div>
</div>
<div class="form-actions">
    <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'submit',
                'type' => 'primary',
                'label' => $model->isNewRecord ? 'Create' : 'Save',
            ));
    ?>

        </div>

<?php $this->endWidget(); ?>
