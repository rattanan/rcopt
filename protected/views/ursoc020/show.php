<?php
if (!Yii::app()->user->isGuest)
    Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');

$this->breadcrumbs = array(
    'Profile' => array('users/find'),
    $model_profile->title . ' ' . $model_profile->firstname . ' ' . $model_profile->lastname => array('users/profile', 'id' => $model_profile->user_id, 'tabid' => 6),
    $model->name
);
?>
<h4><?php echo $model->name; ?></h4>
<hr>

<div class="row-fluid">
    <div class="span12" align="center">
        <p><img src="<?php echo 'images/member/' . $model->pict; ?>" alt="<?php echo $model->pict; ?>" rel="tooltip" title="" ></p>
    </div>
</div>
<div class="row-fluid">
    <div class="span12" align="center">
        <?php if ($model->crby_tbl_users == Yii::app()->user->id) {
        ?>
            <p>    
                <a href="?r=/ursoc020/makeProfilePicture&id=<?php echo $model->id; ?>" class="btn btn-success">
                    <i class="icon-white icon-plus-sign"></i> Make as Profile Picture
                </a>
                <a href="?r=/ursoc020/update&id=<?php echo $model->id; ?>" class="btn">
                    <i class="icon icon-pencil"></i> Edit
                </a>
                <a href="?r=/ursoc020/delete&id=<?php echo $model->id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');">
                    <i class="icon-white icon-trash"></i> Delete
                </a>
                

        </p>

        <?php } ?>
    </div>
</div>
