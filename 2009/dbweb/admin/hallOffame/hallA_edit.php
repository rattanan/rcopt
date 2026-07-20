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


	$sql= "SELECT  *  FROM  hallOffame1 where id = '$id' ";
	$result_ = mysql_query($sql) or die ("Cannot Connect");
	$result = mysql_fetch_array($result_);
	$data_id=$result['id'];
	$bday=date("d",strtotime($result['date']));
	$bmonth=date("n",strtotime($result['date']));
	$byear=date("Y",strtotime($result['date']));
	$byear = $byear+543;
	//echo $byear;
?>
      </font> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>HALL OF FAME</center></font><br> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>รางวัลจักษุแพทย์ดีเด่น</center></font><br>   
      <tr>	
					<td height="25" bgcolor="#FFFBDD" class="h1">1. รางวัลจักษุแพทย์ดีเด่น</td>
                  </tr>

                  <tr>
                    <td valign="top" class="lineT"><img src="images/spacer.gif" width="100%" height="5"></td>
                  </tr>
                  <tr>
                    <td>
					<form name="form1" method="post" action="sql.php" enctype="multipart/form-data">
                      <table width="100%" border="0" cellpadding="5" cellspacing="0" class="tbrl1_tx12Green">
                        <tr>
                          <td width="20%" align="right">ปี :</td>
                          <td><label>
                            <select name="year" class="h2" id="year">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{
								if($ii == (int)$result['year'])
							{	?> 
								<option value="<?=($ii); ?>" selected><?=($ii);?> </option>
					  
						<? }else
							{?>
								<option value="<?=($ii); ?>"><?=($ii);?> </option>
							<?
						}
						}
							?> 
							
                          </select>
                          </label></td>
                          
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
						  
                        </tr>
                        <tr>
                          <td align="right">ชื่อแพทย์ :</td>
                          <td><label>
                            <input type="text" name="DrName1" id="DrName1" size="35" value = "<?=$result['nameDr'] ?>">
                          </label></td>
                          </tr>
						  <tr>
                          <td align="right">รูป :</td>
                          <td><label>
						  <input type="file" name="pic1" id="pic1" size="30" >
                          </label></td>
                          </tr>
                        <tr>
                          <td align="right">สถานที่ทำงาน :</td>
                          <td><label>
                            <textarea name="work1" id="work1" cols="45" rows="3"><?=$result['Office'] ?></textarea>
                          </label></td>
                          </tr>
                        <tr>
                          <td align="right" valign="top">ประวัติผลงาน :</td>
                          <td><label>
                            <textarea name="history1" id="history1" cols="45" rows="5" ><?=$result['history'] ?></textarea>
                          </label></td>
                          </tr>
						  
                        <tr>
                          <td align="center" valign="top">&nbsp;</td>
                          <td colspan="2" align="left">ประกาศ ณ วันที่ : 
                            <label>
                            <select name="day1" class="h2" id="day1">
                            <?
							for($i = 1;$i<=31;$i++)
								if($i==$bday)
							{?>
						  <option value="<?=$i; ?>" selected><?=$i;?></option>
						  
						  <?}else{?>
						<option value="<?=$i; ?>"><?=$i;?></option>
						<?}?> 
                          </select>
                       
                          
                          <select name="month1" class="h2" id="month1">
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
                            
                      
                          <select name="year1" class="h2" id="year1">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{
								if($ii == $byear)
									{?> 
								<option value="<?=$ii; ?>" selected><?=$ii;?> </option>
								<? }else{?>
								<option value="<?=$ii; ?>"><?=$ii;?> </option>
							<?}}
							?> 
							
                          </select>
                          </label></td>
                          </tr>
						 <tr> 
							<td align = "center" colspan = "2" > <input name="Submit" type="submit" class="txtbox" value=" ตกลง "> 
							<input name="command" type="hidden" value="EDIT"> 
							<input name="Fame" type="hidden" value="1">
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