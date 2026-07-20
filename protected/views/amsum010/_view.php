
<?php
$this->breadcrumbs = array(
    'ข้อมูลผู้แสดงความจำนงเพื่อขอเข้ารับการคัดเลือกเป็นแพทย์ประจำบ้าน สาขาจักษุวิทยา' => array('index'),
    $model->id,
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
                    'year',
                    array(
                        'name' => 'uredu012_id',
                        'value' => $model->getRelated('uredu012')->name,
                    ),
                    'amnt',
                    'regs',
                    'orgn',
                    'norg',
                    'dsca',
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
