<?php
$form = $this->beginWidget('bootstrap.widgets.TbActiveForm', array(
            'id' => 'syadm030-form',
            'enableAjaxValidation' => true,
            'type' => 'horizontal',
        ));
?>


<?php echo $form->errorSummary($model); ?>
<div class="row-fluid">
    <div class="span12">
        <fieldset>
            <?php
            $model->tbl_user_id = Yii::app()->user->id;
            echo $form->hiddenField($model, 'tbl_user_id');
            ?>

            <?php
            $listData = CHtml::listData(Tables::model()->findall(), 'TABLE_NAME', 'TABLE_COMMENT');
            echo $form->dropDownListRow($model, 'mdel', $listData, array(
                'class' => 'input-medium',
                'prompt' => '--Select--',
                'ajax' => array(
                    'type' => 'POST',
                    'url' => CController::createUrl('Tables/columnslist'),
                    'update' => '#' . CHtml::activeId($model, 'coln'),
                    'data' => array('table_name' => 'js:this.value'),
                    )));
            ?>

            <?php
            if (isset($_POST['table_name'])) {
                $model_name = $_POST['table_name'];
                
            } else {
                $model_name = $model->mdel;
            }
            $curdb = explode('=', Yii::app()->db->connectionString);
            $column = Yii::app()->db->createCommand()
                            ->select('COLUMN_NAME, COLUMN_COMMENT')
                            ->from('INFORMATION_SCHEMA.COLUMNS')
                            ->where('TABLE_SCHEMA=:table_schema', array(':table_schema' => $curdb[2]))
                            ->andwhere('table_name=:table_name', array(':table_name' => strtolower($model_name)))
                            ->andwhere('COLUMN_NAME<>:column_name', array(':column_name' => 'id'))
                            ->queryAll();

            echo $form->dropDownListRow($model, 'coln', CHtml::listData($column, 'COLUMN_NAME', 'COLUMN_COMMENT'), array('class' => 'input-medium', 'prompt' => '--Select--'));
            ?>

            <?php
            echo $form->zoomRow($model, 'syadm031_id', 'syadm031_id-mdel', array(
                'columns' => 'mdel,dsca',
                'returnFields' => 'id,mdel',
                'receivers' => 'syadm031_id,syadm031_id-mdel',
                'width' => '400px',
            )); ?>

            <?php $listData = Helpers::enumItem($model, 'hviw');
            echo $form->radioButtonListInlineRow($model, 'hviw', $listData); ?>

            <?php $listData = Helpers::enumItem($model, 'hgrd');
            echo $form->radioButtonListInlineRow($model, 'hgrd', $listData); ?>

            <?php $listData = Helpers::enumItem($model, 'hfom');
            echo $form->radioButtonListInlineRow($model, 'hfom', $listData); ?>

            <?php
            $model->ordr = 1;
            echo $form->textFieldRow($model, 'ordr');
            ?>

        </fieldset>
    </div>
</div>
<div class="form-actions">
    <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'submit',
                'type' => 'primary',
                'icon' => 'icon-white icon-check',
                'label' => $model->isNewRecord ? 'Create' : 'Save',
            )); ?>

    <?php
            $this->widget('bootstrap.widgets.TbButton', array(
                'buttonType' => 'reset',
                'label' => 'Reset',
            )); ?>
        </div>

<?php $this->endWidget(); ?>
