<?

// ข้อมูลผู้ใช้ต่างๆ

			

		if ($_SERVER['HTTP_CLIENT_IP']) { 

				$IP = $_SERVER['HTTP_CLIENT_IP'];

		} elseif (ereg("[0-9]",$_SERVER["HTTP_X_FORWARDED_FOR"] )) { 

				$IP = $_SERVER["HTTP_X_FORWARDED_FOR"];

		} else { 

				$IP = $_SERVER["REMOTE_ADDR"];

		}



			$remote_host=$_SERVER["REMOTE_HOST"];  //  ชื่อ server client

			$server_name=$_SERVER["SERVER_NAME"];  // server ให้บริการ

			$server_protocol=$_SERVER["SERVER_PROTOCOL"];  // protocol

			$http_user_agent=$_SERVER["HTTP_USER_AGENT"]; // ชนิดเบราเซอร์ที่เรียกมา



// จบ





//  แสดงเวลาเป็นไทย

//(1) ปรับเวลาให้ตรงกับเวลาเมืองไทย กรณีที่ server อยู่ที่เมืองนอก โดยความสำคัญอยู่ที่ตัวแปร $hour และ $min 

	$hour = 0;   //ปรับให้ตรงตามต้องการ

	$min = 10;  //ปรับให้ตรงตามต้องการ

	$Year = date("Y")+543;

	$thaiweekFull=array("วันอาทิตย์ ที่","วันจันทร์ ที่","วันอังคาร ที่","วันพุธ ที่","วันพฤหัสบดี ที่","วันศุกร์ ที่","วันเสาร์ ที่");

	$thaimonthFull=array("","มกราคม","กุมภาพันธ์","มีนาคม","เมษายน","พฤษภาคม","มิถุนายน","กรกฎาคม","สิงหาคม","กันยายน","ตุลาคม", "พฤศจิกายน","ธันวาคม");

	$thaimonth=array("ม.ค.","ก.พ.","มี.ค.","เม.ย.","พ.ค.","มิ.ย.","ก.ค.","ส.ค.","ก.ย.","ต.ค.", "พ.ย.","ธ.ค.");



	//คุณสามารถเลือกใช้งานได้ 3 อย่างคือ.. $mdate หรือ $ThaiDate หรือ $ThaiDateFull



	// 3 ส.ค. 2544

	$mdate = date("j ",mktime( date("H")+$hour, date("i")+$min )). $thaimonth[date("m")-1]." ".$Year; 



	// 3 ส.ค. 2544 เวลา 12:36 น.

	$ThaiDate = date("j ").$thaimonth[date("m")-1]." ".$Year.date(" เวลา H:i น.",mktime( date("H")+$hour, date("i")+$min )); 

	

	// วันศุกร์ที่ 3 ส.ค. 2544 เวลา 12:36 น.

	$ThaiDateFull = $thaiweekFull[date("w")]. date(" j "). $thaimonthFull[date("m")-1]. " ". $Year . date(" เวลา H:i น.",mktime( date("H")+$hour, date("i")+$min )); 



	// ได้ค่าเป็น วินาที นับจากปี ค.ศ.1900

	$Logtime = date("U",mktime( date("H")+$hour, date("i")+$min ));

