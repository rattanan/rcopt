

	  <?
		include("../config.inc.php");  
	
		$sql = "delete  from member_full where id='$id' ";
		$dbquery = mysql_db_query($dbname,$sql);
		print "<script language = 'JavaScript'>\n";
		print "alert('ลบข้อมูลเรียบร้อยแล้ว')\n";
		print "</script>\n";

	print  "<meta http-equiv=\"refresh\" content=\"0;url=confirm_member.php\">";
	mysql_close();
	?>