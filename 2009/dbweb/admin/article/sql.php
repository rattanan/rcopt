<?
			session_start();
			
			include("../config.inc.php");
			include("../function.inc.php");
			$sid=session_id();
			session_unregister("title");
   		    session_unregister("sdetail");
			session_unregister("post_by");
	
			$ldetail=$EditorValue;
			session_register("title","sdetail","post_by","ldetail");
			$date_start=$y1."-".$m1."-".$d1;
			$date_end=$y2."-".$m2."-".$d2;
	

	if ($Submit=="ลบไฟล์แนบ") {
				for ($i=1; $i<$countOfFile+1; $i++) {
						if ($tmpFile[$i] != "") {
							$dest = "../../file_attach/".$nameOfFile[$i];
							unlink ($dest);
							$sql = "DELETE FROM  file_attach  WHERE Id='".$tmpFile[$i]."'";
							$result = mysql_query($sql);
						}
				}
			if ($command==ADD_NEWS) {
				goURL("Addnew.php");
				exit();
			}else{
				goURL("Edit.php?id=$id");
				exit();
			}

	}elseif ($Submit=="Upload ไฟล์แนบ") {
				if ($file3!='') { 
					$name=$HTTP_POST_FILES['file3']['name'];	
					$type=substr($name,-3);
					$realname = Date("dMYs").'-AttachFile_'.date("U").".".$type;	
						if (copy ($HTTP_POST_FILES['file3']['tmp_name'],"../../file_attach/$realname")) {			
							$sql="INSERT INTO  file_attach(file_code,file_name,file_title) VALUES('$ref','$realname','$name')";
							$result=mysql_query($sql);																	
							if ($command==ADD_NEWS) {
								goURL("Addnew.php");
								exit();
							}else{
								goURL("Edit.php?id=$id");
								exit();
							}
						}else{
							if ($command==ADD_NEWS) {
								goURL("Addnew.php");
								exit();
							}else{
								goURL("Edit.php?id=$id");
								exit();
							}

						}
			   }
	}
				
	
		if ($file1!='') { 
						$realname =Date("dMY").'-Simage-'. $HTTP_POST_FILES['file1']['name'];			
							if (copy ($HTTP_POST_FILES['file1']['tmp_name'],"../../file/$realname")) {				
									$file1="$realname";
							}else{
									
							}
		}else{

		$file1=$images1;
		}

		if ($file2!='') { 
						$realname2 =Date("dMY").'-Limages-'. $HTTP_POST_FILES['file2']['name'];			
							if (copy ($HTTP_POST_FILES['file2']['tmp_name'],"../../file/$realname2")) {				
									$file2="$realname2";
							}else{
									
							}
		}else{

		$file2=$images2;

		}
		if ($command==ADD_NEWS) {			
			// อัปโหลดไฟล์ ขึ้น Server  รูปเล็ก ใหญ่ และไฟล์ต่างๆ
		
		$sql="INSERT INTO data(Section,Title,Sdetail,Ldetail,Simage,Limage,Fileadd,Post_by,Date_start,View_status,Post_date,date_end) VALUES('$type','$title','$sdetail','$detail','$file1','$file2','$ref','$post_by','$date_start','$View_status',CURDATE(),'$date_end')";		
		//	echo $sql;
				$result=mysql_query($sql);
				if (!$result) {
					echo "Error!";
				}else{

					session_unregister("title");
					session_unregister("sdetail");
					session_unregister("post_by");
					session_unregister("ldetail");
					session_unregister("ref");
					goURL("Frmlist.php");
				if (!$result) {					
									showMessage("Error !  ","Frmlist.php"); 
								}else{
									showMessage("บันทึกเรียบร้อย","Frmlist.php"); 	
								}
			exit();
					
	//		EditorValue_redit.document.body
				}

			// แก้ไขข้อมูล
		}elseif ($command==EDIT) {
				$sql="UPDATE   data  SET Section='$type',Title='$title',Sdetail='$sdetail',Ldetail='$detail',Simage='$file1',Limage='$file2',Post_by='$post_by',Date_start='$date_start',View_status='$View_status',date_end='$date_end' WHERE  ID='$id'";		
//	echo $sql;
		$result=mysql_query($sql);
			if (!$result) {					
									showMessage("Error !  ","Frmlist.php"); 
								}else{
									showMessage("แก้ไขข้อมูลเรียบร้อย","Frmlist.php"); 	
								}

									// ลบข้อมูล
		}elseif ($command=="DELETE")  {
				$sql="DELETE  FROM data  WHERE  ID='$id'";
				$result=mysql_query($sql);
					if (!$result) {					
							showMessage("Error !  ","Frmlist.php"); 
					}else{
						    showMessage("ลบข้อมูลเรียบร้อย","Frmlist.php"); 	
					}
		
		}	


?>
