<?php
session_start();
if($admin==""){
header("location:../index.html");
}
include "../connect_db.php";
if($change==1){
	$last=date("d F Y");
	$sql="update last_update set last_update='$last'";
	$query=mysql_query($sql);
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>eBuythai.COM</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<link href="../../css/adminfont.css" rel="stylesheet" type="text/css">
<link href="../../css/button-style.css" rel="stylesheet" type="text/css">
<script language="Javascript1.2"><!-- // load htmlarea
_editor_url = "";                     // URL to htmlarea files
var win_ie_ver = parseFloat(navigator.appVersion.split("MSIE")[1]);
if (navigator.userAgent.indexOf('Mac')        >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Windows CE') >= 0) { win_ie_ver = 0; }
if (navigator.userAgent.indexOf('Opera')      >= 0) { win_ie_ver = 0; }
if (win_ie_ver >= 5.5) {
 document.write('<scr' + 'ipt src="' +_editor_url+ 'editor.js"');
 document.write(' language="Javascript1.2"></scr' + 'ipt>');  
} else { document.write('<scr'+'ipt>function editor_generate() { return false; }</scr'+'ipt>'); }
// --></script> </head>

<body background="../../images/bg2.gif">
<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFF00" bgcolor="#000066">
  <tr>
    <td height="30" bgcolor="#000066"><div align="center"><font color="#FFFFFF" size="4" face="Verdana, Arial, Helvetica, sans-serif"> 
        - TEXT EDITOR- </font></div></td>
  </tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<table width="70%" border="1" align="center" cellpadding="0" cellspacing="0" bordercolor="#000066" bgcolor="#F2F2FF">
  <tr>
    <td valign="top"><form name="form1" method="post" action="">
        <table width="100%" border="0" cellspacing="10" cellpadding="0">
          <tr> 
            <td width="34%" valign="top"><div align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Text1 
                : </font></div></td>
            <td width="66%"> 
			<textarea name="txt1" cols="60" rows="5" class="textlogin" id="txt1"></textarea>
			<script language="JavaScript1.2" defer>
			editor_generate('txt1'); 
			</script> 
			</td>
          </tr>
          <tr> 
            <td width="34%" valign="top"><div align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Text2 
                : </font></div></td>
            <td> 
              <textarea name="txt2" cols="60" rows="5" class="textlogin" id="txt2"></textarea>
              <script language="JavaScript1.2" defer>
			editor_generate('txt2'); 
			</script></td>
          </tr>
          <tr> 
            <td width="34%" valign="top"><div align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Text3 
                : </font></div></td>
            <td> 
              <textarea name="txt3" cols="60" rows="5" class="textlogin" id="txt3"></textarea>
              <script language="JavaScript1.2" defer>
			editor_generate('txt3');  
			</script></td>
          </tr>
          <tr> 
            <td width="34%" valign="top"><div align="right"><font size="2" face="Verdana, Arial, Helvetica, sans-serif">Text4 
                : </font></div></td>
            <td> 
              <textarea name="txt4" cols="60" rows="5" class="textlogin" id="txt4"></textarea>
              <script language="JavaScript1.2" defer>
			editor_generate('txt4'); 
			</script></td>
          </tr>
          <tr>
            <td height="20" valign="top">&nbsp;</td>
            <td><input name="Submit" type="submit" class="buttons-style" value="Submit">
              &nbsp; 
              <input name="Submit2" type="reset" class="buttons-style" value="Reset"></td>
          </tr>
        </table>
      </form></td>
  </tr>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p align="center">&nbsp; </p>
</body>
</html>
