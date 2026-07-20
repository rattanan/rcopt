
<?php
$this->breadcrumbs = array(
    'Articles' => array('index'),
    $model->name,
);
?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    array(
                        'name' => 'pimg',
                        'value' => CHtml::image(Yii::app()->baseUrl . "/images/uploads/" . $model->pimg),
                        'type' => 'raw',
                    ),
                    'name',
                    array(
                        'name' => 'intro',
                        'value' => $model->intro,
                        'type' => 'raw'
                    ),
                    array(
                        'name' => 'body',
                        'value' => $model->body,
                        'type' => 'raw'
                    ),
                    array(
                        'name' => 'arcat010_id',
                        'value' => $model->getRelated('arcat010')->name,
                    ),
                    'pubd',
                    'fetd',
                    'awtp',
                    'crdt',
                    'lmdt',
                    array(
                        'name' => 'crby_tbl_users',
                        'value' => Users::model()->findbypk($model->crby_tbl_users)->username,
                    ),
                    array(
                        'name' => 'lmby_tbl_users',
                        'value' => Users::model()->findbypk($model->lmby_tbl_users)->username,
                    ),
                    'hits',
                    'ipad',
                    'like',
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
