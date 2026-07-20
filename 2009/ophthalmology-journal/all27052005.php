<link href="text.css" rel="stylesheet" type="text/css"> <body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
 
<?
		include("header.php");
			include("phpmyfunction.php"); 
		connectDB();
		
		$v = array();
		$sql = "SELECT DISTINCT `vol` FROM `journal_vol` ORDER BY vol DESC";
		$result = mysql_query($sql);
		while ($arr = mysql_fetch_array($result)) {
			$v[] = $arr['vol'];
		}
		$crow = ceil(count($v)/2) ;
	?>
<table width="799" border="0" cellspacing="0" cellpadding="0" class="normaltext">
 <tr bgcolor="#FFFFFF"> 
   <td colspan="2" align="center"><p class="style9"><a href="../download/AdbeRdr70_enu_full.exe" target="_blank">หากท่านไม่สามารถอ่านไฟล์  ท่านสามารถดาวน์โหลดโปรแกรม Acrobat Reader 7.0 ได้ที่น</a>ี่ <br>     
        <br>							
        <a href="../download/AdbeRdr70_enu_full.exe" target="_blank"><IMG SRC="../images/get_adobe_reader.gif" border="0"></a>
							  <br>
   </p>
     <p class="style9">&nbsp;					        </p></td>

</tr>
  <tr>
          
    <td valign="top" width="50%"> <table width="86%" border="0" cellspacing="1" cellpadding="3" class="normaltext" align="center">
        <? for ($i=0; $i<$crow; $i++) {?>
        <tr bgcolor="#EEEEEE"> 
          <td><strong><img src="book%5B1%5D.gif" width="11" height="15"> Volume 
            <? print $v[$i]?></strong></td>
        </tr>
        <?
  		$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$v[$i]' ORDER BY no";
		$result_vol = mysql_query($sql_vol);
		while ($arr_vol = mysql_fetch_array($result_vol)) {
			$no = $arr_vol['no'];
			$m_start = $arr_vol['m_start']; 
			$m_end = $arr_vol['m_end']; 
			$year = $arr_vol['year']; 				
  ?>
        <tr> 
          <td><a href="index.php?command=topic&selvol=<? print $v[$i]?>&selno=<? print $no?>">No. 
            <? print $no?></a>&nbsp; <? print $m_start." - ".$m_end." &nbsp;".$year?> 
          </td>
        </tr>
        <? }?>
        <tr> 
          <td height="10"></td>
        </tr>
        <? }?>
      </table></td>
          
    <td valign="top" width="50%"> <table width="87%" border="0" cellspacing="1" cellpadding="3" class="normaltext" align="center">
        <? for ($i=$crow; $i<count($v); $i++) {?>
        <tr bgcolor="#EEEEEE"> 
          <td><strong><img src="book%5B1%5D.gif" width="11" height="15"> Volume 
            <? print $v[$i]?></strong></td>
        </tr>
        <?
			$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$v[$i]' ORDER BY no";
			$result_vol = mysql_query($sql_vol);
			while ($arr_vol = mysql_fetch_array($result_vol)) {
				$no = $arr_vol['no'];
				$m_start = $arr_vol['m_start']; 
				$m_end = $arr_vol['m_end']; 
				$year = $arr_vol['year']; 				
	  ?>
        <tr> 
          <td><a href="index.php?command=topic&selvol=<? print $v[$i]?>&selno=<? print $no?>">No. 
            <? print $no?></a>&nbsp;<? print $m_start." - ".$m_end." &nbsp;".$year?> 
          </td>
        </tr>
        <? }?>
        <tr> 
          <td height="10"></td>
        </tr>
        <? }?>
      </table></td>
  </tr>
</table> 
<br>
<TABLE WIDTH=799 BORDER=0 align="left" CELLPADDING=0 CELLSPACING=1 class="normal">
  <TR> 
    <TD height="25" align="center" valign="top" bgcolor="#F5F5F5">  
      <a href="#">Home</a> | <a href="current.php">Current Issue</a> | <a href="all.php">Past 
      Issue</a> |<br> <br> <span class="copyright">&copy;Copyrigh <a href="http://www.worldmedic.com/copyrightnotice.htm" target="_blank">The 
      Royal College of Ophthalmologists of Thailand</a>.All Rights Reserved. 1998-2005&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src="../images/tmm2.jpg" width="78" height="22" align="absmiddle"></TD>
  </TR>
</TABLE>
