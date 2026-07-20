<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->zoomRow($model, 'uredu012_id', 'uredu012_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'uredu012_id,uredu012_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->zoomRow($model, 'urprf011_id', 'urprf011_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'urprf011_id,urprf011_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'gdyr'); ?>

<?php  echo $form->textFieldRow($model,'dsca',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'crby_tbl_users'); ?>

<?php  echo $form->zoomRow($model, 'urpms010_id', 'urpms010_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'urpms010_id,urpms010_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'oaop',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'osub',array('maxlength'=>100 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
