<html>
<head>
<title>Journal Command</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
</head>

<body>
<?
	include("phpmyfunction.php");
	connectDB();
	
	//$www = "[TEMP_WWW]";
	$directory = "files/";
	
	switch ($command) {
		
		case "add_journal";
			$result_sql = mysql_query("INSERT INTO `journal2_vol` (`ids`, `j_name`, `vol`, `no`, `m_start`, `m_end`, `year`, `issn`) VALUES ('', '$j_name', '$vol', '$no', '$m_start', '$m_end', '$year', '$issn')");
			$result_sql = mysql_query("SELECT `ids` FROM `journal2_vol` ORDER BY ids DESC");
			$arr_vol = mysql_fetch_array($result_sql);
			$ids = $arr_vol['ids'];
			showMessage("เพิ่มวารสารฉบับที่ $no ปีที่ $vol เรียบร้อยแล้ว", "topic.php?ids=$ids");
		break;
		
		case "edit_journal";
			$result_sql = mysql_query("UPDATE `journal2_vol` SET j_name='$j_name', vol='$vol', no='$no', m_start='$m_start', m_end='$m_end', year='$year', issn='$issn' WHERE ids='$ids'");
			$result_sql = mysql_query("UPDATE `journal2_topic` SET vol='$vol', no='$no' WHERE vol='$vol1' AND no='$no1'");
			showMessage("แก้ไขข้อมูลเรียบร้อยแล้ว", "vol.php?selvol=$selvol");
		break;
				
		case "delete_journal";
			$result_vol = mysql_query("DELETE FROM `journal2_vol` WHERE vol='$selvol' AND no='$selno'");
			$result_delete = mysql_query("SELECT * FROM `journal2_topic` WHERE vol='$selvol' AND no='$selno'");
			while ($row_delete = mysql_fetch_array($result_delete)) {
				$pdf = $row_delete['pdf'];
				$doc = $row_delete['doc'];
				$pic = $row_delete['pic'];
				if($pdf != ""){
					unlink ($directory.$pdf);
				}
				if($doc != ""){
					unlink ($directory.$doc);
				}
				if($pic != ""){
					unlink ($directory.$pic);
				}
			}
			$result = mysql_query("DELETE FROM `journal2_topic` WHERE vol='$selvol' AND no='$selno'");
			showMessage("ลบข้อมูลเรียบร้อยแล้ว", "vol.php?selvol=$selvol");
		break;
		
		case "add_topic";
			$filename = "Vol".$vol."_No".$no."_".$pagestart;
			if($pdf_name != ""){
				$rrr=substr($pdf_name,-3);
				copy($pdf, $directory.$filename.".$rrr");
				$pdf_n = "$filename.$rrr";
			}else{
				$pdf_n = "";
			}
			/*if($doc_name != ""){	
				$rrr=substr($doc_name,-3);
				copy($doc, $directory.$filename.".$rrr");
				$doc_n = "$filename.$rrr";
			}else{
				$doc_n = "";
			}
			if($pic_name != ""){
				$rrr=substr($pic_name,-3);
				copy($pic, $directory.$filename.".$rrr");
				$pic_n = "$filename.$rrr";
			}else{
				$pic_n = "";
			}*/
				$full=$EditorValue;
			$idp_topic = mysql_query("INSERT INTO `journal2_topic` (`ids`, `vol`, `no`, `header`, `topic_num`, `topic`, `author`, `page_start`, `abstract`, `full`, `referrence`, `keyword`, `pdf`, `pdf_size`) VALUES ('', '$vol', '$no', '$header', '$num_topic', '$topic', '$author', '$pagestart', '$abstract', '$full', '$referrence', '$keyword', '$pdf_n', '$pdf_size')");
			showMessage("บันทึกข้อมูลเรียบร้อยแล้ว", "topic.php?ids=$ids");
		break;
		
		case "edit_topic";
			$filename = "Vol".$vol."_No".$no."_".$pagestart;
			if($pdf_name != ""){
				$rrr=substr($pdf_name,-3);
				copy($pdf, $directory.$filename.".$rrr");
				$pdf_n = "$filename.$rrr";
				$pdf_s = $pdf_size;
			}else{
				$pdf_n = $pdf1;
				$pdf_s = $pdf_size1;
			}
			/*if($doc_name != ""){	
				$rrr=substr($doc_name,-3);
				copy($doc, $directory.$filename.".$rrr");
				$doc_n = "$filename.$rrr";
				$doc_s = $doc_size;
			}else{
				$doc_n = $doc1;
				$doc_s = $doc_size1;
			}
			if($pic_name != ""){
				$rrr=substr($pic_name,-3);
				copy($pic, $directory.$filename.".$rrr");
				$pic_n = "$filename.$rrr";
			}else{
				$pic_n = $pic1;
			}*/
			$full=$EditorValue;
			$sql_update = "UPDATE `journal2_topic` SET header='$header', topic='$topic', page_start='$pagestart', author='$author', abstract='$abstract', full='$full', referrence='$referrence', keyword='$keyword', pdf='$pdf_n', pdf_size='$pdf_s' WHERE ids='$topic_ids'";
			$idp_topic1= mysql_query($sql_update);
			showMessage("บันทึกข้อมูลเรียบร้อยแล้ว", "topic.php?ids=$ids");
		break;
		
		case "delete_topic";
			$result_delete = mysql_query("SELECT * FROM `journal2_topic` WHERE `ids`='$topic_ids'");
			$row_delete = mysql_fetch_array($result_delete);
			$vol = $row_delete['vol'];
			$no = $row_delete['no'];
			$pdf = $row_delete['pdf'];
			$doc = $row_delete['doc'];
			$pic = $row_delete['pic'];
			$result = mysql_query("DELETE FROM `journal2_topic` WHERE `ids`='$topic_ids'");
			if($pdf != ""){
				unlink ($directory.$pdf);
			}
			if($doc != ""){
				unlink ($directory.$doc);
			}
			if($pic != ""){
				unlink ($directory.$pic);
			}
			showMessage("ลบข้อมูลเรียบร้อยแล้ว", "topic.php?ids=$ids");
		break;
	}
	closeDB();
?>
</body>
</html>
