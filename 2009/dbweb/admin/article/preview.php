<?
				//	session_start();
					include("../config.inc.php");

?>

<html>

<head>

<title>รายละเอียด</title>

<meta http-equiv="Content-Type" content="text/html; charset=windows-874">

 	<Script Language="JavaScript"> 
						function CloseWindowsInTime(t){ 
						t = t*100000; 
						setTimeout("window.close()",t); 
									} 
						CloseWindowsInTime(2); 
						</Script>

</head>

<body bgcolor="#FFFFFF"  text="#000000" link="#993399" vlink="#93399" alink="#FF0000">
<table width="394" height="456" border="0" cellpadding="0" cellspacing="0">
  <!-- fwtable fwsrc="Untitled" fwbase="border.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
  <tr> 
    <td width="11" height="1"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
    <td width="356"><img src="spacer.gif" width="163" height="1" border="0" alt=""></td>
    <td width="12"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
  </tr>
  <tr> 
    <td height="8"><img name="border_r1_c1" src="../images/border_r1_c1.gif" width="11" height="11" border="0" alt=""></td>
    <td background="../images/border_r1_c2.gif"></td>
    <td><img name="border_r1_c3" src="../images/border_r1_c3.gif" width="11" height="11" border="0" alt=""></td>
  </tr>
  <tr> 
    <td background="../images/border_r2_c1.gif">&nbsp;</td>
    <td> 
      <div align="center">
        <p align="center"> <strong> <font size="3" face="MS Sans Serif, Tahoma, sans-serif"> 
          <?
		 $id = $_GET['id'];
			$SQL_QU = mysql_query("SELECT *  FROM data	WHERE  ID='$id' ") or die ("Can not  SELECT  table 'data' ") ;
	
			$result_vol=mysql_fetch_array($SQL_QU);
		
			$title_=$result_vol["Title"];
			$ldetail_=$result_vol["Ldetail"];
			$Limage_=$result_vol["Limage"] ;
			$post_by_=$result_vol["Post_by"] ;
			$post_date_=$result_vol["Post_date"]; 
			
			if($Limage_){
				$LIMG="<img src=\"../../file/$Limage_ \" width=\"250\" height=\"200\"> <br>";
			}else{
				$LIMG="" ;
			}
			
?>
          </font></strong><font size="3" face="MS Sans Serif, Tahoma, sans-serif"><br>
          <?  echo  $title_; ?>
          </font></p>
        <div align="center"><font size="2" face="MS Sans Serif, Tahoma, sans-serif">&nbsp;<br>
          </font> <font color="#000000" size="2" face="MS Sans Serif"><b>รายละเอียด 
          </b></font><font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
          </font><br>
          <br>
          <?  echo  $LIMG ; ?>
          <br>
          <?  echo  $ldetail_; ?>
          </font><font color="#000000" size="2" face="MS Sans Serif"></font> 
          <div align="right"><font  face="Verdana" size="1" color="#000000"><a href="../../file_attach/<? print $rr?>" target="_blank"><strong><font size="3" face="MS Sans Serif, Tahoma, sans-serif"> 
            </font></strong><br>
            </a></font><font  face="Verdana" size="1" color="#000000"><font size="2" face="MS Sans Serif, Tahoma, sans-serif">&nbsp;ผู้เขียน 
            ::<font color="#66CC99"><strong></strong></font></font></font><font color="#000099"><strong><font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
            <?  echo  $post_by_; ?>
            </font></strong></font><font color="#FF0000" size="2" face="MS Sans Serif, Tahoma, sans-serif"><br>
            <strong><font color="#000099" size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
            <?  echo  $post_date_;?>
            </font></strong><br>
            </font> 
            
            <?			
			/////////////////////  เรียก ไฟล์แนป  //////////////////////
			
			$sql = mysql_query("SELECT file_attach.*  FROM data	
													INNER JOIN file_attach ON  data.Fileadd=file_attach.file_code 
													WHERE  data.ID='$id' ORDER BY ID ") or die ("Can not  SELECT  table 'file_attach' ") ;
			$num_rows= mysql_num_rows($sql);
			
			//   ถ้ามีไฟล์แนป
		if($num_rows) {
			
			echo "<hr align=\"center\" size=\"3\" color=\"#CCCCCC\">";
			echo "<font size='2' face='MS Sans Serif' color='bule'><b>++ Download</b></font> <br><br>";
						
			while($file_att=mysql_fetch_array($sql)) {
				$F_name_=$file_att["file_name"];
				
				echo "<font size='1' face='MS Sans Serif' color='bule'><a href=\"../../file_attach/$F_name_\" target=\"_blank\">".$file_att["file_title"]."</a></font> <br>";
			} // while
		} // จบ if ถ้ามีไฟล์แนป
?>
          </div>
        </div>
      </div></td>
    <td background="../images/border_r2_c3.gif">&nbsp;</td>
  </tr>
  <tr> 
    <td height="7"><img name="border_r3_c1" src="../images/border_r3_c1.gif" width="11" height="11" border="0" alt=""></td>
    <td background="../images/border_r3_c2.gif"></td>
    <td><img name="border_r3_c3" src="../images/border_r3_c3.gif" width="11" height="11" border="0" alt=""></td>
  </tr>
</table>
<p><font color="#999999" size="1" face="MS Sans Serif, Tahoma, sans-serif">* หน้าต่างจะปิดอัตโนมัติ 1 นาที</font></p>
<br>
<br>
<br>
</body>

</html>

