<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'lastname',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'firstname',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'lang',array('maxlength'=>2 )); ?>

<?php  echo $form->textFieldRow($model,'sex'); ?>

<?php  echo $form->dateRow($model,'birthdate'); ?>

<?php  echo $form->textFieldRow($model,'memtype'); ?>

<?php  echo $form->textFieldRow($model,'title',array('maxlength'=>15 )); ?>

<?php  echo $form->textFieldRow($model,'midname',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'subfix',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'license',array('maxlength'=>50 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
