<script>
    $(document).ready(function() {
        $('#selectall').change(function() {

            $('#selectall').attr('checked') ? $('#educ').attr('checked', 'checked') : $('#educ').removeAttr('checked', '')
            $('#selectall').attr('checked') ? $('#prof').attr('checked', 'checked') : $('#prof').removeAttr('checked', '')
            $('#selectall').attr('checked') ? $('#publ').attr('checked', 'checked') : $('#publ').removeAttr('checked', '')
            $('#selectall').attr('checked') ? $('#cont').attr('checked', 'checked') : $('#cont').removeAttr('checked', '')
            $('#selectall').attr('checked') ? $('#soci').attr('checked', 'checked') : $('#soci').removeAttr('checked', '')

        });
        $('#educ').change(function() {
            $('#selectall').attr('checked') ? $('#selectall').removeAttr('checked', '') : null
        });
        $('#prof').change(function() {
            $('#selectall').attr('checked') ? $('#selectall').removeAttr('checked', '') : null
        });
        $('#publ').change(function() {
            $('#selectall').attr('checked') ? $('#selectall').removeAttr('checked', '') : null
        });
        $('#cont').change(function() {
            $('#selectall').attr('checked') ? $('#selectall').removeAttr('checked', '') : null
        });
        $('#soci').change(function() {
            $('#selectall').attr('checked') ? $('#selectall').removeAttr('checked', '') : null
        });
    });
</script>
<?php
if (isset($_GET['tabid'])) {
    $tabid = $_GET['tabid'];
} else {
    $tabid = '1';
}
?>
<?php
if (!Yii::app()->user->isGuest)
    Yii::app()->language = Yii::app()->getModule('user')->user()->profile->getAttribute('lang');

$this->breadcrumbs = array(
    'Profile' => array('users/find'),
    $model_profile->title . ' ' . $model_profile->firstname . ' ' . $model_profile->lastname,
);

$model_fcon = Urcon010::model()->findallbyattributes(array('crby_tbl_users' => $_GET['id'], 'urcon011_id' => 2));
?>

<div class="row-fluid">
    <div class="span3">
        <p>
            <img src="images/member/<?php
$pic = Ursoc020::model()->findbyattributes(array('crby_tbl_users' => $model->id, 'pfpt' => 'Yes'))->pict;
if ($pic == '')
    $pic = 'doctor.png';
