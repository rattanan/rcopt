<?php if (Yii::app()->user->id == $_GET['id']) { ?>
    <div align="right">
    <a href="?r=/ursoc020/add" rel='tooltip' title='Add'><i class="icon icon-plus-sign"></i></a>
    </div>
<?php } ?>
<?php
$this->widget('bootstrap.widgets.TbThumbnails', array(
    'dataProvider' => $model,
    'template' => "{items}\n{pager}",
    'itemView' => '_thumb',
)); ?>
