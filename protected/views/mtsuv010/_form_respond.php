<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'mtsuv010-form',
    'enableAjaxValidation' => true,
//    'type' => 'horizontal',
    'htmlOptions' => array(
        'onsubmit' => 'javascript:disableBeforeUnload();',
    ),
        ));
?>


<?php echo $form->errorSummary($model); ?>

<div class="row-fluid">
    <div class="span12">
        <fieldset>
            
            <?php echo $form->textFieldRow($model,'rspd', array(
                'ajax' => array(
                    'type' => 'POST',
                    'url' => CController::createUrl('Mtsuv010/validateuser'),
                    'update' => '#vuser',
                )
            )); ?>
            <div id="vuser"></div>
            <hr>
            <?php
            if ($model->isNewRecord) {
                $model->crdt = date('Y-m-d H:i');
                echo $form->hiddenField($model, 'crdt');
            }
            ?>
            <?php
            $listData = array(
                '3' => 'มาก',
                '2' => 'ปานกลาง',
                '1' => 'น้อย',

            );
            echo $form->radioButtonListInlineRow($model, 'qest001', $listData, array('onchange' => 'javascript:enableBeforeUnload();'));
            ?>
            <hr>
            <?php echo $form->radioButtonListInlineRow($model, 'qest002', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <hr>
            <?php echo $form->radioButtonListInlineRow($model, 'qest003', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <hr>
            <?php echo $form->radioButtonListInlineRow($model, 'qest004', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <hr>

            <?php echo $form->textAreaRow($model, 'note', array('rows' => 6, 'cols' => 50, 'class'=> 'span6', 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->hiddenField($model, 'mtprg010_id'); ?>

        </fieldset>
    </div>
</div>
<div class="well">
    ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทยจะนำข้อมูลไปพิจารณาปรับปรุงการประชุมเพื่อให้เกิดประโยชน์สูงสุดแก่สมาชิกทุกท่านในครั้งต่อไป ขอขอบคุณในความร่วมมือของท่านเป็นอย่างสูงมา ณ ที่นี้ 
</div>
<div class="btn-toolbar" align="center">
    <?php
    $this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'buttonType' => 'submit',
                'type' => 'primary',
                'size' => 'xlarge',
                'label' => 'ส่งแบบประเมิน',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Save & Close',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-white icon-check',
            ),
            
        ),
    ));
    ?></div>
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
        'type' => 'primary',
        'label' => 'Save & Close',
        'icon' => 'icon-white icon-check',
    ));
    ?>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '?r=Mtsuv010',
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
