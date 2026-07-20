<?
	include("../them/head.php");
	$sql="SELECT *  FROM  download_cat  WHERE  Id='$id'";
	$result=mysql_query($sql);
	$data=mysql_fetch_array($result);
		$title=$data["cat_name"];
		$cat_detail =$data["cat_detail"];
		$cat_banner=$data["cat_banner"];
		$view_status=$data["view_status"];
		$permission=$data["permission"];
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<link href="../../main.css" rel="stylesheet" type="text/css">
</head>

<body>
<table width="488" border="0" align="center" cellpadding="0" cellspacing="0">
  <!-- fwtable fwsrc="Untitled" fwbase="border.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
  <tr> 
    <td width="11"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
    <td width="465"><img src="spacer.gif" width="163" height="1" border="0" alt=""></td>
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
              <td width="8%">&nbsp;</td>
              <td width="92%" height="21" class="sfontbig">แก้ไขกลุ่มเอกสาร</td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td> <div align="left"><font color="#CC6600">ชื่อกลุ่ม :</font><br>
                  <input name="cat_name" type="text" class="txtbox" id="cat_name" value="<?  echo  $title;  ?>" size="35">
                </div></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td> <div align="left"><font color="#CC6600">รายละเอียดของกลุ่ม 
                  :</font><br>
                  <textarea name="cat_detail" cols="40" rows="6" class="txtbox" id="cat_detail"><?  echo $cat_detail; ?></textarea>
                </div></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td> <div align="left"><font color="#CC6600">ไฟล์ Banner ( ขนาด 
                  300x200):</font><br>
                  <input name="file" type="file" class="txtbox">
                  <input name="file_tmp" type="hidden" id="file_tmp" value="<?  echo $cat_banner;  ?>">
                </div></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td><font color="#CC6600">ตั้งค่าเพิ่มเติม :</font><br> 
                <input name="view_status" type="checkbox" id="view_status" value="Y"  <?  if  ($view_status==Y)  {  echo  "checked";  }  ?>>
                แสดงผล &nbsp; <input name="permission" type="checkbox" id="permission" value="Y" <?  if  ($permission==Y)  {  echo  "checked";  }  ?>>
                เฉพาะสมาชิก&nbsp;&nbsp; </td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td><input name="Submit" type="submit" class="txtbox" value="ตกลง">
                <input name="command" type="hidden" id="command" value="EDIT_CAT">
                <input name="id" type="hidden" id="id" value="<? echo $id;  ?>"></td>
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
