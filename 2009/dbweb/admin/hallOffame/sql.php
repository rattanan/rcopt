<?

	//include ("../confic.inc.php");
	//include ("../function.inc.php");
		$host="localhost";
		$username_db="rcopt";
		$password_db="admin";
		$dbname="rcopt_new";
		$link=mysql_connect($host,$username_db,$password_db);

		mysql_select_db($dbname,$link);
                mysql_query('SET CHARACTER SET tis620');
                mysql_query("SET character_set_client = tis620");
                mysql_query("SET character_set_connection = tis620");
	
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
	
		if($command=="ADD"){
		
		switch($Fame){
		case "1" : 
			$year1= $year1-543;
			$date = $year1."-".$month1."-".$day1;
			
			if($pic1!="")
				{
				$name=$HTTP_POST_FILES['pic1']['name'];	
				$type=substr($name,-3);
				$realname =Date("dMYs").'-AttachFile.'.$type;	
					if (copy ($HTTP_POST_FILES['pic1']['tmp_name'],"pic/$realname")) 
					{			
					}
				}
				$sql="INSERT INTO hallOffame1(year,nameDr,Office,history,pic,date) VALUES('$year','$DrName1','$work1','$history1','$realname','$date')";
				$result = mysql_query($sql);
				if (!$result) 
								{
									showMessage("Error !  ","hall.php"); 
								}else
								{
									goURL("hall.php");
									exit();
								}
				break; 
				
				
		case "2" : 
				$year_2 = $year_2-543;
				$date2 = $year_2."-".$month2."-".$day2;
				if($pic2!="")
				{
				$name=$HTTP_POST_FILES['pic2']['name'];	
				$type=substr($name,-3);
				$realname =Date("dMYs").'-AttachFile.'.$type;	
					if (copy ($HTTP_POST_FILES['pic2']['tmp_name'],"pic/$realname")) 
					{			
					}
				}
				
				$AB=='0';
				$sql="INSERT INTO hallOffame2(reward,noA,yearA,noB,dateB,reward2,title,nameDr,office,publish,pic) VALUES('$AB','$txtA','$year2','$txtB','$date2','$reward2','$title2','$nameDr2','$work2','$publish2','$realname')";
				
					
				$result = mysql_query($sql);
				if (!$result) 
								{
									showMessage("Error !  ","hall2.php"); 
								}else
								{
									goURL("hall2.php");
									exit();
								}
				break; 
				
				
		case "3" : 
					
				$year = $year-543;
				$date3 = $year."-".$month3."-".$day3;
				if($HTTP_POST_FILES['pic3']['name'] !="")
				{
				$name=$HTTP_POST_FILES['pic3']['name'];	
				$type=substr($name,-3);
				$realname =Date("dMYs").'-AttachFile.'.$type;	
					if (copy ($HTTP_POST_FILES['pic3']['tmp_name'],"pic/$realname")) 
					{			
					}
				}
				$sql="INSERT INTO hallOffame3(no,year,noMeeting,date,reward,title,nameDr,office,publish,pic) VALUES('$forHome3','$year3','$meeting3','$date3','$reward3','$title3','$nameDr3','$work3','$publish3','$realname')";
				//echo $sql;
				//exit();
				$result = mysql_query($sql);
				if (!$result) 
								{
									showMessage("Error !  ","hall3.php"); 
								}else
								{
									goURL("hall3.php");
									exit();
								}
		
				break; 
				
		default : break;
		}
	}
	

	// EDIT
	if($command==EDIT){
	switch($Fame){
		case "1" : 
			$year1= $year1-543;
			$date = $year1."-".$month1."-".$day1;
			if($HTTP_POST_FILES['pic1']['name']!="")
				{
				$name=$HTTP_POST_FILES['pic1']['name'];	
				$type=substr($name,-3);
				$realname =Date("dMYs").'-AttachFile.'.$type;	
					if (copy ($HTTP_POST_FILES['pic1']['tmp_name'],"pic/$realname")) 
					{			
					}
				$sql = "UPDATE hallOffame1  SET year='$year',nameDr= '$DrName1',office='$work1', history='$history1',pic='$realname',date='$date'  WHERE id = '$data_id'";
				}else{
				$sql = "UPDATE hallOffame1  SET year='$year',nameDr= '$DrName1',office='$work1', history='$history1',date='$date'  WHERE id = '$data_id'";
				
				}
				//echo $sql;
				//exit();
				$result = mysql_query($sql);
				if (!$result) 
								{
									showMessage("Error !  ","hall.php"); 
								}else
								{
									goURL("hall.php");
									exit();
								}
		
				break; 
				
				
		case "2" : 
				$year_2 = $year_2-543;
				$date2 = $year_2."-".$month2."-".$day2;
				if($HTTP_POST_FILES['pic2']['name']!="")
				{
				$name=$HTTP_POST_FILES['pic2']['name'];	
				$type=substr($name,-3);
				$realname =Date("dMYs").'-AttachFile.'.$type;	
					if (copy ($HTTP_POST_FILES['pic2']['tmp_name'],"pic/$realname")) 
					{			
					}
				}
				
				
				$AB = '0';
				if($pic2 == "" || $pic2 == null){
					$sql="UPDATE hallOffame2 SET reward='$AB',noA='$txtA',yearA='$year2',noB='$txtB',dateB='$date2',reward2='$reward2',title='$title2',nameDr='$nameDr2',office='$work2',publish='$publish2' Where id = '$data_id' ";
				}else{
					$sql="UPDATE hallOffame2 SET reward='$AB',noA='$txtA',yearA='$year2',noB='$txtB',dateB='$date2',reward2='$reward2',title='$title2',nameDr='$nameDr2',office='$work2',publish='$publish2',pic='$realname' Where id ='$data_id' ";
				}
				//echo $sql;
				//exit ();
				
				$result = mysql_query($sql);
				if (!$result) 
								{
									showMessage("Error !  ","hall2.php"); 
								}else
								{
									goURL("hall2.php");
									exit();
								}
				break; 
				
				
		case "3" : 
					$year = $year-543;
					$date3 = $year."-".$month3."-".$day3;
				if($HTTP_POST_FILES['pic3']['name'] !="")
				{
				$name=$HTTP_POST_FILES['pic3']['name'];	
				$type=substr($name,-3);
				$realname =Date("dMYs").'-AttachFile.'.$type;	
					if (copy ($HTTP_POST_FILES['pic3']['tmp_name'],"pic/$realname")) 
					{			
					}
					
				}
				
				if($HTTP_POST_FILES['pic3']['name'] !=""){
					$sql="UPDATE hallOffame3 SET no='$forHome3',year='$year3',noMeeting='$meeting3',date='$date3',reward='$reward3',title='$title3',nameDr='$nameDr3',office='$work3',publish='$publish3',pic='$realname' Where id ='$data_id' ";
				}else{
					$sql="UPDATE hallOffame3 SET no='$forHome3',year='$year3',noMeeting='$meeting3',date='$date3',reward='$reward3',title='$title3',nameDr='$nameDr3',office='$work3',publish='$publish3' Where id ='$data_id' ";
						}
				//echo $sql;
				//exit();
				$result = mysql_query($sql);
				if (!$result) 
								{
									showMessage("Error !  ","hall3.php"); 
								}else
								{
									goURL("hall3.php");
									exit();
								}
		
				break; 
		}
	}	
	
				
		
		// ลบข้อมูล
		
		
		if ($command=="DELETE")  
		{		switch($del)
					{
					case "1":$sql="DELETE  FROM hallOffame1  WHERE  id='$id'"; break;
					case "2":$sql="DELETE  FROM hallOffame2  WHERE  id='$id'"; break;
					case "3":$sql="DELETE  FROM hallOffame3  WHERE  id='$id'"; break;	
					}
				$result=mysql_query($sql);
					
					switch($del)
			{
					case "1":
						if (!$result) {					
							showMessage("Error !  ","hall.php"); 
									
						}else{
						    showMessage("ลบข้อมูลเรียบร้อย","hall.php"); 			
						} 
					break;
					
					case "2":
						if (!$result) {					
								showMessage("Error !  ","hall2.php"); 
										
						}else{
							    showMessage("ลบข้อมูลเรียบร้อย","hall2.php"); 
										
						} 
					break;
					
					
					case "3":
						if (!$result) {					
								showMessage("Error !  ","hall3.php"); 
										
						}else{
							    showMessage("ลบข้อมูลเรียบร้อย","hall3.php"); 
										
						}
						break;
			}
		}	
	
?>
