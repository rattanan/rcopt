<?

session_start();
include("../config.inc.php");
include("../them/head.php");
?>

<html>

<head>

<title></title>

<meta http-equiv="Content-Type" content="text/html; charset=windows-874">

<style type="text/css">
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="938" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td valign="top" style="font-family: MS Sans Serif; font-size: 12px;"> 
	<font size="5" face="MS Sans Serif, Tahoma, sans-serif"> 
      <?php 


$result_ = mysql_query("SELECT  *  FROM  hallOffame2 ") or die ("Can not SELECT DATABASE") ;
		
?>
      </font> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>HALL OF FAME</center></font><br> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>รางวัลผลงานวิจัยจักษุแพทย์</center></font><br>
      
      <div align="left">
	  
        <form name="form1" method="post" action="#">
			<table width="81%" border="0" align="center" cellpadding="2" cellspacing="1" >
             <td><div align="right"><a href="hallB.php">+ เพิ่มข้อมูล</a></div></td>           
			</table>	
          <table width="81%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#CCCCCC" style="font-family: MS Sans Serif; font-size: 12px;">
            <tr align="center" valign="middle"> 
              <td width="4%" height="28" bgcolor="#000000"><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif"><strong>ลำดับ</strong></font></td>
			  <td width="10%" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">ประเภท</font></strong></td>
              <td width="7%" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">รางวัล</font></strong></td>
			  <td width="15%" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">ชื่อเรื่อง</font></strong></td>
              <td width="15%" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">ชื่อแพทย์นำเสนอ</font></strong></td>
			  <td width="20%" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">สถานที่ทำงาน</font></strong></td>
              <td width="10%" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">คำสั่ง</font></strong></td>
		   </tr>
            
            <?
					$i=1;
					while($row=mysql_fetch_array($result_)) {

							$id = $row['id'];
							$type=$row['reward'];
							if($type="0"){
								$type = "การประกวดผลงานวิจัยจักษุแพทย์";
							}else{
								$type="การประชุมวิชาการ ราชวิทยาลัยจักษุแพทย์ฯ";
								}
							
							
							$reward2=$row['reward2'];
							$title = $row['title'];
							$name = $row['nameDr'];
							$office=$row['office'];
							
							
						
							//$command="<a  class=\"3a\" href=\"javascript:void(window.open('detail_member.php?id=$id','','scrollbars=yes,width=600,height=640,top=0,left=0'))\"><strong>[แสดง/แก้ไข]</strong></a>"
			?>
            <tr> 
              <td height="26" bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $i;?></font></div></td>
              <td bgcolor="#FFFFFF"><div align="left"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $type;?></font></div></td>
              <td bgcolor="#FFFFFF"><div align="left"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $reward2;?></font></div></td>
              <td bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $title;?></font></div></td>
			  <td bgcolor="#FFFFFF"><div align="left"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $name;?></font></div></td>
              <td bgcolor="#FFFFFF"><div align="left"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $office;?></font></div></td>
              
              
			  <td bgcolor="#FFFFFF"> 
                   <div align="center"><a href="hallB_edit.php?id=<?   echo $id;  ?>"><img src="pic/npdbr1.gif" width="22" height="22" border="0"></a> 
                   <a href=# onClick="if (confirm('คุณต้องการลบข้อมูลนี้ใช้หรือไม่?')) location.href='sql.php?id=<?  echo  $id; ?>&del=2&command=DELETE ';"><img src="pic/OFF-Status.gif" width="24" height="22" border="0"></a></div></td>
			 <br>
			 </tr>
            <? 
			$i++;
			}
			?>
          </table>
		  
		  
		  
		  
		  
        <p align="right"><strong><font color="#FF0000" face="MS Sans Serif, Tahoma, sans-serif"> 
            <input name="phet_to" type="hidden" id="phet_to2" value="1">
            </font></strong></p>
        </form>
        <div align="center"><strong><font color="#FF0000" face="MS Sans Serif, Tahoma, sans-serif"> 
          <br>
          <br>
          <br>
          </font><font size="1" face="MS Sans Serif, Tahoma, sans-serif"> </font><font color="#FF0000" face="MS Sans Serif, Tahoma, sans-serif"> 
          </font></strong> 

        </div>
      </div></td>
  </tr>
</table>

<div align="center">
  <p>&nbsp;</p>
  <p><br>
    <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
    <? include "../them/foot.php";?>
    </font> </p>
</div>
</body>

</html>

<?

		mysql_close();

?>