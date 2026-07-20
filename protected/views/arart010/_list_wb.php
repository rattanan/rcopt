<hr>
<div class="row-fluid">
    <div class="span1">
        <p>
            <img src="images/member/<?php
$pic = Ursoc020::model()->findbyattributes(array('crby_tbl_users' => $data->crby_tbl_users, 'pfpt' => 'Yes'))->pict;
if ($pic == '')
    $pic = 'doctor.png';
echo $pic;
?>" width="100%">
        </p>
    </div>
    <div class="span10">
        <h4><a href="?r=wbtpc010/detail&id=<?php echo $data->id; ?>"><?php echo $data->name; ?></a></h4>
        <div class="mute">
            Topic started <?php echo $data->crdt; ?>	 by <?php
                 $user = Profile::model()->findbyattributes(array('user_id' => $data->crby_tbl_users));
                 echo '<a href="?r=users/profile&id=' . $user->user_id . '">' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname . '</a>';
?>
            <?php echo $data->nmmg; ?> Replies <?php echo $data->hits; ?> Views
                 Last Post <?php
                 $user = Profile::model()->findbyattributes(array('user_id' => $data->lmby_tbl_users));
                 echo '<a href="?r=users/profile&id=' . $user->user_id . '">' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname . '</a> ' . $data->lmdt;
            ?></div>
         </div>
         <div class="span1">

        <?php
                 if (Yii::app()->user->id == $data->crby_tbl_users)
                     $this->widget('bootstrap.widgets.TbButtonGroup', array(
                         'buttons' => array(
                             array(
                                 'htmlOptions' => array(
                                     'rel' => 'tooltip',
                                     'title' => 'Edit',
                                     'data-container' => 'body',
                                 ),
                                 'icon' => 'icon icon-pencil',
                                 'url' => '?r=Wbtpc010/updatetopic&id=' . $data->id . '&catid=' . $_GET['id']),
                             array(
                                 'htmlOptions' => array(
                                     'rel' => 'tooltip',
                                     'title' => 'Delete',
                                     'data-container' => 'body',
                                     'onclick' => new CJavaScriptExpression("window.confirm('Are you sure you want to delete this record?')"),
                                 ),
                                 'url' => '?r=Wbtpc010/deletetopic&id=' . $data->id . '&catid=' . $_GET['id'],
                                 'icon' => 'icon icon-trash',
                             ),
                         ),
                     )); ?>
    </div>
</div>


