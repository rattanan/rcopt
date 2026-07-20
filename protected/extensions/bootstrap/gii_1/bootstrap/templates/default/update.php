<?php
/**
 * The following variables are available in this template:
 * - $this: the BootCrudCode object
 */
?>
<?php
echo "<?php\nYii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');\n";
$nameColumn=$this->guessNameColumn($this->tableSchema->columns);

echo "\$this->breadcrumbs=array(
	'".Helpers::getTableName($this->modelClass)."'=>array('index'),
	\$model->{$nameColumn}=>array('view','id'=>\$model->{$this->tableSchema->primaryKey}),
	'Update',
);\n";
?>


?>

<?php echo "<?php echo \$this->renderPartial('_form',array('model'=>\$model)); ?>"; ?>