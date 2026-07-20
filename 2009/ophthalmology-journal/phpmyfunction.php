<?

	global $thai_year, $eng_year, $thai_month, $eng_month;

	$thai_year = date(Y)+543;

	$eng_year = date(Y);

	$thai_month = array("", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม");

	$eng_month = array("", "January", "Febuary", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");



	

	$HEADER_ARR = array("Review Article","Medical Ethics","Case Report","Original Articles","Special Articles","Opinion","Editorial Note","Statistics" ,"ย่อวารสาร"); 

	$He_ARR = array("Review Article","Medical Ethics","Case Report","Original Articles","Special Articles","Opinion","Editorial Note","Statistics" ,"ย่อวารสาร");

	

//	$HEADER_ARR = array("Editorial Note", "Original Articles","Original","Case Report","Medical Ethics","Review Article","Opinion"); 

//	$He_ARR = array("Editorial Note", "Original Articles","Original","Case Report","Medical Ethics","Review Article","Opinion"); 



//*****************************

	function closeDB() {

		mysql_close();

	}



//*****************************

	//session_start();

	function getSession($sess_type, $sess_user) {		

		if ($sess_user == "" || $sess_type == "") {

			goURL("current.php");

			exit();

		}

	}



//*****************************

	function myDate($version, $time) {

		global $thai_year, $eng_year, $thai_month, $eng_month;

		$day = date(j);

		if ($version=="thai") {

			$month = $thai_month[date(n)];

			$myDate = "$day $month $thai_year";

		}

		if ($version=="eng") {

			$month = $eng_month[date(n)];

			$myDate = "$month, $day $eng_year";

		}



		if ($time == "true") {

			$currTime = date("H:i:s");

			$myDate = $myDate." [".$currTime."]";

			return $myDate;

		}else{

			return $myDate;

		}

	}

	

//*****************************

	function showMessage($mess, $url) {

		print "<script language = 'JavaScript'>\n";

		print "		alert('$mess')\n";

		print "</script>\n";

		if ($url != "0") {

			print  "<meta http-equiv=\"refresh\" content=\"0;url=$url\">";

		}

	}

	

//*****************************

	function goURL($url) {

		print "<meta http-equiv=\"refresh\" content=\"0;url=$url\">";

	}



	function listArray($label, $value, $selected) {

		for ($i=0; $i<count($label); $i++) {

			if ($value[$i] == $selected) {

				print "<option value=\"".$value[$i]."\" selected>".$label[$i]."</option>\n";

			}else{

				print "<option value=\"".$value[$i]."\">".$label[$i]."</option>\n";

			}

		}

	}

		function connectDB() {

		$dbhost="localhost";

		$dbuser="admin_rcopt";
		$dbpass="Tpocr200";
		$dbname="admin_rcopt";




		@mysql_connect($dbhost,$dbuser,$dbpass) or die("connect mysql มะได้อะ");

		mysql_select_db($dbname); 

	}

?>

