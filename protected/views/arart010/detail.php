
<?php
$this->breadcrumbs = array(
    $model->getRelated('arcat010')->name => array('list', 'id' => $model->arcat010_id),
    $model->name,
);
?>
<div class="row-fluid">
    <div class="span2">
        <p>
            <a href="#" rel="tooltip" data-title="<?php echo $model->pimg; ?>" data-container="body" data-toggle="modal" data-target="#PictureModal" >
                <img  alt="<?php echo $model->pimg; ?>" src="<?php 
            if ($model->pimg == "") { 
                echo 'images/rcoptapplogo.jpg'; 
            } else {
                echo 'images/uploads/' . $model->pimg; 
            }
            
        ?>" width="100%">
            </a>

        </p>
    </div>
    <div class="span10">

        <h4><?php echo $model->name; ?></h4>
        <p class="mute">Updated <?php echo $model->lmdt; ?>
            <?php
            if ($model->crby_tbl_users <> 1) {
                $user = Profile::model()->findbyattributes(array('user_id' => $model->crby_tbl_users));
                echo '  by <a href="?r=users/profile&id=' . $user->user_id . '">' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname . '</a>';
            }
            ?>
        </p>
        <hr>
<?php //echo $model->intro;  ?>
        <p>
<?php echo $model->body; ?>
            </p>

        </div>
    </div>
<?php
            $size = getimagesize('images/uploads/' . $model->pimg);
            $this->beginWidget('bootstrap.widgets.TbModal', array(
                'id' => 'PictureModal',
                'htmlOptions' => array('style' => 'width: 800px; margin-left: -400px')
            ));
?>

            <div class='modal-header'>
                <a class='close' data-dismiss='modal'>&times;</a>
                <h4><?php echo $model->name; ?></h4>
            </div>

            <div class='modal-body' style='height:400px'>
                <p align="center"><img src="<?php echo 'images/uploads/' . $model->pimg; ?>" alt="<?php echo $model->pimg; ?>"></p>
            </div>

<?php $this->endWidget(); ?>