<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  $listData = Helpers::enumItem($model,'type');
                    echo $form->dropDownListRow($model,'type', $listData, array('prompt' => '--Select--')); ?>

<?php  echo $form->textAreaRow($model,'dsca',array('rows'=>6, 'cols'=>50)); ?>

<?php  echo $form->textFieldRow($model,'crby_tbl_users'); ?>

<?php  echo $form->zoomRow($model, 'urpms010_id', 'urpms010_id-name', array(
                'columns' => 'name,dsca',
                'returnFields' => 'id,name',
                'receivers' => 'urpms010_id,urpms010_id-name',
                'width' => '400px',
            )); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
