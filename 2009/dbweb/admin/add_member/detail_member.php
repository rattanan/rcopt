<?
session_start();
include "../config.inc.php";
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
</head>

<body>
<table width="94%" border="0" cellpadding="0" cellspacing="0">
  <tr> 
    <td valign="top"> <div class=texthead align=center><b> </b> </div>
      <form action="detail_save.php" method="post" enctype="multipart/form-data" name="checkForm" id="checkForm" onSubmit="return check()">
        <p></p>
        <table class=textnew cellspacing=1 cellpadding=3 width="100%" border=0>
          <tbody>
            <tr bgcolor="#FFFFFF"> 
              <td colspan="2"><div align="center"><b> 
                  <?php

$sql = mysql_query("SELECT * FROM member_full  WHERE  id = '$id' ");
$row = mysql_fetch_array($sql) ;
 $dk =$row['doctor_skill'] ;

	 $hp =$row['home_pro'] ;
	  $wp =$row['work_pro'] ;
	   $tp =$row['type'] ;
	    $home_p =$row['home_permision'] ;
		 $work_p =$row['work_permision'] ;
	
?>
                  แสดง/แก้ไข ข้อมูลของสมาชิก</b></div></td>
            </tr>
            <tr valign="top"> 
              <td colspan="2"> <table cellspacing=0 cellpadding=3 width="100%" border=0>
                  <tbody>
                    <tr class=textnew bgcolor=#003333> 
                      <td colspan="3" valign="top"><b><font color="#FFFFFF">ส่วนที่ 
                        1 ข้อมูลส่วนตัว</font></b> </td>
                    </tr>
                    <tr class=textnew bgcolor=#f2fff2> 
                      <td width="24%"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1>คำนำหน้า 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=title 

                        style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['title'] ; ?>" size=15 

                        maxlength=20>
                        <font 

                        color=#ff0000><strong>*</strong></font> </font></td>
                    </tr>
                    <tr class=textnew bgcolor=#f2fff2> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">ชื่อ 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=fname_th 

                        style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['fname_th'] ; ?>" size=15 

                        maxlength=20>
                        (ภาษาไทย) <font 

                        color=#ff0000><strong>*</strong></font></font></td>
                    </tr>
                    <tr class=textnew bgcolor=#f2fff2> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">นามสกุล 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=lname_th 

                        style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['lname_th'] ; ?>" size=15 

                        maxlength=20>
                        <font 

                        color=#ff0000><strong>*</strong></font> </font></td>
                    </tr>
                    <tr class=textnew bgcolor=#f2fff2> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">ชื่อ 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=fname_en style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['fname_en'] ; ?>" size=15 maxlength=20>
                        (ภาษาอังกฤษ) <font color=#ff0000><strong>*</strong></font></font></td>
                    </tr>
                    <tr class=textnew bgcolor=#f2fff2><td bgcolor="#f2fff2"><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">นามสกุล 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=lname_en style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['lname_en'] ; ?>" size=15  maxlength=20>
                        <font color=#ff0000><strong>*</strong></font> </font></td>
                    </tr>
						  <tr class=textnew bgcolor=#f2fff2><td bgcolor="#f2fff2"><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">Username 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=username style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['user'] ; ?>" size=15  maxlength=20>
                        <font color=#ff0000><strong>*</strong></font> </font></td>
                    </tr>
						  <tr class=textnew bgcolor=#f2fff2><td bgcolor="#f2fff2"><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">Password 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=password style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['password'] ; ?>" size=15  maxlength=20>
                        <font color=#ff0000><strong>*</strong></font> </font></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">วัน 
                        เดือน ปี เกิด :</font></strong></td>
                      <td colspan="2" bgcolor="#F4F2F7"> <font size="2" face="MS Sans Serif, Tahoma, sans-serif"> 
                        <?php 					
					
					$birthday =  $row['birthday'];
					$date =explode("-", $birthday);
					$d=trim($date[0]) ;
					$m=trim($date[1]) ;
					$y=trim($date[2]) ;
				//	echo "$y";
					?>
                        <select name="arr_d" id="arr_d" style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" >
                          <option value="1" <?php if($d=="1"){ echo "selected" ; } ?>>1</option>
                          <option value="2" <?php if($d=="2"){ echo "selected" ; } ?>>2</option>
                          <option value="3" <?php if($d=="3"){ echo "selected" ; } ?>>3</option>
                          <option value="4" <?php if($d=="4"){ echo "selected" ; } ?>>4</option>
                          <option value="5" <?php if($d=="5"){ echo "selected" ; } ?>>5</option>
                          <option value="6" <?php if($d=="6"){ echo "selected" ; } ?>>6</option>
                          <option value="7" <?php if($d=="7"){ echo "selected" ; } ?>>7</option>
                          <option value="8" <?php if($d=="8"){ echo "selected" ; } ?>>8</option>
                          <option value="9" <?php if($d=="9"){ echo "selected" ; } ?>>9</option>
                          <option value="10" <?php if($d=="10"){ echo "selected" ; } ?>>10</option>
                          <option value="11" <?php if($d=="11"){ echo "selected" ; } ?>>11</option>
                          <option value="12" <?php if($d=="12"){ echo "selected" ; } ?>>12</option>
                          <option value="13" <?php if($d=="13"){ echo "selected" ; } ?>>13</option>
                          <option value="14" <?php if($d=="14"){ echo "selected" ; } ?>>14</option>
                          <option value="15" <?php if($d=="15"){ echo "selected" ; } ?>>15</option>
                          <option value="16" <?php if($d=="16"){ echo "selected" ; } ?>>16</option>
                          <option value="17" <?php if($d=="17"){ echo "selected" ; } ?>>17</option>
                          <option value="18" <?php if($d=="18"){ echo "selected" ; } ?>>18</option>
                          <option value="19" <?php if($d=="19"){ echo "selected" ; } ?>>19</option>
                          <option value="20" <?php if($d=="20"){ echo "selected" ; } ?>>20</option>
                          <option value="21" <?php if($d=="21"){ echo "selected" ; } ?>>21</option>
                          <option value="22" <?php if($d=="22"){ echo "selected" ; } ?>>22</option>
                          <option value="23" <?php if($d=="23"){ echo "selected" ; } ?>>23</option>
                          <option value="24" <?php if($d=="24"){ echo "selected" ; } ?>>24</option>
                          <option value="25" <?php if($d=="25"){ echo "selected" ; } ?>>25</option>
                          <option value="26" <?php if($d=="26"){ echo "selected" ; } ?>>26</option>
                          <option value="27" <?php if($d=="27"){ echo "selected" ; } ?>>27</option>
                          <option value="28" <?php if($d=="28"){ echo "selected" ; } ?>>28</option>
                          <option value="29" <?php if($d=="29"){ echo "selected" ; } ?>>29</option>
                          <option value="30" <?php if($d=="30"){ echo "selected" ; } ?>>30</option>
                          <option value="31" <?php if($d=="31"){ echo "selected" ; } ?>>31</option>
                        </select>
                        / 
                        <select name="arr_m" id="select2" style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" >
                          <option value="มกราคม" <?php if($m=="มกราคม"){ echo "selected" ; } ?>>มกราคม</option>
                          <option value="กุมภาพันธ์" <?php if($m=="กุมภาพันธ์"){ echo "selected" ; } ?>>กุมภาพันธ์</option>
                          <option value="มีนาคม" <?php if($m=="มีนาคม"){ echo "selected" ; } ?>>มีนาคม</option>
                          <option value="เมษายน" <?php if($m=="เมษายน"){ echo "selected" ; } ?>>เมษายน</option>
                          <option value="พฤษภาคม" <?php if($m=="พฤษภาคม"){ echo "selected" ; } ?>>พฤษภาคม</option>
                          <option value="มิถุนายน" <?php if($m=="มิถุนายน"){ echo "selected" ; } ?>>มิถุนายน</option>
                          <option value="กรกฎาคม" <?php if($m=="กรกฎาคม"){ echo "selected" ; } ?>>กรกฎาคม</option>
                          <option value="สิงหาคม" <?php if($m=="สิงหาคม"){ echo "selected" ; } ?>>สิงหาคม</option>
                          <option value="กันยายน" <?php if($m=="กันยายน"){ echo "selected" ; } ?>>กันยายน</option>
                          <option value="ตุลาคม" <?php if($m=="ตุลาคม"){ echo "selected" ; } ?>>ตุลาคม</option>
                          <option value="พฤศจิกายน" <?php if($m=="พฤศจิกายน"){ echo "selected" ; } ?>>พฤศจิกายน</option>
                          <option value="ธันวาคม" <?php if($m=="ธันวาคม"){ echo "selected" ; } ?>>ธันวาคม</option>
                        </select>
                        / 
                        <select name="arr_y" id="select3" style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" >
                          <option value="2490" <?php if($y=="2490"){ echo "selected" ; } ?>>2490</option>
                          <option value="2491" <?php if($y=="2491"){ echo "selected" ; } ?>>2491</option>
                          <option value="2492" <?php if($y=="2492"){ echo "selected" ; } ?>>2492</option>
                          <option value="2493" <?php if($y=="2493"){ echo "selected" ; } ?>>2493</option>
                          <option value="2494" <?php if($y=="2494"){ echo "selected" ; } ?>>2494</option>
                          <option value="2495" <?php if($y=="2495"){ echo "selected" ; } ?>>2495</option>
                          <option value="2496" <?php if($y=="2496"){ echo "selected" ; } ?>>2496</option>
                          <option value="2497" <?php if($y=="2497"){ echo "selected" ; } ?>>2497</option>
                          <option value="2498" <?php if($y=="2498"){ echo "selected" ; } ?>>2498</option>
                          <option value="2499" <?php if($y=="2499"){ echo "selected" ; } ?>>2499</option>
                          <option value="2500" <?php if($y=="2500"){ echo "selected" ; } ?>>2500</option>
                          <option value="2501" <?php if($y=="2501"){ echo "selected" ; } ?>>2501</option>
                          <option value="2502" <?php if($y=="2502"){ echo "selected" ; } ?>>2502</option>
                          <option value="2503" <?php if($y=="2503"){ echo "selected" ; } ?>>2503</option>
                          <option value="2504" <?php if($y=="2504"){ echo "selected" ; } ?>>2504</option>
                          <option value="2505" <?php if($y=="2505"){ echo "selected" ; } ?>>2505</option>
                          <option value="2506" <?php if($y=="2506"){ echo "selected" ; } ?>>2506</option>
                          <option value="2507" <?php if($y=="2507"){ echo "selected" ; } ?>>2507</option>
                          <option value="2508" <?php if($y=="2508"){ echo "selected" ; } ?>>2508</option>
                          <option value="2509" <?php if($y=="2509"){ echo "selected" ; } ?>>2509</option>
                          <option value="2510" <?php if($y=="2510"){ echo "selected" ; } ?>>2510</option>
                          <option value="2511" <?php if($y=="2511"){ echo "selected" ; } ?>>2511</option>
                          <option value="2512" <?php if($y=="2512"){ echo "selected" ; } ?>>2512</option>
                          <option value="2513" <?php if($y=="2513"){ echo "selected" ; } ?>>2513</option>
                          <option value="2514" <?php if($y=="2514"){ echo "selected" ; } ?>>2514</option>
                          <option value="2515" <?php if($y=="2515"){ echo "selected" ; } ?>>2515</option>
                          <option value="2516" <?php if($y=="2516"){ echo "selected" ; } ?>>2516</option>
                          <option value="2517" <?php if($y=="2517"){ echo "selected" ; } ?>>2517</option>
                          <option value="2518" <?php if($y=="2518"){ echo "selected" ; } ?>>2518</option>
                          <option value="2519" <?php if($y=="2519"){ echo "selected" ; } ?>>2519</option>
                          <option value="2520" <?php if($y=="2520"){ echo "selected" ; } ?>>2520</option>
                          <option value="2521" <?php if($y=="2521"){ echo "selected" ; } ?>>2521</option>
                          <option value="2522" <?php if($y=="2522"){ echo "selected" ; } ?>>2522</option>
                          <option value="2523" <?php if($y=="2523"){ echo "selected" ; } ?>>2523</option>
                          <option value="2524" <?php if($y=="2524"){ echo "selected" ; } ?>>2524</option>
                          <option value="2525" <?php if($y=="2525"){ echo "selected" ; } ?>>2525</option>
                          <option value="2526" <?php if($y=="2526"){ echo "selected" ; } ?>>2526</option>
                          <option value="2527" <?php if($y=="2527"){ echo "selected" ; } ?>>2527</option>
                          <option value="2528" <?php if($y=="2528"){ echo "selected" ; } ?>>2528</option>
                          <option value="2529" <?php if($y=="2529"){ echo "selected" ; } ?>>2529</option>
                          <option value="2530" <?php if($y=="2530"){ echo "selected" ; } ?>>2530</option>
                          <option value="2531" <?php if($y=="2531"){ echo "selected" ; } ?>>2531</option>
                          <option value="2532" <?php if($y=="2532"){ echo "selected" ; } ?>>2532</option>
                          <option value="2533" <?php if($y=="2533"){ echo "selected" ; } ?>>2533</option>
                          <option value="2534" <?php if($y=="2534"){ echo "selected" ; } ?>>2534</option>
                          <option value="2535" <?php if($y=="2535"){ echo "selected" ; } ?>>2535</option>
                          <option value="2536" <?php if($y=="2536"){ echo "selected" ; } ?>>2536</option>
                          <option value="2537" <?php if($y=="2537"){ echo "selected" ; } ?>>2537</option>
                          <option value="2538" <?php if($y=="2538"){ echo "selected" ; } ?>>2538</option>
                          <option value="2539" <?php if($y=="2539"){ echo "selected" ; } ?>>2539</option>
                          <option value="2540" <?php if($y=="2540"){ echo "selected" ; } ?>>2540</option>
                        </select>
                        </font></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">วุฒิบัตร 
                        พ.ศ. :</font></strong></td>
                      <td colspan="2" bgcolor="#F4F2F7"> <font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=catlog 

                        style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['catlog'] ; ?>" size=5 

                        maxlength=20>
                        </font><font size="2" face="MS Sans Serif, Tahoma, sans-serif">&nbsp; 
                        </font></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td rowspan="2" valign="middle"><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">ประเภท 
                        :</font></strong></td>
                      <td width="27%" bgcolor="#F4F2F7" class="naomaltext"> <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
                        <input name="type" type="radio" value="แพทย์"  <?php if($tp=="แพทย์") { echo "checked" ;}  ?>>
                        แพทย์ </font></td>
                      <td width="49%" bgcolor="#F4F2F7" class="naomaltext"> <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
                        <input type="radio" name="type" value="แพทย์เฉพาะทาง" <?php if($tp=="แพทย์เฉพาะทาง") { echo "checked" ;}  ?>>
                        แพทย์เฉพาะทาง </font></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td bgcolor="#F4F2F7" class="naomaltext"> <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
                        <input type="radio" name="type" value="นักศึกษาแพทย์" <?php if($tp=="นักศึกษาแพทย์") { echo "checked" ;}  ?>>
                        นักศึกษาแพทย์</font></td>
                      <td bgcolor="#F4F2F7" class="naomaltext"> <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
                        <input type="radio" name="type" value="แพทย์ประจำบ้าน" <?php if($tp=="แพทย์ประจำบ้าน") { echo "checked" ;}  ?>>
                        แพทย์ประจำบ้าน</font></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">แพทย์ผู้เชี่ยวชาญด้าน 
                        : </font></strong></td>
                      <td colspan="2" bgcolor="#F4F2F7"> <select name="doctor_skill" id="select12" style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" >
                          <option value=""  <?php if($dk==""){ echo "selected" ; } ?>>--- 
                          กรุณาเลือก ---</option>
                          <option value="ศัลยศาสตร์" <?php if($dk=="ศัลยศาสตร์"){ echo "selected" ; } ?>>ศัลยศาสตร์</option>
                          <option value="อายุรศาสตร์" <?php if($dk=="อายุรศาสตร์"){ echo "selected" ; } ?>>อายุรศาสตร์ 
                          </option>
                          <option value="สูติศาสตร์-นรีเวชวิทยา" <?php if($dk=="สูติศาสตร์-นรีเวชวิทยา"){ echo "selected" ; } ?>>สูติศาสตร์-นรีเวชวิทยา 
                          </option>
                          <option value="วิสัญญีวิทยา" <?php if($dk=="วิสัญญีวิทยา"){ echo "selected" ; } ?>>วิสัญญีวิทยา</option>
                          <option value="ศัลยศาสตร์ ออร์โธปิดิกส์" <?php if($dk=="ศัลยศาสตร์ ออร์โธปิดิกส์"){ echo "selected" ; } ?>>ศัลยศาสตร์ 
                          ออร์โธปิดิกส์ </option>
                          <option value="เวชศาสตร์ป้องกัน" <?php if($dk=="เวชศาสตร์ป้องกัน"){ echo "selected" ; } ?>>เวชศาสตร์ป้องกัน</option>
                          <option value="กุมารเวชศาสตร์" <?php if($dk=="กุมารเวชศาสตร์"){ echo "selected" ; } ?>>กุมารเวชศาสตร์ 
                          </option>
                          <option value="จิตเวชศาสตร์" <?php if($dk=="จิตเวชศาสตร์"){ echo "selected" ; } ?>>จิตเวชศาสตร์ 
                          </option>
                          <option value="รังสีวิทยา" <?php if($dk=="รังสีวิทยา"){ echo "selected" ; } ?>>รังสีวิทยา</option>
                          <option value="พยาธิวิทยา" <?php if($dk=="พยาธิวิทยา"){ echo "selected" ; } ?>>พยาธิวิทยา 
                          </option>
                          <option value="โสต นาสิก ราลิงซ์วิทยา" <?php if($dk=="โสต นาสิก ราลิงซ์วิทยา"){ echo "selected" ; } ?>>โสต 
                          นาสิก ราลิงซ์วิทยา </option>
                          <option value="เวชปฏิบัติทั่วไป" <?php if($dk=="เวชปฏิบัติทั่วไป"){ echo "selected" ; } ?>>เวชปฏิบัติทั่วไป</option>
                          <option value="เวชศาสตร์ครอบครัว" <?php if($dk=="เวชศาสตร์ครอบครัว"){ echo "selected" ; } ?>>เวชศาสตร์ครอบครัว</option>
                          <option value="เวชศาสตร์ฟื้นฟู" <?php if($dk=="เวชศาสตร์ฟื้นฟู"){ echo "selected" ; } ?>>เวชศาสตร์ฟื้นฟู 
                          </option>
                          <option value="จักษุวิทยา" <?php if($dk=="จักษุวิทยา"){ echo "selected" ; } ?>>จักษุวิทยา</option>
                        </select> <font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1><font 

                        color=#ff0000></font></font></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">เลขที่ใบประกอบโรคศิลป์ 
                        :</font></strong></td>
                      <td colspan="2" bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=code 

                        style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['code'] ; ?>" size=15 

                        maxlength=20>
                        </font><font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1><font 

                        color=#ff0000><strong>*</strong></font></font></td>
                    </tr>
                    <tr class=textnew bgcolor=#f2fff2> 
                      <td><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">เลขที่บัตรประจำตัวประชาชน 
                        : </font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name=idcard 

                        style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['idcard'] ; ?>" size=15 

                        maxlength=20>
                        <font 

                        color=#ff0000><strong>*</strong></font></font><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1>&nbsp; 
                        <font color="#FF0000">เช่น 3845611568522</font></font></td>
                    </tr>
                    <tr class=textnew bgcolor=#f2fff2> 
                      <td valign="top"><strong><font size="1" face="MS Sans Serif, Tahoma, sans-serif">รูปถ่าย 
                        :</font></strong></td>
                      <td colspan="2" valign="top" bgcolor=#F4F2F7><font 

                        face="MS Sans Serif, Microsoft Sans Serif" size=1> 
                        <input name="pic" type="file" id="pic3" size="20" style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" >
                        </font><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1>&nbsp; 
                        </font></td>
                    </tr>
                  </tbody>
                </table></td>
            </tr>
            <tr bgcolor="#003300"> 
              <td colspan="2"><font color="#FFFFFF" size=1 

                        face="MS Sans Serif, Tahoma, sans-serif"><strong><b><font color="#FFFFFF">ส่วนที่ 
                2 </font></b>ที่อยู่ที่บ้าน</strong></font><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1><font color=#ff0000>*</font> 
                </font></strong></td>
            </tr>
            <tr bgcolor="#f2fff2"> 
              <td width="24%">&nbsp;</td>
              <td width="76%" bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                <input 

                        name=home_permision 

                        type=radio value=Y  <?php if($home_p=="Y") { echo "checked" ;}  ?>>
                </font><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>อนุญาตให้เปิดเผยข้อมูล</font><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp;</font></td>
            </tr>
            <tr bgcolor="#f2fff2"> 
              <td width="24%">&nbsp; </td>
              <td width="76%" bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                <input 

                        type=radio value=N 

                        name=home_permision <?php if($home_p=="N") { echo "checked" ;}  ?>>
                </font><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>ไม่อนุญาตให้เปิดเผยข้อมูล</font><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp;</font></td>
            </tr>
            <tr bgcolor="#f2fff2"> 
              <td height=162 colspan="2" valign=top> <table cellspacing=0 cellpadding=3 width="100%" 

                  bgcolor=#ffffff border=0>
                  <tbody>
                    <tr bgcolor="#f2fff2"> 
                      <td width="23%"><div align="left"><font size="1"><strong><font face="MS Sans Serif, Tahoma, sans-serif">ที่อยู่</font> 
                          </strong></font></div></td>
                      <td colspan="3" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <textarea name="home_address"><?  echo  $row['home_address'] ; ?></textarea>
                          </font></div></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td width="23%"> <div align="left"><font size="1"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif">จังหวัด</font></strong></font></div></td>
                      <td width="16%" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <select name=home_pro id="home_pro"  style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" >
                             <option value="" <?php if($hp==""){ echo "selected" ; } ?>>-เลือกจังหวัด-</option>
                                      <option value="กระบี่" <?php if($hp=="กระบี่"){ echo "selected" ; } ?>>กระบี่ 
                                      </option>
                                      <option value="กรุงเทพมหานคร" <?php if($hp=="กรุงเทพมหานคร"){ echo "selected" ; } ?>>กรุงเทพมหานคร</option>
                                      <option value="กาญจนบุรี" <?php if($hp=="กาญจนบุรี"){ echo "selected" ; } ?>>กาญจนบุรี 
                                      </option>
                                      <option value="กาฬสินธุ์" <?php if($hp=="กาฬสินธุ์"){ echo "selected" ; } ?>>กาฬสินธุ์ 
                                      </option>
                                      <option value="กำแพงเพชร" <?php if($hp=="กำแพงเพชร"){ echo "selected" ; } ?>>กำแพงเพชร 
                                      </option>
                                      <option value="ขอนแก่น" <?php if($hp=="ขอนแก่น"){ echo "selected" ; } ?>>ขอนแก่น</option>
                                      <option value="จันทบุรี" <?php if($hp=="จันทบุรี"){ echo "selected" ; } ?>>จันทบุรี</option>
                                      <option value="ฉะเชิงเทรา" <?php if($hp=="ฉะเชิงเทรา"){ echo "selected" ; } ?>>ฉะเชิงเทรา 
                                      </option>
                                      <option value="ชัยนาท" <?php if($hp=="ชัยนาท"){ echo "selected" ; } ?>>ชัยนาท 
                                      </option>
                                      <option value="ชัยภูมิ" <?php if($hp=="ชัยภูมิ"){ echo "selected" ; } ?>>ชัยภูมิ 
                                      </option>
                                      <option value="ชุมพร" <?php if($hp=="ชุมพร"){ echo "selected" ; } ?>>ชุมพร 
                                      </option>
                                      <option value="ชลบุรี" <?php if($hp=="ชลบุรี" ){ echo "selected" ; } ?>>ชลบุรี 
                                      </option>
                                      <option value="เชียงใหม่" <?php if($hp=="เชียงใหม่"){ echo "selected" ; } ?>>เชียงใหม่ 
                                      </option>
                                      <option value="เชียงราย" <?php if($hp=="เชียงราย"){ echo "selected" ; } ?>>เชียงราย 
                                      </option>
                                      <option value="ตรัง" <?php if($hp=="ตรัง"){ echo "selected" ; } ?>>ตรัง 
                                      </option>
                                      <option value="ตราด" <?php if($hp=="ตราด"){ echo "selected" ; } ?>>ตราด 
                                      </option>
                                      <option value="ตาก" <?php if($hp=="ตาก"){ echo "selected" ; } ?>>ตาก 
                                      </option>
                                      <option value="นครนายก" <?php if($hp=="นครนายก"){ echo "selected" ; } ?>>นครนายก 
                                      </option>
                                      <option value="นครปฐม" <?php if($hp=="นครปฐม"){ echo "selected" ; } ?>>นครปฐม 
                                      </option>
                                      <option value="นครพนม" <?php if($hp=="นครพนม"){ echo "selected" ; } ?>>นครพนม 
                                      </option>
                                      <option value="นครราชสีมา" <?php if($hp=="นครราชสีมา"){ echo "selected" ; } ?>>นครราชสีมา 
                                      </option>
                                      <option value="นครศรีธรรมราช" <?php if($hp=="นครศรีธรรมราช"){ echo "selected" ; } ?>>นครศรีธรรมราช 
                                      </option>
                                      <option value="นครสวรรค์" <?php if($hp=="นครสวรรค์"){ echo "selected" ; } ?>>นครสวรรค์ 
                                      </option>
                                      <option value="นราธิวาส" <?php if($hp=="นราธิวาส"){ echo "selected" ; } ?>>นราธิวาส 
                                      </option>
                                      <option value="น่าน" <?php if($hp=="น่าน"){ echo "selected" ; } ?>>น่าน 
                                      </option>
                                      <option value="นนทบุรี" <?php if($hp=="นนทบุรี"){ echo "selected" ; } ?>>นนทบุรี 
                                      </option>
                                      <option value="บุรีรัมย์" <?php if($hp=="บุรีรัมย์"){ echo "selected" ; } ?>>บุรีรัมย์</option>
                                      <option value="ประจวบคีรีขันธ์" <?php if($hp=="ประจวบคีรีขันธ์"){ echo "selected" ; } ?>>ประจวบคีรีขันธ์ 
                                      </option>
                                      <option value="ปทุมธานี" <?php if($hp=="ปทุมธานี"){ echo "selected" ; } ?>>ปทุมธานี 
                                      </option>
                                      <option value="ปราจีนบุรี" <?php if($hp=="ปราจีนบุรี"){ echo "selected" ; } ?>>ปราจีนบุรี 
                                      </option>
                                      <option value="ปัตตานี" <?php if($hp=="ปัตตานี"){ echo "selected" ; } ?>>ปัตตานี 
                                      </option>
                                      <option value="พะเยา" <?php if($hp=="พะเยา"){ echo "selected" ; } ?>>พะเยา 
                                      </option>
                                      <option value="พระนครศรีอยุธยา" <?php if($hp=="พระนครศรีอยุธยา"){ echo "selected" ; } ?>>พระนครศรีอยุธยา 
                                      </option>
                                      <option value="พังงา" <?php if($hp=="พังงา"){ echo "selected" ; } ?>>พังงา 
                                      </option>
                                      <option value="พิจิตร" <?php if($hp=="พิจิตร"){ echo "selected" ; } ?>>พิจิตร 
                                      </option>
                                      <option value="พิษณุโลก" <?php if($hp=="พิษณุโลก"){ echo "selected" ; } ?>>พิษณุโลก 
                                      </option>
                                      <option value="เพชรบุรี" <?php if($hp=="เพชรบุรี"){ echo "selected" ; } ?>>เพชรบุรี 
                                      </option>
                                      <option value="เพชรบูรณ์" <?php if($hp=="เพชรบูรณ์"){ echo "selected" ; } ?>>เพชรบูรณ์ 
                                      </option>
                                      <option value="แพร่" <?php if($hp=="แพร่"){ echo "selected" ; } ?>>แพร่ 
                                      </option>
                                      <option value="พัทลุง" <?php if($hp=="พัทลุง"){ echo "selected" ; } ?>>พัทลุง 
                                      </option>
                                      <option value="ภูเก็ต" <?php if($hp=="ภูเก็ต"){ echo "selected" ; } ?>>ภูเก็ต 
                                      </option>
                                      <option value="มหาสารคาม" <?php if($hp=="มหาสารคาม"){ echo "selected" ; } ?>>มหาสารคาม 
                                      </option>
                                      <option value="มุกดาหาร" <?php if($hp=="มุกดาหาร"){ echo "selected" ; } ?>>มุกดาหาร 
                                      </option>
                                      <option value="แม่ฮ่องสอน" <?php if($hp=="แม่ฮ่องสอน"){ echo "selected" ; } ?>>แม่ฮ่องสอน 
                                      </option>
                                      <option value="ยโสธร" <?php if($hp=="ยโสธร"){ echo "selected" ; } ?>>ยโสธร 
                                      </option>
                                      <option value="ยะลา" <?php if($hp=="ยะลา"){ echo "selected" ; } ?>>ยะลา 
                                      </option>
                                      <option value="ร้อยเอ็ด" <?php if($hp=="ร้อยเอ็ด"){ echo "selected" ; } ?>>ร้อยเอ็ด 
                                      </option>
                                      <option value="ระนอง" <?php if($hp=="ระนอง"){ echo "selected" ; } ?>>ระนอง 
                                      </option>
                                      <option value="ระยอง" <?php if($hp=="ระยอง"){ echo "selected" ; } ?>>ระยอง 
                                      </option>
                                      <option value="ราชบุรี" <?php if($hp=="ราชบุรี"){ echo "selected" ; } ?>>ราชบุรี</option>
                                      <option value="ลพบุรี" <?php if($hp=="ลพบุรี"){ echo "selected" ; } ?>>ลพบุรี 
                                      </option>
                                      <option value="ลำปาง" <?php if($hp=="ลำปาง"){ echo "selected" ; } ?>>ลำปาง 
                                      </option>
                                      <option value="ลำพูน" <?php if($hp=="ลำพูน"){ echo "selected" ; } ?>>ลำพูน 
                                      </option>
                                      <option value="เลย" <?php if($hp=="เลย"){ echo "selected" ; } ?>>เลย 
                                      </option>
                                      <option value="ศรีสะเกษ" <?php if($hp=="ศรีสะเกษ"){ echo "selected" ; } ?>>ศรีสะเกษ</option>
                                      <option value="สกลนคร" <?php if($hp=="สกลนคร"){ echo "selected" ; } ?>>สกลนคร</option>
                                      <option value="สงขลา" <?php if($hp=="สงขลา"){ echo "selected" ; } ?>>สงขลา 
                                      </option>
                                      <option value="สมุทรสาคร" <?php if($hp=="สมุทรสาคร"){ echo "selected" ; } ?>>สมุทรสาคร 
                                      </option>
                                      <option value="สมุทรปราการ" <?php if($hp=="สมุทรปราการ"){ echo "selected" ; } ?>>สมุทรปราการ 
                                      </option>
                                      <option value="สมุทรสงคราม" <?php if($hp=="สมุทรสงคราม"){ echo "selected" ; } ?>>สมุทรสงคราม 
                                      </option>
                                      <option value="สระแก้ว" <?php if($hp=="สระแก้ว"){ echo "selected" ; } ?>>สระแก้ว 
                                      </option>
                                      <option value="สระบุรี" <?php if($hp=="สระบุรี"){ echo "selected" ; } ?>>สระบุรี 
                                      </option>
                                      <option value="สิงห์บุรี" <?php if($hp=="สิงห์บุรี"){ echo "selected" ; } ?>>สิงห์บุรี 
                                      </option>
                                      <option value="สุโขทัย" <?php if($hp=="สุโขทัย"){ echo "selected" ; } ?>>สุโขทัย 
                                      </option>
                                      <option value="สุพรรณบุรี" <?php if($hp=="สุพรรณบุรี"){ echo "selected" ; } ?>>สุพรรณบุรี 
                                      </option>
                                      <option value="สุราษฎร์ธานี" <?php if($hp=="สุราษฎร์ธานี"){ echo "selected" ; } ?>>สุราษฎร์ธานี 
                                      </option>
                                      <option value="สุรินทร์" <?php if($hp=="สุรินทร์"){ echo "selected" ; } ?>>สุรินทร์ 
                                      </option>
                                      <option value="สตูล" <?php if($hp=="สตูล"){ echo "selected" ; } ?>>สตูล 
                                      </option>
                                      <option value="หนองคาย" <?php if($hp=="หนองคาย"){ echo "selected" ; } ?>>หนองคาย 
                                      </option>
                                      <option value="หนองบัวลำภู" <?php if($hp=="หนองบัวลำภู"){ echo "selected" ; } ?>>หนองบัวลำภู 
                                      </option>
                                      <option value="อำนาจเจริญ" <?php if($hp=="อำนาจเจริญ"){ echo "selected" ; } ?>>อำนาจเจริญ 
                                      </option>
                                      <option value="อุดรธานี" <?php if($hp=="อุดรธานี"){ echo "selected" ; } ?>>อุดรธานี 
                                      </option>
                                      <option value="อุตรดิตถ์" <?php if($hp=="อุตรดิตถ์"){ echo "selected" ; } ?>>อุตรดิตถ์ 
                                      </option>
                                      <option value="อุทัยธานี" <?php if($hp=="อุทัยธานี"){ echo "selected" ; } ?>>อุทัยธานี 
                                      </option>
                                      <option value="อุบลราชธานี" <?php if($hp=="อุบลราชธานี"){ echo "selected" ; } ?>>อุบลราชธานี</option>
                                      <option value="อ่างทอง" <?php if($hp=="อ่างทอง"){ echo "selected" ; } ?>>อ่างทอง 
                                      </option>
                                      <option value="อื่นๆ" <?php if($hp=="อื่นๆ"){ echo "selected" ; } ?>>อื่นๆ</option>
                                    </select>
                          </font></div></td>
                      <td width="25%" bgcolor="#F4F2F7"> <div align="center"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>รหัสไปรณีย์</font></strong></div></td>
                      <td width="36%" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <input name=home_zip 

                        id=add_zipcode style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['home_tel'] ; ?>" size=10 >
                          </font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1></font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1></font></div></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td width="23%"> <div align="left"><font size="1"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif">โทรศัพท์บ้าน 
                          </font></strong></font></div></td>
                      <td width="16%" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <input name=home_tel 

                        id=add_tel style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['home_tel'] ; ?>" size=10 >
                          </font></div></td>
                      <td width="25%" bgcolor="#F4F2F7"> <div align="center"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1>มือถือ 
                          </font></strong></div></td>
                      <td bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <input name=home_mobile 

                        id=add_mobile style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['home_mobile'] ; ?>" size=10 >
                          </font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1></font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1></font></div></td>
                    </tr>
                    <tr bgcolor="#f2fff2"> 
                      <td> <div align="left"><font size="1"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif">E-mail address 
                          </font></strong></font></div></td>
                      <td colspan="3" bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Tahoma, sans-serif"><font 

                        face="MS Sans Serif, Tahoma, sans-serif"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                        <input name=home_email 

                        id=add_email style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['home_email'] ; ?>" >
                        </font></font></font><font 

                        face="MS Sans Serif, Tahoma, sans-serif"><font 

                        face="MS Sans Serif, Tahoma, sans-serif"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> ( ที่ต้องการให้ติดต่อกลับ 
                        </font></font></font> ) 
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif"><font 

                        size=1></font></font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif"><font 

                        size=1></font></font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif"><font 

                        size=1></font></font></div></td>
                    </tr>
                  </tbody>
                </table></td>
            </tr>
            <tr> 
              <td colspan="2" valign=top> <table cellspacing=0 cellpadding=3 width="100%" 

                  bgcolor=#f2fff2 border=0>
                  <tbody>
                    <tr bgcolor="#003300"> 
                      <td colspan="6"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1><strong><font color="#FFFFFF"><b><font color="#FFFFFF">ส่วนที่ 
                        3 </font></b>ที่อยู่ที่ทำงาน : </font><font color=#ff0000>*</font> 
                        </strong></font><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp; &nbsp;&nbsp;</font></strong></td>
                    </tr>
                    <tr> 
                      <td width="24%">&nbsp;</td>
                      <td colspan=5 bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                        <input 

                        name=work_permision 

                        type=radio value=Y  <?php if($work_p=="Y") { echo "checked" ;}  ?>>
                        อนุญาตให้เปิดเผยข้อมูล</font><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp;</font></td>
                    </tr>
                    <tr> 
                      <td><font face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp;</font></td>
                      <td colspan=5 bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                        <input 

                        type=radio value=N 

                        name=work_permision <?php if($work_p=="N") { echo "checked" ;}  ?>>
                        ไม่อนุญาตให้เปิดเผยข้อมูล </font><font face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp;</font><font face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp;</font><font face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1>&nbsp;</font></td>
                    </tr>
                    <tr> 
                      <td> <div align="left"><font size="1"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif">รพ./คลีนิก</font></strong></font></div></td>
                      <td colspan="5" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <input name=work_hot 

                        id=work_hot style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['work_hot'] ; ?>" size=20 >
                          </font></div></td>
                    </tr>
                    <tr> 
                      <td><div align="left"><font size="1"><strong><font face="MS Sans Serif, Tahoma, sans-serif">ที่อยู่</font></strong></font></div></td>
                      <td colspan="5" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <textarea name="work_address"><?  echo  $row['home_address'] ; ?></textarea>
                          </font></div></td>
                    </tr>
                    <tr> 
                      <td height=24> <div align="left"><font size="1"><strong><font 

                        face="MS Sans Serif, Tahoma, sans-serif">จังหวัด</font></strong></font></div></td>
                      <td width="18%" bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                        <select name=work_pro id="work_pro"  style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" >
                          <option value="" <?php if($wp==""){ echo "selected" ; } ?>>-เลือกจังหวัด-</option>
                          <option value="กระบี่" <?php if($wp=="กระบี่"){ echo "selected" ; } ?>>กระบี่ 
                          </option>
                          <option value="กรุงเทพมหานคร" <?php if($wp=="กรุงเทพมหานคร"){ echo "selected" ; } ?>>กรุงเทพมหานคร</option>
                          <option value="กาญจนบุรี" <?php if($wp=="กาญจนบุรี"){ echo "selected" ; } ?>>กาญจนบุรี 
                          </option>
                          <option value="กาฬสินธุ์" <?php if($wp=="กาฬสินธุ์"){ echo "selected" ; } ?>>กาฬสินธุ์ 
                          </option>
                          <option value="กำแพงเพชร" <?php if($wp=="กำแพงเพชร"){ echo "selected" ; } ?>>กำแพงเพชร 
                          </option>
                          <option value="ขอนแก่น" <?php if($wp=="ขอนแก่น"){ echo "selected" ; } ?>>ขอนแก่น</option>
                          <option value="จันทบุรี" <?php if($wp=="จันทบุรี"){ echo "selected" ; } ?>>จันทบุรี</option>
                          <option value="ฉะเชิงเทรา" <?php if($wp=="ฉะเชิงเทรา"){ echo "selected" ; } ?>>ฉะเชิงเทรา 
                          </option>
                          <option value="ชัยนาท" <?php if($wp=="ชัยนาท"){ echo "selected" ; } ?>>ชัยนาท 
                          </option>
                          <option value="ชัยภูมิ" <?php if($wp=="ชัยภูมิ"){ echo "selected" ; } ?>>ชัยภูมิ 
                          </option>
                          <option value="ชุมพร" <?php if($wp=="ชุมพร"){ echo "selected" ; } ?>>ชุมพร 
                          </option>
                          <option value="ชลบุรี" <?php if($wp=="ชลบุรี" ){ echo "selected" ; } ?>>ชลบุรี 
                          </option>
                          <option value="เชียงใหม่" <?php if($wp=="เชียงใหม่"){ echo "selected" ; } ?>>เชียงใหม่ 
                          </option>
                          <option value="เชียงราย" <?php if($wp=="เชียงราย"){ echo "selected" ; } ?>>เชียงราย 
                          </option>
                          <option value="ตรัง" <?php if($wp=="ตรัง"){ echo "selected" ; } ?>>ตรัง 
                          </option>
                          <option value="ตราด" <?php if($wp=="ตราด"){ echo "selected" ; } ?>>ตราด 
                          </option>
                          <option value="ตาก" <?php if($wp=="ตาก"){ echo "selected" ; } ?>>ตาก 
                          </option>
                          <option value="นครนายก" <?php if($wp=="นครนายก"){ echo "selected" ; } ?>>นครนายก 
                          </option>
                          <option value="นครปฐม" <?php if($wp=="นครปฐม"){ echo "selected" ; } ?>>นครปฐม 
                          </option>
                          <option value="นครพนม" <?php if($wp=="นครพนม"){ echo "selected" ; } ?>>นครพนม 
                          </option>
                          <option value="นครราชสีมา" <?php if($wp=="นครราชสีมา"){ echo "selected" ; } ?>>นครราชสีมา 
                          </option>
                          <option value="นครศรีธรรมราช" <?php if($wp=="นครศรีธรรมราช"){ echo "selected" ; } ?>>นครศรีธรรมราช 
                          </option>
                          <option value="นครสวรรค์" <?php if($wp=="นครสวรรค์"){ echo "selected" ; } ?>>นครสวรรค์ 
                          </option>
                          <option value="นราธิวาส" <?php if($wp=="นราธิวาส"){ echo "selected" ; } ?>>นราธิวาส 
                          </option>
                          <option value="น่าน" <?php if($wp=="น่าน"){ echo "selected" ; } ?>>น่าน 
                          </option>
                          <option value="นนทบุรี" <?php if($wp=="นนทบุรี"){ echo "selected" ; } ?>>นนทบุรี 
                          </option>
                          <option value="บุรีรัมย์" <?php if($wp=="บุรีรัมย์"){ echo "selected" ; } ?>>บุรีรัมย์</option>
                          <option value="ประจวบคีรีขันธ์" <?php if($wp=="ประจวบคีรีขันธ์"){ echo "selected" ; } ?>>ประจวบคีรีขันธ์ 
                          </option>
                          <option value="ปทุมธานี" <?php if($wp=="ปทุมธานี"){ echo "selected" ; } ?>>ปทุมธานี 
                          </option>
                          <option value="ปราจีนบุรี" <?php if($wp=="ปราจีนบุรี"){ echo "selected" ; } ?>>ปราจีนบุรี 
                          </option>
                          <option value="ปัตตานี" <?php if($wp=="ปัตตานี"){ echo "selected" ; } ?>>ปัตตานี 
                          </option>
                          <option value="พะเยา" <?php if($wp=="พะเยา"){ echo "selected" ; } ?>>พะเยา 
                          </option>
                          <option value="พระนครศรีอยุธยา" <?php if($wp=="พระนครศรีอยุธยา"){ echo "selected" ; } ?>>พระนครศรีอยุธยา 
                          </option>
                          <option value="พังงา" <?php if($wp=="พังงา"){ echo "selected" ; } ?>>พังงา 
                          </option>
                          <option value="พิจิตร" <?php if($wp=="พิจิตร"){ echo "selected" ; } ?>>พิจิตร 
                          </option>
                          <option value="พิษณุโลก" <?php if($wp=="พิษณุโลก"){ echo "selected" ; } ?>>พิษณุโลก 
                          </option>
                          <option value="เพชรบุรี" <?php if($wp=="เพชรบุรี"){ echo "selected" ; } ?>>เพชรบุรี 
                          </option>
                          <option value="เพชรบูรณ์" <?php if($wp=="เพชรบูรณ์"){ echo "selected" ; } ?>>เพชรบูรณ์ 
                          </option>
                          <option value="แพร่" <?php if($wp=="แพร่"){ echo "selected" ; } ?>>แพร่ 
                          </option>
                          <option value="พัทลุง" <?php if($wp=="พัทลุง"){ echo "selected" ; } ?>>พัทลุง 
                          </option>
                          <option value="ภูเก็ต" <?php if($wp=="ภูเก็ต"){ echo "selected" ; } ?>>ภูเก็ต 
                          </option>
                          <option value="มหาสารคาม" <?php if($wp=="มหาสารคาม"){ echo "selected" ; } ?>>มหาสารคาม 
                          </option>
                          <option value="มุกดาหาร" <?php if($wp=="มุกดาหาร"){ echo "selected" ; } ?>>มุกดาหาร 
                          </option>
                          <option value="แม่ฮ่องสอน" <?php if($wp=="แม่ฮ่องสอน"){ echo "selected" ; } ?>>แม่ฮ่องสอน 
                          </option>
                          <option value="ยโสธร" <?php if($wp=="ยโสธร"){ echo "selected" ; } ?>>ยโสธร 
                          </option>
                          <option value="ยะลา" <?php if($wp=="ยะลา"){ echo "selected" ; } ?>>ยะลา 
                          </option>
                          <option value="ร้อยเอ็ด" <?php if($wp=="ร้อยเอ็ด"){ echo "selected" ; } ?>>ร้อยเอ็ด 
                          </option>
                          <option value="ระนอง" <?php if($wp=="ระนอง"){ echo "selected" ; } ?>>ระนอง 
                          </option>
                          <option value="ระยอง" <?php if($wp=="ระยอง"){ echo "selected" ; } ?>>ระยอง 
                          </option>
                          <option value="ราชบุรี" <?php if($wp=="ราชบุรี"){ echo "selected" ; } ?>>ราชบุรี</option>
                          <option value="ลพบุรี" <?php if($wp=="ลพบุรี"){ echo "selected" ; } ?>>ลพบุรี 
                          </option>
                          <option value="ลำปาง" <?php if($wp=="ลำปาง"){ echo "selected" ; } ?>>ลำปาง 
                          </option>
                          <option value="ลำพูน" <?php if($wp=="ลำพูน"){ echo "selected" ; } ?>>ลำพูน 
                          </option>
                          <option value="เลย" <?php if($wp=="เลย"){ echo "selected" ; } ?>>เลย 
                          </option>
                          <option value="ศรีสะเกษ" <?php if($wp=="ศรีสะเกษ"){ echo "selected" ; } ?>>ศรีสะเกษ</option>
                          <option value="สกลนคร" <?php if($wp=="สกลนคร"){ echo "selected" ; } ?>>สกลนคร</option>
                          <option value="สงขลา" <?php if($wp=="สงขลา"){ echo "selected" ; } ?>>สงขลา 
                          </option>
                          <option value="สมุทรสาคร" <?php if($wp=="สมุทรสาคร"){ echo "selected" ; } ?>>สมุทรสาคร 
                          </option>
                          <option value="สมุทรปราการ" <?php if($wp=="สมุทรปราการ"){ echo "selected" ; } ?>>สมุทรปราการ 
                          </option>
                          <option value="สมุทรสงคราม" <?php if($wp=="สมุทรสงคราม"){ echo "selected" ; } ?>>สมุทรสงคราม 
                          </option>
                          <option value="สระแก้ว" <?php if($wp=="สระแก้ว"){ echo "selected" ; } ?>>สระแก้ว 
                          </option>
                          <option value="สระบุรี" <?php if($wp=="สระบุรี"){ echo "selected" ; } ?>>สระบุรี 
                          </option>
                          <option value="สิงห์บุรี" <?php if($wp=="สิงห์บุรี"){ echo "selected" ; } ?>>สิงห์บุรี 
                          </option>
                          <option value="สุโขทัย" <?php if($wp=="สุโขทัย"){ echo "selected" ; } ?>>สุโขทัย 
                          </option>
                          <option value="สุพรรณบุรี" <?php if($wp=="สุพรรณบุรี"){ echo "selected" ; } ?>>สุพรรณบุรี 
                          </option>
                          <option value="สุราษฎร์ธานี" <?php if($wp=="สุราษฎร์ธานี"){ echo "selected" ; } ?>>สุราษฎร์ธานี 
                          </option>
                          <option value="สุรินทร์" <?php if($wp=="สุรินทร์"){ echo "selected" ; } ?>>สุรินทร์ 
                          </option>
                          <option value="สตูล" <?php if($wp=="สตูล"){ echo "selected" ; } ?>>สตูล 
                          </option>
                          <option value="หนองคาย" <?php if($wp=="หนองคาย"){ echo "selected" ; } ?>>หนองคาย 
                          </option>
                          <option value="หนองบัวลำภู" <?php if($wp=="หนองบัวลำภู"){ echo "selected" ; } ?>>หนองบัวลำภู 
                          </option>
                          <option value="อำนาจเจริญ" <?php if($wp=="อำนาจเจริญ"){ echo "selected" ; } ?>>อำนาจเจริญ 
                          </option>
                          <option value="อุดรธานี" <?php if($wp=="อุดรธานี"){ echo "selected" ; } ?>>อุดรธานี 
                          </option>
                          <option value="อุตรดิตถ์" <?php if($wp=="อุตรดิตถ์"){ echo "selected" ; } ?>>อุตรดิตถ์ 
                          </option>
                          <option value="อุทัยธานี" <?php if($wp=="อุทัยธานี"){ echo "selected" ; } ?>>อุทัยธานี 
                          </option>
                          <option value="อุบลราชธานี" <?php if($wp=="อุบลราชธานี"){ echo "selected" ; } ?>>อุบลราชธานี</option>
                          <option value="อ่างทอง" <?php if($wp=="อ่างทอง"){ echo "selected" ; } ?>>อ่างทอง 
                          </option>
                          <option value="อื่นๆ" <?php if($wp=="อื่นๆ"){ echo "selected" ; } ?>>อื่นๆ</option>
                        </select>
                        </font> 
                        <div align="right"></div>
                        <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> </font></div></td>
                      <td width="19%" bgcolor="#F4F2F7"><div align="center"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1><strong>รหัสไปรษณีย์</strong></font></div></td>
                      <td width="39%" colspan="3" bgcolor="#F4F2F7"><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                        <input name=work_zip 

                        id=work_tel2 style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['home_zip'] ; ?>" size=10 >
                        </font></td>
                    </tr>
                    <tr> 
                      <td><div align="left"><font size="1"><strong><font face="MS Sans Serif, Tahoma, sans-serif">โทรศัพท์ 
                          </font></strong></font></div></td>
                      <td colspan="2" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> 
                          <input name=work_tel 

                        id=work_pro22 style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" value="<?  echo  $row['work_tel'] ; ?>" size=10 >
                          </font></div>
                        <div align="right"></div></td>
                      <td colspan="3" bgcolor="#F4F2F7"> <div align=left><font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> </font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1></font></div>
                        <div align=center><font 

                        face="MS Sans Serif, Tahoma, sans-serif" 

                        size=1></font></div></td>
                    </tr>
                  </tbody>
                </table></td>
            </tr>
            <tr> 
              <td colspan="2" bgcolor=#ffffff>
