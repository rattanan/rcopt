<?
					session_start();
					session_unregister("title");
					session_unregister("sdetail");
					session_unregister("post_by");
					session_unregister("ldetail");
					session_unregister("ref");
	
					include("../them/head.php");
					include("../config.inc.php");
				
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<link href="../../main.css" rel="stylesheet" type="text/css">
</head>

<body topmargin="20">
<table width="69%" border="0" align="center" cellpadding="0" cellspacing="3">
  <tr> 
    <td class="naomaltextbold"><table width="100" border="0" align="right" cellpadding="0" cellspacing="0" bgcolor="#CCCCCC">
        <tr> 
          <td><table width="100" border="0" align="right" cellpadding="3" cellspacing="1" class="naomaltext">
              <tr bgcolor="#FFFFFF"> 
                <td width="13%"><div align="center"><img src="../images/como_incluir.gif" width="18" height="18"></div></td>
                <td width="87%"><div align="center" class="3a">
                    <p><a  class="3a" href="Addnew.php">++ เพิ่ม ++</a></p>
                  </div></td>
              </tr>
            </table></td>
        </tr>
      </table>
      &nbsp; <font size="5" face="MS Sans Serif, Tahoma, sans-serif">
      <?php 

$check_num = mysql_query("SELECT * FROM data ORDER BY ID DESC ") or die ("Can not  SELECT  table 'data' ") ;
$num_all = mysql_num_rows($check_num) ;

if($num_all == "0")	{	
		echo "<br><b><br><center><font size='3' face='MS Sans Serif' color='red'>! ยังไม่มีบันทึก <br> " ;
		exit() ;
	}

// จำนวน pagesize 
$event_num_show=20 ;
$totalpage = (int)($num_all/$event_num_show) ;
if(($num_all%$event_num_show) !=0) {
$totalpage+=1 ;
}

if(isset($page)) {
$start = ($event_num_show * ($page-1));
}
else {
$start = 0 ;
$page = 1 ;
} 

$result = mysql_query("SELECT * FROM data ORDER BY ID DESC  LIMIT  $start ,$event_num_show ") or die ("Can not  SELECT  table 'data' ") ;
		
?>
      </font></td>
  </tr>
  <tr> 
    <td width="85%" height="76"><table width="99%" border="0" align="center" cellpadding="0" cellspacing="0">
        <tr> 
          <td><table width="100%" border="0" align="center" cellpadding="0" cellspacing="1">
              <tr valign="middle" bgcolor="#996600"> 
                <td width="9%" height="25"> <div align="center"><font color="#FFFFFF"><strong><font size="3" face="MS Sans Serif, Tahoma, sans-serif">ID</font></strong></font></div></td>
                <td width="43%"> <div align="center"> 
                    <p><font color="#FFFFFF"><strong><font size="3" face="MS Sans Serif, Tahoma, sans-serif">ชื่อบทความ</font></strong></font></p>
                  </div></td>
                <td width="17%"> <div align="center"> 
                    <p class="borrder"><font color="#FFFFFF"><strong><font size="3" face="MS Sans Serif, Tahoma, sans-serif">ประเภท</font></strong></font></p>
                  </div></td>
                <td width="13%"><div align="center"><font color="#FFFFFF" size="3" face="MS Sans Serif, Tahoma, sans-serif"><strong>วันที่เขียน</strong></font></div></td>
                <td width="7%"><div align="center"><font color="#FFFFFF"><strong><font size="3" face="MS Sans Serif, Tahoma, sans-serif">แสดง</font></strong></font></div></td>
                <td width="11%" nowrap> <div align="center"><font color="#FFFFFF"><strong><font size="3" face="MS Sans Serif, Tahoma, sans-serif">คำสั่ง</font></strong></font></div></td>
              </tr>
              <?
  		while($data=mysql_fetch_array($result)) {
			$id=$data["ID"]; 
			$section=$data["Section"]; 
		
			if($section == 1) {
				$type_article ="จักษุแพทย์วิชาการ ";
			}elseif ($section == 2) {
				$type_article ="ข่าวประชาสัมพันธ์ ";
			}elseif ($section == 3) {
				$type_article ="ข่าวการแพทย์อื่นๆ ";
			}elseif ($section == 4) {
				$type_article ="สรุปรายงานการประชุม";
			}elseif ($section == 5) {
				$type_article ="จดหมายถึงสมาชิก";
			}
	
	
 	 ?>
              <tr> 
                <td height="25" bgcolor="#F1F3F5" class="naomaltext"> <div align="center"> 
                    <font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
                    <?  echo  sprintf("%04d",$id); ?>
                    </font></div></td>
                <td bgcolor="#F1F3F5" class="naomaltext"> <font size="2" face="MS Sans Serif, Tahoma, sans-serif">&nbsp; 
                  <a  class ="3a" href="javascript:void(window.open('preview.php?id=<?php echo "$id";  ?>','','scrollbars=yes,width=480,height=480,top=0,left=0'))"><?php echo "$data[Title]" ; ?></a>
                  </font></td>
                <td bgcolor="#F1F3F5" class="naomaltext"> <div align="center"> 
                    <font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
                    <?  echo  $type_article ; ?>
                    </font></div></td>
                <td bgcolor="#F1F3F5" class="naomaltext"><div align="center"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
                    <?  echo  $data["Post_date"]; ?>
                    </font></div></td>
                <td bgcolor="#F1F3F5" class="naomaltext"> <div align="center"> 
                    <font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
                    <?  echo  $data["View_status"]; ?>
                    </font></div></td>
                <td bgcolor="#F1F3F5" class="naomaltext"> <div align="center"> 
                    <a href="Edit.php?id=<?   echo $id;  ?>"><img src="../images/npdbr1.gif" width="22" height="22" border="0"></a><a href=# onClick="if (confirm('คุณต้องการลบข้อมูลนี้ใช้หรือไม่?')) location.href='sql.php?id=<?  echo  $id;   ?>&command=DELETE ';"><img src="../images/OFF-Status.gif" width="24" height="22" border="0"></a> 
                  </div></td>
              </tr>
              <?  }  ?>
            </table>
            <br>
            <?php
 // แสดงจำนวนหน้า และ ลิ๊งค์ไปหน้าต่างๆ
echo "<font size='2' face='MS Sans Serif' color='00000'>หน้าที่ &nbsp;</font>" ;
for($i=1;$i<=$totalpage;$i++) {
if($i== $page) {
echo "<font size='2' face='MS Sans Serif'><b>$i</b></font>&nbsp;" ;
}
else {
echo "<a href='Frmlist.php?page=$i'><font size='2' face='MS Sans Serif'>$i</font></a>&nbsp;" ;
}
}
echo "<br><br>" ;
?>
          </td>
        </tr>
      </table></td>
  </tr>
</table>
<div align="center"><br>
  <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
  <?  include "../them/foot.php"?>
  </font> </div>
</body>
</html>
