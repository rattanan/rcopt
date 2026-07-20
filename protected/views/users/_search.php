<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'username',array('maxlength'=>20 )); ?>

<?php  echo $form->textFieldRow($model,'email',array('maxlength'=>128 )); ?>

<?php  echo $form->textFieldRow($model,'activkey',array('maxlength'=>128 )); ?>

<?php  echo $form->textFieldRow($model,'create_at'); ?>

<?php  echo $form->textFieldRow($model,'lastvisit_at'); ?>

<?php  echo $form->textFieldRow($model,'superuser'); ?>

<?php  echo $form->textFieldRow($model,'status'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
