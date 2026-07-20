

<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    array(
                        'name' => 'mtprg010_id',
                        'value' => $model->mtprg010->topc,
                    ),
                    'crdt',
                    'rspd',
                    'qest001',
                    'qest002',
                    'qest003',
                    'qest004',
                    'note',
                    
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
