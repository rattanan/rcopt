<?php
/**
 * The following variables are available in this template:
 * - $this: the BootCrudCode object
 */
?>

<?php
echo "<?php\n";
$nameColumn = $this->guessNameColumn($this->tableSchema->columns);
echo "\$this->breadcrumbs=array(
	'" . Helpers::getTableName($this->modelClass) . "'=>array('index'),
	\$model->{$nameColumn},
);?>\n";
?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo "<?php"; ?> $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            <?php
            foreach ($this->tableSchema->columns as $column) {
                if ($column->autoIncrement)
                    continue;
                 if (stripos($column->name, 'crby_tbl_users') !== false) {
                    echo "\t\t array(
                        'name' => '" . $column->name . "',
                        'value' => Users::model()->findbypk(\$model->crby_tbl_users)->username,
                        ),\n";
                    continue;
                }
                 if (stripos($column->name, 'lmby_tbl_users') !== false) {
                     echo "\t\t array(
                        'name' => '" . $column->name . "',
                        'value' => Users::model()->findbypk(\$model->lmby_tbl_users)->username,
                        ),\n";
                    continue;
                }
                if ($column->isForeignKey) {
                    $relation_name = $this->getRelations($this->modelClass, $column->name);
                    $first_column = $this->getFirstColumn($relation_name);
                    echo "\t\t array(
                        'name' => '" . $column->name . "',
                        'value' => \$model->getRelated('". strtolower($relation_name)."')->".$first_column.",
                        ),\n";
                } else {
                    echo "\t\t'" . $column->name . "',\n";
                }

            }
            ?>
	),
            )); ?>
        </fieldset>
    </div>
</div>
