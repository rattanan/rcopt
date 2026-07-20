<?php
/**
 * The following variables are available in this template:
 * - $this: the BootCrudCode object
 */
?>
<?php echo "<?php \$form=\$this->beginWidget('bootstrap.widgets.TbActiveForm',array(
	'id'=>'" . $this->class2id($this->modelClass) . "-form',
	'enableAjaxValidation'=>true,
        'type' => 'horizontal',
));
\$columns = UserSettings::getColumn(\$model, 'form');
?>\n"; ?>


<?php echo "<?php echo \$form->errorSummary(\$model); ?>\n"; ?>
<div class="btn-toolbar" align="right">
    <?php echo "<?php
    \$this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'buttonType' => 'submit',
                'type' => 'success',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Save & Close',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-white icon-check',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Close',
                    'data-container'=>'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#ConfirmModal',
                ),
                'icon' => 'icon-off',
                'url' => '?r=".$this->modelClass."'
            ),
        ),
    )); ?>";?>
</div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            foreach ($this->tableSchema->columns as $column) {
                if ($column->autoIncrement)
                    continue;
                if (stripos($column->name, 'crdt') !== false) {
                    echo "<?php if (\$model->isNewRecord) {\n";
                    echo "\$model->crdt = date('Y-m-d H:i');\n";
                    echo "echo \$form->hiddenField(\$model, 'crdt');\n";
                    echo "}\n";
                    echo "?>\n";
                    continue;
                }
                if (stripos($column->name, 'crby_tbl_users') !== false) {
                    echo "<?php if (\$model->isNewRecord) {\n";
                    echo "\$model->crby_tbl_users = Yii::app()->user->id;\n";
                    echo "echo \$form->hiddenField(\$model, 'crby_tbl_users');\n";
                    echo "}\n";
                    echo "?>\n";
                    continue;
                }

                if (stripos($column->name, 'lmod_tbl_users') !== false) {
                    echo "<?php \$model->lmod_tbl_users = Yii::app()->user->id;\n";
                    echo "echo \$form->hiddenField(\$model, 'lmod_tbl_users');\n";
                    echo "?>\n";
                    continue;
                }
                if (stripos($column->name, 'lmdt') !== false) {
                    echo "<?php \$model->lmdt = date('Y-m-d H:i');\n";
                    echo "echo \$form->hiddenField(\$model, 'lmdt');\n";
                    echo "?>\n";
                    continue;
                }
                if (stripos($column->name, 'ord0') !== false) {
                    echo "<?php  if (in_array('".$column->name."', \$columns)) {";
                    echo "echo \$form->zoomRow(\$model,'".$column->name."','".$column->name."-seri',array(
                                'columns'=>'seri,dsca',
                                'returnFields'=>'seri,seri',
                                'receivers'=>'".$column->name.",".$column->name."-seri',
                                'width'=>'400px'
                            ));\n";
                    echo "} ?>\n";
                    continue;
                }
            ?>
            <?php echo "<?php if (in_array('".$column->name."', \$columns)) {" . $this->generateActiveRow($this->modelClass, $column) . ";} ?>\n"; ?>

<?php
            }
?>
        </fieldset>
    </div>
</div>
<?php echo "<?php \$this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ConfirmModal')); ?>

                <div class='modal-header'>
                    <a class='close' data-dismiss='modal'>&times;</a>
                    <h4>Confirmation</h4>
                </div>

                <div class='modal-body' style='height:100px'>
                    <p>Are you sure to close this form? Your unsaved data maybe lost.</p>
                </div>

                <div class='modal-footer'>
    <?php
                \$this->widget('bootstrap.widgets.TbButton', array(
                    'buttonType' => 'submit',
                    'type' => 'success',
                    'label' => 'Save & Close',
                    'icon' => 'icon-white icon-check',
                )); ?>
    <?php
                \$this->widget('bootstrap.widgets.TbButton', array(
                    'label' => 'Close',
                    'url' => '?r=".$this->modelClass."',
                    'icon' => 'icon-off',
                )); ?>
    <?php
                \$this->widget('bootstrap.widgets.TbButton', array(
                    'label' => 'Cancel',
                    'url' => '#',
                    'htmlOptions' => array('data-dismiss' => 'modal'),
                ));
    ?>
            </div>";?>

<?php echo "<?php \$this->endWidget(); ?>";?>

<?php echo "<?php \$this->endWidget(); ?>\n"; ?>