echo $pic;
?>" width="100%">
        </p>
        <?php
        if (count($model_fcon) > 0) {
        ?>

            <p>
            <?php
            foreach ($model_fcon as $c) {
                if (!Yii::app()->user->isguest)
//                                        if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1)
                    echo 'Email: ' . $c->emal . '<br>Tel: ' . $c->teln . '<br>';
            }
            ?>
        </p>

        <?php } ?>

    </div>
    <div class="span9">
        <div class="row-fluid">

            <div class="span12" align="right">
                <p>

                    <?php
                    if (Yii::app()->getModule('user')->isAdmin())
                    $this->widget('bootstrap.widgets.TbButton', array(
                        'label' => 'Export',
                        'htmlOptions' => array(
                            'rel' => 'tooltip',
                            'title' => 'Export to PDF',
                            'data-container' => 'body',
                            'data-toggle' => 'modal',
                            'data-target' => '#ExportModal',
                        ),
                        'icon' => 'icon icon-print',
                    ));
                    ?>
                    <?php
                    $this->widget('bootstrap.widgets.TbButton', array(
                        'label' => 'Email This Page',
                        'htmlOptions' => array(
                            'rel' => 'tooltip',
                            'title' => 'Send this profile by email',
                            'data-container' => 'body',
                            'data-toggle' => 'modal',
                            'data-target' => '#EmailModal',
                        ),
                        'icon' => 'icon icon-envelope',
                    ));
                    ?>
                    <?php if ($model->id == Yii::app()->user->id or Yii::app()->user->id == 1) {
                    ?>
                        <a href="?r=/urcon010/add&type=rcopt" class="btn btn-primary"><i class="icon-white icon-pencil"></i> แก้ไข</a>
                    <?php } ?>
                </p>
            </div>
        </div>

        <div class="row-fluid">
            <div class="span10">
                <table class="table table-hover ">
                    <tr>
                        <td>
                            <b>ชื่อ-สกุล</b>
                        </td>
                        <td>
                            <div class="span11">
                                <?php
                                $full_name = '';
                                if ($model_psn->urpsn011_id == 6) {
                                    $full_name .= $model_psn->opos . ' ';
                                } else {
                                    if ($model_psn->urpsn011_id > 0) {
                                        $full_name .= Urpsn011::model()->findbypk($model_psn->urpsn011_id)->name . ' ';
                                    }
                                }
                                $full_name .= $model_psn->rank . ' ';
                                $full_name .= $model_profile->title . ' ' . $model_profile->firstname . ' ' . $model_psn->mdnm . ' ' . $model_profile->lastname;
                                if ($model_psn->sbnm <> '') {
                                    $full_name .= ', ' . $model_psn->sbnm . ' ';
                                }
                                echo '<div class="lead">' . $full_name . '</div>';
                                echo '<div class="mute">' . $model_psn->ennm . '</div>';
                                ?>
                            </div>
                            <div class="span1">
                                <?php if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1) {
                                ?>
                                    <a href="?r=/urpsn010/add" rel='tooltip' title='Update'><i class="icon icon-pencil"></i></a>
                                <?php } ?>
                            </div>
                        </td>
                    </tr>

                    <?php if ($model_psn->dsca <> '') {
                    ?>
                                    <tr>
                                        <td>
                                            <b>ข้อมูลเพิ่มเติม</b>
                                        </td>
                                        <td>
                                            <div class="span11">
                                <?php
                                    echo $model_psn->dsca;
                                ?>
                                </div>
                                <div class="span1">
                                <?php if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1) {
                                ?>
                                        <a href="?r=/urpsn010/add" rel='tooltip' title='Update'><i class="icon icon-pencil"></i></a>
                                <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                                <tr>
                                    <td>
                                        <b>สาขาที่สนใจ</b>
                            <?php if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1) {
                            ?>
                                    <a href="?r=/urprf010/add" rel='tooltip' title='Add'><i class="icon icon-plus-sign"></i></a>
                            <?php } ?>

                            </td>
                            <td>


                            <?php
                                foreach ($model_prf as $m) {
                            ?>
                                    <div class="row-fluid">
                                        <div class="span11">
                                    <?php
                                    if ($m->urprf011_id == 9) {
                                        if ($m->opat <> '') {
                                            echo $m->opat . '<font class="mute">' . $m->dsca . '</font>';
                                        } else {
                                            echo $m->getRelated('urprf011')->name;
                                        }
                                    } else {
                                        echo $m->getRelated('urprf011')->name . '<font class="mute">' . $m->dsca . '</font>';
                                    }
                                    ?>
                                </div>
                                <div class="span1">
                                    <?php if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1) {
                                    ?>
                                        <a href="?r=/urprf010/update&id=<?php echo $m->id; ?>" rel='tooltip' title='Update'><i class="icon icon-pencil"></i></a>
                                        <a href="?r=/urprf010/deleteprofile&id=<?php echo $m->id; ?>" rel='tooltip' title='Delete' onclick="return confirm('Are you sure you want to delete this item?');"><i class="icon icon-trash"></i></a>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php
                                }
                            ?>





                            </td>
                        </tr>

                    <?php if ($model_psn->lana <> '') {
                    ?>
                                    <tr>
                                        <td>
                                            <b>Language Ability </b>
                                        </td>
                                        <td>
                                            <div class="span11">
                                <?php
                                    echo $model_psn->lana;
                                ?>
                                </div>
                                <div class="span1">
                                <?php if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1) {
                                ?>
                                        <a href="?r=/urpsn010/add" rel='tooltip' title='Update'><i class="icon icon-pencil"></i></a>
                                <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php
                                if (count($model_fcon) > 0) {
                    ?>
                                    <tr>
                                        <td>
                                            <b>Contact Info</b>

                                        </td>
                                        <td>
                                            <div class="span11">
                                <?php
                                    foreach ($model_fcon as $c) {
                                        echo $c->addr . ' ' . $c->cmcom010->name;
//                                        if (!Yii::app()->user->isguest)
//                                        if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1)
//                                            echo '<br>Email: ' . $c->emal .'<br>Tel: ' . $c->teln . '<br>';
                                    }
                                ?>
                                </div>
                                <div class="span1">
                                <?php if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1) {
 ?>
                                        <a href="?r=/urcon010/update&id=<?php echo $c->id; ?>" rel='tooltip' title='Update'><i class="icon icon-pencil"></i></a>
<?php } ?>
                                </div>
                            </td>
                        </tr>
<?php } ?>
                            </table>

                        </div>
                        <div class="span2" align="center">
                            <img src="index.php?r=barcode/qr&text=<?php
                                $url = 'http://www.rcopt.org/index.php?r=users/profile&id=' . $_GET['id'];
                                echo urlencode($url);
