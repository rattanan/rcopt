<?
	
		include("header.php"); 


	include("phpmyfunction.php");
	connectDB();
	
	$select_label = array("All word", "Keyword","Topic", "Author", "Abstract", "Content");
	$select_value = array("all", "keyword","topic", "author", "abstract", "full");
	
	if ($command == "") {
?>
      <?
			$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$selvol' AND no='$selno'";
			$result_vol = mysql_query($sql_vol);
			$row_vol = mysql_fetch_array($result_vol);
			$j_name = $row_vol['j_name'];
			$vol = $row_vol['vol'];
			$no = $row_vol['no'];
			
			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal_vol` ORDER BY vol DESC";
			$result_vol_menu = mysql_query($sql_vol_menu);
	?>
<link href="text.css" rel="stylesheet" type="text/css">

      <form name="form1" method="post" action="index.php">
                    <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">
                      <tr> 
                        <td bgcolor="#F8F8F8">Search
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
            <td bgcolor="#CCCCCC">Volume <? 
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
      <?
			$sql_vol_last = "SELECT DISTINCT `vol` FROM `journal_vol` ORDER BY vol DESC";
			$result_vol_last = mysql_query($sql_vol_last);
			$row_vol_last = mysql_fetch_array($result_vol_last);
			$vol_last = $row_vol_last['vol'];
			
			$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$vol_last' ORDER BY no DESC";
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
                  <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#E9E9E9" class="normaltext">
                    <tr> 
          <td bgcolor="#EEEEEE"> <b><? print $j_name?></b><br>
            Volume <? print $vol?> No. <? print $no?> &nbsp;&nbsp;<? print  $m_start." - ".$m_end."&nbsp;&nbsp;".$year?><br>
             </td>
        </tr>
      </table>
      <br>  
      <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#333333" class="normaltext">
  <tr> 
    <td valign="top" bgcolor="#FFFFFF"> 
      <?
				for ($i=0; $i<count($HEADER_ARR); $i++) {
					$header = $HEADER_ARR[$i];
					print"<b>".$He_ARR[$i]."</b>";
					//print "<strong>".$header."</strong><br>";
					$sql_topic = "SELECT * FROM `journal_topic` WHERE vol='$vol' AND no='$no' AND header='$header' ORDER BY page_start";
					$result_topic = mysql_query($sql_topic);
					while($row_topic = mysql_fetch_array($result_topic)) {
						$ids_topic  = $row_topic['ids'];
						$pagestart = $row_topic['page_start'];
						$topic = $row_topic['topic'];
						$author = str_replace("\n", '<br>', $row_topic['author']);
						$pdf = $row_topic['pdf'];
			?>
      <table width="100%" border="0" cellspacing="1" cellpadding="3" class="normaltext">
        <tr> 
          <td width="82%"> 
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
          </td>
          <td width="18%" align="right"><div align="right">&nbsp; <? print $pagestart?> </div></td>
        </tr>
      </table>
      <? if ($header != "Editorial Note") { print "&nbsp;&nbsp;$author";}?>
      <?
						if ($pdf != "") {
							print "&nbsp;&nbsp;[ <a href=\"./files/".$pdf."\" target=\"_blank\">PDF</a> ]";
						}
					}
					print "<br><br>";
				}
			?>
    </td>
  </tr>
</table>
<? 
	} else if ($command == "vol") {
?>
      <?
			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal_vol` ORDER BY vol DESC";
			$result_vol_menu = mysql_query($sql_vol_menu);
	?>
      <form name="form1" method="post" action="index.php">
                    <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">
                      <tr> 
            
        <td bgcolor="#F8F8F8">Search 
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
            <td bgcolor="#CCCCCC">Volume <? 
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
      <?		
			$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$selvol' ORDER BY no";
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
                  <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#E9E9E9" class="normaltext">
                    <tr> 
          <td bgcolor="#EEEEEE"><b><a href="index.php?command=topic&selvol=<? print $vol?>&selno=<? print $no?>"><? print $j_name?></a></b><br>
            Volume 
            <? print $vol?>
            No. 
            <? print $no?>
            &nbsp;&nbsp;
            <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?>
          </td>
        </tr>
      </table>
      <? }?>
