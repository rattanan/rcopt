<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>
	<title>Upload Images</title>
</head>

<body bgcolor="#FFFFFF">
<table width="95%" border="1" cellspacing="0" cellpadding="3" align="center" id="ImageList" bordercolor="#006600">
  <tr> 
    <td> 
      <div align="left"><font face="MS Sans Serif" size="2"><b>Your Images</b></font> 
      </div>
      <form method="Post" enctype="multipart/form-data" action="upload_handler.php">
        <table border="0" cellspacing="0" cellpadding="2">
          <tr> 
            <td align="right" class="body"><b><i><font face="MS Sans Serif" size="2">Image:</font></i></b><font face="MS Sans Serif" size="2">&nbsp;</font></td>
            <td> 
              <input type="file" name="img">
              <input type="hidden" name="user" value="<?=$user?>">
            </td>
          </tr>
          <tr> 
            <td>&nbsp;</td>
            <td> 
              <input type="submit" name="submit" value="Upload">
            </td>
          </tr>
        </table>
      </form>
</td>
  </tr>
</table>
</body>
</html>
