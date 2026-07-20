<?php $form=$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl($this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php  echo $form->zoomRow($model, 'syadm011_id', 'syadm011_id-sysl', array(
                'columns' => 'sysl,dsca',
                'returnFields' => 'id,sysl',
                'receivers' => 'syadm011_id,syadm011_id-sysl',
                'width' => '400px',
            )); ?>

<?php  echo $form->textFieldRow($model,'mdel',array('maxlength'=>30 )); ?>

<?php  echo $form->textAreaRow($model,'help',array('rows'=>6, 'cols'=>50)); ?>

    <div class="form-actions">
    <?php $this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>
</div>

<?php $this->endWidget(); ?>
