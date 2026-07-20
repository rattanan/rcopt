<?
	//session_start();
	include("../config.inc.php");
	include("../function.inc.php");
include("../them/head.php");

	$sql="SELECT *,date_format(Date_start ,'%e') as sday,date_format(Date_start,'%m') As smounth,date_format(Date_start,'%Y') As syear
		,date_format(Date_end ,'%e') as sday2,date_format(Date_end,'%m') As smounth2,date_format(Date_end,'%Y') As syear2
		FROM  data  WHERE  ID='$id' ORDER BY ID";
	
	$result=mysql_query($sql);
	$data=mysql_fetch_array($result);
			$Title=$data["Title"];
			$Type=$data["Section"];
			$Sdetail=$data["Sdetail"];
			$EditorValue=$data["Ldetail"];
			$Post_by =$data["Post_by"];
			$Title=$data["Title"];
			$image1=$data["Simage"];
			$image2=$data["Limage"];
			$Vote_status =$data["Vote_status"];
		//	$Date_start =$data["Date_start"];
	//		$Date_end=$data["Date_end"];
			$View_status=$data["View_status"];
			$Ans_permission =$data["Ans_permission"];
			$sday=$data["sday"];
			$smounth=$data["smounth"];
			$syear=$data["syear"];
			$sday2=$data["sday2"];
			$smounth2=$data["smounth2"];
			$syear2=$data["syear2"];
			$ref=$data["Fileadd"];

			session_register("ref");
		
						
?>
<html>
<head>
<title>แก้ไข</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<link href="../../main.css" rel="stylesheet" type="text/css">
<script language="JavaScript" src="editor.js"></script>

</head>

<body>
											
								
					
