<?php
Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');
$this->breadcrumbs=array(
	'System Languages'=>array('index'),
	'List',
);
?>
<div class="btn-toolbar" align="right">
    <?php
    $this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'type' => 'info',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Add',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-white icon-plus',
                'url' => '?r=Syadm011/create',
            ),
            array(
            'htmlOptions' => array(
                'rel' => 'tooltip',
                'title' => 'Delete',
                'data-container'=>'body',
                'onclick' => new CJavaScriptExpression(" var idList = $('input[type=checkbox]:checked').serialize();
                                                                        if (!idList) {
                                                                                alert('Please select at least one record to delete');
                                                                        }
                                                                        else if (window.confirm('Are you sure you want to delete these records?')) {
                                                                                $.post('?r=Syadm011/deleteAll',idList, function() {window.location.href = '?r=Syadm011';});
                                                                        }"),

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
                   'onclick' => new CJavaScriptExpression('window.location.href =  "?" + $("#search-form").serialize() +"&export=true";'),
                ),
                'icon' => 'icon-download-alt',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Setting',
                    'data-container'=>'body',
                ),
                'icon' => 'icon-wrench',
                'url' => '?r=Syadm030&mdel=Syadm011'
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
    )); ?></div>
<?php
    $columns = UserSettings::getColumn($model, 'grid', 7);
        $arr = array();
        $arr[] = array(
            'value' => '$data->id',
            'class' => 'CCheckBoxColumn',
            'checkBoxHtmlOptions' => array('name' => 'idList[]'),
         );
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
                                'value' => '$data->'.$relation_name. '->'.$first_column,
                                );
                        } else {
                            if ($c == 'crby_tbl_users') {
                                $arr[] = array(
                                    'name' => $c,
                                    'value' => 'Users::model()->findbypk($data->crby_tbl_users)->username',
                                );
                            } elseif ($c == 'lmby_tbl_users') {
                                $arr[] = array(
                                    'name' => $c,
                                    'value' => 'Users::model()->findbypk($data->lmby_tbl_users)->username',
                                );
                            } else {
                                $arr[] = $c;
                            }
                        }
                    } else {
                        $arr[] = $c;
                    }
                }
    $arr[] = array(
        'class' => 'bootstrap.widgets.TbButtonColumn',
        'template' => '{view}',
        'buttons' => array
            (
            'view' => array
                (
                'label' => 'View',
                'icon' => 'search',
                'url' => 'Yii::app()->createUrl("Syadm011/view", array("id"=>$data->id))',
            ),
        ),
    );
    $this->widget('bootstrap.widgets.TbGridView', array(
        'id' => 'Syadm011-grid',
        'dataProvider' => $model->search(),
        'filter' => $model,
        'type' => 'striped bordered condensed hover',
        'selectableRows'=>2,
        'columns' => $arr,
    ));
?><?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'helpModal')); ?>
    <div class="modal-header">
        <a class="close" data-dismiss="modal">&times;</a>
        <h4>Help</h4>
    </div>

    <div class="modal-body" style="height:400px">
        <iframe width="99%" frameBorder="0" height="390px" src="?r=Syadm050/find&mdel=Syadm011"></iframe>
    </div>

    <div class="modal-footer">
<?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '#',
        'icon' => 'icon-off',
        'htmlOptions' => array('data-dismiss' => 'modal'),
    )); ?>
</div>

<?php $this->endWidget(); ?><?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'searchModal')); ?>
    <div class='modal-header'>
        <a class='close' data-dismiss='modal'>&times;</a>
        <h4>Advance Search</h4>
    </div>

    <div class='modal-body' style='height:400px'>
        <p><?php
    $this->renderpartial('_search', array(
        'model' => $model,
    ));
?></p>
</div>

<?php $this->endWidget(); ?>