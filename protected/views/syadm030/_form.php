<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id'=>'syadm030-form',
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
                'url' => '?r=Syadm030'
            ),
        ),
    )); ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
                        <?php echo $form->textFieldRow($model,'mdel',array('maxlength'=>50 , 'class' =>'uppercase')); ?>

            <?php echo $form->textFieldRow($model,'syadm031_id'); ?>

            <?php echo $form->zoomRow($model, 'tbl_user_id', 'tbl_user_id-username', array(
                'columns' => username,
                'returnFields' => 'id,username',
                'receivers' => 'tbl_user_id,tbl_user_id-username',
                'width' => '400px',
            )); ?>

            <?php echo $form->textFieldRow($model,'coln',array('maxlength'=>50 )); ?>

            <?php $listData = Helpers::enumItem($model,'hviw');
                    echo $form->radioButtonListInlineRow($model,'hviw', $listData); ?>

            <?php $listData = Helpers::enumItem($model,'hgrd');
                    echo $form->radioButtonListInlineRow($model,'hgrd', $listData); ?>

            <?php $listData = Helpers::enumItem($model,'hfom');
                    echo $form->radioButtonListInlineRow($model,'hfom', $listData); ?>

            <?php echo $form->textFieldRow($model,'ordr'); ?>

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
                    'url' => '?r=Syadm030',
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
