<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'name',array('maxlength'=>45 , 'class' =>'uppercase')); ?>

<?php  echo $form->textFieldRow($model,'stdt',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'endt',array('maxlength'=>45 )); ?>

<?php  $listData = Helpers::enumItem($model,'stat');
                    echo $form->radioButtonListInlineRow($model,'stat', $listData); ?>

<?php  echo $form->textFieldRow($model,'pimg',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'widt'); ?>

<?php  echo $form->textFieldRow($model,'heig'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
