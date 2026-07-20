<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
            'id' => 'uredu005-form',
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
                'url' => '?r=Uredu005'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <legend>แพทยศาสตร์บัณฑิต</legend>
            <?php
            $list = CHtml::listData(Uredu011::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'uredu011_id', $list, array(
                'empty' => '--Select--',
                'onChange' => 'javascript:enableBeforeUnload()',
                'ajax' => array(
                    'type' => 'POST',
                    'url' => CController::createUrl('Uredu005/OtherInsititue'),
                    'update' => '#oint',
                )
            ));
            ?>
            <div id="oint">
                <?php
                if ($model->oint <> '') {
                    echo $form->textFieldRow($model, 'oint', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));
                }
                ?>
            </div>


            <?php echo $form->textFieldRow($model, 'honr', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->textFieldRow($model, 'yrgd', array('maxlength' => 4, 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            </fieldset>
            <fieldset>
                <legend>ผู้เชี่ยวชาญสาขาจักษุวิทยา</legend>

            <?php
                $list = CHtml::listData(Uredu012::model()->findAll(), 'id', 'name');
                echo $form->DropDownListRow($model, 'uredu012_id', $list, array(
                    'empty' => '--Select--',
                    'onChange' => 'javascript:enableBeforeUnload()',
                    'ajax' => array(
                        'type' => 'POST',
                        'url' => CController::createUrl('Uredu005/OtherOph'),
                        'update' => '#ooph',
                    )
                ));
            ?>
                <div id="ooph">
                <?php
                if ($model->ooph <> '') {
                    echo $form->textFieldRow($model, 'ooph', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));
                }
                ?>
            </div>


            <?php echo $form->textFieldRow($model, 'yrop', array('maxlength' => 4, 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php
                if ($model->isNewRecord) {
                    $model->crby_tbl_users = Yii::app()->user->id;
                    echo $form->hiddenField($model, 'crby_tbl_users');
                }
            ?>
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
                    'url' => '?r=/users/profile&id=' . Yii::app()->user->id,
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
