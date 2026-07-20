
<?php
$this->breadcrumbs=array(
	'System Languages'=>array('index'),
	$model->id,
);?>

<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $columns = UserSettings::getColumn($model, 'view', 1000, $tab_id);
             $arr = array();
                foreach ($columns as $c) {
                    $column_name = split('_', $c);
                    if (count($column_name) > 1) {
                        if (count($column_name) == 3) {
                            $relation_name = $column_name[0] . ucfirst($column_name[1]);
                            $table_name = $column_name[1];
                        } else {
                            $relation_name = $column_name[0];
                            $table_name = $column_name[0];
                        }
                        $relation = $model->relations();
                        if (isset($relation[$relation_name]) ) {
                            $first_column = UserSettings::getNameColumn($table_name);
                            $arr[] = array(
                                'name' =>$c ,
                                'value' => $model->getRelated($relation_name)->$first_column,
                                );
                        } else {
                             if ($c == 'crby_tbl_users') {
                                $arr[] = array(
                                    'name' => $c,
                                    'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                                );
                            } elseif ($c == 'lmby_tbl_users') {
                                $arr[] = array(
                                    'name' => $c,
                                    'value' => Users::model()->findbypk($model->lmby_tbl_users)->username,
                                );
                            } else {
                                $arr[] = $c;
                            }
                        }
                    } else {
                        $arr[] = $c;
                    }
                }

            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => $arr,
            )); ?>        </fieldset>
    </div>
</div>