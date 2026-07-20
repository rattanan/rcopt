
<?php
$this->breadcrumbs = array(
    'Article Attachments' => array('index'),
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
                    'name',
                    array(
                        'name' => 'pict',
                        'value' => CHtml::link($model->pict, 'images/uploads/' . $model->pict),
                        'type' => 'raw',
                    ),
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
