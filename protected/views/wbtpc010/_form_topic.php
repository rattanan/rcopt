<script type="text/javascript">
//<![CDATA[
  bkLib.onDomLoaded(function() {
        new nicEditor({fullPanel : true}).panelInstance('Wbtpc010_dsca');
  });
  //]]>
  </script>
<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
    'id' => 'wbtpc010-form',
    'enableAjaxValidation' => true,
    'type' => 'horizontal',
    'htmlOptions' => array('enctype' => 'multipart/form-data'),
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
                'url' => array('wbtpc010/list', 'id' => $_GET['catid'])
            ),
        ),
    ));
    ?></div>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php echo $form->textFieldRow($model, 'name', array('maxlength' => 100)); ?>

            <?php echo $form->textAreaRow($model, 'dsca', array('rows' => 6, 'cols' => 50, 'class' => 'span12')); ?>

            <div class="control-group ">
                <label class="control-label required" for="Wbtpc010_pict">File Upload</label>
                <div class="controls">
                    <?php
                    $this->widget('CMultiFileUpload', array(
                        'name' => 'pict',
                        'accept' => 'jpg|gif|png|tif|mp4|mpeg|mpg|avi|mkv|qt|mov|wmv|wma|wav|swf|doc|docx|xls|xlxs|pdf|pttvpttx|txt|htm|html',
                        'duplicate' => 'Duplicate file!',
                        'denied' => 'Invalid file type',
                    ));
//            echo $form->fileFieldRow($model, 'pict', array('maxlength' => 100)); 
                    ?>
                    <span class="help-inline error" id="Wbtpc010_pict_em_" style="display: none"></span>
                </div>
            </div>





            <?php echo $form->textFieldRow($model, 'yutb', array('maxlength' => 100, 'prepend' => 'http://www.youtube.com/watch?v=')); ?>

            <?php echo $form->hiddenfield($model, 'wbcat010_id'); ?>

            <?php
            if ($model->isNewRecord) {
                $model->crdt = date('Y-m-d H:i');
                echo $form->hiddenField($model, 'crdt');
            }
            ?>
            <?php
            $model->lmdt = date('Y-m-d H:i');
            echo $form->hiddenField($model, 'lmdt');
            ?>
            <?php
            if ($model->isNewRecord) {
                $model->crby_tbl_users = Yii::app()->user->id;
                echo $form->hiddenField($model, 'crby_tbl_users');
            }
            ?>
            <?php
            $model->lmby_tbl_users = Yii::app()->user->id;
            echo $form->hiddenField($model, 'lmby_tbl_users');
            ?>
            <?php echo $form->hiddenfield($model, 'ipad'); ?>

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
        'url' => array('wbtpc010/list', 'id' => $_GET['catid']),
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
