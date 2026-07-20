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
                                <input name="forHome3" type="text" id="forHome3" size="4">   
                              &nbsp;&nbsp;  ปี:
                              <select name="year3" class="h2" id="year3">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{?>
								
								<option value="<?=$ii;?>"><?=$ii; ?></option>
								
								<?
								}
							?> 
							
                          </select>
						  
                          <tr>
                            <td colspan="2"><img src="images/spacer.gif" width="100%" height="3" class="lineT"></td>
                          </tr>
                          <tr>
                            <td colspan="2">การประชุมวิชาการ ราชวิทยาลัยจักษุแพทย์แห่งประเทศไทย ครั้งที่ :
							<input name="meeting3" type="text" id="meeting3" size="5"></td>
                          </tr>
                          <tr>
                            <td colspan="2"> วันที่
                              <select name="day3" class="h2" id="day3">
                            <?
							for($i = 1;$i<=31;$i++)
								{?>
								
								<option value="<?=$i;?>"><?=$i; ?></option>
								
								<?}
							?> 
							
                          </select>
                         
                        <select name="month3" class="h2" id="month3">
                            <option value="1">ม.ค.</option>
                            <option value="2">ก.พ.</option>
                            <option value="3">มี.ค.</option>
                            <option value="4">เม.ย.</option>
                            <option value="5">พ.ค.</option>
                            <option value="6">มิ.ย.</option>
                            <option value="7">ก.ค.</option>
                            <option value="8">ส.ค.</option>
                            <option value="9">ก.ย.</option>
                            <option value="10">ต.ค.</option>
                            <option value="11">พ.ย.</option>
                            <option value="12">ธ.ค.</option>
						</select>
                         
                              <select name="year" class="h2" id="year">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{?>
								
								<option value="<?=$ii;?>"><?=$ii; ?></option>
								
								<?
								}
							?> 
							
                          </select></td>
                          </tr>
                          <tr>
                            <td colspan="2"><img src="images/spacer.gif" width="100%" height="3" class="lineT"></td>
                          </tr>
                          <tr>
                            <td colspan="2">รางวัล
                              <select name="reward3" class="h2" id="reward3">
                                <option value="รางวัลที่ 1">รางวัลที่ 1</option>
                                <option value="รางวัลที่ 2">รางวัลที่ 2</option>
                                <option value="รางวัลที่ 3">รางวัลที่ 3</option>
                              </select></td>
                          </tr>
						  
						  
                          <tr>
                            <td width="20%" align="right">ชื่อเรื่อง :</td>
                            <td><label>
                              <input name="title3" type="text" id="title3">
                            </label></td>
                          </tr>
                          <tr>
                            <td align="right">ชื่อแพทย์ผู้นำเสนอ :</td>
                            <td><label>
                              <input name="nameDr3" type="text" id="nameDr3">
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
                            <td><textarea name="work3" cols="45" rows="3" id="work3"></textarea></td>
                          </tr>
                          <tr>
                            <td align="right" valign="top">ตีพิมพ์ที่ :</td>
                            <td><label>
                              <textarea name="publish3" cols="45" rows="3" id="publish3"></textarea>
                            </label></td>
                          </tr>
						  <tr> 
							<td align = "center" colspan = "2" > <input name="Submit" type="submit" class="txtbox" value=" ตกลง "> 
							<input name="command" type="hidden" value="ADD"> 
							<input name="Fame" type="hidden" value="3">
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