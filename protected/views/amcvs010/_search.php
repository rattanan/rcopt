<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  $listData = Helpers::enumItem($model,'tite');
                    echo $form->dropDownListRow($model,'tite', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'frnm',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'lsnm',array('maxlength'=>100 )); ?>

<?php  echo $form->dateRow($model,'brdt'); ?>

<?php  echo $form->textFieldRow($model,'onti',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'nati',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'ctzn',array('maxlength'=>13 )); ?>

<?php  echo $form->zoomRow($model, 'uredu012_id', 'uredu012_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'uredu012_id,uredu012_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'hosp',array('maxlength'=>100 )); ?>

<?php  $listData = Helpers::enumItem($model,'affi');
                    echo $form->dropDownListRow($model,'affi', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'addr',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'amoo',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'asoi',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'road',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'tumb',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'ampr',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'cmcom010_id'); ?>

<?php  echo $form->textFieldRow($model,'zip',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'phon',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'mobl',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'emal',array('maxlength'=>45 )); ?>

<?php  echo $form->zoomRow($model, 'uredu011_id', 'uredu011_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'uredu011_id,uredu011_id-name',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'gdyr',array('maxlength'=>4 )); ?>

<?php  echo $form->textFieldRow($model,'grad'); ?>

<?php  echo $form->textFieldRow($model,'year'); ?>

<?php  echo $form->dateRow($model,'crdt'); ?>

<?php  $listData = Helpers::enumItem($model,'urjt');
                    echo $form->dropDownListRow($model,'urjt', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'durj',array('maxlength'=>255 )); ?>

<?php  $listData = Helpers::enumItem($model,'uatn');
                    echo $form->dropDownListRow($model,'uatn', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'duat',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'ehos',array('maxlength'=>255 )); ?>

<?php  echo $form->dateRow($model,'esdt'); ?>

<?php  echo $form->dateRow($model,'eedt'); ?>

<?php  $listData = Helpers::enumItem($model,'spay');
                    echo $form->dropDownListRow($model,'spay', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textFieldRow($model,'spyr',array('maxlength'=>1 )); ?>

<?php  echo $form->textFieldRow($model,'lnyr',array('maxlength'=>2 )); ?>

<?php  echo $form->textFieldRow($model,'wkpl',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'cfnm1',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'clnm1',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'cpos1',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'cadr1',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'cphn1',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'cfnm2',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'clnm2',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'cpos2',array('maxlength'=>100 )); ?>

<?php  echo $form->textFieldRow($model,'cadr2',array('maxlength'=>255 )); ?>

<?php  echo $form->textFieldRow($model,'cphn2',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'pict',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'trns',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'lncs',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'cert',array('maxlength'=>45 )); ?>

<?php  echo $form->textFieldRow($model,'ackl',array('maxlength'=>45 )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
