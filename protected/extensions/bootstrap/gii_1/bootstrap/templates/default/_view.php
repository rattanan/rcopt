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
            <?php echo "<?php
            \$columns = UserSettings::getColumn(\$model, 'view', 1000, \$tab_id);
             \$arr = array();
                foreach (\$columns as \$c) {
                    \$column_name = split('_', \$c);
                    if (count(\$column_name) > 1) {
                        \$relation = \$model->relations();
                        if (isset(\$relation[\$column_name[0]]) ) {
                            \$first_column = UserSettings::getNameColumn(\$column_name[0]);
                            \$arr[] = array(
                                'name' =>\$c ,
                                'value' => \$model->getRelated(\$column_name[0])->\$first_column,
                                );
                        } else {
                             if (\$c == 'crby_tbl_users') {
                                \$arr[] = array(
                                    'name' => \$c,
                                    'value' => Users::model()->findbypk(\$model->crby_tbl_users)->username,
                                );
                            } elseif (\$c == 'lmod_tbl_users') {
                                \$arr[] = array(
                                    'name' => \$c,
                                    'value' => Users::model()->findbypk(\$model->lmod_tbl_users)->username,
                                );
                            } else {
                                \$arr[] = \$c;
                            }
                        }
                    } else {
                        \$arr[] = \$c;
                    }
                }

            \$this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => \$model,
                'type' => 'striped bordered hover',
                'attributes' => \$arr,
            )); ?>";?>
        </fieldset>
    </div>
</div>