<?php
/**
 * The following variables are available in this template:
 * - $this: the BootCrudCode object
 */
?>
<?php
echo "<?php\nYii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');\n";
echo "\$this->breadcrumbs=array(
        '".Helpers::getTableName($this->modelClass)."'=>array('index'),
	'Manage',
);\n";
?>


Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('<?php echo $this->class2id($this->modelClass); ?>-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage <?php echo Helpers::getTableName($this->modelClass);?></h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php echo "<?php echo CHtml::link('Advanced Search','#',array('class'=>'search-button btn')); ?>"; ?>

<div class="search-form" style="display:none">
<?php echo "<?php \$this->renderPartial('_search',array(
	'model'=>\$model,
)); ?>\n"; ?>
</div><!-- search-form -->
<div align="right">
    <?php echo "<?php
    \$myclass = get_class(\$model);
    \$this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Add ".Helpers::getTableName($this->modelClass)."',
        'type' => 'info', // null, 'primary', 'info', 'success', 'warning', 'danger' or 'inverse'
        'size' => 'normal', // null, 'large', 'small' or 'mini'
        'icon' => 'icon-white icon-plus',
        'url' => '?r=' . \$myclass . '/create',
    ));
    ?>"; ?>
</div>
<?php echo "<?php"; ?> $this->widget('bootstrap.widgets.TbGridView',array(
	'id'=>'<?php echo $this->class2id($this->modelClass); ?>-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
        'type' => 'striped bordered condensed hover',
	'columns'=>array(
<?php
$count=0;
foreach($this->tableSchema->columns as $column)
{
    if ($column->autoIncrement)
                    continue;
	if(++$count==7)
		echo "\t\t/*\n";
	if ($column->isForeignKey) {
            $relation_name  = strtolower($this->getRelations($this->modelClass, $column->name));
            $arr = explode ('_', $column->name);
            if (count($arr) == 3) {
                $relation_name = $arr[0] . ucfirst($arr[1]);
            }
            $relation =  $this->getRelations($this->modelClass, $column->name);
            if( $relation == 'Tbl_users') {
                $relation = 'Users';
            }
            echo "\t\t'$column->name' => array(
                \t\t'name' => '$column->name',
                \t\t'header' => \$model->getAttributeLabel('$column->name'),
                \t\t'value' => '\$data->" . $relation_name . "->" . $this->getNameColumn($this->getRelations($this->modelClass, $column->name)). "',
                \t\t'filter' => CHtml::listData(" . $relation . "::model()->findAll(), 'id', '" . $this->getNameColumn($this->getRelations($this->modelClass, $column->name)). "'),
            \t\t),\n";
        } else {
            echo "\t\t'$column->name',\n";
        }
}
if($count>=7)
	echo "\t\t*/\n";
?>
		array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{view}',
            'buttons' => array
                (
                'view' => array
                    (
                    'label' => 'View',
                    'icon'=>'search',
                    'url' => 'Yii::app()->createUrl("<?php echo str_replace(' ', '', $this->class2name($this->modelClass));?>/view", array("id"=>$data->id))',
                ),
            ),
        ),
        array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{update}{delete}',
            'buttons' => array
                (
                'update' => array
                    (
                    'label' => 'Edit',
                    'url' => 'Yii::app()->createUrl("<?php echo str_replace(' ', '', $this->class2name($this->modelClass));?>/update", array("id"=>$data->id))',
                ),
                'delete' => array
                    (
                    'label' => 'Delete',
                    'url' => 'Yii::app()->createUrl("<?php echo str_replace(' ', '', $this->class2name($this->modelClass));?>/delete", array("id"=>$data->id))',
                ),
            ),
        ),
	),
)); ?>
