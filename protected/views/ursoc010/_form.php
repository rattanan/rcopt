<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'ursoc010-form',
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
                'url' => '?r=/users/profile&id=' . Yii::app()->user->id,
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $list = CHtml::listData(Ursoc011::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'ursoc011_id', $list, array(
                'empty' => '--Select--',
                'onchange' => 'javascript:enableBeforeUnload();',
                'ajax' => array(
                    'type' => 'POST',
                    'url' => CController::createUrl('Ursoc010/getSocialIcon'),
                    'update' => '#icon',
                    'data' => array('ursoc011_id' => 'js:this.value'),
                )
            ));
            ?>


            <div id="icon">
                <?php
                if ($model->ursoc011_id > 0) {
                    echo '<div class="control-group "><div class="controls">';
                    echo "<img src='images/social/" . strtolower($model->ursoc011->name) . ".png' width='40px'>";
                    echo '</div></div>';
                }
                if ($model->osoc <> '') {
                    echo $form->textFieldRow($model, 'osoc', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));
                }
                ?>

            </div>

            <?php echo $form->textAreaRow($model, 'name', array('onchange' => 'javascript:enableBeforeUnload();')); ?>
            <?php
            echo $form->textFieldRow($model, 'dsca', array('maxlength' => 255, 'onchange' => 'javascript:enableBeforeUnload();', 'placeholder' => 'http://'));
            ?>

            <?php
            $list = CHtml::listData(Urpms010::model()->findAll(), 'id', 'name');
            echo $form->RadioButtonListInLineRow($model, 'urpms010_id', $list, array('empty' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();'));
            ?>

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
        'url' => '?r=/users/profile&id=' . Yii::app()->user->id . '&tabid=5',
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
