<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'insi',array('maxlength'=>255 , 'class' =>'uppercase')); ?>

<?php  echo $form->textFieldRow($model,'subs',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'gdyr'); ?>

<?php  echo $form->textFieldRow($model,'honr',array('maxlength'=>100 )); ?>

<?php  echo $form->zoomRow($model, 'uredu020_id', 'uredu020_id-name', array(
                'columns' => name,
                'returnFields' => 'id,name',
                'receivers' => 'uredu020_id,uredu020_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'crby_tbl_users'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
