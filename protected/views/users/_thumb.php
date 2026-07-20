<li class="span2">
    <p align="center"><?php echo $data['name']; ?></p>

    <a href="?r=ursoc020/show&id=<?php echo $data['id']; ?>" target="_blank" class="thumbnail" rel="tooltip" data-title="<?php echo $data['name']; ?>" data-container="body" >
        <img src="<?php echo 'images/member/' . $data['pict']; ?>" alt="<?php echo $data['pict']; ?>">
    </a>
</li>
