<? 
include("header.php"); 
?>
      <table width="90%" border="0" cellspacing="0" cellpadding="0" class="normaltext">
        <tr>
          <td valign="top" width="50%"> 
            <?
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
            <table width="95%" border="0" cellspacing="1" cellpadding="3" class="normaltext" align="center">
              <? for ($i=0; $i<$crow; $i++) {?>
              <tr bgcolor="#EEEEEE"> 
          <td><strong>Volume <? print $v[$i]?></strong></td>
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
      </table>
          </td>
          <td valign="top" width="50%">
            <table width="95%" border="0" cellspacing="1" cellpadding="3" class="normaltext" align="center">
              <? for ($i=$crow; $i<count($v); $i++) {?>
              <tr bgcolor="#EEEEEE"> 
          <td><strong>Volume <? print $v[$i]?></strong></td>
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
<? 
include("footer.php"); 
?>
