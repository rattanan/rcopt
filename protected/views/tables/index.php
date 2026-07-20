<?php
$this->breadcrumbs = array(
    'Data Dictionary' => array('index'),
    'List',
);
?>

<h1>Data Dictionary</h1>

<?php
$this->widget('bootstrap.widgets.TbGridView', array(
    'id' => 'tables-grid',
    'dataProvider' => $model->search(),
    'filter' => $model,
    'type' => 'striped bordered condensed hover',
    'columns' => array(
        'TABLE_SCHEMA',
        'TABLE_NAME',
        array(
            'name' => 'TABLE_COMMENT',
            'value' => 'CHtml::link($data->TABLE_COMMENT, array("$data->TABLE_NAME/index"))',
            'type' => 'raw',
        ),
        array(
            'name' => 'TABLE_ROWS',
            'value' => 'number_format($data->TABLE_ROWS)',
            'htmlOptions' => array(
                'style' => 'text-align: right;'
            )
        ),
        array(
            'name' => 'AVG_ROW_LENGTH',
            'value' => 'number_format($data->AVG_ROW_LENGTH)',
            'htmlOptions' => array(
                'style' => 'text-align: right;'
            )
        ),
    ),
)); ?>