<? 
	} else if ($command == "topic") {
?>
      <?
			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal_vol` ORDER BY vol DESC";
			$result_vol_menu = mysql_query($sql_vol_menu);
	?>
      <form name="form1" method="post" action="index.php">
                    <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">
                      <tr> 
            
        <td bgcolor="#F8F8F8">Search 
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
            <td bgcolor="#CCCCCC">Volume <? 
				while($row_vol_menu = mysql_fetch_array($result_vol_menu)) {
					$menu_vol = $row_vol_menu['vol'];
				  	print "[ <a href=\"index.php?command=vol&selvol=$menu_vol\">$menu_vol</a> ]";
				}
			 ?>
              </td>
          </tr>
        </table>
      </form>
      <?
			$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$selvol' AND no='$selno' ORDER BY no DESC";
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
                  <table width="90%" border="0" align="center" cellpadding="5" cellspacing="1" bgcolor="#E9E9E9" class="normaltext">
                    <tr> 
          <td bgcolor="#EEEEEE"> <b><? print $j_name?></b><br>
            Volume <? print $vol?> No. <? print $no?> &nbsp;&nbsp;<? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?><br>
            
            </td>
        </tr>
      </table>
      <br>  
      <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#333333" class="normaltext">
  <tr> 
    <td bgcolor="#FFFFFF"> 
      <?
				for ($i=0; $i<count($HEADER_ARR); $i++) {
					$header = $HEADER_ARR[$i];
					print"<b>".$He_ARR[$i]."</b>";
					//print "<strong>".$header."</strong><br>";
					$sql_topic = "SELECT * FROM `journal_topic` WHERE vol='$vol' AND no='$no' AND header='$header' ORDER BY page_start";
					$result_topic = mysql_query($sql_topic);
					while($row_topic = mysql_fetch_array($result_topic)) {
						$ids_topic  = $row_topic['ids'];
						$pagestart = $row_topic['page_start'];
						$topic = $row_topic['topic'];
						$author = str_replace("\n", '<br>', $row_topic['author']);
						$pdf = $row_topic['pdf'];
			?>
      <table width="90%" border="0" cellspacing="1" cellpadding="3" class="normaltext">
        <tr> 
          <td> 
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
          </td>
          <td align="right">&nbsp; 
            <? print $pagestart?>
          </td>
        </tr>
      </table>
      <? if ($header != "Editorial Note") { print "&nbsp;&nbsp;$author";}?>
      <?
						if ($pdf != "") {
							print "&nbsp;&nbsp;[ <a href=\"./files/".$pdf."\" target=\"_blank\">PDF</a> ]";
						}
					}
					print "<br><br>";
				}
			?>
    </td>
  </tr>
</table>
<? 
	} else if ($command == "preview") {
?>
      <?
			$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$selvol' AND no='$selno'";
			$result_vol = mysql_query($sql_vol);
			$row_vol = mysql_fetch_array($result_vol);
			$j_name = $row_vol['j_name'];
			$vol = $row_vol['vol'];
			$no = $row_vol['no'];
			$m_start = $row_vol['m_start']; 
			$m_end = $row_vol['m_end']; 
			$year = $row_vol['year']; 
			$issn = $row_vol['issn'];
			
			$sql_topic = "SELECT * FROM `journal_topic` WHERE ids='$selids'";
			$result_topic = mysql_query($sql_topic);
			$row_topic = mysql_fetch_array($result_topic);
			$topic = $row_topic['topic'];
			$page_start = $row_topic['page_start'];
			$author = str_replace("\n", "<br>\n", $row_topic['author']);
			$abstract = str_replace("\n", "<br>\n", $row_topic['abstract']);
			$full = str_replace("\n", "<br>\n", $row_topic['full']);
			$referrence = str_replace("\n", "<br>\n", $row_topic['referrence']);
			$abstract = str_replace(" ", "&nbsp;", $abstract);
			$full = str_replace(" ", "&nbsp;", $full);
			$referrence = str_replace(" ", "&nbsp;", $referrence);
			$keyword = $row_topic['keyword']; 
			$pdf = $row_topic['pdf']; 
			$doc = $row_topic['doc']; 
			$pic = $row_topic['pic'];
			$pdf_size = $row_topic['pdf_size']; 
			$doc_size = $row_topic['doc_size']; 
	?>
      <br> <p align="center"><b><font size="3"><? print $topic?></font></b></p>
                  <table width="100%" border="0" cellspacing="1" cellpadding="3" class="normaltext">
                    <tr>
          <td align="right"><? print $page_start?></td>
        </tr>
        <tr> 
          <td height="10" bgcolor="#666666"></td>
        </tr>
      </table>
      <p align="right"><b><? print $author?></b></p>
                  <table width="100%" border="0" cellpadding="10" cellspacing="1" bgcolor="#000000" class="normaltext">
                    <tr> 
          <td bgcolor="#F6F6F6"><b> 
            <center>
              Abstract
               
            </center>
            </b>
            <p><br>
              <? print $abstract?><br>
              <br>
              <b>Keyword : </b><? print $keyword?></p>
            </td>
        </tr>
      </table>
      <br>
      <? if ($full != "") {?>
	              <table width="100%" border="0" cellpadding="10" cellspacing="1" bgcolor="#EEEEEE" class="normaltext" >
                    <tr> 
          <td bgcolor="#FFFFFF">
<p><? print $full?></p>
            <p><strong>Referrence :</strong>
			<br><? print $referrence?></p></td>
        </tr>
      </table>
	  <? }?>
      <? if ($pdf != '' || $doc != "") {?>
      <br> <strong>Download Full 
      Paper<br>
      </strong> 
                  <table width="100%" border="0" cellspacing="1" cellpadding="2" class="normaltext">
                    <tr> 
          <td width="50" align="right"><img src="imgs/pdf002.gif" width="19" height="16" align="absmiddle">&nbsp;</td>
          <td><a href="./files/<? print $pdf?>" target="_blank">
            <? print $pdf?>
            </a> &nbsp;[ 
            <? printf("%.2f",$pdf_size/1024)?>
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
      <? }?>
<? 
	} else if ($command == "note") {
?>
      <?
			$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$selvol' AND no='$selno'";
			$result_vol = mysql_query($sql_vol);
			$row_vol = mysql_fetch_array($result_vol);
			$j_name = $row_vol['j_name'];
			$vol = $row_vol['vol'];
			$no = $row_vol['no'];
			$m_start = $row_vol['m_start']; 
			$m_end = $row_vol['m_end']; 
			$year = $row_vol['year']; 
			$issn = $row_vol['issn'];
			
			$sql_topic = "SELECT * FROM `journal_topic` WHERE vol='$selvol' AND no='$no' AND header='Editorial Note'";
			$result_topic = mysql_query($sql_topic);
			$row_topic = mysql_fetch_array($result_topic);
			$page_start = $row_topic['page_start'];
			$author = str_replace("\n", "<br>\n", $row_topic['author']);
			$full = str_replace("\n", "<br>\n", $row_topic['full']);
			$full = str_replace(" ", "&nbsp;", $full);
	?>
      <br> <p align="center"><b>Editorial Note</b></p>
                  <table width="100%" border="0" cellspacing="1" cellpadding="3" class="normaltext">
                    <tr> 
          <td align="right"><? print $page_start?></td>
        </tr>
        <tr> 
          <td height="10" bgcolor="#666666"></td>
        </tr>
      </table>
      <p align="right"><b><? print $author?></b></p>
                  <table width="100%" border="0" cellpadding="10" cellspacing="1" bgcolor="#000000" class="normaltext">
                    <tr> 
          <td bgcolor="#F6F6F6"><? print $full?></td>
        </tr>
      </table>
<? 
	} else if ($command == "search") {
?>
      <?
			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal_vol` ORDER BY vol DESC";
			$result_vol_menu = mysql_query($sql_vol_menu);
	?>
                  <table width="100%" border="0" align="center" cellpadding="5" cellspacing="1" class="normaltext">
                    <tr> 
          <td bgcolor="#CCCCCC">Volume <? 
				while($row_vol_menu = mysql_fetch_array($result_vol_menu)) {
					$menu_vol = $row_vol_menu['vol'];
				  	print "[ <a href=\"index.php?command=vol&selvol=$menu_vol\">$menu_vol</a> ]";
				}
			 ?>
            </td>
        </tr>
      </table>
      <br> <br> 
      <? if($nat != 1) {?>
      <form name="form1" method="post" action="index.php">
                          <table border="0" cellpadding="2" cellspacing="1" class="normaltext" >
                            <tr> 
                              <td width="83">Search</td>
                  <td><select name="from" id="from">
                      <?
                     for($i=0; $i<count($select_value); $i++) {
						print "<option value=$select_value[$i]>$select_label[$i]</option>";
					}
				?>
                    </select>
          <input name="key3" type="text" id="key3" size="30">
                <input name="search3" type="submit" id="search3" value="  Search  ">
                <input name="nat3" type="hidden" id="nat3" value="1">
                <input name="command3" type="hidden" id="command6" value="search"></td>
                </tr>
</table>
      </form>
      <? }else{ ?>
      <form name="form1" method="post" action="index.php">
                          <table border="0" cellpadding="2" cellspacing="1" class="normaltext" >
                            <tr> 
                              <td>Search</td>
                  <td><select name="from" id="from">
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
                <input name="search2" type="submit" id="search2" value="  Search  ">
                <input name="nat2" type="hidden" id="nat2" value="1">
                <input name="command2" type="hidden" id="command2" value="search"></td>
                </tr>
</table>
      </form>
      <?
		if($from=='all'){
			$sql_topic = "SELECT * FROM `journal_topic` WHERE topic LIKE '%$key%' OR author LIKE '%$key%' OR abstract LIKE '%$key%' OR `full` LIKE '%$key%'";
		}else{
			$sql_topic = "SELECT * FROM `journal_topic` WHERE `$from` LIKE '%$key%'";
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
                  <table width="100%" border="0" cellspacing="1" cellpadding="5" class="normaltext" >
                    <tr> 
          <td align="right" bgcolor="#CCCCCC">Page : 
            <?
			if($totalrecord != 0) {
				for ($i=1; $i<=$totalpage; $i++) {
  					if ($i == $pageid) {
    					print "<b>$i</b>" . "&nbsp;";
  					}else {
    					print " [ <a href=\"index.php?command=search&nat=1&from=$from&key=$key&pageid=$i\">$i</a> ]&nbsp;"; ///àVolumeÂ¹ª×èÍä¿Åì´éÇÂ¹Ð
  					}
				}
			}else{
				print  "<font color='#FF0000'>No Word <font color='#0000ff'><b>$key</b></font> In Database";
		}
		?>
          </td>
        </tr>
      </table>
      <br> 
                  <table width="100%" border="0" cellpadding="5" cellspacing="1" bgcolor="#E3E3E3" class="normaltext" >
                    <tr valign="top"> 
          <td width="65%" bgcolor="#EEEEEE"><strong>Results</strong></td>
        </tr>
        <?
		if($from=='all'){
			$sql_topic = "SELECT * FROM `journal_topic` WHERE topic LIKE '%$key%' || author LIKE '%$key%' || abstract LIKE '%$key%' || full LIKE '%$key%' ORDER BY vol DESC LIMIT $start, $pagesize;";
		}else{
			$sql_topic = "SELECT * FROM `journal_topic` WHERE $from LIKE '%$key%' ORDER BY vol DESC LIMIT $start, $pagesize;";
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
				$sql_vol = "SELECT * FROM `journal_vol` WHERE vol='$vol_topic' AND no='$no_topic'";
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
          <td> Volume <? print $vol?> No. <? print $no?> <? print  $m_start." - ".$m_end."&nbsp;&nbsp;&nbsp;".$year?> 
                        <table width="90%" border="0" cellspacing="0" cellpadding="0" class="normaltext">
                          <tr> 
                <td><strong><a href="index.php?command=preview&selvol=<? print $vol?>&selno=<? print $no?>&selids=<? print $ids_topic?>" ><? print $topic?></a></strong> 
                </td>
                <td width="50" align="right"><? print $pagestart?></td>
              </tr>
            </table>
            <? print $author?><br>
            <?
						if ($pdf != "") {
							print "[ <a href=\"./files/".$pdf."\" target=\"_blank\">PDF</a> ]";
						}
			?>
            <br> 
          </td>
        </tr>
        <? }?>
      </table>
      <? }?>
<? 
	}
	closeDB();
?>
<? 
include("footer.php"); 
?>
