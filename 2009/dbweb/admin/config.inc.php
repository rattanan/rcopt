<?

		//$host="203.121.182.153";
		$host="localhost";

		$username_db="rcopt_admin";

		$password_db="AQHOF5dB";

		$dbname="rcopt_db";

		$link=mysql_connect($host,$username_db,$password_db);

		mysql_select_db($dbname,$link);
                mysql_query('SET CHARACTER SET tis620');
                mysql_query("SET character_set_client = tis620");
                mysql_query("SET character_set_connection = tis620");


////////////////////////////////////////////////////////////////////////////		ฟังชั่นแสดงข่าวหน้าแรก

//		$no=ประเภทข่าว

//		$start=เริ่มเร็กคอร์ดที่

//		$end=จบเร็กคอร์ดที่

	
function addday($quantity){
	$day = date(d) + $quantity;
	return date("Y-m-d",mktime(0,0,0,date(m),$day,date(Y)));
}

function dmy($date_in){
global $year;
	$date_temp = split("-",$date_in);
	return $date_temp[2]."/".$date_temp[1]."/".($date_temp[0]+$year);
}



function Show_newpaper($no,$start,$end) {
					$cur_date = date("Y-m-d") ;
					$result = mysql_query("SELECT * FROM data  WHERE  View_status='Y'  &&  Section='$no'  && Date_start <= '$cur_date'  && Date_end >= '$cur_date' ORDER BY ID DESC  LIMIT  $start,$end ") or die ("Can not  SELECT  table 'data' ") ;
					echo "<br>" ;	
					while($data=mysql_fetch_array($result)) {
									$id=$data["ID"]; 
									$section=$data["Section"]; 
									$title=$data["Title"]; 
									$sdetail=$data["Sdetail"]; 
									$simage=$data["Simage"]; 
									$post_by=$data["Post_by"]; 
									$post_date=$data["Post_date"]; 
							  		if (!$simage) {
									$simage = "nopic.gif";
									}
						echo"<table width=\"98%\" border=\"0\">";
						echo"<tr> ";
						echo" <td valign=\"middle\"><font face=\"MS Sans Serif, Microsoft Sans Serif\" size=\"1\"><b><font size=\"2\"><b>&nbsp;&nbsp;&nbsp;$title</b></font></b></font></td>";
						echo"</tr>";
						echo"<tr>";
						echo"<td valign=\"middle\"><font face=\"MS Sans Serif, Microsoft Sans Serif\" size=\"1\"><b><font face=\"MS Sans Serif, Microsoft Sans Serif\" size=\"1\"><b><img src=\"dbweb/file/$simage\" width=\"58\" height=\"63\" align=\"middle\"></b></font></b>&nbsp;&nbsp;<font size=\"2\" face=\"MS Sans Serif, Tahoma, sans-serif\">$sdetail</font></font></td>";
						echo"</tr>";
						echo"<tr>";
						echo"<td valign=\"middle\"><strong><font color=\"#666666\" size=\"2\" face=\"MS Sans Serif, Tahoma, sans-serif\">ผู้เขียน:</font></strong>&nbsp;&nbsp;<font color=\"#666666\" size=\"2\" face=\"MS Sans Serif, Tahoma, sans-serif\">$post_by&nbsp;&nbsp;<strong>วันที่ :</strong>$post_date</font>&nbsp;   <a  href=\"javascript:void(window.open('dbweb/admin/article/preview.php?id=$id ','','scrollbars=yes,width=480,height=480,top=0,left=0'))\">อ่านเพิ่ม &gt;&gt;</a> <hr></td>";
						echo"</tr>";
						echo"</table>";
			 } // จบ while
mysql_free_result($result);
}
	





////////////////////////////////     ฟังชั่นแสดงข่าวหน้าแรกแบบไม่ มีภาพ  /////////////////////////////////////////	

//		$no=ประเภทข่าว

//		$start=เริ่มเร็กคอร์ดที่

//		$end=จบเร็กคอร์ดที่



function Show_newpaper_nonpic($no,$start,$end) {

							   

							$cur_date = date("Y-m-d") ;

																	   

						$result = mysql_query("SELECT * FROM data  

							   								WHERE  View_status='Y'  &&  Section='$no'  && Date_start <= '$cur_date'  && Date_end >= '$cur_date' && ID!='24'  

															ORDER BY ID DESC  LIMIT  $start,$end ") or die ("Can not  SELECT  table 'data' ") ;

					

					echo "<br>" ;	

					while($data=mysql_fetch_array($result)) {

								

									$id=$data["ID"]; 

									$section=$data["Section"]; 

									$title=$data["Title"]; 

									$post_by=$data["Post_by"]; 

									$post_date=$data["Post_date"]; 

					

					echo "<font size=\"2\" face=\"MS Sans Serif, Tahoma, sans-serif\" ><img src=\"images/arr_green.gif\" width=\"13\" height=\"10\" align=\"absmiddle\">&nbsp;&nbsp;<font color=\"#006699\"><a href=\"javascript:void(window.open('dbweb/admin/article/preview.php?id=$id ','','scrollbars=yes,width=480,height=480,top=0,left=0'))\">$title</a>&nbsp;&nbsp;<br> ";



			 } // จบ while



mysql_free_result($result);

}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////











/////////////////////////////////////////////////////  แสดง list box  เรียกข้อมุลจากฐานข้อมูล



function List_box() {

					

						$result = mysql_query("SELECT *  FROM  type_newpaper  ") or die ("Can not SELECT Table 'type_newpaper' "); 

						$num_rows= mysql_num_rows($result);



						if($num_rows != "") {		



															echo "<Select Name=\"select\">";

															$i=0;

													while ($i < $num_rows)  {

														

														$dbarr = mysql_fetch_array($result);

														$id_type = $dbarr[id];

														$type_name = stripslashes($dbarr[name]);

														echo "<option value=\"$id_type\">$type_name</option>";

														$i++;

													}

													echo "</Select>";

						}else {

													echo "<Select Name=\"select\">";

													echo "<option value=\"\">- ไม่มีรายการประเภทข่าว -</option>";

													echo "</Select>";

						}

}

	







	function List_num_province($pro,$no) {

			  for($i=0;$i<$no;$i++) {

			  	$check_num = mysql_query("SELECT * FROM  member_full  WHERE work_pro='$pro[$i]'  ") or die("Can not SELECT  Table 'member_full' ");

			  	$center= mysql_num_rows($check_num) ;

				echo "<b>$pro[$i] </b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; มีจำนวนแพทย์ทั้งหมด &nbsp;&nbsp;&nbsp; <b>$center </b> &nbsp;&nbsp; คน<br>";

			}	

}		







?>
