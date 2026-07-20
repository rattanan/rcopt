<?php
/**
 * The following variables are available in this template:
 * - $this: the BootCrudCode object
 */
?>
<?php
echo "<?php\nYii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');\n";
echo "\$this->breadcrumbs=array(
	'" . Helpers::getTableName($this->modelClass) . "'=>array('index'),
	'List',
);\n?>";
?>

<div class="btn-toolbar" align="right">
    <?php echo "<?php
    \$this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'type' => 'info',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Add',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-white icon-plus',
                'url' => '?r=" . $this->modelClass . "/create',
            ),
            array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Delete',
                'data-container'=>'body',
                'onclick' => new CJavaScriptExpression(\" var idList = $('input[type=checkbox]:checked').serialize();
                                                                        if (!idList) {
                                                                                alert('Please select at least one record to delete');
                                                                        }
                                                                        else if (window.confirm('Are you sure you want to delete these records?')) {
                                                                                $.post('?r=" . $this->modelClass . "/deleteAll',idList, function() {window.location.href = '?r=" . $this->modelClass . "';});
                                                                        }\"),

             ),
                'type' => 'danger',
                'icon' => 'icon-white icon-trash',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Advance Search',
                    'data-container' => 'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#searchModal',
                ),
                'icon' => 'icon-search',
            ),
            array(
                'htmlOptions' => array(
                    'id'=>'export-button',
                    'rel' => 'tooltip',
                    'title' => 'Export',
                    'data-container' => 'body',
                   'onclick' => new CJavaScriptExpression('window.location.href =  \"?\" + $(\"#search-form\").serialize() +\"&export=true\";'),
                ),
                'icon' => 'icon-download-alt',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Help',
                    'data-container'=>'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#helpModal',
                ),
                'icon' => 'icon-question-sign',
            ),
        ),
    )); ?>"; ?>
</div>
<?php echo "<?php"; ?> $this->widget('bootstrap.widgets.TbGridView', array(
    	'id'=>'<?php echo $this->class2id($this->modelClass); ?>-grid',
    	'dataProvider'=>$model->search(),
    	'filter'=>$model,
    'type' => 'striped bordered condensed hover',
    'selectableRows'=>2,
    	'columns'=>array(
<?php
    $count = 0;
    echo "\t\t array(
            'value' => '\$data->id',
            'class' => 'CCheckBoxColumn',
            'checkBoxHtmlOptions' => array('name' => 'idList[]')),";

    foreach ($this->tableSchema->columns as $column) {
        if (++$count == 9)
            echo "\t\t/*\n";
        if ($column->autoIncrement)
            continue;
        if (stripos($column->name, 'crby_tbl_users') !== false) {
            echo "\t\t array(
                        'name' => '" . $column->name . "',
                        'value' => 'Users::model()->findbypk(\$data->crby_tbl_users)->username',
                        ),\n";
            continue;
        }
        if (stripos($column->name, 'lmby_tbl_users') !== false) {
            echo "\t\t array(
                        'name' => '" . $column->name . "',
                        'value' => 'Users::model()->findbypk(\$data->lmby_tbl_users)->username',
                        ),\n";
            continue;
        }
        if ($column->isForeignKey) {
            $relation_name = $this->getRelations($this->modelClass, $column->name);
            $first_column = $this->getFirstColumn($relation_name);
            echo "\t\t array(
                        'name' => '" . $column->name . "',
                        'value' => '\$data->" . strtolower($relation_name) . "->" . $first_column . "',
                         'filter' => CHtml::listData(".$relation_name."::model()->findAll(), 'id', '".$first_column."'),
                        ),\n";
        } else {
            echo "\t\t'" . $column->name . "',\n";
        }
    }
    if ($count >= 7)
        echo "\t\t*/\n";
?>
    array(
    'class' => 'bootstrap.widgets.TbButtonColumn',
    'template' => '{view}',
    'buttons' => array(
    'view' => array(
    'label' => 'View',
    'icon' => 'search',
    'url' => 'Yii::app()->createUrl("<?php echo $this->modelClass; ?>/view", array("id"=>$data->id))',
    ),
    ),
    ),
    ),
    )); ?>

<?php echo "<?php \$this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'helpModal')); ?>"; ?>

    <div class="modal-header">
        <a class="close" data-dismiss="modal">&times;</a>
        <h4>Help</h4>
    </div>

    <div class="modal-body" style="height:400px">
        <iframe width="99%" frameBorder="0" height="390px" src="?r=Syadm050/find&mdel=<?php echo $this->modelClass; ?>"></iframe>
    </div>

    <div class="modal-footer">
    <?php echo "<?php
    \$this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '#',
        'icon' => 'icon-off',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    )); ?>"; ?>

</div>

<?php echo "<?php \$this->endWidget(); ?>"; ?>
<?php echo "<?php \$this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'searchModal')); ?>
    <div class='modal-header'>
        <a class='close' data-dismiss='modal'>&times;</a>
        <h4>Advance Search</h4>
    </div>

    <div class='modal-body' style='height:400px'>
        <p><?php
    \$this->renderpartial('_search', array(
        'model' => \$model,
    ));
?></p>
</div>

<?php \$this->endWidget(); ?>"; ?>