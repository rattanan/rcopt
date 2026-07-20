
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
                    array(
                        'name' => 'mtmet010_id',
                        'value' => $model->getRelated('mtmet010')->name,
                    ),
                    'crdt',
                    'rspd',
                    'qest001',
                    'qest002',
                    'qest003',
                    'qest004',
                    'qest005',
                    'qest006',
                    'qest007',
                    'qest008',
                    'qest009',
                    'weak',
                    'stgh',
                    'otpc',
                    'note',
                    
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
