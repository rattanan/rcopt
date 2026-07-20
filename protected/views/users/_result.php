<?php
$model_psn = Urpsn010::model()->findbyattributes(array('crby_tbl_users' => $data->user_id));
$full_name = '';

if ($model_psn->urpsn011_id == 6) {
    $full_name .= $model_psn->opos . ' ';
} else {
    if ($model_psn->urpsn011_id > 0) {
        $full_name .= Urpsn011::model()->findbypk($model_psn->urpsn011_id)->name . ' ';
    }
}
$full_name .= $model_psn->rank . ' ';
$full_name .= $data->title . ' ' . $data->firstname . ' ' . $model_psn->mdnm . ' ' . $data->lastname;
if ($model_psn->sbnm <> '') {
    $full_name .= ', ' . $model_psn->sbnm . ' ';
}
$model_prf = Urprf010::model()->findallbyattributes(array('crby_tbl_users' => $data->user_id));
//$model_work = Urprf030::model()->findallbyattributes(array('crby_tbl_users' => $data->user_id));
$model_con = Urcon010::model()->findallbyattributes(array('crby_tbl_users' => $data->user_id, 'urcon011_id' => 2));
$soc = Ursoc020::model()->findbyattributes(array('crby_tbl_users' => $data->user_id,
            'pfpt' => 'Yes',
            'urpms010_id' => 1));
?>
<hr>
<div class="row-fluid">
    <div class="span2">
        <img src="<?php 
        $img = $soc->pict;
        if ($img == "")
            $img = "doctor.png";
        echo 'images/member/' .$img; ?>" 
             alt="<?php echo $full_name; ?>">
    </div>
    <div class="span8">
        <div class="row-fluid">
            <div class="span12">
                <h5><a href="?r=users/profile&id=<?php echo $data->user_id; ?>" target="_blank">
                        <?php echo '<div class="lead">' . $full_name . '</div>'; ?>
                    </a></h5>

            </div>
            <div class="mute">
                <?php echo $model_psn->dsca; ?>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="span10">
                        <div class="row-fluid">
                            <div class="span3">
                                <b>สาขาที่สนใจ</b>
                            </div>
                            <div class="span9">
                        <?php
                        foreach ($model_prf as $m) {
                            if ($m->urprf011_id == 9) {
                                echo $m->opat . '<br>';
                            } else {
                                echo $m->getRelated('urprf011')->name . '<br>';
                            }
                        }
                        ?>
                    </div>
                </div>
                <div class="row-fluid">
                    <div class="span3">
                        <b>สถานที่ติดต่อ</b>
                    </div>
                    <div class="span9">
                        <?php
                        foreach ($model_con as $c) {
                            echo $c->addr . ' ' . $c->cmcom010->name;
                            if (!Yii::app()->user->isguest)
//                                if (Yii::app()->user->id == $_GET['id'] || Yii::app()->user->id == 1) {
                                    echo '<br>Email: ' . $c->emal . '<br>Tel: ' . $c->teln . '<br>';
//                                }
                        }
                        ?>
                    </div>
                </div>

            </div>

        </div>



    </div>
    <div class="span2" align="center">
        <img src="?r=barcode/qr&text=<?php echo urlencode('http://www.rcopt.org/index.php?r=users/profile&id=' . $data->user_id); ?>"><br>
        <a href="?r=users/profile&id=<?php echo $data->user_id; ?>" class="btn btn-info btn-mini"  target="_blank"><i class="icon-white icon-plus-sign"></i> ดูรายละเอียด</a>

    </div>

</div>


