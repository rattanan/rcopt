<?

session_start();
include("../config.inc.php");
include("../them/head.php");

if ( $_REQUEST["action"] == "delete" ) {
	$sql_del = "DELETE FROM member_full WHERE id = '{$_REQUEST['del_id']}' ";
	$res_del = mysql_query( $sql_del );
	if ( $res_del ) {
		$msg_result = "ลบข้อมูลเรียบร้อย";
	} else {
		$msg_result = "ไม่สามารถลบข้อมูลได้";
	}
}
?>

<html>

<head>

<title></title>

<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<?php
if ( $msg_result != "" )
	echo "<script> alert(\"{$msg_result}\"); </script>";
?>
<style type="text/css">

<!--

-->

</style>



</head>



<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<p>&nbsp;</p>
<table width="938" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td valign="top" style="font-family: MS Sans Serif; font-size: 12px;"> <font size="5" face="MS Sans Serif, Tahoma, sans-serif"> 
      <?php 

if($from==""){
		$from="fname_th";
}

$check_num = mysql_query("SELECT * FROM `member_full`  WHERE status='Y'  && $from LIKE '%$key%'  ORDER BY id DESC") or die("Can not SELECT DATABASE");
$num_all = mysql_num_rows($check_num) ;

if($num_all == "0")	{	
		echo "<br><b><br><center><font size='4' face='MS Sans Serif' color='red'>ไม่พบสมาชิก<br> " ;
		echo "<br><br><input type='button' value='กลับไป ' onclick='history.back();'></center>" ;
		exit() ;
	}

// จำนวน pagesize 
$event_num_show = 30;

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

$result_ = mysql_query("SELECT  *  FROM  member_full   WHERE status='Y'  &&  $from LIKE '%$key%'  ORDER BY  id   DESC LIMIT $start ,$event_num_show ") or die ("Can not SELECT DATABASE") ;
		
