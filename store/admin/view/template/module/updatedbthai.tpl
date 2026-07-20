<?php echo $header; ?><?php echo $column_left; ?>
<div id="content">
  <div class="page-header">
    <div class="container-fluid">
      <div class="pull-right">
        </div>
      <h1><?php echo $heading_title; ?></h1>
      <ul class="breadcrumb">
        <?php foreach ($breadcrumbs as $breadcrumb) { ?>
        <li><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $breadcrumb['text']; ?></a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
  <div class="container-fluid">
    
    <div class="panel panel-default">
    
      <div class="panel-body">
        <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" id="form-featured" class="form-horizontal">
          <div class="form-group">
              <label class="col-sm-2 control-label" for="input-name"> </label>
	      <?php if ($thai_translated=='yes') {  ?>
	            <button type="submit" form="form-featured" data-toggle="tooltip" title="<?php echo $button_save; ?>" class="btn btn-primary"> <?php echo $text_update; ?></button>
		        
		    </div>
	         
	      <?php } else { ?>
		 <div class="col-sm-8 alert alert-info"><?php echo $text_translated; ?></div>
		   
              <?php } ?>
	      <label class="col-sm-2 control-label" for="input-name"> </label>
          </div>          
         
        </form>
      </div>
    </div>
  </div> </div>
<?php echo $footer; ?>