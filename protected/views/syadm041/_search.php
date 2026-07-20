<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->dateRow($model,'crdt'); ?>

<?php  $listData = Helpers::enumItem($model,'atyp');
                    echo $form->dropDownListRow($model,'atyp', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'mdel',array('maxlength'=>30 )); ?>

<?php  echo $form->textFieldRow($model,'ipad',array('maxlength'=>30 )); ?>

<?php  echo $form->textAreaRow($model,'logd',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textFieldRow($model,'crby_tbl_users'); ?>

<?php  echo $form->textFieldRow($model,'reid'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
