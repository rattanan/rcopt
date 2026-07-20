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
        var myLatlng = new google.maps.LatLng(13.728175210165057, 100.52404753851317);
        var mapOptions = {
            zoom: 10,
            center: myLatlng,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
            scaleControl: true,
            zoomControl: true
        };
        var map = new google.maps.Map(document.getElementById("map"),
                mapOptions);


<?php foreach ($model as $m) { ?>
            var contentString<?php echo $m['id']; ?> = '<div id="content<?php echo $m['id']; ?>" class="row-fluid" style="width:500px; height:100px">' +
                    '<div class="span4">' +
                    '<img src="images/member/<?php
    $pic =  $m['pict'];
    if ($pic == '') {
        $pic = 'doctor.png';
    }
    echo $pic;
    ?>" width="100%">' +
                    '</div>' +
                    '<div class="span8">' +
                    '<table class="table table-bordered table-striped table-hover">' +
                    '<tr>' +
                    '<td>ชื่อ-สกุล</td>' +
                    '<td><?php echo $m['title'] . ' ' . $m['firstname'] . ' ' . $m['lastname']; ?></td>' +
                    '</tr>' +
                    '<tr>' +
                    '<td>สถานที่ทำงาน</td>' +
                    '<td><?php echo $m['hospital']; ?></td>' +
                    '</tr>' +
                    '<tr>' +
                    '<td>Practice of Interest</td>' +
                    '<td><?php echo $m['specialty']; ?></td>' +
                    '</tr>' +
                    '</table>' +
                    '<a href="?r=/users/profile&id=<?php echo $m['id']; ?>" class="btn btn-primary"><i class="icon-white icon-search"></i> ดูรายละเอียด</a>' +
                    '</div>' +
                    '</div>';
                
            var infowindow<?php echo $m['id']; ?> = new google.maps.InfoWindow({
                content: contentString<?php echo $m['id']; ?>
            });

            var docLatlng = new google.maps.LatLng<?php echo $m['gpsc']; ?>;
            var image<?php echo $m['id']; ?> = 'images/eyemarker.png';
            var marker<?php echo $m['id']; ?> = new google.maps.Marker({
                position: docLatlng,
                map: map,
                title: '<?php echo $m['title'] . ' ' . $m['firstname'] . ' ' . $m['lastname']; ?>',
                draggable: false,
                icon: image<?php echo $m['id']; ?>,
            });
            google.maps.event.addListener(marker<?php echo $m['id']; ?>, 'click', function() {
                infowindow<?php echo $m['id']; ?>.open(map, marker<?php echo $m['id']; ?>);
            });
<?php } ?>




    }
    google.maps.event.addDomListener(window, 'load', initialize);
</script>

<div id="map" ></div>
<?php // print_r($model);?>


