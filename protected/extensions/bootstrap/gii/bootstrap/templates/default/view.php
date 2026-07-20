<?php
/**
 * The following variables are available in this template:
 * - $this: the BootCrudCode object
 */
?>

<?php
echo "<?php\nYii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');\n";
$nameColumn = $this->guessNameColumn($this->tableSchema->columns);
echo "\$this->breadcrumbs=array(
	'" . Helpers::getTableName($this->modelClass) . "'=>array('index'),
	\$model->{$nameColumn},
);?>\n";
?>


<div class="btn-toolbar" align="right">
<?php echo "<?php
\$this->widget('bootstrap.widgets.TbButtonGroup', array(
    'buttons' => array(
        
        array(
            'type' => 'primary',
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Edit',
                'data-container'=>'body',
            ),
            'icon' => 'icon-white icon-pencil',
            'url' => '?r=".$this->modelClass."/update&id=' . \$model->id),
        array(
                'type' => 'info',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Add',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-white icon-plus',
                'url' => '?r=".$this->modelClass."/create',
            ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Copy',
                'data-container'=>'body',
            ),
            'type' => 'info',
            'icon' => 'icon-white icon-share',
            'url' => '?r=".$this->modelClass."/copy&id=' . \$model->id,
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Delete',
                'data-container'=>'body',
                'data-toggle' => 'modal',
                'data-target' => '#ConfirmModal',
            ),
            'type' => 'danger',
            'icon' => 'icon-white icon-trash',
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Print',
                'data-container'=>'body',
                'onclick' => new CJavaScriptExpression('window.print();'),
            ),
            'icon' => 'icon-print',
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Export',
                'data-container'=>'body',
            ),
            'icon' => 'icon-download-alt',
            'url' => '?r=".$this->modelClass."/export&id=' . (\$model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Previous',
                'data-container'=>'body',
            ),
            'icon' => 'icon-backward',
            'url' => '?r=".$this->modelClass."/prev&id=' . (\$model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Next',
                'data-container'=>'body',
            ),
            'icon' => 'icon-forward',
            'url' => '?r=".$this->modelClass."/next&id=' . (\$model->id ),
        ),
        array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Close',
                'data-container'=>'body',
            ),
            'icon' => 'icon-off',
            'url' => '?r=".$this->modelClass."'
        ),
    ),
)); ?>";?>
</div>

<?php
echo "<?php\n
\$note_id = Cmnot001::model()->findbyattributes(array(
            'mdel' => '".ucfirst($this->modelClass)."',
            'rdid' => \$model->id,
            'ntyp' => 'Header',
        ));

if (count(\$note_id) == 0) {
    \$model_note_header = new Cmnot001;
    \$model_note_header->mdel = '".ucfirst($this->modelClass)."';
    \$model_note_header->rdid = \$model->id;
} else {
   \$model_note_header = \$note_id;
}

\$note_id = Cmnot001::model()->findbyattributes(array(
            'mdel' => '".ucfirst($this->modelClass)."',
            'rdid' => \$model->id,
            'ntyp' => 'Footer',
        ));

if (count(\$note_id) == 0) {
    \$model_note_footer = new Cmnot001;
    \$model_note_footer->mdel = '".ucfirst($this->modelClass)."';
    \$model_note_footer->rdid = \$model->id;
} else {
    \$model_note_footer = \$note_id;
}
\$tabs = array();

\$tabs[] = array(
    'id' => 'General',
    'active' => 1,
    'label' => 'General',
    'content' => \$this->renderPartial('_view', array(
        'model' => \$model,
        'name' => 'General',
            ),
            true),
);
\$model_tabs = Syadm031::model()->findallbyattributes(array(
                'mdel' => '".$this->modelClass."',
                'tbl_user_id' => Yii::app()->user->id));

    foreach (\$model_tabs as \$t) {
        \$tabs[] = array(
            'id' => \$t->id,
            'label' => \$t->dsca,
            'content' => \$this->renderPartial('_view', array(
                'model' => \$model,
                'tab_id' => \$t->id,
                    ),
                    true),
        );
    }
\$specifics =  Helpers::getSpecificMenu('".$this->modelClass."');
 if (count(\$specifics) >0)
    \$tabs[] = array(
        'id' => 'Specific',
        'label' => 'Specific',
        'items' => \$specifics,
    );
\$tabs[] = array(
    'id' => 'Note',
    'label' => 'Note',
    'items' => array(
        array(
            'id' => 'Header',
            'label' => 'Header',
            'content' => \$this->renderPartial('/cmnot001/_form_view', array(
                'model' => \$model_note_header,
                'ntyp' => 'Header',
                    ),
                    true),
        ),
        array(
            'id' => 'Footer',
            'label' => 'Footer',
            'content' => \$this->renderPartial('/cmnot001/_form_view', array(
                'model' => \$model_note_footer,
                'ntyp' => 'Footer',
                    ),
                    true),
        ),
    ),
);

\$this->widget('bootstrap.widgets.TbTabs', array(
    'tabs' => \$tabs,
));
?>";
?>
<?php echo"<?php \$this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ConfirmModal')); ?>

    <div class='modal-header'>
        <a class='close' data-dismiss='modal'>&times;</a>
        <h4>Confirmation</h4>
    </div>

    <div class='modal-body' style='height:100px'>
        <p>Are you sure to delete this record? Your record will be permanently deleted.</p>
    </div>

    <div class='modal-footer'>
<?php
    \$this->widget('bootstrap.widgets.TbButton', array(
        'type' => 'danger',
        'label' => 'Delete',
        'url' => '?r=".$this->modelClass."/delete&id=' . \$model->id,
        'icon' => 'icon-white icon-trash',
    )); ?>
    <?php
    \$this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Cancel',
        'url' => '#',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    )); ?>
</div>";?>

<?php echo"<?php \$this->endWidget(); ?>";?>