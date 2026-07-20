ast = mysql_fetch_array($result_vol_last);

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

            <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?>

          </td>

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

              <input name="command" type="hidden" id="command3" value="search">

              <input name="nat" type="hidden" id="nat" value="1">

              </td>

          </tr>

          <tr> 

            <td bgcolor="#CCCCCC" class="detail">Volume 
              <? 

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

			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' AND no='$selno' ORDER BY no DESC";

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

            Volume <? print $vol?> No. <? print $no?> &nbsp;&nbsp;<? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?><br>

            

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

	} else if ($command == "preview") {

?>

      <?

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

          <td><span class="detail"> Volume <? print $vol?> No. <? print $no?> <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?> 

                        </span>
            <table width="90%" border="0" cellspacing="0" cellpadding="0" class="normaltext">

                          <tr> 

                <td class="detail"><strong><a href="index.php?command=preview&selvol=<? print $vol?>&selno=<? print $no?>&selids=<? print $ids_topic?>"><? print $topic?></a></strong> 

                </td>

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
                  </span><!-- InstanceEndEditable --></td>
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
<%@LANGUAGE="JAVASCRIPT" CODEPAGE="874"%>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html><!-- InstanceBegin template="/Templates/template_journal_01.dwt" codeOutsideHTMLIsLocked="false" -->
<head>
<!-- InstanceBeginEditable name="doctitle" -->
<title>:: «“√ “√®—°…ÿ “∏“√≥ ÿ¢ Thai Journal of Ophthalmology</title>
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
<link href="text.css" rel="stylesheet" type="text/css">
	<span class="detail">
      <?
//		include("header.php"); 


	include("phpmyfunction.php");

	connectDB();

	

	$select_label = array("All word", "Keyword","Topic", "Author", "Abstract", "Content");

	$select_value = array("all", "keyword","topic", "author", "abstract", "full");

	

	if ($command == "") {

?>

      <?

			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' AND no='$selno'";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

			

			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal2_vol` ORDER BY vol DESC";

			$result_vol_menu = mysql_query($sql_vol_menu);

	?>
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

            <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?>

          </td>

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

              <input name="command" type="hidden" id="command3" value="search">

              <input name="nat" type="hidden" id="nat" value="1">

              </td>

          </tr>

          <tr> 

            <td bgcolor="#CCCCCC" class="detail">Volume 
              <? 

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

			$sql_vol = "SELECT * FROM `journal2_vol` WHERE vol='$selvol' AND no='$selno' ORDER BY no DESC";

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

            Volume <? print $vol?> No. <? print $no?> &nbsp;&nbsp;<? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?><br>

            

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

	} else if ($command == "preview") {

?>

      <?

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

          <td><span class="detail"> Volume <? print $vol?> No. <? print $no?> <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?> 

                        </span>
            <table width="90%" border="0" cellspacing="0" cellpadding="0" class="normaltext">

                          <tr> 

                <td class="detail"><strong><a href="index.php?command=preview&selvol=<? print $vol?>&selno=<? print $no?>&selids=<? print $ids_topic?>"><? print $topic?></a></strong> 

                </td>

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
                  </span><!-- InstanceEndEditable --></td>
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
