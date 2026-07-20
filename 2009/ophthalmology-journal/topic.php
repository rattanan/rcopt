<? 



//include  "spaw/spaw_control.class.php"; //Include SPAW HTML Editor. Thank you Mr. Mac of http://www.mocyc.com for your really good script suggestion. :D	



	include("phpmyfunction.php");

	connectDB();

	

	if ($topic_command == "") {

?>

<link href="text.css" rel="stylesheet" type="text/css">



<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">

	<?

		include("header.php"); 



	?>

<table width="100%" border="0" align="center" cellpadding="10" cellspacing="1" style="font-family: MS Sans Serif; font-size: 12px;" class="normaltext">

        <tr> 

    <td valign="top" bgcolor="#F8F8F8"> <script language="JavaScript">

		function PreDelete(url) {

			if(confirm("Are you sure?")) {

				window.location=url;

			}

		}

	</script> 

      <?

			$sql_vol_menu = "SELECT DISTINCT `vol` FROM `journal_vol` ORDER BY vol DESC";

			$result_vol_menu = mysql_query($sql_vol_menu);

			?>

            <table width="100%" border="0" cellspacing="1" cellpadding="2" class="normaltext">

              <tr> 

          <td bgcolor="#EEEEEE">Volume 

            <? 

		  		while($row_vol_menu = mysql_fetch_array($result_vol_menu)) {

					$row_menu = $row_vol_menu['vol'];

					if ($row_menu==$selvol) {

            			print "[ <strong>$row_menu</strong> ]";

					}else{

						print "[ <a href=\"vol.php?selvol=$row_menu\">$row_menu</a> ]";

					}	

				}

		  ?>

          </td>

        </tr>

      </table>

      <form name="form1" method="post" action="journal_command.php" enctype="multipart/form-data">

        <?

			$sql_vol = "SELECT * FROM `journal_vol` WHERE ids='$ids'";

			$result_vol = mysql_query($sql_vol);

			$row_vol = mysql_fetch_array($result_vol);

			$j_name = $row_vol['j_name'];

			$vol = $row_vol['vol'];

			$no = $row_vol['no'];

		?>

        <?

			/*

			print "<script language=JavaScript>\n";

			print "function CheckTopic() {\n";

			print "   var i_topic = new Array(";

			$sql_n = "SELECT * FROM `journal_topic` WHERE vol='$vol' AND no='$no' ORDER BY topic_num";

			$result_n = mysql_query($sql_n);

			$num_n = mysql_num_rows($result_n) + 1;

			while($row_n = mysql_fetch_array($result_n)) {

				$topic_n = $row_n['topic_num'];

				print "'".$topic_n."', ";

			}

			print " '0')\n";

			print "    for(var i=1; i<$num_n; i++) {\n";

			print "        if(form1.num_topic.value == i_topic[i-1]){\n";

			print "             alert('เรื่องที่ ' + form1.num_topic.value + ' มีอยู่ในฐานข้อมูลแล้ว');\n";

			print "             form1.num_topic.focus(); return false;\n";

			print "         }\n";

			print "    }\n";

			print "}\n";

			print "</script>\n";

			*/

		?>

              <table width="90%" border="0" align="center" cellpadding="2" cellspacing="1" class="normaltext">

                <tr> 

            <td> <b><? print $j_name?></b><br>

              Volume <? print $vol?> &nbsp;No. <? print $no?> <br>

              <br>

              

              </td>

          </tr>

        </table>

         

              <table width="90%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#CCCCCC" class="normaltext">

                <tr> 

            <td bgcolor="#FFFFFF"> 

              <center>

                <strong>Contents </strong> 

              </center>

              <br>

                    <?

					for ($i=0; $i<count($HEADER_ARR); $i++) {

						$header = $HEADER_ARR[$i];

			  			print "<strong>".$header."</strong><br>";

						$sql_topic = "SELECT * FROM `journal_topic` WHERE vol='$vol' AND no='$no' AND header='$header' ORDER BY topic_num";

						$result_topic = mysql_query($sql_topic);

						$num_topic = mysql_num_rows($result_topic) + 1;

						while($row_topic = mysql_fetch_array($result_topic)) {

							$topic_ids = $row_topic['ids'];

							$page_start = $row_topic['page_start'];

							$topic = $row_topic['topic'];

							$author = str_replace("\n", '<br>', $row_topic['author']);

			 ?>

                    <strong> 

                    <? print $topic?>

                    </strong> Page 

                    <? print $page_start." "; ?>

                    <br>

              <? print $author?><br>

              <img src="imgs/ico_detail.gif" width="13" height="13" vspace="5" align="absmiddle"> 

              <a href="current.php?command=preview&selvol=<? print $vol?>&selno=<? print $no?>&selids=<? print $topic_ids?>" target="_blank">Detail</a> 

              &nbsp;&nbsp;<img src="imgs/ico_edit.gif" width="13" height="13" align="absmiddle"> 

              <a href="topic.php?topic_command=edit&ids=<? print $ids?>&topic_ids=<? print $topic_ids?>">Edit</a> 

              &nbsp;&nbsp;<img src="imgs/ico_delete.gif" width="13" height="13" align="absmiddle"> 

              <a href="JavaScript:PreDelete('journal_command.php?command=delete_topic&ids=<? print $ids?>&topic_ids=<? print $topic_ids?>')">Delete</a><br>

              <br>

               

              <? 

						}

						print "<br>";

					}

			  ?>

              </td>

          </tr>

        </table>

         

        <hr size="5" color="#CCCCCC">

        <center>

          <strong>เพิ่มบทความ </strong> 

        </center>

              <table width="95%" border="0" align="center" cellpadding="10" cellspacing="1" class="normaltext">

                <tr> 

            <td bgcolor="#FFFFFF"> 

                    <table width="95%" border="0" align="center" cellpadding="2" cellspacing="1" style="font-family: MS Sans Serif; font-size: 12px;" class="normaltext">

                      <tr> 

                  <td width="9%">หมวด</td>

                  <td width="91%"><select name="header" class="txtbox">

                      <? listArray($HEADER_ARR, $HEADER_ARR, "")?>

                    </select></td>

                </tr>

                <tr> 

                  <td>ชื่อเรื่อง</td>

                  <td><input name="topic" type="text" class="txtbox" id="topic" size="80"></td>

                </tr>

                <tr> 

                  <td valign="top">หน้า</td>

                  <td><input name="pagestart" type="text" class="txtbox" size="10">

                  </td>

                </tr>

                <tr> 

                  <td valign="top">ผู้แต่ง</td>

                  <td><textarea name="author" cols="80" rows="5" class="txtbox" id="author"></textarea></td>

                </tr>

                <tr> 

                  <td valign="top">บทคัดย่อ</td>

                  <td><textarea name="abstract" cols="80" rows="10" class="txtbox" id="abstract"></textarea></td>

                </tr>

                <tr> 

                  <td>คำสำคัญ</td>

                  <td><input name="keyword" type="text" class="txtbox" id="keyword" size="50"></td>

                </tr>

                <tr>

                  <td valign="top">เนื้อหา</td>

                  <td valign="top"><font size="2" face="MS Sans Serif"> 

                    <?php //$sw = new SPAW_Wysiwyg('EditorValue' /*name*/,stripslashes($EditorValue) /*value*/,$language_ini /*language*/, 'sidetable' /*toolbar mode*/, 'default' /*theme*/,'500px' /*width*/, '400px' /*height*/); $sw->show(); ?>

                    <br>

                    <textarea name="EditorValue" cols="80" rows="50" class="txtbox" id="textarea"></textarea>

                    </font></td>

                </tr>

                <tr> 

                  <td>อ้างอิง</td>

                  <td><textarea name="referrence" cols="80" rows="5" class="txtbox" id="textarea2"></textarea></td>

                </tr>

                <tr> 

                  <td>ไฟล์ PDF <img src="imgs/pdf002.gif" width="19" height="16" align="absmiddle"></td>

                  <td><input name="pdf" type="file" class="txtbox" id="pdf" size="40"></td>

                </tr>

                <!--

                <tr> 

                  <td>ไฟล์ DOC <img src="imgs/word_icon.gif" width="16" height="16" align="absmiddle"></td>

                  <td><input name="doc" type="file" id="doc" size="40"></td>

                </tr>

                <tr> 

                  <td>ไฟล์รูปภาพ</td>

                  <td><input name="pic" type="file" id="pic" size="40"></td>

                </tr>

				-->

                <tr> 

                  <td>&nbsp;</td>

                  <td><input name="add" type="submit" class="txtbox" id="add2" value="Submit"> 

                    &nbsp; <input name="clear" type="reset" class="txtbox" id="clear3" value="Reset"> 

                    <input name="ids" type="hidden" id="ids" value="<? print $ids?>"> 

                    <input name="command" type="hidden" id="command" value="add_topic"> 

                    <input name="vol" type="hidden" id="vol" value="<? print $vol?>"> 

                    <input name="no" type="hidden" id="no" value="<? print $no?>"></td>

                </tr>

              </table>

            </td>

          </tr>

        </table>

      </form></td>

  </tr>

</table>

<? 

	}else if ($topic_command == "edit") {

?>

<?

			$sql_topic = "SELECT * FROM `journal_topic` WHERE ids='$topic_ids'";

			$result_topic = mysql_query($sql_topic);

			$row_topic = mysql_fetch_array($result_topic);

			$vol = $row_topic['vol'];

			$no = $row_topic['no'];

			$header = $row_topic['header'];

			//$topic_num1 = $row_topic['topic_num'];

			$topic1 = $row_topic['topic'];

			$pagestart = $row_topic['page_start'];

			$author1 = $row_topic['author'];

			$abstract1 = $row_topic['abstract'];

			$full = $row_topic['full'];

			$referrence = $row_topic['referrence'];

			$keyword1 = $row_topic['keyword']; 

			$pdf1 = $row_topic['pdf']; 

			//$doc1 = $row_topic['doc']; 

			//$pic1 = $row_topic['pic']; 

			$pdf_size1 = $row_topic['pdf_size']; 

			//$doc_size1 = $row_topic['doc_size']; 

	?>

      <table width="100%" border="0" align="center" cellpadding="10" cellspacing="1" bgcolor="#CCCCCC" style="font-family: MS Sans Serif; font-size: 12px;" class="normaltext">

        <tr> 

    <td align="center" valign="top" bgcolor="#F8F8F8"> <strong>แก้ไขบทความ 

      </strong><br> <br> 

            <table width="95%" border="0" align="center" cellpadding="10" cellspacing="1" class="normaltext">

              <tr> 

          <td bgcolor="#FFFFFF"> <form name="form1" method="post" action="journal_command.php" enctype="multipart/form-data">

                    <table width="95%" border="0" align="center" cellpadding="2" cellspacing="1" style="font-family: MS Sans Serif; font-size: 12px;" class="normaltext">

                      <tr> 

                  <td width="60">เรื่องที่</td>

                  <td><? print $topic_num1?></td>

                </tr>

                <tr> 

                  <td>หมวด</td>

                  <td><select name="header" class="txtbox">

                      <? listArray($HEADER_ARR, $HEADER_ARR, $header)?>

                    </select></td>

                </tr>

                <tr> 

                  <td>ชื่อเรื่อง</td>

                  <td><input name="topic" type="text" class="txtbox" id="topic" value="<? print $topic1?>" size="80"></td>

                </tr>

                <tr> 

                  <td valign="top">หน้า</td>

                  <td><input name="pagestart" type="text" class="txtbox" value="<? print $pagestart?>" size="10"> </td>

                </tr>

                <tr> 

                  <td valign="top">ผู้แต่ง</td>

                  <td><textarea name="author" cols="80" rows="5" class="txtbox" id="author"><? print $author1?></textarea></td>

                </tr>

                <tr> 

                  <td valign="top">บทคัดย่อ</td>

                  <td><textarea name="abstract" cols="80" rows="10" class="txtbox" id="abstract"><? print $abstract1?></textarea></td>

                </tr>

                <tr> 

                  <td>Key word</td>

                  <td><input name="keyword" type="text" class="txtbox" id="keyword" value="<? print $keyword1?>" size="80"></td>

                </tr>

                <tr> 

                  <td valign="top">เนื้อหา</td>

                  <td valign="top"><font size="2" face="MS Sans Serif"> 

                    <?php //$sw = new SPAW_Wysiwyg('EditorValue' /*name*/,stripslashes($EditorValue) /*value*/,$language_ini /*language*/, 'full' /*toolbar mode*/, 'default' /*theme*/,'550px' /*width*/, '220px' /*height*/); $sw->show(); ?>

                    <br>

                    <textarea name="EditorValue" cols="80" rows="50" class="txtbox" id="textarea3"><?   echo $full;  ?></textarea>

                    </font></td>

                </tr>

                <tr> 

                  <td>อ้างอิง</td>

                  <td><textarea name="referrence" cols="80" rows="5" class="txtbox" id="textarea2"><? print $referrence?></textarea></td>

                </tr>

                <tr> 

                  <td>ไฟล์ PDF <img src="imgs/pdf002.gif" width="19" height="16" align="absmiddle"></td>

                  <td><input name="pdf" type="file" class="txtbox" id="pdf" size="40"></td>

                </tr>

                <!--

                <tr> 

                  <td>ไฟล์ DOC <img src="imgs/word_icon.gif" width="16" height="16" align="absmiddle"></td>

                  <td><input name="doc" type="file" id="doc" size="40"></td>

                </tr>

                <tr> 

                  <td>ไฟล์รูปภาพ</td>

                  <td><input name="pic" type="file" id="pic" size="40"></td>

                </tr>

				-->

                <tr> 

                  <td valign="top">&nbsp;</td>

                  <td><input name="edit" type="submit" class="txtbox" id="edit" value="Submit"> 

                    &nbsp; <input name="clear" type="reset" class="txtbox" id="clear" value="Reset"> 

                    <input name="ids" type="hidden"  value="<? print $ids?>"> 

                    <input name="command" type="hidden" id="command" value="edit_topic"> 

                    <input name="vol" type="hidden" id="vol" value="<? print $vol?>"> 

                    <input name="no" type="hidden" id="no" value="<? print $no?>"> 

                    <input name="num_topic2" type="hidden" id="num_topic" value="<? print $topic_num1?>"> 

                    <input name="topic_ids" type="hidden" id="topic_ids" value="<? print $topic_ids?>"></td>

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

