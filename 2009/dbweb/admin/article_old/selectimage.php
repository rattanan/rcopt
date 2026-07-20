<html>
<head>
<title>Select Image</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="global.css" type="text/css">
<SCRIPT LANGUAGE=JavaScript>
<!--
	function getImage(name) {

		window.returnValue = "http://rcopt.org/dbweb/spaw_images/" + name;
		window.close();
	}
// -->
</SCRIPT>
</head>

<body bgcolor="#FFFFFF" text="#000000">
<div align="center" class="body"><br>
  <br>
</div>
<table width="95%" border="1" cellspacing="0" cellpadding="3" align="center" id="ImageList" bordercolor="#006600">
  <tr>
    <td>
      <?
		$dir = "../../spaw_images/";
		if ($handle = opendir($dir)) {
			while (false !== ($file = readdir($handle))) { 
				if ($file != "." && $file != "..") { 
?>
      <span onClick="getImage('<?=$file?>')" style="cursor: hand" title="Click for select image"><?=$file?></span><br>
      <?php
				}
			}

		closedir($handle); 
	}
?>
    </td>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>
