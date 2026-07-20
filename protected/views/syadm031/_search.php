<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'mdel',array('maxlength'=>50 , 'class' =>'uppercase')); ?>

<?php  echo $form->textFieldRow($model,'tabs',array('maxlength'=>30 )); ?>

<?php  echo $form->textFieldRow($model,'dsca',array('maxlength'=>30 )); ?>

<?php  echo $form->textFieldRow($model,'tbl_user_id'); ?>

<?php  echo $form->textFieldRow($model,'ordr'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