?>"><br>
                     <?php
                                $social = Ursoc010::model()->findallbyattributes(array('crby_tbl_users' => $_GET['id']));
                                foreach ($social as $s) {
                                    echo "<a href='http://" . $s->dsca . "' target='_blank'><img src='images/social/" . strtolower($s->ursoc011->name) . ".png' width='30px'></a>";
                                }
                     ?>
                       </div>
                   </div>

               </div>

           </div>

           <div class="row-fluid">
               <div class="span12">
        <?php
                                $tabs = array();
                                $tabs[] = array(
                                    'id' => 'Education',
                                    'active' => $tabid == '1' ? 1 : 0,
                                    'label' => 'Education',
                                    'content' => $this->renderPartial('_edu', array(
                                        'model' => $model_edu,
                                        'model_oph' => $model_oph,
                                        'model_aop' => $model_aop,
                                        'model_oedu' => $model_oedu,
                                        'name' => 'Education',
                                            ), true),
                                );
                                $tabs[] = array(
                                    'id' => 'Profession',
                                    'active' => $tabid == '2' ? 1 : 0,
                                    'label' => 'Profession',
                                    'content' => $this->renderPartial('_prf', array(
//                'model' => $model_prf,
                                        'model_mem' => $model_mem,
                                        'model_work' => $model_work,
                                        'model_awd' => $model_awd,
                                        'model_oprf' => $model_oprf,
                                        'name' => 'Profession',
                                            ), true),
                                );
                                $tabs[] = array(
                                    'id' => 'Academic',
                                    'active' => $tabid == '3' ? 1 : 0,
                                    'label' => 'Academic',
                                    'content' => $this->renderPartial('_pub', array(
                                        'model' => $model_pub,
                                        'model_rsh' => $model_rsh,
                                        'model_oacm' => $model_oacm,
                                        'name' => 'Publication',
                                            ), true),
                                );

//                                if (Yii::app()->user->id == $_GET['id'] or Yii::app()->user->id == 1)
                                $tabs[] = array(
                                    'id' => 'Contact',
                                    'active' => $tabid == '4' ? 1 : 0,
                                    'label' => 'Contact Info',
                                    'content' => $this->renderPartial('_con', array(
                                        'model' => $model_con,
                                        'name' => 'Contact',
                                            ), true),
                                );

                                $tabs[] = array(
                                    'id' => 'Social',
                                    'active' => $tabid == '5' ? 1 : 0,
                                    'label' => 'Social Network',
                                    'content' => $this->renderPartial('_soc', array(
                                        'model' => $model_soc,
                                        'name' => 'Social',
                                            ), true),
                                );

                                $tabs[] = array(
                                    'id' => 'Gallery',
                                    'active' => $tabid == '6' ? 1 : 0,
                                    'label' => 'Gallery',
                                    'content' => $this->renderPartial('_pic', array(
                                        'model' => $model_pic,
                                        'name' => 'Gallery',
                                            ), true),
                                );

                                $this->widget('bootstrap.widgets.TbTabs', array(
                                    'tabs' => $tabs,
                                ));
        ?>
                            </div>
                        </div>
