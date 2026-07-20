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

<!--

-->

</style>



<link href="../../main.css" rel="stylesheet" type="text/css">
</head>



<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<p>&nbsp;</p><table width="780" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td valign="top" style="font-family: MS Sans Serif; font-size: 12px;"> <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr> 
          <td> <div align="right"><font size="1" class=b1> 
              <script language="javaScript">document.write("Last update ",document.lastModified);</script>
              </font></div></td>
        </tr>
      </table>
      <div align="left"> 
        <p> 
          <? 
		//////////////////////////////  ถ้าเป็นการเพิิ่่ม
				
		if($add==1) {

						if($user=="" || $pass==""  || $fname=="" || $lname=="") {
		
						echo "<meta http-equiv='refresh' content='0;URL=user.php'> ";
						exit ;
						} // จบตรวจ ค่าว่าง
						
							// ตรวจสอบ ว่า มี user นี้หรือยัง
						$sql = "SELECT * FROM admin_db WHERE user='$user' " ;
						$result = mysql_query($sql) ;
						$numrow = mysql_num_rows($result) ;
						if($numrow!=0) {
						echo "<br><b><br><center><font size='4' face='MS Sans Serif' color='red'> ---- $user  มีอยู่แล้วกรุณาเปลี่ยนใหม่ ----" ;
						echo "<meta http-equiv='refresh' content='5;URL=user.php'> ";
						exit ;
						}
			
						$idp_topic = mysql_query("INSERT INTO `admin_db` (`user`, `pass`, `fname`, `lname`) VALUES ('$user', '$pass', '$fname', '$lname')");

						if(!$idp_topic) {
						print "<script language = 'JavaScript'>\n";
						print "alert('ไม่สามารถบันทึกได้')\n";
						print "</script>\n";
						exit();
						}else{
				
						print "<script language = 'JavaScript'>\n";
						print "alert('บันทึกเรียบร้อยแล้ว')\n";
						print "</script>\n";
						}
} // จบการ เพิ่ม
				
		?>
          <br>
          ยินดีต้อนรับคุณ<strong><font size="1"> <font face="MS Sans Serif, Tahoma, sans-serif"><? print $txtuser?> 
          </font></font></strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">เข้าสู่ระบบจัดการเว็บไซด์ 
          </font></p>
        <form name="form1" method="post" action="" onSubmit="return check()">
          <table width="80%" border="0" align="center" cellpadding="2" cellspacing="1" bgcolor="#CCCCCC" style="font-family: MS Sans Serif; font-size: 12px;">
            <tr align="center" bgcolor="#996600"> 
              <td width="20%"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">ชื่อ</font></strong></td>
              <td width="21%"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">นามสกุล</font></strong></td>
              <td width="20%"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">User</font></strong></td>
              <td width="19%"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">Password</font></strong></td>
              <td width="20%"><strong><font color="#FFFFFF" size="2" face="MS Sans Serif, Tahoma, sans-serif">ลบข้อมูล</font></strong></td>
            </tr>
            <?

					$result_ = mysql_query("SELECT * FROM `admin_db` ORDER BY id");

						while($row=mysql_fetch_array($result_)) {

							$id = $row['id'];

							$fname=$row['fname'];

							$lname=$row['lname'];

							$user=$row['user'];

							$pass=$row['pass'];

							$type=$row['type'];

			?>
            <tr bgcolor="#FFFFFF"> 
              <td><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $fname?></font></div></td>
              <td><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $lname?></font></div></td>
              <td><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $user?></font></div></td>
              <td><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? print $pass?></font></div></td>
              <td><div align="center"><font size="1" face="MS Sans Serif, Tahoma, sans-serif"><? echo "<a  class=\"3a\" href=\"deletestaff.php?id=$id\">[delete]</a></td>"?> 
                  </font></div></tr>
            <? }?>
          </table>
          <br>
          <br>
          <table width="50%" border="0" align="center" cellpadding="0" cellspacing="3" style="font-family: MS Sans Serif; font-size: 12px;">
            <tr> 
              <td colspan="2"><strong>เพิ่มเจ้าหน้าที่</strong></td>
            </tr>
            <tr> 
              <td>ชื่อ</td>
              <td><input name="fname" type="text" class="phet" id="fname"></td>
            </tr>
            <tr> 
              <td>นามสกุล</td>
              <td><input name="lname" type="text" class="phet" id="lname"></td>
            </tr>
            <tr> 
              <td>Username</td>
              <td><input name="user" type="text" class="phet" id="user"></td>
            </tr>
            <tr> 
              <td>Password</td>
              <td><input name="pass" type="text" class="phet" id="pass"></td>
            </tr>
            <tr> 
              <td>&nbsp;</td>
              <td><input name="add" type="submit" class="phet" id="add" value="Submit"> &nbsp; 
                <input name="Submit2" type="reset" class="phet" value="Reset">
                <input name="add" type="hidden" id="add" value="1">
                <font size="1" face="MS Sans Serif, Tahoma, sans-serif">
                <script language="JavaScript">

function check() {
if(document.form1.fname.value=="") {
alert("กรุณากรอก [ชื่อ]") ;
document.form1.fname.focus() ;
return false ;
}else if(document.form1.lname.value=="") {
alert("กรุณากรอก [นามสกุล]") ;
document.form1.lname.focus() ;
return false ;
}else if(document.form1.user.value=="") {
alert("กรุณากรอก [username]") ;
document.form1.user.focus() ;
return false ;
}else if(document.form1.pass.value=="") {
alert("กรุณากรอก [password]") ;
document.form1.pass.focus() ;
return false ;

}
else 
return true ;
}

</script>
                </font></td>
            </tr>
          </table>
        </form>
        
      </div></td>
  </tr>
</table>

<div align="center"><br>
  <font size="1" face="MS Sans Serif, Tahoma, sans-serif"><?  include "../them/foot.php"?></font></div>
</body>

</html>

<?

		mysql_close();

?>