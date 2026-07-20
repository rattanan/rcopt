<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->zoomRow($model, 'ursoc011_id', 'ursoc011_id-name', array(
                'columns' => name,
                'returnFields' => 'id,name',
                'receivers' => 'ursoc011_id,ursoc011_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'name',array('maxlength'=>45 )); ?>

<?php  echo $form->textAreaRow($model,'dsca',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textFieldRow($model,'crby_tbl_users'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
