<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textAreaRow($model,'name',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->zoomRow($model, 'wbtpc010_id', 'wbtpc010_id-name', array(
                'columns' => name,
                'returnFields' => 'id,name',
                'receivers' => 'wbtpc010_id,wbtpc010_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->dateRow($model,'crdt'); ?>

<?php  echo $form->dateRow($model,'lmdt'); ?>

<?php  echo $form->textFieldRow($model,'crby_tbl_users'); ?>

<?php  echo $form->textFieldRow($model,'lmby_tbl_users'); ?>

<?php  echo $form->textFieldRow($model,'ipad',array('maxlength'=>16 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
