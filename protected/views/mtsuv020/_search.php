<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->dateRow($model,'crdt'); ?>

<?php  echo $form->textFieldRow($model,'qest001'); ?>

<?php  echo $form->textFieldRow($model,'qest002'); ?>

<?php  echo $form->textFieldRow($model,'qest003'); ?>

<?php  echo $form->textFieldRow($model,'qest004'); ?>

<?php  echo $form->textFieldRow($model,'qest005'); ?>

<?php  echo $form->textFieldRow($model,'qest006'); ?>

<?php  echo $form->textFieldRow($model,'qest007'); ?>

<?php  echo $form->textFieldRow($model,'qest008'); ?>

<?php  echo $form->textFieldRow($model,'qest009'); ?>

<?php  echo $form->textAreaRow($model,'weak',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textAreaRow($model,'stgh',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textAreaRow($model,'otpc',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textAreaRow($model,'note',array('rows'=>6, 'cols'=>50)); ?>

<?php  $listData = CHtml::listData(Mtmet010::model()->findAll(), 'id', 'name');
                            echo $form->dropDownListRow($model, 'mtmet010_id', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'rspd',array('maxlength'=>45 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
