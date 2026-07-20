<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id'=>'syadm031-form',
	'enableAjaxValidation'=>true,
        'type' => 'horizontal',
)); ?>


<?php echo $form->errorSummary($model); ?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $listData = CHtml::listData(Tables::model()->findall(), 'TABLE_NAME', 'TABLE_COMMENT');
            echo $form->dropDownListRow($model, 'mdel', $listData, array(
                'class' => 'input-medium',
                ));
            ?>

            <?php echo $form->textFieldRow($model,'tabs',array('maxlength'=>30)); ?>

            <?php echo $form->textFieldRow($model,'dsca',array('maxlength'=>30)); ?>

            <?php
            $model->tbl_user_id = Yii::app()->user->id;
            echo $form->hiddenField($model, 'tbl_user_id');
            ?>

            <?php echo $form->textFieldRow($model,'ordr'); ?>

        </fieldset>
    </div>
</div>
<div class="form-actions">
<?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
                        'icon' => 'icon-white icon-check',
			'label'=>$model->isNewRecord ? 'Create' : 'Save',
		)); ?>
    
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'reset',
			'label'=>'Reset',
		)); ?>
        </div>

<?php $this->endWidget(); ?>
