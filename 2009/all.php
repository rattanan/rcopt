<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874" />
<title>ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย :: The Royal College of Ophthalmologists</title>
<style type="text/css">
<!--
body {
background-image: url(images/back-cc.gif);
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>
<link href="css/rcrt.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
}
a:link {
	color: #993300;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #666666;
}
a:hover {
	text-decoration: none;
	color: #FF0000;
}
a:active {
	text-decoration: none;
	color: #CCCCCC;
}
-->
</style>

<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>
<link href="css/rcrt.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style22 {color: #990000;
	font-weight: bold;
}
.style23 {color: #330099;
	font-weight: bold;
}
body,td,th {
	color: #993300;
}
.style27 {color: #330099}
-->
</style>
</head bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" bgproperties="fixed">
<body>
<table width="1003" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td width="1003" align="left"  style="background-position:center; background-repeat:repeat-y;"><table width="953" border="0" align="center" cellpadding="0" cellspacing="0">
      <tr>
        <td><table width="953" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
          <tr>
            <td><? include("head.php");?></td>
              </tr>
        </table></td>
        </tr>
    </table>
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td height="1"> </td>
        </tr>
      </table>
      <table width="953" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
        <tr>
          <td width="170" align="left" valign="top"><table width="170" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="170" height="9" align="left" valign="top"><? include("left.php");?></td>
            </tr>
            <tr>
              <td height="9" align="left" valign="top">&nbsp;</td>
            </tr>
            <tr>
              <td height="9" align="left" valign="top">&nbsp;</td>
            </tr>
            <tr>
              <td height="9" align="left" valign="top">&nbsp;</td>
            </tr>
            <tr>
              <td height="9" align="left" valign="top">&nbsp;</td>
            </tr>
          </table></td>
          <td width="800" align="center" valign="top"><table width="750" border="0" align="center" cellpadding="0" cellspacing="0">
              <tr>
                <td width="800"><img src="tem_images/textmenu_10.gif" width="617" height="46" /></td>
              </tr>
              <tr>
                <td width="698"><table width="100%" border="0" align="right" cellpadding="0" cellspacing="0">
                    <tr>
                      <td height="1" colspan="3" bgcolor="#E6E6E6"></td>
                    </tr>
                    <tr>
                      <td height="44" valign="top" background="tem_images/main3_81.jpg">&nbsp;</td>
                      <td height="44" align="left" valign="top"  style="padding-top:15px; padding-bottom:15px;"><table width="100%" border="0" align="right" cellpadding="0" cellspacing="0">
                        <tr>
                          <td height="1" colspan="3" bgcolor="#E6E6E6"></td>
                        </tr>
                        <tr>
                          <td height="44" valign="top" background="tem_images/main3_81.jpg">&nbsp;</td>
                          <td height="44" valign="top"  style="padding-top:15px; padding-bottom:15px;"><? //include("ohthalmology-journal\all.php");?>
                              <?
			include("phpmyfunction.php"); 
		connectDB();
		
		$v = array();
		$sql = "SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC";
		$result = mysql_query($sql);
		while ($arr = mysql_fetch_array($result)) {
			$v[] = $arr['vol'];
		}
		$crow = ceil(count($v)/2) ;
	?>
                          </td>
                          <td valign="top" background="tem_images/main3_82.jpg">&nbsp;</td>
                        </tr>
                        <tr>
                          <td width="10" height="12" valign="top" background="tem_images/main3_81.jpg"><img src="tem_images/main3_81.jpg" width="10" height="15" /></td>
                          <td width="800" height="50" valign="top"  style="padding-top:15px; padding-bottom:15px;"><table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" class="normaltext">
                              <tr bgcolor="#FFFFFF">
                                <td colspan="2" align="center"><p class="style9"><span class="detail"><a href="../download/AdbeRdr70_enu_full.exe" target="_blank">หากท่านไม่สามารถอ่านไฟล์  ท่านสามารถดาวน์โหลดโปรแกรม Acrobat Reader 7.0 ได้ที่น</a>ี่ </span><br />
                                        <br />
                                        <a href="../download/AdbeRdr70_enu_full.exe" target="_blank"><img src="../images/get_adobe_reader.gif" border="0" /></a> <br />
                                  </p>
                                    <p class="style9">&nbsp; </p></td>
                              </tr>
                              <tr>
                                <td valign="top" width="50%"><table width="86%" border="0" cellspacing="1" cellpadding="3" class="normaltext" align="center">
                                    <? for ($i=0; $i<$crow; $i++) {?>
                                    <tr bgcolor="#EEEEEE">
                                      <td class="detail"><strong><img src="book.gif" width="11" height="15" /> Volume <? print $v[$i]?></strong></td>
                                    </tr>
                                    <?
  		$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$v[$i]' ORDER BY no";
		$result_vol = mysql_query($sql_vol);
		while ($arr_vol = mysql_fetch_array($result_vol)) {
			$no = $arr_vol['no'];
			$m_start = $arr_vol['m_start']; 
			$m_end = $arr_vol['m_end']; 
			$year = $arr_vol['year']; 				
  ?>
                                    <tr>
                                      <td class="detail"><a href="journal/index.php?command=topic&amp;selvol=<? print $v[$i]?>&amp;selno=<? print $no?>">No. <? print $no?></a>&nbsp; <? print $m_start." - ".$m_end." &nbsp;".$year?> </td>
                                    </tr>
                                    <? }?>
                                    <tr>
                                      <td height="10"></td>
                                    </tr>
                                    <? }?>
                                </table></td>
                                <td valign="top" width="50%"><table width="87%" border="0" cellspacing="1" cellpadding="3" class="normaltext" align="center">
                                    <? for ($i=$crow; $i<count($v); $i++) {?>
                                    <tr bgcolor="#EEEEEE">
                                      <td class="detail"><strong><img src="book.gif" width="11" height="15" /> Volume <? print $v[$i]?></strong></td>
                                    </tr>
                                    <?
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$v[$i]' ORDER BY no";
			$result_vol = mysql_query($sql_vol);
			while ($arr_vol = mysql_fetch_array($result_vol)) {
				$no = $arr_vol['no'];
				$m_start = $arr_vol['m_start']; 
				$m_end = $arr_vol['m_end']; 
				$year = $arr_vol['year']; 				
	  ?>
                                    <tr>
                                      <td class="detail"><a href="journal/index.php?command=topic&amp;selvol=<? print $v[$i]?>&amp;selno=<? print $no?>">No. <? print $no?></a>&nbsp;<? print $m_start." - ".$m_end." &nbsp;".$year?> </td>
                                    </tr>
                                    <? }?>
                                    <tr>
                                      <td height="10"></td>
                                    </tr>
                                    <? }?>
                                </table></td>
                              </tr>
                          </table></td>
                          <td width="10" valign="top" background="tem_images/main3_82.jpg"><img src="tem_images/main3_82.jpg" width="10" height="15" /></td>
                        </tr>
                        <tr>
                          <td><img src="tem_images/main3_80.jpg" width="10" height="10" /></td>
                          <td background="tem_images/main3_80-04.jpg"><img src="tem_images/main3_80-04.jpg" width="10" height="10" /></td>
                          <td><img src="tem_images/main3_80-05.jpg" width="10" height="10" /></td>
                        </tr>
                      </table></td>
                      <td valign="top" background="tem_images/main3_82.jpg">&nbsp;</td>
                    </tr>
                    <tr>
                      <td width="10" height="12" valign="top" background="tem_images/main3_81.jpg"><img src="tem_images/main3_81.jpg" width="10" height="15" /></td>
                      <td width="800" height="50" valign="top"  style="padding-top:15px; padding-bottom:15px;"><p>&nbsp;</p></td>
                      <td width="10" valign="top" background="tem_images/main3_82.jpg"><img src="tem_images/main3_82.jpg" width="10" height="15" /></td>
                    </tr>
                    <tr>
                      <td><img src="tem_images/main3_80.jpg" width="10" height="10" /></td>
                      <td background="tem_images/main3_80-04.jpg"><img src="tem_images/main3_80-04.jpg" width="10" height="10" /></td>
                      <td><img src="tem_images/main3_80-05.jpg" width="10" height="10" /></td>
                    </tr>
                </table></td>
              </tr>
              <tr>
                <td height="12" valign="top">&nbsp;</td>
              </tr>
            </table>          </td>
        </tr>
        <tr>
          <td colspan="2" align="left" valign="top"><? include("foot.php");?></td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
