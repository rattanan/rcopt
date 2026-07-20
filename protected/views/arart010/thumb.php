<div class="row-fluid">
<?php $this->widget('bootstrap.widgets.TbThumbnails', array(
    'dataProvider'=>$model,
    'template'=>"{items}\n{pager}",
    'itemView'=>'_thumb',
)); ?>
</div>