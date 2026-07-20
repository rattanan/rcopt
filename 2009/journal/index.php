<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874" />
<title>ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย :: The Royal College of Ophthalmologists</title>
<style type="text/css">
<!--
body {
background-image: url(../../../Documents and Settings/worldmedic/Desktop/images/back-cc.gif);
	margin-left: 0px;
	margin-top: 0px;
	margin-right: 0px;
	margin-bottom: 0px;
}
-->
</style>
<link href="../../../Documents and Settings/worldmedic/rcrt/css/rcrt.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
}
a:link {
	color: #666666;
	text-decoration: none;
}
a:visited {
	text-decoration: none;
	color: #666666;
}
a:hover {
	text-decoration: underline;
}
a:active {
	text-decoration: none;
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
<link href="../../../Documents and Settings/worldmedic/Desktop/css/rcrt.css" rel="stylesheet" type="text/css" />
</head>
<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" bgproperties="fixed">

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
          <td width="170" align="left" valign="top"><?
include("phpmyfunction.php");

	
	connectDB();
	$select_label = array("All word", "Keyword","Topic", "Author", "Abstract", "Content");

	$select_value = array("all", "keyword","topic", "author", "abstract", "full");

$command = $_GET['command'];
	$vol = $_GET['vol'];
	$sel_vol = $_GET['sel_vol'];
	if ($command == "") {

?>
<?
		$row_vol_last = mysql_fetch_array($result_vol_last);

			$vol_last = $row_vol_last['vol'];
			
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$vol_last' ORDER BY no DESC";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

			$m_start = $row_vol['m_start']; 

			$m_end = $row_vol['m_end']; 

			$year = $row_vol['year']; 

			$issn = $row_vol['issn'];

		?>
		&nbsp;</td>
          
              <tr>
                <td width="800">&nbsp;</td>
              </tr>
              <tr>
                <td width="698"><table width="100%" border="0" align="right" cellpadding="0" cellspacing="0">
                    <tr>
                      <td height="1" colspan="3" bgcolor="#E6E6E6"></td>
                    </tr>
                    <tr>
                      <td height="44" valign="top" background="../../../Documents and Settings/worldmedic/Desktop/tem_images/main3_81.jpg">&nbsp;</td>
                      <td height="44" valign="top"  style="padding-top:15px; padding-bottom:15px;">
<link href="text.css" rel="stylesheet" type="text/css">
	<span class="detail">
      <?

//	include("phpmyfunction.php");

	//connectDB();

	

	$select_label = array("All word", "Keyword","Topic", "Author", "Abstract", "Content");

	$select_value = array("all", "keyword","topic", "author", "abstract", "full");
	
}
	if ($command == "vol") {


?>

      <?

			//$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' AND no='$selno'";
			$selvol = $_GET['selvol'];
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol'";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

			

			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC";
	
			$result_vol_menu = mysql_query($sql_vol_menu);

	?>
		&nbsp;</td>
          
              <tr>
                <td width="100%">&nbsp;</td>
              </tr>
              <tr>
                <td width="100%"><table width="100%" border="0" align="right" cellpadding="0" cellspacing="0">
                    <tr>
                      <td height="1" colspan="3" bgcolor="#E6E6E6"></td>
                    </tr>
                    <tr>
                      <td height="44" valign="top" background="../../../Documents and Settings/worldmedic/Desktop/tem_images/main3_81.jpg">&nbsp;</td>
                      <td height="44" valign="top"  style="padding-top:15px; padding-bottom:15px;">
<link href="text.css" rel="stylesheet" type="text/css">
	<span class="detail">
    </span>
	<link href="text.css" rel="stylesheet" type="text/css">


      <form name="form1" method="post" action="index.php">

                    <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">

                      <tr> 

                        <td bgcolor="#F8F8F8" class="detail">Search

                            <select name="from" id="from">
  
                            <?

                     for($i=0; $i<count($select_value); $i++) {

						print "<option value=$select_value[$i]>$select_label[$i]</option>";

					}

				?>
  
                          </select>

                            <input name="key" type="text" id="key" size="20">

                            <input name="search" type="submit" id="search" value="  Search  ">

                            <input name="command" type="hidden" id="command" value="search">

                            <input name="nat" type="hidden" id="nat" value="1">

                        </td>

          </tr>

          <tr> 

            <td bgcolor="#CCCCCC" class="detail">Volume 
              <? 

				while($row_vol_menu = mysql_fetch_array($result_vol_menu)) {
					$menu_vol = $_GET['menu_vol'];
					$selvol = $_GET['selvol'];
					$menu_vol = $row_vol_menu['vol'];

					if ($menu_vol==$selvol) {

						print " <strong>$menu_vol</strong> ";

					}else{

				  		print "[ <a href=\"index.php?command=vol&selvol=$menu_vol\">$menu_vol</a> ]";

					}	

				}

			 ?>

            </td>

          </tr>

        </table>

      </form>

      <span class="detail">
      <?

			$sql_vol_last = "SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC";

			$result_vol_last = mysql_query($sql_vol_last);

			$row_vol_last = mysql_fetch_array($result_vol_last);

			$vol_last = $row_vol_last['vol'];

			$vol_last = $_GET['selvol'];

			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$vol_last' ORDER BY no DESC";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

			$m_start = $row_vol['m_start']; 

			$m_end = $row_vol['m_end']; 

			$year = $row_vol['year']; 

			$issn = $row_vol['issn'];

		?>

      <br> 

                  </span>
      <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#E9E9E9" class="normaltext">

                    <tr> 

          <td bgcolor="#EEEEEE"> <span class="detail"><b><? print $j_name?></b><br>

            Volume <? print $vol?> No. <? print $no?> &nbsp;&nbsp;<? print  $m_start." - ".$m_end."&nbsp;&nbsp;".$year?><br>

             </span></td>

        </tr>

      </table>

      <span class="detail"><br>  

      </span>
      <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#333333" class="normaltext">

  <tr> 

    <td valign="top" bgcolor="#FFFFFF"> 

      <span class="detail">
      <?

				for ($i=0; $i<count($HEADER_ARR); $i++) {

					$header = $HEADER_ARR[$i];

					print"<b>".$He_ARR[$i]."</b>";

					//print "<strong>".$header."</strong><br>";
				//	$vol = $_GET['vol'];
				//	$no = $_GET['no'];
				//	$header = $_GET['header'];
					$sql_topic = "SELECT * FROM `journal2_topic` WHERE vol='$vol' AND no='$no' AND header='$header' ORDER BY page_start";

					$result_topic = mysql_query($sql_topic);

					while($row_topic = mysql_fetch_array($result_topic)) {

						$ids_topic  = $row_topic['ids'];

						$pagestart = $row_topic['page_start'];

						$topic = $row_topic['topic'];

						$author = str_replace("\n", '<br>', $row_topic['author']);

						$pdf = $row_topic['pdf'];

			?>

      </span>
      <table width="90%" border="0" cellspacing="1" cellpadding="3" class="normaltext">

        <tr> 

          <td> 

            <span class="detail">
            <? 

					if ($header == "Editorial Note") {

						print "<a href=\"index.php?command=note&selvol=".$vol."&selno=".$no."\">";

						print "<strong>".$author."</strong></a>";

					}else{

				?>

            <strong><a href="index.php?command=preview&selvol=<? print $vol?>&selno=<? print $no?>&selids=<? print $ids_topic?>"> 

            <? print $topic?>

            </a></strong> 

            <? }?>

            </span></td>

          <td align="right" class="detail">&nbsp; 

              <? print $pagestart?>

          </td>

        </tr>

      </table>

      <span class="detail">
      <? if ($header != "Editorial Note") { print "$author";}?>

      <?

						if ($pdf != "") {

							print "&nbsp;&nbsp;[ <a href=\"./files/".$pdf."\" target=\"_blank\">PDF</a> ]";

						}

					}

					print "<br><br>";

				}

			?>

      </span></td>

  </tr>

</table>

      <span class="detail">
      <? 

	} else if ($command == "vol") {
?>

      <?

			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC";

			$result_vol_menu = mysql_query($sql_vol_menu);

	?>

      </span>
      <form name="form1" method="post" action="index.php">

                    <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">

                      <tr> 

            

        <td bgcolor="#F8F8F8" class="detail">Search 

            <select name="from" id="from">
  
                <?

                     for($i=0; $i<count($select_value); $i++) {

						print "<option value=$select_value[$i]>$select_label[$i]</option>";

					}

				?>
  
          </select>

              <input name="key" type="text" id="key" size="20">

              <input name="search" type="submit" id="search" value="  Search  ">

              <input name="command" type="hidden" id="command" value="search">

              <input name="nat" type="hidden" id="nat" value="1">

              </td>

          </tr>

          <tr> 

            <td bgcolor="#CCCCCC" class="detail">Volume 
              <? 
					$menu_vol = $_GET['menu_vol'];
					$selvol = $_GET['selvol'];
				while($row_vol_menu = mysql_fetch_array($result_vol_menu)) {
					
					$menu_vol = $row_vol_menu['vol'];

					if ($menu_vol==$selvol) {

						print " <strong>$menu_vol</strong> ";

					}else{

				  		print "[ <a href=\"index.php?command=vol&selvol=$menu_vol\">$menu_vol</a> ]";

					}	

				}

			 ?>

            </td>

          </tr>

        </table>

      </form>

      <span class="detail">
      <?		
			$selvol = $_GET['selvol'];
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' ORDER BY no";

			$result_vol = mysql_query($sql_vol);

			while($row_vol = mysql_fetch_array($result_vol)) {

				$j_name = $row_vol['j_name'];

				$vol = $row_vol['vol'];

				$no = $row_vol['no'];

				$m_start = $row_vol['m_start']; 

				$m_end = $row_vol['m_end']; 

				$year = $row_vol['year']; 

				$issn = $row_vol['issn'];

	?>

      <br> 

                  </span>
      <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#E9E9E9" class="normaltext">

                    <tr> 

          <td bgcolor="#EEEEEE" class="detail"><b><a href="index.php?command=topic&selvol=<? print $vol?>&selno=<? print $no?>"><? print $j_name?></a></b><br>

            Volume 

                <? print $vol?>

            No. 

            <? print $no?> &nbsp;&nbsp;

            <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?></td>

        </tr>

      </table>

      <span class="detail">
<? }?>

<? 

	} else if ($command == "topic") {

?>

      <?

			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC";

			$result_vol_menu = mysql_query($sql_vol_menu);

	?>

      </span>
	  	&nbsp;</td>
          
              <tr>
                <td width="100%">&nbsp;</td>
              </tr>
              <tr>
                <td width="100%"><table width="100%" border="0" align="right" cellpadding="0" cellspacing="0">
                    <tr>
                      <td height="1" colspan="3" bgcolor="#E6E6E6"></td>
                    </tr>
                    <tr>
                      <td height="44" valign="top" background="../../../Documents and Settings/worldmedic/Desktop/tem_images/main3_81.jpg">&nbsp;</td>
                      <td height="44" valign="top"  style="padding-top:15px; padding-bottom:15px;">
<link href="text.css" rel="stylesheet" type="text/css">
	<span class="detail">
    </span>
	<link href="text.css" rel="stylesheet" type="text/css">

      <form name="form1" method="post" action="index.php">

                    <table width="100%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">

                      <tr> 

            

        <td bgcolor="#F8F8F8" class="detail">Search 

            <select name="from" id="from">
  
                <?

                     for($i=0; $i<count($select_value); $i++) {

						print "<option value=$select_value[$i]>$select_label[$i]</option>";

					}

				?>
  
          </select>

              <input name="key" type="text" id="key" size="20">

              <input name="search" type="submit" id="search" value="  Search  ">

              <input name="command" type="hidden" id="command3" value="search">

              <input name="nat" type="hidden" id="nat" value="1">

              </td>

          </tr>

          <tr> 

            <td bgcolor="#CCCCCC" class="detail">Volume 
              <? 
	$menu_vol = $_GET['menu_vol'];
					$selvol = $_GET['selvol'];
				while($row_vol_menu = mysql_fetch_array($result_vol_menu)) {

					$menu_vol = $row_vol_menu['vol'];

				  	print "[ <a href=\"index.php?command=vol&selvol=$menu_vol\">$menu_vol</a> ]";

				}

			 ?>

            </td>

          </tr>

        </table>

      </form>

      <span class="detail">
      <?
			$selvol = $_GET['selvol'];
			$selno = $_GET['selno'];
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' ORDER BY no DESC";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

			$m_start = $row_vol['m_start']; 

			$m_end = $row_vol['m_end']; 

			$year = $row_vol['year']; 

			$issn = $row_vol['issn'];

		?>

      <br> 

                  </span>
      <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" bgcolor="#E9E9E9" class="normaltext">

                    <tr> 

          <td bgcolor="#EEEEEE"> <span class="detail"><b><? print $j_name?></b><br>

            Volume <? print $selvol?> No. <? print $no?> &nbsp;&nbsp;<? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?><br>

            

            </span></td>

        </tr>

      </table>

      <span class="detail"><br>  

      </span>
      <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#333333" class="normaltext">

  <tr> 

    <td valign="top" bgcolor="#FFFFFF"> 

      <span class="detail">
      <?

				for ($i=0; $i<count($HEADER_ARR); $i++) {

					$header = $HEADER_ARR[$i];

					print"<b>".$He_ARR[$i]."</b>";

					//print "<strong>".$header."</strong><br>";

					$sql_topic = "SELECT * FROM `journal2_topic` WHERE vol='".$_GET['selvol']."' AND no='".$_GET['selno']."' AND header='".$header."' ORDER BY page_start";

					$result_topic = mysql_query($sql_topic);

					while($row_topic = mysql_fetch_array($result_topic)) {

						$ids_topic  = $row_topic['ids'];

						$pagestart = $row_topic['page_start'];

						$topic = $row_topic['topic'];

						$author = str_replace("\n", '<br>', $row_topic['author']);

						$pdf = $row_topic['pdf'];

			?>

      </span>
      <table width="90%" border="0" cellspacing="1" cellpadding="3" class="normaltext">

        <tr> 

          <td> 

            <span class="detail">
            <? 

					if ($header == "Editorial Note") {

						print "<a href=\"index.php?command=note&selvol=".$vol."&selno=".$no."\">";

						print "<strong>".$author."</strong></a>";

					}else{

				?>

            <strong><a href="index.php?command=preview&selvol=<? print $vol?>&selno=<? print $no?>&selids=<? print $ids_topic?>"> 

            <? print $topic?>

            </a></strong> 

            <? }?>

            </span></td>

          <td align="right" class="detail">&nbsp; 

              <? print $pagestart?>

          </td>

        </tr>

      </table>

      <span class="detail">
      <? if ($header != "Editorial Note") { print "&nbsp;&nbsp;$author";}?>

      <?

						if ($pdf != "") {

							print "&nbsp;&nbsp;[ <a href=\"./files/".$pdf."\" target=\"_blank\">PDF</a> ]";

						}

					}

					print "<br><br>";

				}

			?>

      </span></td>

  </tr>

</table>

      <span class="detail">
      <? 
$command = $_GET['command'];
$selvol = $_GET['selvol'];
$selno = $_GET['selno'];
	} else if ($command == "preview") {

?>

      <?
			$selvol = $_GET['selvol'];
			$selno = $_GET['selno'];
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' AND no='$selno'";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

			$m_start = $row_vol['m_start']; 

			$m_end = $row_vol['m_end']; 

			$year = $row_vol['year']; 

			$issn = $row_vol['issn'];

			

			$sql_topic = "SELECT * FROM `journal2_topic` WHERE ids='$selids'";

			$result_topic = mysql_query($sql_topic);

			$row_topic = mysql_fetch_array($result_topic);

			$topic = $row_topic['topic'];

			$page_start = $row_topic['page_start'];

			$author = str_replace("\n", "<br>\n", $row_topic['author']);

			$abstract = str_replace("\n", "<br>\n", $row_topic['abstract']);

			$full = str_replace("\n", "<br>\n", $row_topic['full']);

			$referrence = str_replace("\n", "<br>\n", $row_topic['referrence']);

			//$abstract = str_replace(" ", "&nbsp;", $abstract);

			//$full = str_replace(" ", "&nbsp;", $full);

			//$referrence = str_replace(" ", "&nbsp;", $referrence);

			$keyword = $row_topic['keyword']; 

			$pdf = $row_topic['pdf']; 

			$doc = $row_topic['doc']; 

			$pic = $row_topic['pic'];

			$pdf_size = $row_topic['pdf_size']; 

			$doc_size = $row_topic['doc_size']; 

	?>

      <br> 
      </span>
      <p align="center" class="detail"><b><font size=3><? print $topic?></font></b></p>

                  <table width="90%" border="0" cellspacing="1" cellpadding="3" class="normaltext">

                    <tr>

          <td align="right" class="detail"><? print $page_start?></td>

        </tr>

  </table>

      <p align="right" class="detail"><b><? print $author?></b></p>

                  <table width="90%" border="0" cellpadding="10" cellspacing="1" bgcolor="#000000" class="normaltext">

                    <tr> 

          <td valign="top" bgcolor="#F6F6F6"> 
            <center>
              <span class="detail"><b>
              Abstract
  
               
  
              </b>
              </span>
            </center>

            <p class="detail"><br>

                <? print $abstract?><br>

                <br>

                <b>Keyword : </b><? print $keyword?></p>

            </td>

        </tr>

  </table>

                  <span class="detail"><br>

                  <? if ($full != "") {?>

	              </span>
                  <table width="90%" border="0" cellpadding="10" cellspacing="1" bgcolor="#EEEEEE" class="normaltext" >

                    <tr> 

          <td height="106" bgcolor="#FFFFFF">

<p class="detail"><? echo  $full?></p>

            <p class="detail"><strong>Referrence :</strong>

			    <br>
			    <? print $referrence?></p></td>

        </tr>

  </table>

	              <span class="detail">
      <? }?>

      <? if ($pdf != '' || $doc != "") {?>

      <br> 
      <strong>Download Full 

      Paper<br>

      </strong> 

                  </span>
	              <table width="90%" border="0" cellspacing="1" cellpadding="2" class="normaltext">

                    <tr> 

          <td width="50" align="right" class="detail"><img src="imgs/pdf002.gif" width="19" height="16" align="absmiddle">&nbsp;</td>

          <td class="detail"><a href="./files/<? print $pdf?>" target="_blank">

            <? print $pdf?>

            </a> &nbsp;[ <? printf("%.2f",$pdf_size/1024)?>

            Kb] </td>

        </tr>

		<!--

        <tr> 

          <td align="right"><img src="imgs/word_icon.gif" width="16" height="16" align="absmiddle">&nbsp;</td>

          <td><font  face="Verdana" size="1" color="#000000"><a href="./files/<? print $doc?>" target="_blank"><? print $doc?></a> 

            &nbsp;[ <? printf("%.2f",$doc_size/1024)?> Kb]</td>

        </tr>

		-->

  </table>

                  <span class="detail">
<? }?>

<? 

	} else if ($command == "note") {

?>

      <?
				$selvol = $_GET['selvol'];
			$selno = $_GET['selno'];
			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' AND no='$selno'";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

			$m_start = $row_vol['m_start']; 

			$m_end = $row_vol['m_end']; 

			$year = $row_vol['year']; 

			$issn = $row_vol['issn'];

			

			$sql_topic = "SELECT * FROM `journal2_topic` WHERE vol='$selvol' AND no='$no' AND header='Editorial Note'";

			$result_topic = mysql_query($sql_topic);

			$row_topic = mysql_fetch_array($result_topic);

			$page_start = $row_topic['page_start'];

			$author = str_replace("\n", "<br>\n", $row_topic['author']);

			$full = str_replace("\n", "<br>\n", $row_topic['full']);

			//$full = str_replace(" ", "&nbsp;", $full);

	?>

      <br> 
                  </span>
                  <p align="center" class="detail"><b>Editorial Note</b></p>

                  <table width="90%" border="0" cellspacing="1" cellpadding="3" class="normaltext">

                    <tr> 

          <td align="right" class="detail"><? print $page_start?></td>

        </tr>

        <tr> 

          <td height="10" bgcolor="#666666"></td>

        </tr>

  </table>

      <p align="right" class="detail"><b><? print $author?></b></p>

                  <table width="90%" border="0" cellpadding="10" cellspacing="1" bgcolor="#000000" class="normaltext">

                    <tr> 

          <td bgcolor="#F6F6F6" class="detail"><? print $full?></td>

        </tr>

  </table>

                  <span class="detail">
      <? 

	} else if ($command == "search") {

?>

      <?

			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC";

			$result_vol_menu = mysql_query($sql_vol_menu);

	?>

                  </span>
                  <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">

                    <tr> 

          <td bgcolor="#CCCCCC" class="detail">Volume 
            <? 
					$menu_vol = $_GET['menu_vol'];
					$selvol = $_GET['selvol'];
				while($row_vol_menu = mysql_fetch_array($result_vol_menu)) {

					$menu_vol = $row_vol_menu['vol'];

				  	print "[ <a href=\"index.php?command=vol&selvol=$menu_vol\">$menu_vol</a> ]";

				}

			 ?>

            </td>

        </tr>

  </table>

                  <span class="detail"><br> 
                  <br> 

                  <? if($nat != 1) {?>

                  </span>
                  <form name="form1" method="post" action="index.php">

                          <table border="0" cellpadding="2" cellspacing="1" class="normaltext" >

                            <tr> 

                              <td class="detail">Search</td>

                  <td class="detail">
                    <select name="from" id="from">
  
                      <?

                     for($i=0; $i<count($select_value); $i++) {

						print "<option value=$select_value[$i]>$select_label[$i]</option>";

					}

				?>
  
                  </select>

                    <input name="key3" type="text" id="key3" size="30">

                    <input name="search3" type="submit" id="search3" value="  Search  ">

                    <input name="nat3" type="hidden" id="nat3" value="1">

                    <input name="command3" type="hidden" id="command6" value="search">
                  </td>

                </tr>

</table>

      </form>

                  <span class="detail">
                  <? }else{ ?>

                  </span>
                  <form name="form1" method="post" action="index.php">

                          <table border="0" cellpadding="2" cellspacing="1" class="normaltext" >

            <tr> 

              <td class="detail">Search</td>

              <td class="detail">
                <select name="from" id="from">
  
                  <?

								for($i=0; $i<5; $i++) {

									if($select_value[$i]==$from){

										print "<option value=$select_value[$i] selected>$select_label[$i]</option>\n";

									}else{

										print "<option value=$select_value[$i]>$select_label[$i]</option>";

									}

								}

						  ?>
  
              </select>

                <input name="key2" type="text" id="key2" value="<? print $key?>" size="20"> 

                <input name="search2" type="submit" id="search22" value="  Search  "> 

                <input name="nat2" type="hidden" id="nat22" value="1"> 
                <input name="command2" type="hidden" id="command22" value="search">
              </td>

            </tr>

          </table>

      </form>

                  <span class="detail">
                  <?

		if($from=='all'){

			$sql_topic = "SELECT * FROM `journal2_topic` WHERE topic LIKE '%$key%' OR author LIKE '%$key%' OR abstract LIKE '%$key%' OR `full` LIKE '%$key%'";

		}else{

			$sql_topic = "SELECT * FROM `journal2_topic` WHERE `$from` LIKE '%$key%'";

		}

		

		$result_topic = mysql_query($sql_topic);

		$totalrecord = mysql_num_rows($result_topic);

	

		$pagesize = 10; 

		$totalpage = (int) ($totalrecord / $pagesize);

		if (($totalrecord % $pagesize) != 0) {

  			$totalpage += 1;

		}

		if (isset($pageid)) {

  			$start = $pagesize * ($pageid - 1);

    		$last = $start + $pagesize - 1;

		}else {

  			$pageid = 1;

  			$start = 0;

  			$last = $pagesize - 1;

		}

	?>

                  </span>
                  <table width="100%" border="0" cellspacing="1" cellpadding="5" class="normaltext" >

                    <tr> 

          <td align="right" bgcolor="#CCCCCC" class="detail">Page : 

              <?

			if($totalrecord != 0) {

				for ($i=1; $i<=$totalpage; $i++) {

  					if ($i == $pageid) {

    					print "<b>$i</b>" . "&nbsp;";

  					}else {

    					print " [ <a href=\"index.php?command=search&nat=1&from=$from&key=$key&pageid=$i\">$i</a> ]&nbsp;"; ///?Volume????????????????

  					}

				}

			}else{

				print  "<font color='#FF0000'>No Word <font color='#0000ff'><b>$key</b></font> In Database";

		}

		?>

          </td>

        </tr>

      </table>

                  <span class="detail"><br> 

                  </span>
                  <table width="100%" border="0" cellpadding="5" cellspacing="1" bgcolor="#E3E3E3" class="normaltext" >

                    <tr valign="top"> 

          <td width="65%" bgcolor="#EEEEEE" class="detail"><strong>Results</strong></td>
        </tr>

        <?

		if($from=='all'){

			$sql_topic = "SELECT * FROM `journal2_topic` WHERE topic LIKE '%$key%' || author LIKE '%$key%' || abstract LIKE '%$key%' || full LIKE '%$key%' ORDER BY vol DESC LIMIT $start, $pagesize;";

		}else{

			$sql_topic = "SELECT * FROM `journal2_topic` WHERE $from LIKE '%$key%' ORDER BY vol DESC LIMIT $start, $pagesize;";

		}

			$result_topic = mysql_query($sql_topic);

			while($row_topic = mysql_fetch_array($result_topic)) {

				$ids_topic = $row_topic['ids'];

				$vol_topic = $row_topic['vol'];

				$no_topic = $row_topic['no'];

				$topic = $row_topic['topic'];

				$pdf = $row_topic['pdf'];

				$pagestart = $row_topic['page_start'];

				$author = str_replace("\n", '<br>', $row_topic['author']);

		?>

        <?
				$vol_topic = $_GET['vol_topic'];
				$no_topic = $_GET['no_topic'];
				$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$vol_topic' AND no='$no_topic'";

				$result_vol = mysql_query($sql_vol);

				$row_vol = mysql_fetch_array($result_vol);

				$j_name = $row_vol['j_name'];

				$vol = $row_vol['vol'];

				$no = $row_vol['no'];

				$m_start = $row_vol['m_start']; 

				$m_end = $row_vol['m_end']; 

				$year = $row_vol['year']; 	

	  ?>

        <tr valign="top" bgcolor="#FFFFFF"> 

          <td><span class="detail"> Volume <? print $vol?> No. <? print $no?> <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?></span>
            <table width="90%" border="0" cellspacing="0" cellpadding="0" class="normaltext">

                          <tr> 

                <td class="detail"><strong><a href="index.php?command=preview&selvol=<? print $vol?>&selno=<? print $no?>&selids=<? print $ids_topic?>"><? print $topic?></a></strong>                </td>

                <td width="50" align="right" class="detail"><? print $pagestart?></td>
              </tr>
            </table>

            <span class="detail"><? print $author?><br>

            <?

						if ($pdf != "") {

							print "[ <a href=\"./files/".$pdf."\" target=\"_blank\">PDF</a> ]";

						}

			?>

            <br> 
            </span></td>
        </tr>

        <? }?>
      </table>

                  <span class="detail">
<? }?>

<? 

	}

	closeDB();

?>

<? 

//include("footer.php"); 

?>
                  </span>&nbsp;</td>
                      <td valign="top" background="../../../Documents and Settings/worldmedic/Desktop/tem_images/main3_82.jpg">&nbsp;</td>
                    </tr>
                    <tr>
                      <td width="10" height="12" valign="top" background="../../../Documents and Settings/worldmedic/Desktop/tem_images/main3_81.jpg">&nbsp;</td>
                      <td width="800" height="50" valign="top"  style="padding-top:15px; padding-bottom:15px;"><p>&nbsp;</p></td>
                      <td width="10" valign="top" background="../../../Documents and Settings/worldmedic/Desktop/tem_images/main3_82.jpg">&nbsp;</td>
                    </tr>
                    <tr>
                      <td>&nbsp;</td>
                      <td background="../../../Documents and Settings/worldmedic/Desktop/tem_images/main3_80-04.jpg">&nbsp;</td>
                      <td>&nbsp;</td>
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
