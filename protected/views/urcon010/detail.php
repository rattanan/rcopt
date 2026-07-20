<?php
$model_profile = Profile::model()->findbypk($model->crby_tbl_users);
$this->breadcrumbs = array(
    'Profile' => array('users/find'),
    $model_profile->title . ' ' . $model_profile->firstname . ' ' . $model_profile->lastname => array('users/profile', 'id' => $model->crby_tbl_users),
    $model->getRelated('urcon011')->name,
);
?>
<div class="row-fluid">
    <div class="span7">
        <div id="map" ></div>
    </div>
    <div class="span5">

        <?php
        $this->widget('bootstrap.widgets.TbDetailView', array(
            'data' => $model,
            'type' => 'striped bordered hover',
            'attributes' => array(
                array(
                    'name' => 'urcon011_id',
                    'value' => $model->getRelated('urcon011')->name,
                ),
                'addr',
                array(
                    'name' => 'cmcom010_id',
                    'value' => $model->getRelated('cmcom010')->name,
                ),
                'teln',
                'mobl',
                'emal',
                array(
                    'name' => 'url',
                    'value' => '<a href="http://'.$model->url.'" target="_blank">http://'.$model->url.'</a>',
                    'type' => 'raw'

                ),
                array(
                    'name' => 'dsca',
                    'type' => 'raw'
                ),
            ),
        ));
        ?>
    </div>

</div>
<style>
    #map {
        width:100%;
        height:600px;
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
    function initialize() {
        var myLatlng = new google.maps.LatLng<?php echo $model->gpsc; ?>;
        var mapOptions = {
            zoom: 15,
            center: myLatlng,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            scaleControl: true,
            zoomControl: true
        };
        var map = new google.maps.Map(document.getElementById("map"),
        mapOptions);

            
        var docLatlng = new google.maps.LatLng<?php echo $model->gpsc; ?>;
        var image = 'images/eyemarker.png';
        var marker = new google.maps.Marker({
            position: docLatlng,
            map: map,
            title: '<?php echo $model->getRelated('urcon011')->name . '-' . $model->addr; ?>',
            draggable: false,
            icon: image,
        });





    }
    google.maps.event.addDomListener(window, 'load', initialize);
</script>



