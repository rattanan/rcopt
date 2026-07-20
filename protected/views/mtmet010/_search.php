<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'name',array('maxlength'=>255 , 'class' =>'uppercase')); ?>

<?php  echo $form->textAreaRow($model,'intro',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textAreaRow($model,'body',array('rows'=>6, 'cols'=>50)); ?>

<?php  $listData = Helpers::enumItem($model,'type');
                    echo $form->dropDownListRow($model,'type', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->dateRow($model,'stdt'); ?>

<?php  echo $form->dateRow($model,'endt'); ?>

<?php  echo $form->textFieldRow($model,'venu',array('maxlength'=>100 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
