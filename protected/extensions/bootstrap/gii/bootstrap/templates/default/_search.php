<?php
/**
 * The following variables are available in this template:
 * - $this: the BootCrudCode object
 */
?>
<?php echo "<?php \$form=\$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'action' => Yii::app()->createUrl(\$this->route),
	'method'=>'get',
         'type' => 'horizontal',
         'id' => 'search-form',
)); ?>\n"; ?>
<p class="well">You may optionally enter a comparison operator (<, <=, >, >=, <> or =) at the beginning of each of your search values to specify how the comparison should be done.</p>
<?php foreach ($this->tableSchema->columns as $column): ?>
<?php
    if ($column->autoIncrement)
        continue;
    $field = $this->generateInputField($this->modelClass, $column);
    if (strpos($field, 'password') !== false)
        continue;
?>
<?php echo "<?php  " . $this->generateActiveRow($this->modelClass, $column) . "; ?>\n"; ?>

<?php endforeach; ?>
    <div class="form-actions">
    <?php echo "<?php \$this->widget('bootstrap.widgets.TbButton', array(
			'buttonType'=>'submit',
			'type'=>'primary',
			'label'=>'Search',
		)); ?>\n"; ?>
</div>

<?php echo "<?php \$this->endWidget(); ?>\n"; ?>
