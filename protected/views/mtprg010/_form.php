<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Mtprg010_dsca');
  });
  //]]>
  </script>
<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id'=>'mtprg010-form',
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
                'url' => '?r=Mtprg010'
            ),
        ),
    )); ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
                        <?php echo $form->dateRow($model,'stdt', array()); ?>

            <?php echo $form->dateRow($model,'endt', array()); ?>

            <?php echo $form->textFieldRow($model,'room',array('maxlength'=>45 )); ?>

            <?php echo $form->textFieldRow($model,'topc',array('maxlength'=>100 )); ?>

            <?php echo $form->textAreaRow($model,'dsca',array('rows'=>6, 'cols'=>50, 'class' => 'span12')); ?>

            <?php echo $form->textFieldRow($model,'chrm',array('maxlength'=>100 )); ?>

            <?php $listData = Helpers::enumItem($model,'type');
                    echo $form->dropDownListRow($model,'type', $listData, array('prompt' => '--Select--')); ?>

            <?php
            $list = CHtml::listData(Mtmet010::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'mtmet010_id', $list, array('empty' => '--Select--'));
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
                    'url' => '?r=Mtprg010',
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
