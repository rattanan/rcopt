<script type="text/javascript">
    //<![CDATA[
    bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel: true}).panelInstance('Urcon010_dsca');
    });
    //]]>
</script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'urcon010-form',
    'enableAjaxValidation' => true,
    'type' => 'horizontal',
    'htmlOptions' => array(
        'onsubmit' => 'javascript:disableBeforeUnload();',
    ),
        ));
?>


<?php echo $form->errorSummary($model); ?>
<div class="btn-toolbar" align="right">
    <?php
    $this->widget('bootstrap.widgets.TbButtonGroup', array(
        'buttons' => array(
            array(
                'buttonType' => 'submit',
                'type' => 'success',
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Save & Close',
                    'data-container' => 'body',
                ),
                'icon' => 'icon-white icon-check',
            ),
            array(
                'htmlOptions' => array(
                    'rel' => 'tooltip',
                    'title' => 'Close',
                    'data-container' => 'body',
                    'data-toggle' => 'modal',
                    'data-target' => '#ConfirmModal',
                ),
                'icon' => 'icon-off',
                'url' => '?r=/users/profile&id=' . Yii::app()->user->id,
            ),
        ),
    ));
    ?></div>



<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            if (!$model->urcon011_id) {
                $list = CHtml::listData(Urcon011::model()->findAll(), 'id', 'name');
                echo $form->DropDownListRow($model, 'urcon011_id', $list, array(
                    'empty' => '--Select--',
                    'onchange' => 'javascript:enableBeforeUnload();',
                ));
            } else {
                echo $form->hiddenField($model, 'urcon011_id');
            }
            ?>
            <?php
            if ($_GET['type'] == 'rcopt') {
                echo "<div class='mute'>ข้อมูลส่วนนี้ ราชวิทยาลัยใช้สำหรับติดต่อกับสมาชิกอย่างเป็นทางการเท่านั้น ไม่เปิดเผยต่อบุคคลภายนอกและสมาชิกท่านอื่น</div><br>";
            }
            ?>
            <div class="control-group ">
                <label class="control-label" for="Urcon010_name">
                    <?php
                    if ($_GET['type'] == 'rcopt') {
                        echo "Mailling ";
                    }
                    ?>
                    Name
                </label>
                <div class="controls">
                     <?php 
                     echo $form->textField($model, 'name'); 
                      echo $form->error($model, 'name'); 
                     ?>
                </div>
            </div>

            <?php //echo $form->textFieldRow($model, 'name', array('maxlength' => 100, 'onchange' => 'javascript:enableBeforeUnload();'));  ?>
            <?php 
            if ($_GET['type'] == 'work') {
               echo $form->textAreaRow($model, 'dsca', array('rows' => 6, 'cols' => 50, 'class' => 'span12', 'onchange' => 'javascript:enableBeforeUnload();')); 
            }
             ?>

            <div class="control-group ">
                <label class="control-label" for="Urcon010_addr">
                    <?php
                    if ($_GET['type'] == 'rcopt') {
                        echo "Mailling ";
                    }
                    ?>
                    Address
                </label>
                <div class="controls">
                     <?php 
                     echo $form->textField($model, 'addr'); 
                      echo $form->error($model, 'addr'); 
                     ?>
                </div>
            </div>
            
            <?php //echo $form->textFieldRow($model, 'addr', array('maxlength' => 255, 'onchange' => 'javascript:enableBeforeUnload();')); ?>
            <?php
            $list = CHtml::listData(Cmcom010::model()->findAll(), 'id', 'name');
            echo $form->DropDownListRow($model, 'cmcom010_id', $list, array('empty' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();'));
            ?>
            <?php echo $form->textFieldRow($model, 'zip', array('maxlength' => 5, 'onchange' => 'javascript:enableBeforeUnload();')); ?>
            <?php echo $form->textFieldRow($model, 'emal', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();')); ?>
            <?php echo $form->textFieldRow($model, 'teln', array('maxlength' => 45, 'onchange' => 'javascript:enableBeforeUnload();')); ?>
            <?php 
                    if ($_GET['type'] <> 'rcopt') {
                        echo $form->textFieldRow($model, 'url', array('maxlength' => 255,'onchange' => 'javascript:enableBeforeUnload();', 'placeholder' => 'http://'));
                        echo $form->mapRow($model, 'gpsc');
                    }
             ?>







            <?php
            if ($_GET['type'] == 'rcopt') {
                
            } else {
                $list = CHtml::listData(Urpms010::model()->findAll(), 'id', 'name');
                echo $form->RadiobuttonListInlineRow($model, 'urpms010_id', $list, array('empty' => '--Select--', 'onchange' => 'javascript:enableBeforeUnload();'));
            }
            ?>



            <?php
            if ($model->isNewRecord) {
                $model->crby_tbl_users = Yii::app()->user->id;
                echo $form->hiddenField($model, 'crby_tbl_users');
            }
            ?>
        </fieldset>
    </div>
</div>
<?php $this->beginWidget('bootstrap.widgets.TbModal', array('id' => 'ConfirmModal')); ?>

<div class='modal-header'>
    <a class='close' data-dismiss='modal'>&times;</a>
    <h4>Confirmation</h4>
</div>

<div class='modal-body' style='height:100px'>
    <p>Are you sure to close this form? Your unsaved data maybe lost.</p>
</div>

<div class='modal-footer'>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'buttonType' => 'submit',
        'type' => 'success',
        'label' => 'Save & Close',
        'icon' => 'icon-white icon-check',
    ));
    ?>
    <?php
    $this->widget('bootstrap.widgets.TbButton', array(
        'label' => 'Close',
        'url' => '?r=/users/profile&id=' . Yii::app()->user->id . '&tabid=4',
        'icon' => 'icon-off',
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
