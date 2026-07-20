<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Wbtpc010_dsca');
  });
  //]]>
  </script>

<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'wbtpc010-form',
    'enableAjaxValidation' => true,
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
                'url' => '?r=Wbtpc010'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo $form->textFieldRow($model, 'name', array('maxlength' => 100, 'class' => 'uppercase')); ?>

            <?php echo $form->textAreaRow($model, 'dsca', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

            <?php
            $list = CHtml::listData(Wbcat010::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'wbcat010_id', $list, array('empty' => '--Select--'));
            ?>

            <?php
            if ($model->isNewRecord) {
                $model->crdt = date('Y-m-d H:i');
                echo $form->hiddenField($model, 'crdt');
            }
            ?>
            <?php
            $model->lmdt = date('Y-m-d H:i');
            echo $form->hiddenField($model, 'lmdt');
            ?>

            <?php $listData = Helpers::enumItem($model, 'enbl');
            echo $form->dropDownListRow($model, 'enbl', $listData);
            ?>

            <?php
            if ($model->isNewRecord) {
                $model->crby_tbl_users = Yii::app()->user->id;
                echo $form->hiddenField($model, 'crby_tbl_users');
            }
            ?>
            <?php
            $model->lmby_tbl_users = Yii::app()->user->id;
            echo $form->hiddenField($model, 'lmby_tbl_users');
            ?>
            <?php echo $form->textFieldRow($model, 'ipad', array('maxlength' => 16)); ?>

            <?php echo $form->textFieldRow($model, 'hits'); ?>

            <?php echo $form->textFieldRow($model, 'nmmg'); ?>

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
        'url' => '?r=Wbtpc010',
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
