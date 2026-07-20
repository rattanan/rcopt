<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->zoomRow($model, 'urpsn011_id', 'urpsn011_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'urpsn011_id,urpsn011_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'opos',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'rank',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'mdnm',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'sbnm',array('maxlength'=>45 )); ?>

<?php  echo $form->dateRow($model,'brdt'); ?>

<?php  $listData = Helpers::enumItem($model,'naty');
                    echo $form->dropDownListRow($model,'naty', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'onty',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'licn',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'lana',array('maxlength'=>100 )); ?>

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