// ฟังก์ชั่นตัดคำหยาบซึ่งสามารถเพิ่มคำที่ต้องการตัดได้

	function CheckRude($temp){

		$wordrude = array("ashole","a s h o l e","a.s.h.o.l.e","bitch","b i t c h","b.i.t.c.h","shit","s h i t","s.h.i.t","fuck","dick","f u c k","d i c k","f.u.c.k","d.i.c.k","มึง","มึ ง","ม ึ ง","ม ึง","มงึ","มึ.ง","มึ_ง","มึ-ง","มึ+ง","กู","ควย","ค ว ย","ค.ว.ย","คอ วอ ยอ","คอ-วอ-ยอ","ปี้","เหี้ย","ไอ้เหี้ย","เฮี้ย","ชาติหมา","ชาดหมา","ช า ด ห ม า","ช.า.ด.ห.ม.า","ช า ติ ห ม า","ช.า.ติ.ห.ม.า","สัดหมา","สัด","เย็ด","หี","สันดาน","แม่ง","ระยำ","ส้นตีน","แตด") ;

		$wordchange = ("<font color=red>***</font>") ;



		for ( $i=0 ; $i<sizeof($wordrude) ; $i++ ){

			$temp = eregi_replace ($wordrude[$i] ,$wordchange ,$temp);

		}

		return ( $temp ) ;

		

		

	}

	function goURL($url) {

		print "<meta http-equiv=\"refresh\" content=\"0;url=$url\">";

	}

	

	function showMessage($mess, $url) {

		print "<script language = 'JavaScript'>\n";

		print "     mess = \"".$mess."\";\n";

		print "		alert(mess)\n";

		print "</script>\n";

		if ($url != "null") {

			print  "<meta http-equiv=\"refresh\" content=\"0;url=$url\">";

		}

	}



	function listInt($start, $end, $selected) {

		for ($i=$start; $i<($end+1); $i++) {

			if ($i == $selected) {

				print "<option value=\"".$i."\" selected>".$i."</option>\n";

			}else{

				print "<option value=\"".$i."\">".$i."</option>\n";

			}

		}

	}

	

	function listMonth($selected) {

		global $thaimonthFull;

		for ($i=1; $i<13; $i++) {

			$fm = sprintf("%02d", $i);

			if ($i == (int)$selected) {

				print "<option value=\"".$fm."\" selected>".$thaimonthFull[$i]."</option>\n";

			}else{

				print "<option value=\"".$fm."\">".$thaimonthFull[$i]."</option>\n";

			}

		}

	}



		function listDay($selected) {

		for ($i=1; $i<32; $i++) {

			$fm = sprintf("%02d", $i);

			if ($i == (int)$selected) {

				print "<option value=\"".$fm."\" selected>".$i."</option>\n";

			}else{

				print "<option value=\"".$fm."\">".$i."</option>\n";

			}

		}

	}





		function listYear($selected) {

		for ($i=date("Y"); $i<=date("Y")+9; $i++) {

			$th = $i + 543;

			if ($i == $selected) {

				print "<option value=\"".$i."\" selected>".$th."</option>\n";

			}else{

				print "<option value=\"".$i."\">".$th."</option>\n";

			}

		}

		}



	function  goback()

	{

	echo "<center><input type='submit' name='Submit' value='Submit'  onClick='history.go(-1)'></center>";

	}



	function isImageFile($fn) {

		$ext= strtolower(substr($fn, -3));

		

		if ($ext == "gif" || $ext == "jpg" || $ext == "bmp") {

			return true;

		}else{

			return false;

		}

	}

	

	

	$allow = "abcdefghijkmnpqrstuvwxyz2345678910ABCDEFGHIJKLMNOPQRSTUVWXYZ"; 

        srand((double)microtime()*1000000); 

        for($i=0; $i<6; $i++) { 

                $randomcode .= $allow[rand()%strlen($allow)]; 

        } 

		$randomc=$randomcode;

		

		 

		

	function resizingImage($img_url, $max) {	

			#$MAX = 100;

			#$img_url = "http://localhost/phpmyadmin/images/pma_logo.png";



			$currentimagesize = getimagesize($img_url);

				

			$image_width = $currentimagesize[0];

			$image_height = $currentimagesize[1];

			

			if ($image_width > $max || $image_height > $max) {

				if ($image_width > $max) {

					$sizefactor = (double)($max/$image_width);

				}else{

					$sizefactor = (double)($max/$image_height);

				}

			}else{

				$sizefactor = 1;

			}



			$newwidth = (int)($image_width * $sizefactor);

			$newheight = (int)($image_height * $sizefactor);



			$image = "<img src=\"".$img_url."\" width=".$newwidth." height=".$newheight." border=0>";

			

			if ($sizefactor != 1) {

				//print "<a href='".$img_url."' target='_blank'>";

				print $image;

				//print "</a>";

			}else{

				print $image;

			}

		}



function Counter_Count(){

	// การนับ

	$sql = "SELECT counter ";

	$sql .= "FROM counter ";

	$sql .= "WHERE edit = NOW() ";

	$sql .= "LIMIT 1 ";

	$db_query = mysql_query($sql) or die($sql);

	$num_rows = mysql_num_rows($db_query);

		if($num_rows>0){

			$sql = "UPDATE counter ";

			$sql .= "SET counter = counter+1 ";

			$sql .= "WHERE edit = NOW() ";

			mysql_query($sql) or die($sql);

		}else{

			$sql = "INSERT INTO counter (counter,edit,active) ";

			$sql .= "VALUES('1',NOW(),'1') ";

			mysql_query($sql) or die($sql);

		}

	echo "<script language=\"javascript\">\n";

	echo "window.location='index.html';\n";

	echo "</script>\n";

}



function Couter_Display(){

	// การแสดงผล

	$sql="SELECT SUM(counter) as counter FROM counter WHERE active = '1' ";

	$db_query_counter = mysql_query($sql) or die("ไม่สามารถประมวลผลได้");

	$result_counter=mysql_fetch_array($db_query_counter);

	$counter=$result_counter[counter];



    $lenght = strlen($counter);

	switch($lenght){

		case "1" :

			$counter_number="<img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\">";

			break;

		case "2" :

			$counter_number="<img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\">";

			break;

		case "3" :

			$counter_number="<img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\">";

			break;

		case "4" :

			$counter_number="<img src=\"images/0.png\"><img src=\"images/0.png\"><img src=\"images/0.png\">";

			break;

		case "5" :

			$counter_number="<img src=\"images/0.png\"><img src=\"images/0.png\">";

			break;

		case "6" :

			$counter_number="<img src=\"images/0.png\">";

			break;

		default:

			$counter_number="";

			break;

	}



	for($a=0;$a<=$lenght-1;$a++){

		$number=$counter-10*floor($counter/10);

		$counter=floor($counter/10);

		$image[$lenght-$a]=$number;

	}



	for($a=1;$a<=$lenght;$a++)

		$counter_number.="<img src=\"images/$image[$a].png\">";

?>

<?=$counter_number?>

<?

}

?>

