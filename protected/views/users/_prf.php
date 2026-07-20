<div class="row-fluid">
    <div class="span12">
        <?php
        $column = array();
        $column[] = array('name' => 'name',
            'htmlOptions' => array('class' => 'span6'));
        $column[] = array('name' => 'dsca', 'type' => 'raw',
            'htmlOptions' => array('class' => 'span3'));
        $column[] = array('name' => 'stdt',
            'htmlOptions' => array('class' => 'span1'));
        $column[] = array('name' => 'endt',
            'htmlOptions' => array('class' => 'span1'));


        if (Yii::app()->user->id == $_GET['id']) {
            $column[] = array(
                'class' => 'bootstrap.widgets.TbButtonColumn',
                'header' => "<a href='?r=/urprf020/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
                'template' => '{update}{delete}',
                'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
                'buttons' => array
                    (
                    'update' => array
                        (
                        'label' => 'Update',
                        'url' => 'Yii::app()->createUrl("urprf020/update", array("id"=>$data->id))',
                    ),
                    'delete' => array
                        (
                        'label' => 'Delete',
                        'url' => 'Yii::app()->createUrl("urprf020/delete", array("id"=>$data->id))',
                    ),
                ),
            );
        }

        $dp = $model_mem->search();
        $dp->pagination->pageSize = $model_mem->count();

        $this->widget('bootstrap.widgets.TbGridView', array(
            'id' => 'urprf020-grid',
            'dataProvider' => $dp,
            'filter' => null,
            'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
            'type' => 'striped bordered condensed hover',
//            'template' => '{items}',
            'columns' => $column,
        ));
        ?>

    </div>
</div>
<div class="row-fluid">
    <div class="span12">
        <?php
        $column = array();
        $column[] = array('name' => 'name',
            'htmlOptions' => array('class' => 'span7'));
        $column[] = array('name' => 'dsca', 'type' => 'raw',
            'htmlOptions' => array('class' => 'span4'));

        if (Yii::app()->user->id == $_GET['id']) {
            $column[] = array(
                'class' => 'bootstrap.widgets.TbButtonColumn',
                'header' => "<a href='?r=/urprf050/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
                'template' => '{update}{delete}',
                'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
                'buttons' => array
                    (
                    'update' => array
                        (
                        'label' => 'Update',
                        'url' => 'Yii::app()->createUrl("urprf050/update", array("id"=>$data->id))',
                    ),
                    'delete' => array
                        (
                        'label' => 'Delete',
                        'url' => 'Yii::app()->createUrl("urprf050/delete", array("id"=>$data->id))',
                    ),
                ),
            );
        }

        $this->widget('bootstrap.widgets.TbGridView', array(
            'id' => 'urprf050-grid',
            'dataProvider' => $model_awd->search(),
            'filter' => null,
            'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
            'type' => 'striped bordered condensed hover',
//            'template' => '{items}',
            'columns' => $column,
        ));
        ?>

    </div>
</div>

<div class="row-fluid">
    <div class="span12">
        <?php
        $column = array();
        $column[] = array('name' => 'name',
            'htmlOptions' => array('class' => 'span5'));
//        $column[] = array('name' => 'addr');
        $column[] = array('name' => 'dsca', 'type' => 'raw',
            'htmlOptions' => array('class' => 'span3'));
        $column[] = array('name' => 'stdt',
            'htmlOptions' => array('class' => 'span1'));
        $column[] = array('name' => 'endt',
            'htmlOptions' => array('class' => 'span1'));
//        $column[] = array('name' => 'teln');


//        $column[] = array(
//            'class' => 'bootstrap.widgets.TbButtonColumn',
//            'template' => '{url}',
//            'header' => 'Link',
//            'htmlOptions' => array('style' => 'text-align: center;'),
//            'buttons' => array
//                (
//                'url' => array
//                    (
//                    'label' => 'Link',
//                    'icon' => 'share',
//                    'url' => '"http://". $data->url',
//                    'options' => array('target' => '_blank'),
//                    'visible' => '$data->url <> "" ? 1 : 0 '
//                ),
//            ),
//        );
        $column[] = array(
            'class' => 'bootstrap.widgets.TbButtonColumn',
            'template' => '{url}{map}',
            'header' => 'Link',
            'htmlOptions' => array('style' => 'text-align: center;'),
            'buttons' => array
                (
                'url' => array
                    (
                    'label' => 'Link',
                    'icon' => 'share',
                    'url' => '"http://". $data->url',
                    'options' => array('target' => '_blank'),
                    'visible' => '$data->url <> "" ? 1 : 0 '
                ),
                'map' => array
                    (
                    'label' => 'Map',
                    'icon' => 'map-marker',
                    'url' => 'strpos($data->gpsc, "http") !== false ? $data->gpsc : Yii::app()->createUrl("urprf030/detail", array("id"=>$data->id))',
                    'options' => array('target' => '_blank'),
                    'visible' => '$data->gpsc <> "" ? 1 : 0 '
                ),
            ),
        );
        if (Yii::app()->user->id == $_GET['id']) {
            $column[] = array(
                'class' => 'bootstrap.widgets.TbButtonColumn',
                'template' => '{update}{delete}',
                'header' => "<a href='?r=/urprf030/add' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
                'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
                'buttons' => array
                    (
                       'update' => array
                        (
                        'label' => 'Update',
                        'url' => 'Yii::app()->createUrl("urprf030/update", array("id"=>$data->id))',
                    ),
                    'delete' => array
                        (
                        'label' => 'Delete',
                        'url' => 'Yii::app()->createUrl("urprf030/delete", array("id"=>$data->id))',
                    ),
                ),
            );
        }

        $this->widget('bootstrap.widgets.TbGridView', array(
            'id' => 'urprf030-grid',
            'dataProvider' => $model_work->search(),
            'filter' => null,
            'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
            'type' => 'striped bordered condensed hover',
            'selectableRows' => 2,
            'columns' => $column,
        ));
        ?>

    </div>