<?php
                                $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ExportModal'));

                                $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
                                            'htmlOptions' => array(
                                                'title' => 'Print',
                                                'target' => '_blank',
                                            ),
                                            'action' => Yii::app()->createUrl('Users/pdf&id=' . $model->id),
                                            'method' => 'post',
                                            'type' => 'horizontal',
                                            'id' => 'search-form',
                                        ));
?>

                                <div class='modal-header'>
                                    <a class='close' data-dismiss='modal'>&times;</a>
                                    <h4>Please select information to export</h4>
                                </div>

                                <div class='modal-body' style='height:150px'>
                                    <p>
                                        <input type="checkbox" name="Profiles[educ]" id="educ" value="educ"> Education<br>
                                        <input type="checkbox" name="Profiles[prof]" id="prof" value="prof"> Profession<br>
                                        <input type="checkbox" name="Profiles[publ]" id="publ" value="publ"> Academic<br>
                                        <input type="checkbox" name="Profiles[cont]" id="cont" value="cont"> Present Contact<br>
                                        <input type="checkbox" name="Profiles[soci]" id="soci" value="soci"> Social<br>
                                    </p>
                                    <p>
                                        <input type="checkbox" name="selectall" id="selectall" value="all"> Select All
                                    </p>
                                </div>

                                <div class='modal-footer'>
    <?php
                                $this->widget('bootstrap.widgets.TbButton', array(
                                    'buttonType' => 'submit',
                                    'type' => 'success',
                                    'label' => 'Export',
                                    'icon' => 'icon-white icon-print',
                                    'htmlOptions' => array(
                                        'onclick' => "javascript:$('#ExportModal').modal('hide');"
                                    ),
                                ));
    ?>

    <?php
                                $this->widget('bootstrap.widgets.TbButton', array(
                                    'label' => 'Cancel',
                                    'url' => '#',
                                    'htmlOptions' => array('data-dismiss' => 'modal'),
                                ));
    ?>
                            </div>
<?php $this->endWidget(); ?>
<?php $this->endWidget(); ?>
<?php
                                $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'EmailModal'));
                                $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
                                            'htmlOptions' => array(
                                                'title' => 'Email',
                                            ),
                                            'action' => Yii::app()->createUrl('Users/email'),
                                            'method' => 'post',
                                            'type' => 'horizontal',
                                            'id' => 'email-form',
                                        ));
?>

                                <div class='modal-header'>
                                    <a class='close' data-dismiss='modal'>&times;</a>
                                    <h4>Please enter your email address</h4>
                                </div>

                                <div class='modal-body' style='height:150px'>
                                    Email:
    <?php
                                echo CHtml::textField('sendtoemail', '', array('width' => 100, 'maxlength' => 100));
                                echo CHtml::hiddenField('id', $model->id);
    ?>
                            </div>

                            <div class='modal-footer'>
    <?php
                                $this->widget('bootstrap.widgets.TbButton', array(
                                    'buttonType' => 'submit',
                                    'type' => 'success',
                                    'label' => 'Send',
                                    'icon' => 'icon-white icon-envelope',
                                    'htmlOptions' => array(
                                        'onclick' => "javascript:$('#EmailModal').modal('hide');"
                                    ),
                                ));
    ?>

    <?php
                                $this->widget('bootstrap.widgets.TbButton', array(
                                    'label' => 'Cancel',
                                    'url' => '#',
                                    'htmlOptions' => array('data-dismiss' => 'modal'),
                                ));
    ?>
                            </div>
<?php $this->endWidget(); ?>
<?php $this->endWidget(); ?>