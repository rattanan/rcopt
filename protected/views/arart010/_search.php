<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'pimg',array('maxlength'=>45 , 'class' =>'uppercase')); ?>

<?php  echo $form->textFieldRow($model,'name',array('maxlength'=>100 )); ?>

<?php  echo $form->textAreaRow($model,'intro',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textAreaRow($model,'body',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->zoomRow($model, 'arcat010_id', 'arcat010_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'arcat010_id,arcat010_id-name',
                'width' => '400px',
            )); ?>

<?php  $listData = Helpers::enumItem($model,'pubd');
                    echo $form->radioButtonListInlineRow($model,'pubd', $listData); ?>

<?php  $listData = Helpers::enumItem($model,'fetd');
                    echo $form->radioButtonListInlineRow($model,'fetd', $listData); ?>

<?php  echo $form->dateRow($model,'crdt'); ?>

<?php  echo $form->dateRow($model,'lmdt'); ?>

<?php  echo $form->textFieldRow($model,'crby_tbl_users'); ?>

<?php  echo $form->textFieldRow($model,'lmby_tbl_users'); ?>

<?php  echo $form->textFieldRow($model,'hits'); ?>

<?php  echo $form->textFieldRow($model,'ipad',array('maxlength'=>16 )); ?>

<?php  echo $form->textFieldRow($model,'like'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
