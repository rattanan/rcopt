<hr>
<div class="row-fluid">
    <div class="span2">
        <img src="<?php 
            if ($data->pimg == "") { 
                echo 'images/rcoptapplogo.jpg'; 
            } else {
                echo 'images/uploads/' . $data->pimg; 
            }
            
        ?>" alt="<?php echo $data->pimg; ?>">
    </div>
    <div class="span10">
        <div class="row-fluid">
            <div class="span10">
                <h4><a href="?r=arart010/detail&id=<?php echo $data->id; ?>"><?php echo $data->name; ?></a></h4>
                <div class="mute">
                    Updated <?php echo $data->lmdt; ?>	 by
                    <?php
                    $user = Profile::model()->findbyattributes(array('user_id' => $data->crby_tbl_users));
                    echo '<a href="?r=users/profile&id=' . $user->user_id . '">' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname . '</a>';
                    ?>
                    <?php echo $data->hits; ?> Views
                </div>
                <p><?php echo $data->intro; ?></p>
            </div>
            <div class="span2" align="right">
                <a href="?r=arart010/detail&id=<?php echo $data->id; ?>" class="btn btn-info btn-mini"><i class="icon-white icon-plus-sign"></i> อ่านต่อ</a>

            </div>
        </div>

    </div>

</div>


