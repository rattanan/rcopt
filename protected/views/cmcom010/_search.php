<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'regn',array('maxlength'=>100 , 'class' =>'uppercase')); ?>

<?php  echo $form->textFieldRow($model,'code',array('maxlength'=>50 )); ?>

<?php  echo $form->textFieldRow($model,'name',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'nmen',array('maxlength'=>100 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