?>
      </font> <font size="5" face="MS Sans Serif, Tahoma, sans-serif">&nbsp; </font> 
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr> 
          <td width="36%">&nbsp;</td>
          <td colspan="2"><form name="form2" method="get" action="">
              <div align="right"><font size="2" face="MS Sans Serif, Tahoma, sans-serif"><strong>ค้นหาจาก</strong> 
                </font> 
                <select  id=select name=from>
                  <option value="fname_en"  <?php if($from=="fname_en"){ echo "selected" ; } ?>>ชื่อ(อังกฤษ)</option>
                  <option value="lname_en" <?php if($from=="lname_en"){ echo "selected" ; } ?>>นามสกุล(อังกฤษ)</option>
                  <option value="fname_th"  <?php if($from=="fname_th"){ echo "selected" ; } ?>>ชื่อ(ไทย)</option>
                  <option value="lname_th" <?php if($from=="lname_th"){ echo "selected" ; } ?>>นามสกุล(ไทย)</option>
                  <option value="work_hot" <?php if($from=="work_hot"){ echo "selected" ; } ?>>โรงพยาบาลหรือคลินิกที่ทำงาน</option>
                  <option value="work_pro" <?php if($from=="work_pro"){ echo "selected" ; } ?>>จังหวัดที่ทำงาน</option>
                </select>
                &nbsp; 
                <input name=key 

                        id=key value="<?   echo "$key";   ?>" size="20">
                <input type="submit" name="Submit" value="ค้นหา">
                <br>
                <hr size="1" color="#009933">
              </div>
            </form></td>
          <td>&nbsp;</td>
        </tr>
        <tr> 
          <td colspan="2"> <div align="right"><font color="#0000FF" size="3" face="MS Sans Serif, Tahoma, sans-serif"><strong><font size="4">สมาชิก 
              </font><font color="#000000" size="4" face="MS Sans Serif, Tahoma, sans-serif"></font> 
              <font size="4">ทั้งหมด</font></strong></font><font size="4" face="MS Sans Serif, Tahoma, sans-serif"> 
              <strong> <? print  $num_all?> <font color="#0000FF">คน</font></strong></font></div>
            <div align="right"><font size="1" class=b1> </font></div></td>
          <td width="26%"><div align="right"><font size="1" class=b1> 
              <script language="javaScript">document.write("Last update ",document.lastModified);</script>
              </font></div></td>
          <td width="7%">&nbsp;</td>
        </tr>
      </table>
      <div align="left"> <br>
        <form name="form1" method="post" action="">
          <table width="81%" border="0" align="center" cellpadding="2" cellspacing="1" bgcolor="#CCCCCC" style="font-family: MS Sans Serif; font-size: 12px;">
            <tr align="center" valign="middle"> 
              <td width="4%" height="28" rowspan="2" bgcolor="#000000"><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif"><strong>ลำดับ</strong></font></td>
              <td width="7%" rowspan="2" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">คำนำหน้า</font></strong></td>
              <td width="8%" rowspan="2" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">ชื่อ</font></strong></td>
              <td width="17%" rowspan="2" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">นามสกุล</font></strong></td>
              <td width="12%" rowspan="2" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">User</font></strong></td>
              <td width="13%" rowspan="2" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">Password</font></strong></td>
              <td width="11%" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">เข้าสู่ระบบ</font></strong></td>
              <td width="11%" rowspan="2" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">รายละเอียด</font></strong></td>
              <td width="11%" rowspan="2" bgcolor="#000000"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">ลบข้อมูล</font></strong></td>
            </tr>
            <tr align="center" valign="middle"> 
              <td bgcolor="#000000"><strong><font color="#FFFFFF" size="1" face="MS Sans Serif, Tahoma, sans-serif">(ครั้ง)</font></strong></td>
            </tr>
            <?
					$i=$start+1;
					while($row=mysql_fetch_array($result_)) {

							$id = $row['id'];
							$user=$row['user'];
							$password=$row['password'];
							$tname=$row['title'];
							$fname=$row['fname_th'];
							$lname=$row['lname_th'];
							$email=$row['home_email'];
							$num_login=$row['hit'];
							$post_status=$row['post_status'];
							$status=$row['status'];
						
							$command="<a  class=\"3a\" href=\"javascript:void(window.open('detail_member.php?id=$id','','scrollbars=yes,width=600,height=640,top=0,left=0'))\"><strong>[แสดง/แก้ไข]</strong></a>";
							
							$cmd_del = "<a  class='3a' href='old_member.php?action=delete&del_id={$id}' ><strong>ลบข้อมูล</strong></a>";
			?>
            <tr> 
              <td height="26" bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $i?></font></div></td>
              <td bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $tname?></font></div></td>
              <td bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $fname?></font></div></td>
              <td bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $lname?></font></div></td>
              <td bgcolor="#F0F3E4"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><strong><? print $user?></strong></font></div></td>
              <td bgcolor="#F3FBFC"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $password?></font></div></td>
              <td bgcolor="#F3FBFC"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $num_login?> 
                  </font></div></td>
              <td bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? echo "$command"?> 
                  </font></div>              
              <td bgcolor="#FFFFFF"><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><?=$cmd_del?></font></div>     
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
          <?php
 // แสดงจำนวนหน้า และ ลิ๊งค์ไปหน้าต่างๆ
echo "<font size='2' face='MS Sans Serif' color='00000'>หน้าที่ &nbsp;</font>" ;
for($i=1;$i<=$totalpage;$i++) {
if($i== $page) {
echo "<font size='2' face='MS Sans Serif'><b>$i</b></font>&nbsp;" ;
}
else {
echo "<a href='old_member.php?from=$from&key=$key&page=$i'><font size='2' face='MS Sans Serif'>$i</font></a>&nbsp;" ;
}
}
echo "<br><br>" ;
?>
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