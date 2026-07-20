<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Urprf045_title');
        new nicEditor({fullPanel : true}).panelInstance('Urprf045_dsca');
  });
  //]]>
  </script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
            'id' => 'urprf045-form',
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
                'url' => '?r=/users/profile&id='.Yii::app()->user->id . '&tabid=3',
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
             <?php
            if ($model->isNewRecord) {
                $model->orby =0;
                $model->crby_tbl_users = Yii::app()->user->id;
                echo $form->hiddenField($model, 'crby_tbl_users');
            }
            ?>

            <?php echo $form->textareaRow($model, 'title', array('maxlength' => 255, 'class' => 'span12', 'onchange' => 'javascript:enableBeforeUnload();')); ?>

            <?php echo $form->textareaRow($model, 'dsca', array('maxlength' => 255, 'class' => 'span12', 'onchange' => 'javascript:enableBeforeUnload();')); ?>
            <?php
            for ($i = 1900; $i <= date('Y'); $i++) {
                $year[$i] = $i;
            }
            echo $form->DropdownListRow($model, 'stdt', $year, array('empty' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();'));
            $year['ปัจจุบัน'] = 'ปัจจุบัน';
            echo $form->DropdownListRow($model, 'endt', $year, array('empty' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();'));
            ?>

            <?php 
            echo $form->textFieldRow($model, 'url', array('maxlength' => 255,  'onchange' => 'javascript:enableBeforeUnload();', 'placeholder' => 'http://')); ?>

            <?php echo $form->textFieldRow($model, 'orby'); ?>
           
            <?php
            $list = CHtml::listData(Urpms010::model()->findAll(), 'id', 'name');
            echo $form->RadioButtonListInLineRow($model, 'urpms010_id', $list, array('empty' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();'));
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
            )); ?>
    <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'label' => 'Close',
                'url' => '?r=/users/profile&id=' . Yii::app()->user->id . '&tabid=3',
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
