<script type="text/javascript">
//<![CDATA[
    bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel: true}).panelInstance('Wbmsg010_name');
    });
    //]]>
</script>
<?php
$this->breadcrumbs = array(
    $model->getRelated('wbcat010')->name => array('list', 'id' => $model->wbcat010_id),
    $model->name,
);
?>
<div class="row-fluid">
    <div class="span1">
        <p>
            <img src="images/member/<?php
            $pic = Ursoc020::model()->findbyattributes(array('crby_tbl_users' => $model->crby_tbl_users, 'pfpt' => 'Yes'))->pict;
            if ($pic == '')
                $pic = 'doctor.png';
            echo $pic;
            ?>" width="100%">
        </p>
    </div>
    <div class="span11">
        <div class="row-fluid">
            <div class="span12">
                <h4><?php echo $model->name; ?></h4>
                <p class="mute">Topic started <?php echo $model->crdt; ?>	 by
                    <?php
                    $user = Profile::model()->findbyattributes(array('user_id' => $model->crby_tbl_users));
                    echo '<a href="?r=users/profile&id=' . $user->user_id . '">' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname . '</a>';
                    $ip = explode('.', $model->ipad);
                    if (count($ip) == 4)
                        echo ' ' . $ip[0] . '.' . $ip[1] . '.' . $ip[2] . '.' . 'xxx';
                    ?>
                </p>
                <hr>
                <p>
                    <?php echo $model->dsca; ?>
                </p>
                <p>
                    <?php
                    if ($model->pict <> '') {
                        if (strpos($model->pict, 'png') || strpos($model->pict, 'jpg') || strpos($model->pict, 'gif')) {
                            echo '<img src="images/uploads/' . $model->pict . '">';
                        } else {
                            echo '<a href="images/uploads/' . $model->pict . '">' . $model->pict . '</a>';
                        }
                    }
                    $attachments = Wbtpc011::model()->findallbyattributes(array('wbtpc010_id' => $model->id));
                    foreach ($attachments as $a) {
                        if (strpos($a['pict'], 'png') || strpos($a['pict'], 'jpg') || strpos($a['pict'], 'gif')) {
                            echo '<img src="images/uploads/' . $a['pict'] . '"><br>';
                        } else {
                            echo '<a href="images/uploads/' . $a['pict'] . '">' . $a['pict'] . '</a><br>';
                        }
                    }
                    ?>
                </p>
                <?php if ($model->yutb <> '') {
                    ?>
                    <p>

                        <object width="480" height="385">
                            <param name="movie" value="http://www.youtube.com/watch?v=<?php echo $model->yutb; ?>"></param>
                            <param name="allowFullScreen" value="true"></param>
                            <param name="allowscriptaccess" value="always"></param>
                            <embed src="http://www.youtube.com/v/<?php echo $model->yutb; ?>?fs=1&amp;hl=en_US" type="application/x-shockwave-flash" allowscriptaccess="always" allowfullscreen="true" width="480" height="385"></embed>
                        </object>
                    </p>
                <?php } ?>
                <hr>
            </div>
        </div>



        <?php
        foreach ($model->getRelated('wbmsg010s') as $m) {
            ?>
            <div class="well">
                <div class="row-fluid">

                    <div class="span11">
                        <p><?php echo $m->name; ?></p>
                        <p class="mute">Replied <?php echo $m->crdt; ?>	
                            <?php
                            if (!Yii::app()->user->isGuest) {
                                $user = Profile::model()->findbyattributes(array('user_id' => $m->crby_tbl_users));
                                echo ' by ' . $user->title . ' ' . $user->firstname . ' ' . $user->lastname;
                            } else {
                                echo ' by ' . $m->gsnm;
                            }

                            $ip = explode('.', $m->ipad);
                            if (count($ip) == 4)
                                echo ' ' . $ip[0] . '.' . $ip[1] . '.' . $ip[2] . '.' . 'xxx';
                            ?>

                        </p>
                    </div>
                    <div class="span1">
                        <p>
                            <img src="images/member/<?php
                            $pic = Ursoc020::model()->findbyattributes(array('crby_tbl_users' => $m->crby_tbl_users, 'pfpt' => 'Yes'))->pict;
                            if ($pic == '')
                                $pic = 'doctor.png';
                            echo $pic;
                            ?>" width="100%">
                        </p>
                        <?php
                        if (!Yii::app()->user->isGuest)
                            if (Yii::app()->user->id == $m->crby_tbl_users)
                                $this->widget('bootstrap.widgets.TbButtonGroup', array(
                                    'buttons' => array(
                                        array(
                                            'htmlOptions' => array(
                                                'rel' => 'tooltip',
                                                'title' => 'Edit',
                                                'data-container' => 'body',
                                            ),
                                            'icon' => 'icon icon-pencil',
                                            'url' => '?r=Wbmsg010/updatemsg&id=' . $m->id . '&tpcid=' . $m->wbtpc010_id,
                                        ),
                                        array(
                                            'htmlOptions' => array(
                                                'rel' => 'tooltip',
                                                'title' => 'Delete',
                                                'data-container' => 'body',
                                                'onclick' => new CJavaScriptExpression("window.confirm('Are you sure you want to delete this record?')"),
                                            ),
                                            'url' => '?r=Wbmsg010/deletemsg&id=' . $m->id . '&tpcid=' . $m->wbtpc010_id,
                                            'icon' => 'icon icon-trash',
                                        ),
                                    ),
                                ));
                        ?>
                    </div>
                </div>

            </div>
        <?php } ?>
    </div>
