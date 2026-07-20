
<?php
$this->breadcrumbs=array(
	'หัวข้อการประชุม'=>array('index'),
	$model->id,
);?>
<div class="row-fluid">
    <div class="span3" align="center">
        <p>
        <img src="index.php?r=barcode/qr&text=<?php
                $url = 'http://www.rcopt.org/index.php?r=mtsuv010/respond&mtprg010_id=' . $model->id;
                echo urlencode($url);
                ?>"><br>
        <?php
                $this->widget('bootstrap.widgets.TbButton', array(
                    'label' => 'กรอกแบบสอบถาม',
                    'url' => $url,
                    'icon' => 'icon-file',
                )); ?>
        </p>
    </div>
    <div class="span9">
        <fieldset>
            <?php $this->widget('bootstrap.widgets.TbDetailView',array(
	'data'=>$model,
            'type' => 'striped bordered hover',
	'attributes'=>array(
            		'stdt',
		'endt',
		'room',
		'topc',
		array(
                        'name' => 'dsca',
                        'value' => $model->dsca,
                        'type' => 'raw'
                    ),
		'chrm',
		'type',
                array(
                        'name' => 'mtmet010_id',
                        'value' => $model->mtmet010->name,
                    ),
	),
            )); ?>
        </fieldset>
    </div>
    
</div>