<br>
<form action="sql.php" method="post" enctype="multipart/form-data" name="form1" onSubmit="return check();">
  <table width="622" border="0" align="center" cellpadding="0" cellspacing="0">
    <!-- fwtable fwsrc="Untitled" fwbase="border.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
    <tr> 
      <td width="11"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
      <td width="595"><img src="spacer.gif" width="163" height="1" border="0" alt=""></td>
      <td width="11"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
      <td width="5"><img src="spacer.gif" width="1" height="1" border="0" alt=""></td>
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
          <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" class="sfont">
            <tr> 
              <td height="22"> <div align="center" class="sfontbig"><font color="#000066" size="3" face="MS Sans Serif, Tahoma, sans-serif">แก้ไขบทความ</font><font size="3" face="MS Sans Serif, Tahoma, sans-serif"><br>
                  <br>
                  </font></div></td>
            </tr>
            <tr> 
              <td><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><strong><span class="3a"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><strong> 
                </strong></font></span><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><strong> 
                </strong></font></strong></font></td>
            </tr>
            <tr> 
              <td><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><img src="../images/arr_green.gif" width="13" height="10"><strong>หัวข้อเรื่อง</strong><br>
                <input name="title" type="text" class="phet" id="title" value="<?   echo $Title;   ?>" size="50">
                </font></td>
            </tr>
            <tr> 
              <td height="41"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><img src="../images/arr_green.gif" width="13" height="10"><strong>รายละเอียดย่อ</strong><br>
                <input name="sdetail" type="text" class="phet" id="sdetail" value="<?   echo $Sdetail;   ?>" size="80">
                </font></td>
            </tr>
            <tr> 
              <td><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><img src="../images/arr_green.gif" width="13" height="10"><strong>ผู้เขียน 
                :</strong><br>
                <input name="post_by" type="text" class="phet" id="post_by" value="<?  echo  $Post_by ;  ?>" size="36">
                </font></td>
            </tr>
            <tr> 
              <td height="107" valign="middle" bgcolor="#F4F4F4"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><img src="../images/arr_green.gif" width="13" height="10"><strong>กำหนดการแสดงผล 
                :</strong> 
                <input name="View_status" type="radio" value="Y" <?php if($View_status=="Y") { echo "checked" ;}  ?>>
                แสดงผล 
                <input type="radio" name="View_status" value="N" <?php if($View_status=="N") { echo "checked" ;}  ?>>
                ยังไม่แสดงผล<br>
                <br>
                <img src="../images/arr_green.gif" width="13" height="10"><strong>แสดงผล</strong> 
                วันที่: 
                <select name="d1" class="phet" id="select">
                  <? listDay($sday);?>
                </select>
                เดือน: 
                <select name="m1" class="phet" id="select2">
                  <?  listMonth(date($smounth));   ?>
                </select>
                ปี : 
                <select name="y1" class="phet" id="select3">
                  <?  listYear($syear);  ?>
                </select>
                <font color="#FF0000">( ว/ด/ป ที่จะเริ่มแสดงบทความ) </font><br>
                <img src="../images/arr_green.gif" width="13" height="10"><strong>ถึง</strong> 
                วันที่: 
                <select name="d2" class="phet" id="select4">
                  <? listDay($sday2);?>
                </select>
                เดือน: 
                <select name="m2" class="phet" id="select5">
                  <?  listMonth(date($smounth2));   ?>
                </select>
                ปี : 
                <select name="y2" class="phet" id="select6">
                  <?  listYear($syear2);  ?>
                </select>
                <font color="#FF0000"> (หลังจาก ว/ด/ป ที่เลือก บทความจะไม่แสดงผล) 
                </font><br>
                </font></td>
            </tr>
            <tr> 
              <td height="0" bgcolor="#F4F4F4"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><img src="../images/arr_green.gif" width="13" height="10"><strong>ไฟล์แนบ 
                :</strong><br>
                <input name="file3" type="file" class="phet" size="25">
                <input name="Submit" type="submit" class="phet" value="Upload ไฟล์แนบ">
                <br>
                </font> <table width="59%" border="0" cellpadding="0" cellspacing="1" class="ssfont">
                  <? 
		  $i = 0;
				$sql_file="SELECT *  FROM file_attach  WHERE  file_code='$ref'";
					$resultf=mysql_query($sql_file);
					while($dataf=mysql_fetch_array($resultf)) {
					$x_id = $dataf["Id"];
					$x_filename = $dataf["file_name"];
					$x_name = $dataf["file_title"];
					++$i;
		?>
                  <tr class="ssfont"> 
                    <td width="8%"> <div align="center"> <font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
                        <input name="tmpFile[<? print $i?>]" type="checkbox" value="<? print $x_id?>">
                        </font></div></td>
                    <td width="92%"><font size="2" face="MS Sans Serif, Tahoma, sans-serif">&nbsp; 
                      <?  echo $dataf["file_title"]; ?>
                      [ <a href="../../file_attach/<?  echo $dataf["file_name"];  ?>" target="_blank" class="3a">view</a> 
                      ]&nbsp; <img src="../images/arrow.gif" width="10" height="10"> 
                      <input type="hidden" name="nameOfFile[<? print $i?>]" value="<? print $x_filename?>">
                      </font></td>
                  </tr>
                  <?  }  ?>
                </table>
                <p> <font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
                  <input name="Submit" type="submit" class="phet" id="Submit" value="ลบไฟล์แนบ">
                  <input type="hidden" name="countOfFile" value="<? print $i?>">
                  </font></p></td>
            </tr>
            <tr> 
              <td height="22">&nbsp;</td>
            </tr>
            <tr>
              <td height="22"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><img src="../images/arr_green.gif" width="13" height="10"><strong>ประเภท 
                <span class="3a"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><strong>
                <select name="type" id="type">
                  <option value="1" <?php if($Type=="1"){ echo "selected" ; } ?>>จักษุแพทย์วิชาการ </option>
				  <option value="2" <?php if($Type=="2"){ echo "selected" ; } ?>>ข่าวประชาสัมพันธ์ </option>
                  <option value="3" <?php if($Type=="3"){ echo "selected" ; } ?>>ข่าวการแพทย์อื่นๆ </option>
				  <option value="4" <?php if($Type=="4"){ echo "selected" ; } ?>>สรุปการประชุม(สำหรับสมาชิก)</option>
				  <option value="5" <?php if($Type=="5"){ echo "selected" ; } ?>>จดหมายถึงสมาชิก</option>
            
                </select>
                </strong></font></span> </strong> (ให้ไปแสดงที่ใด) </font></td>
            </tr>
            <tr> 
              <td height="22">&nbsp;</td>
            </tr>
            <tr> 
              <td height="22"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><img src="../images/arr_green.gif" width="13" height="10"><strong>รายละเอียดยาว 
                :</strong> 
                <input name="reload" type="button" class="sfont" onClick="re()" value="กดปุ่มนี้ เพื่อ Refresh">
                <br>
                </font> <table border="0" cellpadding="0" cellspacing="0">
                  <tr> 
                    <td height="68" align="top" bgcolor="#efedde"> <table width="538" border="0" cellpadding="0" cellspacing="0">
                        <tr> 
                          <td width="297">&nbsp; <select name="select" class="ssfont" onChange="cmdExec('formatBlock',this[this.selectedIndex].value);this.selectedIndex=0">
                              <option selected>Style</option>
                              <option value="Normal">Normal</option>
                              <option value="Heading 1">Heading 1</option>
                              <option value="Heading 2">Heading 2</option>
                              <option value="Heading 3">Heading 3</option>
                              <option value="Heading 4">Heading 4</option>
                              <option value="Heading 5">Heading 5</option>
                              <option value="Address">Address</option>
                              <option value="Formatted">Formatted</option>
                              <option value="Definition Term">Definition Term</option>
                            </select> <select name="select" class="ssfont" onChange="cmdExec('fontname',this[this.selectedIndex].value);">
                              <option selected>Font</option>
                              <option value="MS Sans Serif">MS Sans Serif</option>
                              <option value="AngsanaUPC">AngsanaUPC</option>
                              <option value="Arial">Arial</option>
                              <option value="Arial Black">Arial Black</option>
                              <option value="Arial Narrow">Arial Narrow</option>
                              <option value="Comic Sans MS">Comic Sans MS</option>
                              <option value="Courier New">Courier New</option>
                              <option value="System">System</option>
                              <option value="Tahoma">Tahoma</option>
                              <option value="Times New Roman">Times New Roman</option>
                              <option value="Verdana">Verdana</option>
                              <option value="Wingdings">Wingdings</option>
                            </select> <select name="select" class="ssfont" onChange="cmdExec('fontsize',this[this.selectedIndex].value);">
                              <option selected>Size</option>
                              <option value="1">1</option>
                              <option value="2">2</option>
                              <option value="3">3</option>
                              <option value="4">4</option>
                              <option value="5">5</option>
                              <option value="6">6</option>
                              <option value="7">7</option>
                              <option value="8">8</option>
                              <option value="10">10</option>
                              <option value="12">12</option>
                              <option value="14">14</option>
                            </select> </td>
                          <td width="241" height="34" nowrap>&nbsp; <img src="../images/imageUpload.gif" alt="Upload Images" width="80" height="22" hspace="1" vspace="1" align=absmiddle onClick="uploadImages()" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/imageLocal.gif" alt="Insert Local Image" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="insertImageLocal()" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/imageLink.gif" alt="Insert Link to External Image" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="insertImageLink()" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Link.gif" alt="Insert Link" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('createLink')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/fgcolor.gif" alt="Forecolor" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="foreColor()" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);">&nbsp; 
                          </td>
                        </tr>
                      </table>
                      <table border="0" cellpadding="0" cellspacing="0">
                        <tr> 
                          <td nowrap height="22">&nbsp; <img src="../images/Cut.gif" alt="Cut" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('cut')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Copy.gif" alt="Copy" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('copy')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Paste.gif" alt="Paste" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('paste')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Undo.gif" alt="Undo" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('Undo')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Bold.gif" alt="Bold" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('bold')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Italic.gif" alt="Italics" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('italic')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/under.gif" alt="Underline" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('underline')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Strikethrough.gif" alt="Strike-through" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('StrikeThrough')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Superscript.gif" alt="Superscript" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('SuperScript')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Subscript.gif" alt="Subscript" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('SubScript')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/left.gif" alt="Justify Left" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('justifyleft')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/Center.gif" alt="Center" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('justifycenter')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/right.gif" alt="Justify Right" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('justifyright')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/numlist.gif" alt="Ordered List" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('insertorderedlist')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/bullist.gif" alt="Unordered List" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('insertunorderedlist')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/inindent.gif" alt="Increase Indent" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('indent')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/outdent.gif" alt="Decrease Indent" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('outdent')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            <img src="../images/HR.gif" alt="Insert Horizontal Rule" width="23" height="22" hspace="1" vspace=1 align=absmiddle onClick="cmdExec('InsertHorizontalRule')" onMouseDown="button_down(this);" onMouseUp="button_up(this);" onMouseOver="button_over(this);" onMouseOut="button_out(this);"> 
                            &nbsp;</td>
                        </tr>
                      </table></td>
                  </tr>
                  <tr> 
                    <td><iframe width="540" id="idContent" height="280"></iframe></td>
                  </tr>
                  <tr> 
                    <td bgcolor="#efedde" align="right"> <table border="0" cellpadding="0" cellspacing="0" align="left">
                        
                        <tr> 
                          <td class="body"> <input type="checkbox" onClick="setMode(this.checked)" name="checkbox">
                            Edit HTML 
                            <input name="detail" type="hidden" id="detail"> </td>
                        </tr>
                      </table>
                      
                      <input name="EditorValue" type="hidden" id="detail3" value="<? echo $EditorValue;?>"></td>
                  </tr>
                </table>
                <font size="2" face="MS Sans Serif, Tahoma, sans-serif">&nbsp; 
                <textarea name="textarea" cols="2" rows="2"  style="display:none"><? echo $EditorValue;?></textarea>
                </font><font size="2" face="MS Sans Serif, Tahoma, sans-serif">&nbsp; 
                </font></td>
            </tr>
            <tr> 
              <td height="22">&nbsp;</td>
            </tr>
            <tr> 
              <td height="30"> <div align="center"> 
                  <input name="Button" type="button" class="phet" id="Submit" value="+++ แก้ไข +++" onClick="SubmitContent();">
                  <input name="command" type="hidden" id="command3" value="EDIT">
                  <input name="id" type="hidden" id="id2" value="<?  echo $id; ?>">
                  <script language="JavaScript">

function check() {
if(document.form1.title.value=="") {
alert("กรุณากรอก [หัวข้อเรื่อง] ด้วยครับ") ;
document.form1.title.focus() ;
return false ;
}
else if(document.form1.post_by.value=="") {
alert("กรุณากรอก [ผู้เขียน] ด้วยครับ") ;
document.form1.post_by.focus() ;
return false ;
}


else 
return true ;
}

</script>
                </div></td>
            </tr>
          </table>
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
</form>
<div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
  <?  include "../them/foot.php"?>
  </font><br>
</div>
</body>
</html>
