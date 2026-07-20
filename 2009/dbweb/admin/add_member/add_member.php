<?
session_start();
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
		//////////////////////////////  ถ้าเป็นการเพิ่ม
				
		if($add==1) {

						if($user=="" || $pass1==""  || $fname=="" || $lname=="" ) {
						
						echo "<br><br><center><font size='3' face='MS Sans Serif' color='red' ><b> --- กรุณากรอกข้อมูลให้ครบ ---</b></font>" ;
						echo "<meta http-equiv='refresh' content='5;URL=add_member.php'> ";
						exit ;
						} // จบตรวจ ค่าว่าง
						
						$fname=trim($fname);
						$lname=trim($lname);
						$user=trim($user);
						$pass1=trim($pass1) ;
												
						if(!ereg("^[a-zA-Z0-9_]{4,16}$",$user)){
						echo "<br><br><center><font size='3' face='MS Sans Serif' color='red' ><b> $user ไม่อยู่ในรูปแบบที่กำหนดคือ 4-16 ตัวอักษร (a-z,A-Z,0-9,_)</b></font>" ;
						echo "<meta http-equiv='refresh' content='5;URL=add_member.php'> ";
						exit;
						}
	// ตรวจสอบ ว่า มี user นี้ ในฐานข้อมูล qmail  และตาราง prouser หรือยัง
						$dbhost = '203.121.182.153';
						$dbuser= 'rcopt';
						$dbpass = 'admin';
						$dbname = 'qmail';

						@mysql_connect($dbhost,$dbuser,$dbpass) or  die("connect QMAIL errorAAAAAAA");
						mysql_select_db($dbname);  

						$dom_="rcopt.org";
						$sql1 = "SELECT * FROM  `prouser` WHERE  id='$user' AND mbox='$dom_'";
						$result1= mysql_query($sql1) ;
						$numrow1 = mysql_num_rows($result1) ;
						if($numrow1 != 0) {
						echo "<br><b><br><center><font size='4' face='MS Sans Serif' color='red'> ---- $user  มีอยู่แล้วในฐานข้อมูล EMAIL   ----" ;
						echo "<meta http-equiv='refresh' content='5;URL=add_member.php'> ";
						exit ;
						}
					// ถ้าไม่ซ้ำ ก็เริ่มเพิ่มได้เลย	
					
						$xfname=$fname;
						$xlname=$lname;
						$id=$user;
						${$hinpass}=$pass1 ;
						
						$hintq = $xfname;
						$hinta = $xfname;
						usleep(100000); 
					$domain = "rcopt.org";
				$sql_1= "insert into prouser values('$xfname','$xlname','$address','$zipcode','$telephone','$icq_number','$sex','$month','$day','$xage','$id','$domain','${$hinpass}','$hintq','$hinta')";
				$result1= mysql_query($sql_1) ;
						
				$result = "insert into usertable values('$id','$domain',ENCRYPT('${$hinpass}'),'','65534','0','/usr/bin/false','/var/qmail/.x/$domain/$id','','','Y','5000')";	
							
					$re= mysql_query($result) or die("Err Database");
  
  				system("mkdir '/var/qmail/.x/$domain/$id'");
				exec("/var/qmail/bin/maildirmake /var/qmail/.x/$domain/$id/Maildir");
								
				if(!$re) {
						print "<script language = 'JavaScript'>\n";
						print "alert('ไม่สามารถ add E-mail ได้')\n";
						print "</script>\n";
						echo "<meta http-equiv='refresh' content='1;URL=add_member.php'> ";
						exit();
						}
						
					mysql_close();

			// ตรวจสอบ ว่า มี user นี้ ในตาราง member_full หรือยัง
						include("../config.inc.php");
						$sql = "SELECT * FROM member_full  WHERE user='$user' " ;
						$result = mysql_query($sql) ;
						$numrow = mysql_num_rows($result) ;
						if($numrow!=0) {
						echo "<br><b><br><center><font size='4' face='MS Sans Serif' color='red'> ---- $user  มีอยู่แล้วกรุณาเปลี่ยนใหม่ ----" ;
						echo "<meta http-equiv='refresh' content='5;URL=add_member.php'> ";
						exit ;
						}
						
							
						$signup = (date("Y") + 543) . date("-m-d G:i:s");	

						$idp_to = mysql_query("INSERT INTO `member_full` (`user`, `password` , `title`, `fname_th`, `lname_th` , `home_email`, `signup`  , `status`) VALUES ('$user', '$pass1','$tname', '$fname', '$lname','$email','$signup','Y')")  or die("Err Database") ;
	
						if(!$idp_to) {
						print "<script language = 'JavaScript'>\n";
						print "alert('ไม่สามารถเพิ่มสมาชิกได้')\n";
						print "</script>\n";
						exit();
						}else{
				
						print "<script language = 'JavaScript'>\n";
						print "alert('เพิ่มสมาชิกเข้าสู่ระบบเรียบร้อยแล้ว')\n";
						print "</script>\n";
						}
} // จบการ เพิ่ม
				
		?>
        </p>
        <form action="" method="post" name="form1" id="form1"  onSubmit="return check()">
          <table width="75%" border="0" align="center" cellpadding="0" cellspacing="3" style="font-family: MS Sans Serif; font-size: 12px;">
            <tr bgcolor="#000000"> 
              <td height="32" colspan="2"><div align="center"><strong><font color="#FFFFFF" size="3">เพิ่มสมาชิก 
                  </font></strong></div></td>
            </tr>
            <tr valign="middle"> 
              <td bgcolor="#F4F5F7"><strong>Username</strong></td>
              <td><input name="user" type="text" class="phet" id="user"> <font color="#FF0000" size="1"><strong>@rcopt.org</strong> 
                *</font> <font color="#FF0000" size="1">(a-z,A-Z,0-9,_) เท่านั้น 
                (4-16) ตัวอักษร </font></td>
            </tr>
            <tr valign="middle"> 
              <td bgcolor="#F4F5F7"><strong>Password</strong></td>
              <td><input name="pass1" type="text" class="phet" id="pass1"> <font color="#FF0000" size="1">*</font></td>
            </tr>
            <tr valign="middle"> 
              <td bgcolor="#F4F5F7"><font size="1"><strong>Confirm password</strong></font></td>
              <td><input name="pass2" type="text" class="phet" id="pass2"> <font color="#FF0000" size="1">*</font> 
              </td>
            </tr>
            <tr valign="middle"> 
              <td width="21%" bgcolor="#F4F5F7"><strong>คำนำหน้า</strong></td>
              <td><input name="tname" type="text" class="phet" id="tname"> <font color="#FF0000" size="1">*</font></td>
            </tr>
            <tr valign="middle"> 
              <td bgcolor="#F4F5F7"><strong>ชื่อ (ไทย)</strong></td>
              <td><input name="fname" type="text" class="phet" id="fname"> <font color="#FF0000" size="1">*</font></td>
            </tr>
            <tr valign="middle"> 
              <td bgcolor="#F4F5F7"><strong>นามสกุล (ไทย)</strong></td>
              <td><input name="lname" type="text" class="phet" id="lname2"> <font color="#FF0000" size="1">*</font></td>
            </tr>
            <tr valign="middle"> 
              <td bgcolor="#F4F5F7"><strong>E-mail (อื่นๆ)</strong></td>
              <td><input name="email" type="text" class="phet" id="email">
                <font color="#FF0000" size="1"> ที่ใช้ในการติดต่อกลับ</font></td>
            </tr>
            <tr valign="middle"> 
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr valign="middle"> 
              <td>&nbsp;</td>
              <td><input name="add" type="submit" class="phet" id="add" value="Submit"> 
                &nbsp; <input name="Submit2" type="reset" class="phet" value="Reset"> 
                <input name="add" type="hidden" id="add" value="1"> <font size="1">&nbsp; 
                <script language="JavaScript">

function check() {
if(document.form1.tname.value=="") {
alert("กรุณากรอก [คำนำหน้า]") ;
document.form1.tname.focus() ;
return false ;
}else if(document.form1.fname.value=="") {
alert("กรุณากรอก [ชื่อ]") ;
document.form1.fname.focus() ;
return false ;
}else if(document.form1.lname.value=="") {
alert("กรุณากรอก [นามสกุล]") ;
document.form1.lname.focus() ;
return false ;
}else if(document.form1.user.value=="") {
alert("กรุณากรอก [user]") ;
document.form1.user.focus() ;
return false ;
}else if(document.form1.pass1.value=="") {
alert("กรุณากรอก [password]") ;
document.form1.pass1.focus() ;
return false ;
}else if(document.form1.pass1.value != document.form1.pass2.value) {
alert("กรุณายืนยันรหัสผ่านให้ถูกต้อง") ;
document.form1.pass1.focus() ;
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
  <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
  <? include "../them/foot.php";?>
  </font> </div>
</body>

</html>
