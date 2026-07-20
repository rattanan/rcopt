<link href="text.css" rel="stylesheet" type="text/css"> <body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="90%" border="0" cellspacing="0" cellpadding="0" class="normaltext">
        <tr>
          
    <td valign="top" width="50%"> 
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
              <br>
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
              <?
				if ($num!=0){
					while($arr=mysql_fetch_array($result)){
					$vol=substr($arr["year"],-2);
					$vol=$vol+40;
					echo "<font face='MS Sans Serif, Microsoft Sans Serif' size='1'><b><a href='journal_show.php?command=detail&year=".$arr["year"]."&nos=".$arr["nos"]."&vol=".$vol."'>vol.".$vol." No.".$arr["nos"]."</a></b></b></font><font color='#006600' face='MS Sans Serif, Microsoft Sans Serif' size='1'><b><font color='#FF9900'> Ле О.Ш. ".$arr["year"]."<br>";
					}
				}
				?>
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
