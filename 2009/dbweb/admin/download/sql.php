<?
			include("../them/head.php");
			include("../config.inc.php");
			include("../function.inc.php");
			$date_start=$y1."-".$m1."-".$d1;
			if ($command=='ADD_CAT') {
			//  อับโหลดรูป
					if ($file!='') { 
					$name=$HTTP_POST_FILES['file']['name'];	
					$realname =Date("dMYs").'-banner-'. $name;	
					//	if (copy ($HTTP_POST_FILES['file']['tmp_name'],"../../banner/$realname")) {			
					//			$realname=$realname;	
					//	}else{
					//			showMessage("ไม่สามารถสร้างรูป banner ได้!","Frmlist_cat.php");
					//			$realname='';
					//	}
					}
					$sql="INSERT  INTO  download_cat(cat_name,cat_detail,cat_banner,view_status,permission)  VALUES('$cat_name','$cat_detail','$realname','$view_status','$permission')";
					$result=mysql_query($sql);
							if  (!$result) {
									showMessage("error!","Frmlist_cat.php"); 	
							}else{
									showMessage("เพิ่มข้อมูลเรียบร้อย","Frmlist_cat.php"); 	
							}
		
			}elseif($command==EDIT_CAT) {
				if ($file!='') { 
					$name=$HTTP_POST_FILES['file']['name'];	
					$realname =$file_tmp;
					if ($file_tmp!='') {
							unlink("../../banner/$realname");
					}
						if (copy ($HTTP_POST_FILES['file']['tmp_name'],"../../banner/$realname")) {			
								$realname=$realname;	
						}else{
								showMessage("ไม่สามารถสร้างรูป banner ได้!","Frmlist_cat.php");
								$realname='';
						}
					}else{
								$realname=$file_tmp;
					}		
							$sql="UPDATE  download_cat  SET  	cat_name='$cat_name',cat_detail='$cat_detail',cat_banner='$realname',view_status='$view_status',permission='$permission'  WHERE  Id='$id'";
						//	echo $sql;
					$result=mysql_query($sql);
							if  (!$result) {
									showMessage("error!","Frmlist_cat.php"); 	
							}else{
									showMessage("แก้ไขข้อมูลเรียบร้อย","Frmlist_cat.php"); 	
							}
			
			}elseif($command==DELETE_CAT){

				// งค้นหาไฟล์ก่อน
				$sql1="SELECT *  FROM  download WHERE  cat_id='$id'";
					$result1=mysql_query($sql1);
					while($data1=mysql_fetch_array($result1)){
							$file=$data["file"];
									if  ($file!='') {
													unlink("../../dowload/$file");
									}
					}

			// งลบออจากตาราง
				$sql2="DELETE  FROM  download WHERE  cat_id='$id'";
				$result2=mysql_query($sql2);

				$sql="DELETE  FROM  download_cat  WHERE  Id='$id'";
			//	echo $sql;
				$result=mysql_query($sql);
							if  (!$result) {
									showMessage("error!","Frmlist_cat.php"); 	
							}else{
									unlink("../../banner/$file_cat");
									showMessage("ลบข้อมูลเรียบร้อย","Frmlist_cat.php"); 	
							}


			}elseif($command=='ADD_NEW')  {
					
		//  อับโหลดรูป
					if ($file!='') { 
					$name=$HTTP_POST_FILES['file']['name'];	
					$realname =Date("dMYs").'-download-'. $name;	
						if (copy ($HTTP_POST_FILES['file']['tmp_name'],"../../download/$realname")) {			
								$realname=$realname;	
						}else{
								showMessage("ไม่สามารถสร้างรูป banner ได้!","Frmlist_cat.php");
								$realname='';
						}
					}
					$sql="INSERT  INTO  download(download_name,url,detail,post_by,date_start,file,view_status,permission,ans_permission,vote_status)   VALUES('$title','$url','$detail','$post_by','$date_start','$realname','$view_status','$permission','$ans_permission','$poll_status')";
			//		echo $sql;
					$result=mysql_query($sql);
							if  (!$result) {
									showMessage("error!","Frmlist.php?cat=all"); 	
							}else{
									showMessage("เพิ่มข้อมูลเรียบร้อย","Frmlist_cat.php"); 	
							}
			}elseif($command=='EDIT') {

		if ($file!='') { 
					$name=$HTTP_POST_FILES['file']['name'];	
					$realname =$file_tmp;	
					if ($file_tmp!='') {
							unlink("../../download/".$file_tmp);
					}
						if (copy ($HTTP_POST_FILES['file']['tmp_name'],"../../download/$realname")) {			
								$realname=$realname;	
						}else{
								showMessage("ไม่สามารถสร้างรูป banner ได้!","Frmlist_cat.php");
								$realname='';
						}
			}else{
					$realname=$file_tmp;
			}
					$sql="UPDATE  download  SET download_name='$title',url='$url',detail='$detail',post_by='$post_by',date_start='$date_start',file='$realname',view_status='$view_status',permission='$permission',ans_permission='$ans_permission',vote_status='$poll_status'   WHERE  Id='$id'";
		//	echo $sql;
					$result=mysql_query($sql);
							if  (!$result) {
									showMessage("error!","Frmlist_cat.php"); 	
							}else{
									showMessage("แก้ไขข้อมูลเรียบร้อย","Frmlist_cat.php"); 	
							}

			}elseif($command=='DELETE') {
				$sql="DELETE  FROM  download  WHERE  Id='$id'";
				echo $sql;
				
				$result=mysql_query($sql);
							if  (!$result) {
									showMessage("error!","Frmlist_cat.php"); 	
							}else{
									unlink("../../download/$file");
									showMessage("ลบข้อมูลเรียบร้อย","Frmlist_cat.php"); 	
							}

			}
			

?>