<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'varname',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'title',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'field_type',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'field_size',array('maxlength'=>15 )); ?>

<?php  echo $form->textFieldRow($model,'field_size_min',array('maxlength'=>15 )); ?>

<?php  echo $form->textFieldRow($model,'required'); ?>

<?php  echo $form->textFieldRow($model,'match',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'range',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'error_message',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'other_validator',array('maxlength'=>5000 )); ?>

<?php  echo $form->textFieldRow($model,'default',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'widget',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'widgetparams',array('maxlength'=>5000 )); ?>

<?php  echo $form->textFieldRow($model,'position'); ?>

<?php  echo $form->textFieldRow($model,'visible'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
