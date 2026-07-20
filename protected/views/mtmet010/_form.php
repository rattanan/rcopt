<script type="text/javascript">
//<![CDATA[
    bkLib.onDomLoaded(function () {
        new nicEditor({fullPanel: true}).panelInstance('Mtmet010_intro');
        new nicEditor({fullPanel: true}).panelInstance('Mtmet010_body');
    });
    //]]>
</script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'mtmet010-form',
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
                'url' => '?r=Mtmet010'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo $form->fileFieldRow($model, 'pimg', array('maxlength' => 45)); ?>
            <?php echo $form->textFieldRow($model, 'name', array('maxlength' => 255, 'class' => 'uppercase')); ?>

            <?php echo $form->textAreaRow($model, 'intro', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

            <?php echo $form->textAreaRow($model, 'body', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

            <?php $listData = Helpers::enumItem($model, 'type');
            echo $form->dropDownListRow($model, 'type', $listData, array('prompt' => '--Select--'));
            ?>

            <?php echo $form->dateRow($model, 'stdt'); ?>

<?php echo $form->dateRow($model, 'endt'); ?>

<?php echo $form->textFieldRow($model, 'venu', array('maxlength' => 100)); ?>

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
        'url' => '?r=Mtmet010',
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