</div>
<div class="row-fluid">
    <div class="span12">

        <?php
        $form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
            'id' => 'wbmsg010-form',
            'enableAjaxValidation' => true,
            'type' => 'horizontal',
        ));
        ?>

        <?php echo $form->errorSummary($model_msg); ?>

        <?php
        if (Yii::app()->user->isGuest) {
            echo $form->textFieldRow($model_msg, 'gsnm', array('maxlength' => 45));
            echo $form->textFieldRow($model_msg, 'gsem', array('maxlength' => 45));
        }
        ?>

        <?php echo $form->textAreaRow($model_msg, 'name', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

        <?php
        $model_msg->wbtpc010_id = $model->id;
        echo $form->hiddenfield($model_msg, 'wbtpc010_id');
        ?>

        <?php
        if ($model_msg->isNewRecord) {
            $model_msg->crdt = date('Y-m-d H:i');
            echo $form->hiddenField($model_msg, 'crdt');
        }
        ?>
        <?php
        $model_msg->lmdt = date('Y-m-d H:i');
        echo $form->hiddenField($model_msg, 'lmdt');
        ?>
        <?php
        if ($model_msg->isNewRecord) {
            if (!Yii::app()->user->isGuest) {
                $model_msg->crby_tbl_users = Yii::app()->user->id;
            } else {
                $model_msg->crby_tbl_users = 0;
                
                if (CCaptcha::checkRequirements()) {
                    echo $form->captchaRow($model_msg, 'verifyCode', array(
                        'hint' => Yii::t('strings', 'Please enter the letters as they are shown in the image above.<br/>Letters are not case-sensitive.'),
                    ));
                }
            }
            echo $form->hiddenField($model_msg, 'crby_tbl_users');
        }
        ?>
        <?php
        if (!Yii::app()->user->isGuest)
            $model_msg->lmby_tbl_users = Yii::app()->user->id;
        else
            $model_msg->lmby_tbl_users = 0;
        echo $form->hiddenField($model_msg, 'lmby_tbl_users');
        ?>
        <?php
        $model_msg->ipad = $_SERVER['REMOTE_ADDR'];
        echo $form->hiddenfield($model_msg, 'ipad');
        ?>

        <p align="right">
            <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'submit',
                'label' => 'Submit',
                'type' => 'primary',
                'size' => 'large',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'ส่งข้อความ',
                ),
                'icon' => 'icon-white icon-ok',
            ));
            ?>
        </p>
        <?php $this->endWidget(); ?>

    </div>
</div>