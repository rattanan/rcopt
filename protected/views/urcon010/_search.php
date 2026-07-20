<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textAreaRow($model,'dsca',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textFieldRow($model,'addr',array('maxlength'=>255 )); ?>

<?php  echo $form->zoomRow($model, 'cmcom011_id', 'cmcom011_id-code', array(
                'columns' => code,
                'returnFields' => 'id,code',
                'receivers' => 'cmcom011_id,cmcom011_id-code',
                'width' => '400px',
            )); ?>

<?php  echo $form->zoomRow($model, 'cmcom010_id', 'cmcom010_id-regn', array(
                'columns' => regn,
                'returnFields' => 'id,regn',
                'receivers' => 'cmcom010_id,cmcom010_id-regn',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'zip',array('maxlength'=>5 )); ?>

<?php  echo $form->textFieldRow($model,'teln',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'mobl',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'emal',array('maxlength'=>45 )); ?>

<?php  echo $form->zoomRow($model, 'urcon011_id', 'urcon011_id-name', array(
                'columns' => name,
                'returnFields' => 'id,name',
                'receivers' => 'urcon011_id,urcon011_id-name',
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
