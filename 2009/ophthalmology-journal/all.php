<%@LANGUAGE="JAVASCRIPT" CODEPAGE="874"%>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">

<html><!-- InstanceBegin template="/Templates/template_journal_01.dwt" codeOutsideHTMLIsLocked="false" -->

<head>

<!-- InstanceBeginEditable name="doctitle" -->

<title>:: วารสารจักษุสาธารณสุข Thai Journal of Public Health Ophthalmology</title>

<!-- InstanceEndEditable -->

<meta http-equiv="Content-Type" content="text/html; charset=windows-874">

<!-- InstanceBeginEditable name="head" -->

<link href="../Templates/format.css" rel="stylesheet" type="text/css">

<!-- InstanceEndEditable --><script language="JavaScript" type="text/JavaScript">

<!--

function MM_swapImgRestore() { //v3.0

  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;

}



function MM_preloadImages() { //v3.0

  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();

    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)

    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}

}



function MM_findObj(n, d) { //v4.01

  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {

    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}

  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];

  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);

  if(!x && d.getElementById) x=d.getElementById(n); return x;

}



function MM_swapImage() { //v3.0

  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)

   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}

}

//-->

</script>

<link href="format.css" rel="stylesheet" type="text/css">

</head>



<body leftmargin="0" topmargin="0" bottommargin="0" onLoad="MM_preloadImages('../images/rollover_navi02.jpg','../images/rollover_navi03.jpg','../images/rollover_navi04.jpg','../images/rollover_navi05.jpg')">

<table width="780" border="0" cellpadding="0" cellspacing="0">

  <tr>

    <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">

      <tr>

        <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">

          <tr>

            <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">

              <tr>

                <td><img src="../images/head01.jpg" width="104" height="115"><img src="../images/head02.jpg" width="100" height="115"><img src="../images/head03.jpg" width="96" height="115"><img src="../images/head04.jpg" width="96" height="115"><img src="../images/head05.jpg" width="96" height="115"><img src="../images/head06.jpg" width="97" height="115"><img src="../images/head07.jpg" width="191" height="115"></td>

              </tr>

            </table></td>

          </tr>

          <tr>

            <td><table width="100%"  border="0" cellspacing="0" cellpadding="0">

              <tr>

                <td><img src="../images/navi01.jpg" width="204" height="33"><a href="current.php" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image9','','../images/rollover_navi02.jpg',1)"><img src="../images/navi02.jpg" name="Image9" width="87" height="33" border="0"></a><img src="../images/navi_b_01.jpg" width="9" height="33"><a href="all.php" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image11','','../images/rollover_navi03.jpg',1)"><img src="../images/navi03.jpg" name="Image11" width="87" height="33" border="0"></a><img src="../images/navi_b_01.jpg" width="9" height="33"><a href="../journal/issn.html" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image13','','../images/rollover_navi04.jpg',1)"><img src="../images/navi04.jpg" name="Image13" width="87" height="33" border="0"></a><img src="../images/navi_b_01.jpg" width="9" height="33"><a href="../journal/index.html" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image15','','../images/rollover_navi05.jpg',1)"><img src="../images/navi05.jpg" name="Image15" width="97" height="33" border="0"></a><img src="../images/navi_b_02.jpg" width="191" height="33"></td>

              </tr>

            </table></td>

          </tr>

          <tr>

            <td><table width="100%"  border="0" cellspacing="0" cellpadding="5">

              <tr>

                <td><!-- InstanceBeginEditable name="EditRegion3" -->

 

<?

//		include("header.php");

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

<table width="100%" border="0" cellspacing="0" cellpadding="0" class="normaltext">

 <tr bgcolor="#FFFFFF"> 

   <td colspan="2" align="center"><p class="style9"><span class="detail"><a href="../download/AdbeRdr70_enu_full.exe" target="_blank">หากท่านไม่สามารถอ่านไฟล์  ท่านสามารถดาวน์โหลดโปรแกรม Acrobat Reader 7.0 ได้ที่นี่ </a></span><br>     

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

          <td class="detail"><strong><img src="book%5B1%5D.gif" width="11" height="15"> Volume 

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

          <td class="detail"><a href="current.php?command=topic&selvol=<? print $v[$i]?>&selno=<? print $no?>">No. 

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

          <td class="detail"><strong><img src="book%5B1%5D.gif" width="11" height="15"> Volume 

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

          <td class="detail"><a href="current.php?command=topic&selvol=<? print $v[$i]?>&selno=<? print $no?>">No. 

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

                <!-- InstanceEndEditable --></td>

              </tr>

            </table></td>

          </tr>

          <tr>

            <td height="43" valign="middle" background="../images/head_bottom.jpg"><div align="center" class="footer">&copy; Copyrigh <a href="http://www.worldmedic.com/copyrightnotice.htm" class="footer_link">The Royal College of Ophthalmologists of Thailand</a>. All Rights Reserved. 1998-2005 <a href="http://www.worldmedic.com"><img src="../images/head_wmd.jpg" width="67" height="20" border="0"></a></div></td>

          </tr>

        </table></td>

      </tr>

    </table></td>

  </tr>

</table>

</body>

<!-- InstanceEnd --></html>

