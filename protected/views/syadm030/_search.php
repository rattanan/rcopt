<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->textFieldRow($model,'mdel',array('maxlength'=>50 , 'class' =>'uppercase')); ?>

<?php  echo $form->textFieldRow($model,'syadm031_id'); ?>

<?php  echo $form->zoomRow($model, 'tbl_user_id', 'tbl_user_id-username', array(
                'columns' => username,
                'returnFields' => 'id,username',
                'receivers' => 'tbl_user_id,tbl_user_id-username',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'coln',array('maxlength'=>50 )); ?>

<?php  $listData = Helpers::enumItem($model,'hviw');
                    echo $form->radioButtonListInlineRow($model,'hviw', $listData); ?>

<?php  $listData = Helpers::enumItem($model,'hgrd');
                    echo $form->radioButtonListInlineRow($model,'hgrd', $listData); ?>

<?php  $listData = Helpers::enumItem($model,'hfom');
                    echo $form->radioButtonListInlineRow($model,'hfom', $listData); ?>

<?php  echo $form->textFieldRow($model,'ordr'); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
