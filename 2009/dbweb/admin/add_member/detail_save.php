<?

/*session_start() ;
if(!session_is_registered("txtuser") ) {
echo "<center><b><br><br><br><br><font size='5' face='MS Sans Serif' color='red' >--- สำหรับ admin เท่านั้น ---- </font><b></center>" ;
echo "<meta http-equiv='refresh' content='1;url=../index.php'>" ; 
exit() ;
}*/

	include("../config.inc.php");

	
				
		$birthday="$arr_d - $arr_m - $arr_y";


		$fname_th = htmlspecialchars(trim($fname_th));
		$lname_th = htmlspecialchars(trim($lname_th));
		$fname_en = htmlspecialchars(trim($fname_en));
		$lname_en = htmlspecialchars(trim($lname_en));

			if  ($pic != "none") { 
						$name=$HTTP_POST_FILES['pic']['name'];	
						$realname =Date("YmdHis").'-member-'. $name;	
						if (copy ($HTTP_POST_FILES['pic']['tmp_name'],"../../../pic_mem/$realname")) {
								$pic_name=$realname;
						}	

			$result = mysql_query("UPDATE  member_full  SET type_mem='$type_mem',title='$title',fname_th='$fname_th',lname_th='$lname_th',fname_en='$fname_en',lname_en='$lname_en',user='$username',password='$password',birthday='$birthday',catlog='$catlog',type='$type',doctor_skill='$doctor_skill',code='$code',idcard='$idcard',pic='$pic_name',webpage='$webpage',time_work='$time_work',home_permision='$home_permision',home_address='$home_address',home_district='$home_district',home_pro='$home_pro',home_zip='$home_zip',home_tel='$home_tel',home_mobile='$home_mobile',home_email='$home_email',work_permision='$work_permision',work_hot='$work_hot',work_address='$work_address',work_district='$work_district',work_pro='$work_pro',work_zip='$work_zip',work_tel='$work_tel' WHERE id='$id'") or die("UPDATE  member_full  SET type_mem='$type_mem',title='$title',fname_th='$fname_th',lname_th='$lname_th',fname_en='$fname_en',lname_en='$lname_en',birthday='$birthday',catlog='$catlog',type='$type',doctor_skill='$doctor_skill',code='$code',idcard='$idcard',pic='$pic_name',webpage='$webpage',time_work='$time_work',home_permision='$home_permision',home_address='$home_address',home_district='$home_district',home_pro='$home_pro',home_zip='$home_zip',home_tel='$home_tel',home_mobile='$home_mobile',home_email='$home_email',work_permision='$work_permision',work_hot='$work_hot',work_address='$work_address',work_district='$work_district',work_pro='$work_pro',work_zip='$work_zip',work_tel='$work_tel' WHERE id='$id'");
			}
			else{

				
				$result = mysql_query("UPDATE  member_full  SET type_mem='$type_mem',title='$title',fname_th='$fname_th',lname_th='$lname_th',fname_en='$fname_en',lname_en='$lname_en',user='$username',password='$password',birthday='$birthday',catlog='$catlog',type='$type',doctor_skill='$doctor_skill',code='$code',idcard='$idcard',webpage='$webpage',time_work='$time_work',home_permision='$home_permision',home_address='$home_address',home_district='$home_district',home_pro='$home_pro',home_zip='$home_zip',home_tel='$home_tel',home_mobile='$home_mobile',home_email='$home_email',work_permision='$work_permision',work_hot='$work_hot',work_address='$work_address',work_district='$work_district',work_pro='$work_pro',work_zip='$work_zip',work_tel='$work_tel' WHERE id='$id'") or die("UPDATE  member_full  SET type_mem='$type_mem',title='$title',fname_th='$fname_th',lname_th='$lname_th',fname_en='$fname_en',lname_en='$lname_en',birthday='$birthday',catlog='$catlog',type='$type',doctor_skill='$doctor_skill',code='$code',idcard='$idcard',webpage='$webpage',time_work='$time_work',home_permision='$home_permision',home_address='$home_address',home_district='$home_district',home_pro='$home_pro',home_zip='$home_zip',home_tel='$home_tel',home_mobile='$home_mobile',home_email='$home_email',work_permision='$work_permision',work_hot='$work_hot',work_address='$work_address',work_district='$work_district',work_pro='$work_pro',work_zip='$work_zip',work_tel='$work_tel' WHERE id='$id'");	

			}					


			
				if (!$result) {

										echo "<br><br><br><center><font size='3' face='MS Sans Serif' color='red'>!! ---- ไม่สามารถแก้ไขได้ ----" ;
										echo "<br><br><br><center><font size='2' face='MS Sans Serif' color='red'> ......กรุณาตรวจสอบ	 <br><br> " ;
										echo "<meta http-equiv='refresh' content='1;url=old_member.php'>" ; 
										exit;
						}
						else{
										echo "<br><b><br><br><br><br><br><br><br><center><font size='3' face='MS Sans Serif' color='blue'>แก้ไขเรียบร้อยแล้ว<br><br>" ;
										echo"<input style=\"BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif\" type=submit size=15 value=\"ปิดหน้าต่างนี้\" name=Submit onclick=\"window.close( )\">";
										exit;
						}

?>
