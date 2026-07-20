<?
	include("../them/head.php");
	include("../config.inc.php");
	include("../function.inc.php");
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<link href="../../main.css" rel="stylesheet" type="text/css">
</head>

<body>
<br>
<table width="524" border="0" align="center" cellpadding="0" cellspacing="0">
  <!-- fwtable fwsrc="Untitled" fwbase="border.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
  <tr> 
    <td width="11"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
    <td width="501"><img src="spacer.gif" width="163" height="1" border="0" alt=""></td>
    <td width="11"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
    <td width="10"><img src="spacer.gif" width="1" height="1" border="0" alt=""></td>
  </tr>
  <tr> 
    <td><img name="border_r1_c1" src="../images/border_r1_c1.gif" width="11" height="11" border="0" alt=""></td>
    <td background="../images/border_r1_c2.gif"></td>
    <td><img name="border_r1_c3" src="../images/border_r1_c3.gif" width="11" height="11" border="0" alt=""></td>
    <td><img src="spacer.gif" width="1" height="11" border="0" alt=""></td>
  </tr>
  <tr> 
    <td background="../images/border_r2_c1.gif">&nbsp;</td>
    <td><div align="center"> 
        <form action="sql.php" method="post" enctype="multipart/form-data" name="form1">
          <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" class="sfont">
            <tr> 
              <td width="8%"><font size="2">&nbsp;</font></td>
              <td width="92%" height="21" class="sfontbig"><font size="2">เพิ่มไฟล์เอกสาร</font></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td> <div align="left"><font color="#CC6600">ชื่อไฟล์ :</font><br>
                  <input name="title" type="text" class="txtbox" id="title" size="35">
                </div></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td>เว็บไซต์อ้างอิง :<br> <input name="url" type="text" class="txtbox" id="url" value="http://" size="35"> 
              </td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td> <div align="left"><font color="#CC6600">รายละเอียด :</font><br>
                  <textarea name="detail" cols="40" rows="6" class="txtbox" id="detail"></textarea>
                </div></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td> <div align="left"><font color="#CC6600">โดย :</font><br>
                  <input name="post_by" type="text" class="txtbox" id="post_by" size="25">
                </div></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td><font color="#CC6600">กำหนดวันเริ่มทำงาน :<br>
                </font>วันที่:<font color="#CC6600"> 
                <select name="d1" class="txtbox" id="select4">
                  <? listDay(date("d"));?>
                </select>
                </font>เดือน:<font color="#CC6600"> 
                <select name="m1" class="txtbox" id="select5">
                  <?  listMonth(date("m"));   ?>
                </select>
                </font> ปี :<font color="#CC6600"> 
                <select name="y1" class="txtbox" id="select6">
                  <?  listYear(date("Y"));  ?>
                </select>
                </font></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td> <div align="left"><font color="#CC6600">ไฟล์ :</font><br>
                  <input name="file" type="file" class="txtbox">
                </div></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td><font color="#CC6600">ตั้งค่าเพิ่มเติม :</font><br> <input name="view_status" type="checkbox" id="view_status" value="Y" checked>
                แสดงผล &nbsp;</td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td><input name="Submit" type="submit" class="sfont" value="ตกลง"> 
                <input name="command" type="hidden" id="command" value="ADD_NEW"></td>
            </tr>
          </table>
        </form>
      </div></td>
    <td background="../images/border_r2_c3.gif">&nbsp;</td>
    <td><img src="spacer.gif" width="1" height="154" border="0" alt=""></td>
  </tr>
  <tr> 
    <td><img name="border_r3_c1" src="../images/border_r3_c1.gif" width="11" height="11" border="0" alt=""></td>
    <td background="../images/border_r3_c2.gif"></td>
    <td><img name="border_r3_c3" src="../images/border_r3_c3.gif" width="11" height="11" border="0" alt=""></td>
    <td><img src="spacer.gif" width="1" height="11" border="0" alt=""></td>
  </tr>
</table>
</body>
</html>
