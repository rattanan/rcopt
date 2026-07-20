
<?php
$this->breadcrumbs = array(
    'Ophthalmologist Institutions' => array('index'),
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
                    'shnm',
                    'dsca',
                    'emal',
                    'orby',

                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