<div align=center>
                  <p><br>
                    <font 

                        face="MS Sans Serif, Tahoma, sans-serif" size=1> </font> 
                    <input style="BORDER-RIGHT: 1px solid; BORDER-TOP: 1px solid; FONT-SIZE: 9pt; BACKGROUND: #ffffff; BORDER-LEFT: 1px solid; COLOR: #333333; BORDER-BOTTOM: 1px solid; FONT-FAMILY: MS Sans Serif" type=submit size=15 value="แก้ไขข้อมูล" name=Submit>
                    <input name="id" type="hidden" id="id" value="<?  echo  $id ; ?>">
                    <br>
                    <script language=JavaScript>
function check() {

if(document.checkForm.title.value=="") {

alert("กรุณากรอก คำนำหน้า ด้วยครับ") ;

document.checkForm.title.focus() ;

return false ;

}

else if(document.checkForm.fname_th.value=="") {

alert("กรุณากรอก ชื่อภาษาไทย ด้วยครับ") ;

document.checkForm.fname_th.focus() ;

return false ;

}
else if(document.checkForm.lname_th.value=="") {

alert("กรุณากรอก นามสกุลภาษาไทย ด้วยครับ") ;

document.checkForm.lname_th.focus() ;

return false ;

}
else if(document.checkForm.fname_en.value=="") {

alert("กรุณากรอก ชื่อภาษาอังกฤษ ด้วยครับ") ;

document.checkForm.fname_en.focus() ;

return false ;

}
else if(document.checkForm.lname_en.value=="") {

alert("กรุณากรอก นามสกุลภาษาอังกฤษ ด้วยครับ") ;

document.checkForm.lname_en.focus() ;

return false ;

}
else if(document.checkForm.username.value=="") {

alert("กรุณากรอก Username ด้วยครับ") ;

document.checkForm.username.focus() ;

return false ;

}
else if(document.checkForm.password.value=="") {

alert("กรุณากรอก Password ด้วยครับ") ;

document.checkForm.password.focus() ;

return false ;

}
else if(document.checkForm.home_pro.value=="") {

alert("กรุณาเลือก จังหวัดที่อยู่ ด้วยครับ") ;

document.checkForm.home_pro.focus() ;

return false ;
}
else if(document.checkForm.home_email.value=="") {
alert("กรุณากรอกอีเมล์ ที่ใช้ในการติดต่อกลับด้วยครับ") ;
return false ;
}
else if(checkForm.home_email.value.indexOf('@')==-1) {
alert("อีเมล์ของคุณไม่ถูกต้องครับ") ;
document.checkForm.home_email.focus() ;
return false ;
}
else if(checkForm.home_email.value.indexOf('.')==-1) {
alert("อีเมล์ของคุณไม่ถูกต้องครับ") ;
document.checkForm.home_email.focus() ;
return false ;
}

else if(document.checkForm.work_pro.value=="") {

alert("กรุณาเลือก จังหวัดที่ทำงาน ด้วยครับ") ;

document.checkForm.work_pro.focus() ;

return false ;

}

else 

return true ;

}



</script>
                  </p>
                </div></td>
            </tr>
          </tbody>
        </table>
      </form>
      
    </td>
  </tr>
</table>
</body>
</html>
