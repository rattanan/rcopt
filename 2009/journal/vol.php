<html>
<head>
<title>ÃÒªÇÔ·ÂÒÅÑÂ¨Ñ¡ÉØá¾·ÂìáËè§»ÃÐà·Èä·Â :: The Royal College of Ophthalmologists</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<link href="../../main.css" rel="stylesheet" type="text/css">
</head>
<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
	<?
	include("header.php"); 
	include("phpmyfunction.php");
	connectDB();
		
?>
<link href="text.css" rel="stylesheet" type="text/css">
<table width="100%" border="0" cellspacing="0" cellpadding="0" class="normaltext">
  <tr>
    <td valign="top"> 
      <?

	
	//$www = "[TEMP_WWW]";
	$journal = "Thai Journal of Ophthalmology"; //ŒçøÝ×âÓÚâÓ
	$ISSN = "0857-376X"; // ISSN
	$vol_start = "1"; 
	$vol_end = "100";
	$year_start = "1977";
	$year_end = "2030";
	
	if ($vol_command == "") {
?>
      <table width="100%" border="0" align="center" cellpadding="10" cellspacing="1" style="font-family: MS Sans Serif; font-size: 12px;">
  <tr> 
    <td valign="top" bgcolor="#F8F8F8"> <script language="JavaScript">
			function PreDelete(url) {
				if(confirm("Are you sure?")) {
					window.location=url;
				}
			}
			</script> 
      <?
				print "<script language=JavaScript>\n";
				print "function CheckTopic() {\n";
				$sql_vol = "SELECT * FROM `journal2_vol`";
				$result_vol = mysql_query($sql_vol);
						
				print "   var i_vol = new Array(";
				while($row_vol = mysql_fetch_array($result_vol)) {
					$vol_n = $row_vol['vol'];
					print "'".$vol_n."', ";
				}
				print " '0')\n";
				
				print "   var i_no = new Array(";
				$result_no = mysql_query($sql_vol);
				$num_n = mysql_num_rows($result_no) + 1;
				while($row_no = mysql_fetch_array($result_no)) {
					$no_n = $row_no['no'];
					print "'".$no_n."', ";
				}
				print " '0')\n";
				print "    for(var i=1; i<$num_n; i++) {\n";
				print "        if(form1.vol.value == i_vol[i-1] & form1.no.value == i_no[i-1]){\n";
				print "             alert('×âÓÚâÓËåÇåø ' + form1.vol.value + ' ŠÊáÊÇåø ' + form1.no.value + ' ÑåÝÒéøóÉÀâÉ€ùÝÑéÕñÕù×');\n";
				print "             form1.vol.focus(); return false;\n";
				print "         }\n";
				print "    }\n";
				print "}\n";
				print "</script>\n";
			?>
      <?
			$result_sql = mysql_query("SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC");
	?>
      <br> <table width="100%" border="0" cellspacing="1" cellpadding="2">
        <tr> 
          <td bgcolor="#EEEEEE"><font  face="MS Sans Serif" size="2" color="#000000">Volume 
            <? 
		  		while($row_vol_menu = mysql_fetch_array($result_sql)) {
					$row_menu = $row_vol_menu['vol'];
					if ($row_menu==$selvol) {
            			print "[ <strong>$row_menu</strong> ]";
					}else{
						print "[ <a href=\"vol.php?selvol=$row_menu\">$row_menu</a> ]";
					}	
				}
		  ?>
            </font></td>
        </tr>
      </table>
      <?
	  		$result_sql = mysql_query("SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC");
			$row_vol_last = mysql_fetch_array($result_sql);
			$vol_last = $row_vol_last['vol'];
			
	  		if($selvol =="") {
				$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$vol_last' ORDER BY no";
			}else{
				$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' ORDER BY no";
			}
			$result_vol = mysql_query($sql_vol);
			while($row_vol = mysql_fetch_array($result_vol)) {
				$ids_vol = $row_vol['ids'];
				$j_name = $row_vol['j_name'];
				$vol = $row_vol['vol'];
				$no = $row_vol['no'];
				$m_start = $row_vol['m_start']; 
				$m_end = $row_vol['m_end']; 
				$year = $row_vol['year']; 
				$issn = $row_vol['issn'];
	?>
      <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" style="font-family: MS Sans Serif; font-size: 12px;">
        <tr> 
          <td bgcolor="#FFFFFF"> <strong>Volume <? print $vol?> &nbsp;No. <? print $no?></strong> 
            &nbsp;<? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?><br> 
            <img src="imgs/ico_detail.gif" width="13" height="13" vspace="5" align="absmiddle"> 
            <a href="topic.php?ids=<? print $ids_vol?>">Detail</a> &nbsp; 
            <img src="imgs/ico_edit.gif" width="13" height="13" align="absmiddle"> 
            <a href="vol.php?vol_command=edit&ids=<? print $ids_vol?>"> Edit</a> 
            &nbsp;&nbsp;<img src="imgs/ico_delete.gif" width="13" height="13" align="absmiddle"> 
            <a href="JavaScript:PreDelete('journal_command.php?command=delete_journal&selvol=<? print $vol?>&selno=<? print $no?>')"> Delete</a> 
          </td>
        </tr>
      </table>
      <? }?>
      <br> <hr size="5" color="#CCCCCC"> <form name="form1" method="post" action="journal_command.php" enctype="multipart/form-data" onsubmit="return CheckTopic()">
        <table width="80%" border="0" align="center" cellpadding="10" cellspacing="1">
          <tr> 
            <td align="center" bgcolor="#FFFFFF"><strong>Add New Journal</strong><br> 
              <br> <table width="90%" border="0" align="center" cellpadding="2" cellspacing="1" style="font-family: MS Sans Serif; font-size: 12px;">
                <tr> 
                  <td>Journal</td>
                  <td><input name="j_name" type="text" id="j_name" value="<? print $journal?>" size="60"></td>
                </tr>
                <tr> 
                  <td>Volume</td>
                  <td><select name="vol" id="vol">
                      <?
					for($i=$vol_start; $i<$vol_end+1; $i++) {
						if ($vol==$i) {
							print  "<option value=$i selected>$i</option>\n";
						}else{
							print  "<option value=$i>$i</option>\n";
						}
					}
				  ?>
                    </select></td>
                </tr>
                <tr> 
                  <td>No.</td>
                  <td><select name="no" id="no">
                      <?
					for($i=1; $i<13; $i++) {
						if (($no+1)==$i) {
							print  "<option value=$i selected>$i</option>\n";
						}else{
							print  "<option value=$i>$i</option>\n";
						}
					}
				  ?>
                    </select> </td>
                </tr>
                <tr> 
                  <td>Date</td>
                  <td><select name="m_start" id="m_start">
                      <?
						for($i=1; $i<13; $i++) {
							print  "<option value=$eng_month[$i]>$eng_month[$i]</option>\n";
						}
					  ?>
                    </select>
                    - 
                    <select name="m_end" id="m_end">
                      <?
						for($i=1; $i<13; $i++) {
							if ($i==6) {
								$select="Selected";
							}else{
								$select="";
							}
							print  "<option value=$eng_month[$i]   $select>$eng_month[$i]</option>\n";
						}
					  ?>
                    </select> <select name="year">
                      <?
						$current_year = date(Y);
						for($i=$year_start; $i<$year_end+1; $i++) {
							if($i==$current_year) {
								print "<option value=$i selected>$i</option>\n";
							}else{
								print "<option value=$i>$i</option>\n";
							}
						}
					?>
                    </select> </td>
                </tr>
                <tr> 
                  <td>ISSN</td>
                  <td><input name="issn" type="text" id="issn" value="<? print $ISSN?>" size="20"></td>
                </tr>
                <tr> 
                  <td><input name="command" type="hidden" id="command" value="add_journal"></td>
                  <td><input name="add" type="submit" id="add" value="Submit"> 
                    &nbsp; <input name="clear" type="reset" id="clear" value="Reset"> 
                  </td>
                </tr>
              </table></td>
          </tr>
        </table>
      </form></td>
  </tr>
</table>
<? 
	}else if ($vol_command == "edit") {
?>
<table width="100%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#CCCCCC" style="font-family: MS Sans Serif; font-size: 12px;">
  <tr> 
    <td valign="top" bgcolor="#F8F8F8"> 
      <?
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE ids='$ids'";
			$result_vol = mysql_query($sql_vol);
			$row_vol = mysql_fetch_array($result_vol);
			$ids_vol = $row_vol['ids'];
			$j_name1 = $row_vol['j_name'];
			$vol1 = $row_vol['vol'];
			$no1 = $row_vol['no'];
			$m_start1 = $row_vol['m_start']; 
			$m_end1 = $row_vol['m_end']; 
			$year1 = $row_vol['year']; 
			$issn1 = $row_vol['issn'];
	?>
      <table width="80%" border="0" align="center" cellpadding="10" cellspacing="1">
        <tr> 
          <td align="center" bgcolor="#FFFFFF"> <form name="form1" method="post" action="journal_command.php" enctype="multipart/form-data">
              <strong>Edit Journal 
              </strong><br>
              <br>
              <table width="80%" border="0" align="center" cellpadding="2" cellspacing="1" style="font-family: MS Sans Serif; font-size: 12px;">
                <tr>
                  <td>Journal</td>
                  <td><input name="j_name" type="text" id="j_name" value="<? print $j_name1?>" size="40"></td>
                </tr>
                <tr>
                  <td>Volume</td>
                  <td><select name="vol" id="vol">
                      <?
								for($i=$vol_start; $i<$vol_end+1; $i++) {
									if($i==$vol1){
										print  "<option value=$i selected>$i</option>\n";
									}else{
										print  "<option value=$i>$i</option>\n";
									}
								}
				  			?>
                    </select></td>
                </tr>
                <tr>
                  <td>No.</td>
                  <td><select name="no" id="select2">
                      <?
								for($i=1; $i<13; $i++) {
									if($i==$no1){
										print  "<option value=$i selected>$i</option>\n";
									}else{
										print  "<option value=$i>$i</option>\n";
									}
								}
				  			?>
                    </select> </td>
                </tr>
                <tr>
                  <td>Date</td>
                  <td><select name="m_start" id="select3">
                      <?
				  				for($i=1; $i<13; $i++) {
									if($eng_month[$i]==$m_start1) {
										print  "<option value=$eng_month[$i] selected>$eng_month[$i]</option>\n";
									}else{
										print  "<option value=$eng_month[$i]>$eng_month[$i]</option>\n";
									}
								}
				  			?>
                    </select>
                    - 
                    <select name="m_end" id="select4">
                      <?
				  				for($i=1; $i<13; $i++) {
									if($eng_month[$i]==$m_end1) {
										print  "<option value=$eng_month[$i] selected>$eng_month[$i]</option>\n";
									}else{
										print  "<option value=$eng_month[$i]>$eng_month[$i]</option>\n";
									}
								}
				  		?>
                    </select> <select name="year" id="year">
                      <?
						for($i=$year_start; $i<$year_end+1; $i++) {
							if($i==$year1) {
								print "<option value=$i selected>$i</option>\n";
							}else{
								print "<option value=$i>$i</option>\n";
							}
						}
					?>
                    </select> </td>
                </tr>
                <tr>
                  <td>ISSN</td>
                  <td><input name="issn" type="text" id="issn" value="<? print $issn1?>" size="20"></td>
                </tr>
                <tr> 
                  <td><input name="command" type="hidden" id="command" value="edit_journal"> 
                    <input name="ids" type="hidden" id="ids" value="<? print $ids?>"></td>
                  <td><input name="edit" type="submit" id="edit" value="Submit"> 
                    &nbsp; <input name="clear2" type="reset" id="clear2" value="Reset"> 
                  </td>
                </tr>
              </table>
            </form></td>
        </tr>
      </table></td>
  </tr>
</table>
<? 
	}
	closeDB();
?>
</td>
  </tr>
</table>
<? 
include("footer.php"); 
?>
</html>