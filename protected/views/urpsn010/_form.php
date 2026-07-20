<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Urpsn010_dsca');
  });
  //]]>
  </script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'urpsn010-form',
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
                'url' => '?r=Urpsn010'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $list = CHtml::listData(Urpsn011::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'urpsn011_id', $list, array('empty' => '--Select--'));
            ?>


            <?php echo $form->textFieldRow($model, 'opos', array('maxlength' => 45)); ?>

            <?php echo $form->textFieldRow($model, 'rank', array('maxlength' => 45)); ?>

 
            <?php echo $form->textFieldRow($model, 'mdnm', array('maxlength' => 45)); ?>


            <?php echo $form->textFieldRow($model, 'sbnm', array('maxlength' => 45)); ?>

            <?php echo $form->dateRow($model, 'brdt'); ?>

            <?php $listData = Helpers::enumItem($model, 'naty');
            echo $form->dropDownListRow($model, 'naty', $listData, array('prompt' => '--Select--'));
            ?>

            <?php echo $form->textFieldRow($model, 'onty', array('maxlength' => 45)); ?>

            <?php // echo $form->textFieldRow($model, 'licn', array('maxlength' => 45)); ?>

            <?php echo $form->textFieldRow($model, 'lana', array('maxlength' => 100)); ?>

            <?php echo $form->textAreaRow($model, 'dsca', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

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
        'url' => '?r=Urpsn010',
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
