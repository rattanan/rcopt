<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Urprf010_dsca');
  });
  //]]>
  </script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'urprf010-form',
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
            $list = CHtml::listData(Urprf011::model()->findAll(),'id', 'name');
            echo $form->DropDownListRow($model, 'urprf011_id', $list, array(
                'empty' => '--Select--',
                'onchange' => 'javascript:enableBeforeUnload();',
                'ajax' => array(
                    'type' => 'POST',
                    'url' => CController::createUrl('Urprf010/OtherPractice'),
                    'update' => '#opat'
                    )));
            ?>

            <div id="opat">
                <?php
                if ($model->opat <> '') {
                    echo $form->textFieldRow($model, 'opat', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));
                }
                ?>
            </div>
            <?php echo $form->textAreaRow($model, 'dsca', array('rows' => 6, 'cols' => 50, 'class' => 'span12', 'onchange' => 'javascript:enableBeforeUnload();')); ?>
            <?php echo $form->textFieldRow($model, 'orby', array('onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php
            $list = CHtml::listData(Urpms010::model()->findAll(),'id', 'name');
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
        'url' => '?r=/users/profile&id=' . Yii::app()->user->id . '&tabid=2',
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
