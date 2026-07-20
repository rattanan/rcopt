<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Arart010_intro');
        new nicEditor({fullPanel : true}).panelInstance('Arart010_body');
  });
  //]]>
  </script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'arart010-form',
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
                'url' => '?r=Arart010'
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo $form->fileFieldRow($model, 'pimg', array('maxlength' => 45)); ?>

            <?php echo $form->textFieldRow($model, 'name', array('maxlength' => 100)); ?>

            <?php echo $form->textAreaRow($model, 'intro', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

            <?php echo $form->textAreaRow($model, 'body', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

            <?php
            $list = CHtml::listData(Arcat010::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'arcat010_id', $list, array('empty' => '--Select--'));
            ?>
            
            <?php
            if (Yii::app()->getModule('user')->isAdmin()) {
                $listData = Helpers::enumItem($model, 'pubd');
                echo $form->radioButtonListInlineRow($model, 'pubd', $listData);

                $listData = Helpers::enumItem($model, 'fetd');
                echo $form->radioButtonListInlineRow($model, 'fetd', $listData);
                
                $listData = Helpers::enumItem($model, 'awtp');
                echo $form->radioButtonListInlineRow($model, 'awtp', $listData);
            }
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

            <?php
            $model->ipad = $_SERVER['REMOTE_ADDR'];
            echo $form->hiddenField($model, 'ipad', array('maxlength' => 16));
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
        'url' => '?r=Arart010',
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
