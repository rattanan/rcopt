
<?php
$this->breadcrumbs = array(
    'การประชุมวิชาการ' => array('index'),
    $model->name,
);
?>
<div class="row-fluid">
    <div class="span3" align="center">
        <img src="images/uploads/<?php echo $model->pimg; ?>" style="width: 100%">
        <h4>แบบสอบถาม A1</h4>
        <img src="index.php?r=barcode/qr&text=<?php
        $url = 'http://www.rcopt.org/index.php?r=mtsuv020/respond&mtmet010_id=' . $model->id;
        echo urlencode($url);
        ?>"><br>
             <?php
             $this->widget('bootstrap.widgets.TbButton', array(
                 'label' => 'กรอกแบบสอบถาม A1',
                 'url' => $url,
                 'icon' => 'icon-file',
             ));
             ?>
        <hr>
        <h4>แบบสอบถาม C1</h4>
        <img src="index.php?r=barcode/qr&text=<?php
        $url = 'http://www.rcopt.org/index.php?r=mtsuv020/respondC1&mtmet010_id=' . $model->id;
        echo urlencode($url);
        ?>"><br>
             <?php
             $this->widget('bootstrap.widgets.TbButton', array(
                 'label' => 'กรอกแบบสอบถาม C1',
                 'url' => $url,
                 'icon' => 'icon-file',
             ));
             ?>
    </div>
    <div class="span9">
        <fieldset>
            <?php
            $this->widget('bootstrap.widgets.TbDetailView', array(
                'data' => $model,
                'type' => 'striped bordered hover',
                'attributes' => array(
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
                    'type',
                    'stdt',
                    'endt',
                    'venu',
                ),
            ));
            ?>
        </fieldset>
    </div>
</div>
