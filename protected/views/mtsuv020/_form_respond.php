<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'mtsuv020-form',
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
                    'url' => CController::createUrl('Mtsuv020/validateuser'),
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
                '5' => 'มากที่สุด',
                '4' => 'มาก',
                '3' => 'ปานกลาง',
                '2' => 'น้อย',
                '1' => 'น้อยที่สุด',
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
            <?php echo $form->radioButtonListInlineRow($model, 'qest005', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <hr>
            <?php echo $form->radioButtonListInlineRow($model, 'qest006', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <hr>
            <?php echo $form->radioButtonListInlineRow($model, 'qest007', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <hr>
            <?php echo $form->radioButtonListInlineRow($model, 'qest008', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <hr>
            <?php
            $listData = array(
                '5' => '5 ห้อง',
                '4' => '4 ห้อง',
                '3' => '3 ห้อง',
                '2' => '2 ห้อง',
                '1' => '1 ห้อง',
            );
            echo $form->radioButtonListInlineRow($model, 'qest009', $listData, array('onchange' => 'javascript:enableBeforeUnload();')); ?>

            <hr>
            <?php echo $form->textAreaRow($model, 'weak', array('rows' => 6, 'cols' => 50, 'class'=> 'span6', 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->textAreaRow($model, 'stgh', array('rows' => 6, 'cols' => 50, 'class'=> 'span6', 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->textAreaRow($model, 'otpc', array('rows' => 6, 'cols' => 50, 'class'=> 'span6', 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->textAreaRow($model, 'note', array('rows' => 6, 'cols' => 50, 'class'=> 'span6', 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->hiddenField($model, 'mtmet010_id'); ?>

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
