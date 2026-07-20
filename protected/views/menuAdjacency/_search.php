<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'parent_id'); ?>

<?php  echo $form->textFieldRow($model,'title',array('maxlength'=>35 )); ?>

<?php  echo $form->textFieldRow($model,'position'); ?>

<?php  echo $form->textFieldRow($model,'tooltip',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'url',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'icon',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'visible'); ?>

<?php  echo $form->textFieldRow($model,'task',array('maxlength'=>64 )); ?>

<?php  echo $form->textFieldRow($model,'options',array('maxlength'=>100 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
