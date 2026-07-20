<?

session_start();
include("../config.inc.php");
include("../them/head.php");
?>

<html>

<head>

<title></title>

<meta http-equiv="Content-Type" content="text/html; charset=windows-874">

<style type="text/css">
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table width="938" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr> 
    <td valign="top" style="font-family: MS Sans Serif; font-size: 12px;"> 
	<font size="5" face="MS Sans Serif, Tahoma, sans-serif"> 
      <?php 


$result_ = mysql_query("SELECT  *  FROM  hallOffame3 ") or die ("Can not SELECT DATABASE") ;
		
?>
      </font> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>HALL OF FAME</center></font><br> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>รางวัลผลงานวิจัยแพทย์ประจำบ้าน</center></font><br>
<?php 

	$sql= "SELECT * FROM  hallOffame3 Where id = '$id' ";
	$result_ = mysql_query($sql) or die ("Cannot Connect");
	$result = mysql_fetch_array($result_);
	$data_id=$result['id'];
	$bday=date("d",strtotime($result["date"]));
	$bmonth=date("n",strtotime($result["date"]));
	$byear=date("Y",strtotime($result["date"]));
	$byear = $byear+543;
?>
	  
      <tr>
					<td height="25" bgcolor="#DEFEFA" class="h1">3. รางวัลผลงานวิจัยแพทย์ประจำบ้าน</td>
                  </tr>
                  <tr>
                    <td valign="top" class="lineT"><img src="images/spacer.gif" width="100%" height="5"></td>
                  </tr>
                  <tr>
                    <td height="30"><form name="form1" method="post" action="sql.php" enctype="multipart/form-data">
                        <table width="100%" border="0" cellpadding="5" cellspacing="0" class="tbrl1_tx12Green">
                          
                          <tr>
                            <td colspan="2" align = "left"> การประกวดผลงานวิจัยแพทย์แพทย์ประจำบ้าน ครั้งที่ :
                                <input name="forHome3" type="text" id="forHome3" size="4" value = "<?=$result['no'] ?>">   
                              &nbsp;&nbsp;  ปี:
                              <select name="year3" class="h2" id="year">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{
								if($ii == (int)$result['year'])
							{	?> 
								<option value="<?=($ii); ?>" selected><?=($ii);?></option>
					  
						<? }else
							{?>
								<option value="<?=($ii); ?>"><?=($ii);?> </option>
							<?
						}
						}
							?> 
							
                          </select>
						  <? 
							if($result['pic'] != ""){
							echo "<td width=\"30%\" rowspan=\"4\" align=\"center\" valign=\"top\">";
							$filename = "pic/".$result['pic'];
							echo "<IMG SRC=\"$filename\" WIDTH=\"100\" HEIGHT=\"120\" VSPACE =\"5\" BORDER = \"1\">";
							echo "</td>";
							}else {
								echo "<td>";
								echo "</td>";
								}
							?>
						  
						  
                          <tr>
                            <td colspan="2"><img src="images/spacer.gif" width="100%" height="3" class="lineT"></td>
                          </tr>
                          <tr>
                            <td colspan="2">การประชุมวิชาการ ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย ครั้งที่ :
							<input name="meeting3" type="text" id="meeting3" size="5" value = "<?=$result['noMeeting'] ?>"></td>
                          </tr>
                          <tr>
                            <td colspan="2"> วันที่
                              <select name="day3" class="h2" id="day3" >
                            <?
							for($i = 1;$i<=31;$i++)
								if($i==$bday)
							{?>
								<option value="<?=$i; ?>" selected><?=$i;?></option>
						  
							<?}else{?>
								<option value="<?=$i; ?>"><?=$i;?></option>
							<?}?> 
                          </select>
                         
                        <select name="month3" class="h2" id="month3">
                            <option value = '1' <? if($bmonth==1){ ?> selected <? } ?>>	ม.ค.	</option>
					          <option value = '2' <? if($bmonth==2){ ?> selected <? } ?>>ก.พ.	</option>
					          <option value = '3' <? if($bmonth==3){ ?> selected <? } ?>>มี.ค.</option>
					          <option value = '4' <? if($bmonth==4){ ?> selected <? } ?>>เม.ย.</option>
					          <option value = '5' <? if($bmonth==5){ ?> selected <? } ?>>พ.ค.</option>
					          <option value = '6' <? if($bmonth==6) { ?> selected <? } ?>>มิ.ย.</option>
					          <option value = '7' <? if($bmonth==7) { ?> selected <? } ?> >ก.ค.</option>
					          <option value = '8' <? if($bmonth==8) { ?> selected <? } ?> >ส.ค.</option>
					          <option value = '9' <? if($bmonth==9) { ?> selected <? } ?> >ก.ย.</option>
					          <option value = '10' <? if($bmonth==10) { ?> selected <? } ?>>ต.ค.</option>
					          <option value = '11' <? if($bmonth==11) { ?> selected <? } ?>>พ.ย.</option>
					          <option value = '12' <? if($bmonth==12) { ?> selected <? } ?>>ธ.ค.</option>
						</select>
                         
                              <select name="year" class="h2" id="year">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{
								if($ii == $byear)
									{?> 
								<option value="<?=($ii); ?>" selected><?=($ii);?> </option>
								<? }else{?>
								<option value="<?=($ii); ?>"><?=($ii);?> </option>
							<?}}
							?> 
							
                          </select></td>
                          </tr>
                          <tr>
                            <td colspan="2"><img src="images/spacer.gif" width="100%" height="3" class="lineT"></td>
                          </tr>
                          <tr>
                            <td colspan="2">รางวัล
                              <select name="reward3" class="h2" id="reward3">
                                <option value = "รางวัลที่ 1" <? if($result['reward']=="รางวัลที่ 1") { ?> selected <? } ?>>	รางวัลที่ 1</option>
                                <option value = "รางวัลที่ 2" <? if($result['reward']=="รางวัลที่ 2") { ?> selected <? } ?>>รางวัลที่ 2</option>
                                <option value = "รางวัลที่ 3" <? if($result['reward']=="รางวัลที่ 3") { ?> selected <? } ?>>รางวัลที่ 3</option>
                              </select>
                              </select></td>
                          </tr>
						  
                          <tr>
                            <td width="20%" align="right">ชื่อเรื่อง :</td>
                            <td><label>
                              <input name="title3" type="text" id="title3" value = "<?=$result['title'] ?>">
                            </label></td>
                          </tr>
                          <tr>
                            <td align="right">ชื่อแพทย์ผู้นำเสนอ :</td>
                            <td><label>
                              <input name="nameDr3" type="text" id="nameDr3" value = "<?=$result['nameDr'] ?>">
                            </label></td>
                          </tr>
						  <tr>
                          <td width="20%"align="right">รูป :</td>
                          <td>
                            <input type="file" name="pic3" id="pic3" size="30" >
                          </td>
                          </tr>
                          <tr>
                            <td align="right" valign="top">สถานที่ฝึกอบรม :</td>
                            <td><textarea name="work3" cols="45" rows="3" id="work3"><?=$result['office'] ?></textarea></td>
                          </tr>
                          <tr>
                            <td align="right" valign="top">ตีพิมพ์ที่ :</td>
                            <td><label>
                              <textarea name="publish3" cols="45" rows="3" id="publish3"><?=$result['publish'] ?></textarea>
                            </label></td>
                          </tr>
						  <tr> 
							<td align = "center" colspan = "2" > <input name="Submit" type="submit" class="txtbox" value=" ตกลง "> 
							<input name="command" type="hidden" value="EDIT"> 
							<input name="Fame" type="hidden" value="3">
							<input name="data_id" type="hidden" value="<?=$data_id?>">
							</td>
						</tr>
                        </table>
                    </form></td>
                  </tr>
                  
                  <tr>
                    <td>&nbsp;</td>
                  </tr>
		  
		  
		  
		  
        <p align="right"><strong><font color="#FF0000" face="MS Sans Serif, Tahoma, sans-serif"> 
            <input name="phet_to" type="hidden" id="phet_to2" value="1">
            </font></strong></p>
        </form>
        <div align="center"><strong><font color="#FF0000" face="MS Sans Serif, Tahoma, sans-serif"> 
          <br>
          <br>
          <br>
          </font><font size="1" face="MS Sans Serif, Tahoma, sans-serif"> </font><font color="#FF0000" face="MS Sans Serif, Tahoma, sans-serif"> 
          </font></strong> 

        </div>
      </div></td>
  </tr>
</table>

<div align="center">
  <p>&nbsp;</p>
  <p><br>
    <font size="1" face="MS Sans Serif, Tahoma, sans-serif"> 
    <? include "../them/foot.php";?>
    </font> </p>
</div>
</body>

</html>

<?

		mysql_close();

?>