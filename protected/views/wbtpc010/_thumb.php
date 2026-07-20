<li class="span2">
    <a href="#" class="thumbnail" rel="tooltip" data-title="<?php echo $data['pict']; ?>" data-container="body" data-toggle="modal" data-target="#PictureModal<?php echo $data['id']; ?>" >
        <img src="<?php echo 'images/uploads/' . $data['pict']; ?>" alt="<?php echo $data['pict']; ?>">
    </a>
</li>

<?php
$this->beginWidget('bootstrap.widgets.TbModal', array(
    'id' => 'PictureModal' . $data['id'],
    'htmlOptions' => array('style' => 'width: 800px; margin-left: -400px', 'title' => '')
));
?>

<div class='modal-header'>
    <a class='close' data-dismiss='modal'>&times;</a>
    <h4><?php echo $data['pict']; ?></h4>
</div>

<div class='modal-body' style='height:<?php
//echo $size[1]; 
echo '400';
?>px'>
    <div class="row-fluid">
        <div class="span12" align="center">
            <p><img src="<?php echo 'images/uploads/' . $data['pict']; ?>" alt="<?php echo $data['pict']; ?>" rel="tooltip" title="" width="100%" ></p>
        </div>
    </div>
    
</div>

<?php $this->endWidget(); ?>