</div>

<div class="row-fluid">
    <div class="span12">
        <?php
        $column = array();
        $column[] =array(
                    'name' => 'dsca',
                    'type' => 'raw',
                    'htmlOptions' => array('class' => 'span11'));
        if (Yii::app()->user->id == $_GET['id']) {
            $column[] = array(
                    'class' => 'bootstrap.widgets.TbButtonColumn',
                    'template' => '{update}{delete}',
                    'header' => "<a href='?r=/urprf060/add&type=profession' rel='tooltip' title='Add'><i class='icon icon-plus-sign'></i></a> ",
                    'htmlOptions' => array('class' => 'span1', 'style' => 'text-align: center;'),
                    'buttons' => array
                        (
                        'update' => array
                            (
                            'label' => 'Update',
                            'url' => 'Yii::app()->createUrl("urprf060/update", array("id"=>$data->id, "type" => "profession"))',
                        ),
                        'delete' => array
                            (
                            'label' => 'Delete',
                            'url' => 'Yii::app()->createUrl("urprf060/delete", array("id"=>$data->id, "type" => "profession"))',
                        ),
                    ),
                );
        }

        $this->widget('bootstrap.widgets.TbGridView', array(
            'id' => 'prof-urprf060-grid',
            'dataProvider' => $model_oprf->search(),
            'filter' => null,
            'type' => 'striped bordered condensed hover',
            'summaryText' => "แสดง {start} - {end} จาก {count} รายการ",
            'selectableRows' => 2,
            'columns' => $column,
        ));
        ?>
    </div>
</div>

<style>
    #map {
        width:100%;
        height:400px;
    }
    #map label {
        width: auto;
        display:inline;
    }
    #map img {
        max-width: none;
    }
</style>
<script type="text/javascript" src="http://maps.google.com/maps/api/js?sensor=false&libraries=drawing,geometry&language=th"></script>
<script type="text/javascript">

    function geocodePosition(pos)
    {
        geocoder = new google.maps.Geocoder();
        geocoder.geocode
        ({
            latLng: pos
        },
        function(results, status)
        {
            if (status == google.maps.GeocoderStatus.OK)
            {

            }

        }
    );
    }

    function initialize() {


        var myLatlng = new google.maps.LatLng(
<?php
        if ($model->isNewRecord) {
            echo "13.728175210165057, 100.52404753851317";
        } else {
            if (strlen($model->gpsc) > 2) {
                echo str_replace(")", "", str_replace("(", "", $model->gpsc));
            } else {
                echo "13.728175210165057, 100.52404753851317";
            }
        }
?>);
        var mapOptions = {
            zoom: 16,
            center: myLatlng,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            scaleControl: true,
            zoomControl: true
        };
        var map = new google.maps.Map(document.getElementById("map"),
        mapOptions);

        var marker = new google.maps.Marker({
            position: myLatlng,
            map: map,
            title: '<?php echo $model->name; ?>',
            draggable: false

        });

        google.maps.event.addListener(marker, 'dragend', function()
        {
            geocodePosition(marker.getPosition());
        });

    }

    $(document).ready(function () {
        $('#MapModal').on('shown.bs.modal', function(e) {
            initialize();
        })
    })




    //    google.maps.event.addDomListener(window, 'load', initialize);
</script>
<div id="MapModal" class="modal hide fade" style="width: 800px; margin-left: -400px;">
    <div class="modal-header">
        <a class="close" data-dismiss="modal">&times;</a>
        <h4>แสดงพิกัด</h4>
    </div>

    <div class="modal-body">
        <div id="map" ></div>
    </div>

    <div class="modal-footer">
        <?php
        $this->widget('bootstrap.widgets.TbButton', array(
            'label' => 'Close',
            'url' => '#',
            'htmlOptions' => array('data-dismiss' => 'modal'),
        ));
        ?>
    </div>
</div>