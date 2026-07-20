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


$result_ = mysql_query("SELECT  *  FROM  hallOffame2 ") or die ("Can not SELECT DATABASE") ;
		
?>
      </font> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>HALL OF FAME</center></font><br> 
	  <font size="5" face="MS Sans Serif, Tahoma, sans-serif" ><center>รางวัลผลงานวิจัยจักษุแพทย์</center></font><br>
      
      <tr>
					<td height="25" bgcolor="#F0DEFE" class="h1">2. รางวัลผลงานวิจัยจักษุแพทย์</td>
                  </tr>
                  <tr>
                    <td valign="top" class="lineT"><img src="images/spacer.gif" width="100%" height="5"></td>
                  </tr>
                  
                  <tr>
                    <td><form name="form1" method="post" action="sql.php" enctype="multipart/form-data">
						<table width="100%" border="0" cellpadding="5" cellspacing="0" class="tbrl1_tx12Green">
                        
                          <tr>
                            <td colspan="2"><img src="images/spacer.gif" width="100%" height="3" class="lineT"></td>
                            </tr>
                          <tr>
                            <td colspan="2">A. การประกวดผลงานวิจัยจักษุแพทย์ ครั้งที่
                              <label>:
                              <input name="txtA" type="text" id="txtA" size="4">
                              </label>
                              &nbsp;ปี :
							  
                            <select name="year2" class="h2" id="year2">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{?>
								
								<option value="<?=$ii;?>"><?=$ii; ?></option>
								
								<?
								}
							?> 
							
                          </select>
							</td>
                          </tr>
                          <tr>
                            <td colspan="2"><img src="images/spacer.gif" width="100%" height="3" class="lineT"></td>
                            </tr>
                          <tr>
                            <td colspan="2"> B. การประชุมวิชาการ ราชวิทยาลัยจักษุแพทย์ฯ ครั้งที่ : 
                              <input name="txtB" type="text" id="txtB" size="4">
                               วันที่ 
                               <select name="day2" class="h2" id="day2">
                            <?
							for($i = 1;$i<=31;$i++)
								{?>
								
								<option value="<?=$i;?>"><?=$i; ?></option>
								
								<?}
							?> 
							
                          </select>
					
				<select name="month2" class="h2" id="month2">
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
					
				<select name="year_2" class="h2" id="year_2">
                            <?
							for($ii = 2549;$ii<=2560;$ii++)
								{?>
								
								<option value="<?=$ii;?>"><?=$ii; ?></option>
								
								<?
								}
							?> 
							
                          </select>
						  </td>
                          </tr>
                          
                          <tr>
                            <td colspan="2"><img src="images/spacer.gif" width="100%" height="3" class="lineT"></td>
                            </tr>
                          <tr>
                            <td colspan="2">รางวัล 
                              <select name="reward2" class="h2" id="reward2">
                                <option value = "ชนะเลิศ">ชนะเลิศ</option>
                                <option value = "รองชนะเลิศ อันดับที่ 1">รองชนะเลิศ อันดับที่ 1</option>
                                <option value = "รองชนะเลิศ อันดับที่ 2">รองชนะเลิศ อันดับที่ 2</option>
                              </select></td>
                            </tr>
                          <tr>
                            <td width="20%" align="right">ชื่อเรื่อง :</td>
                            <td>
                              <input name="title2" type="text" id="title2" size = "40">
                            </td>
                          </tr>
                          <tr>
                            <td width="20%" align="right">ชื่อแพทย์ผู้นำเสนอ :</td>
                            <td>
                              <input name="nameDr2" type="text" id="nameDr2" size = "35">
                            </td>
                          </tr>
						  <tr>
                          <td width="20%"align="right">รูป :</td>
                          <td>
                            <input type="file" name="pic2" id="pic2" size="30" >
                          </td>
                          </tr>
						  
						  <tr>
                            <td width="20%"align="right" valign="top">สถานที่ทำงาน :</td>
                            <td><textarea name="work2" cols="45" rows="3" id="work2"></textarea></td>
                          </tr>
                          <tr>
                            <td width="20%"align="right" valign="top">ตีพิมพ์ที่ :</td>
                            <td><label>
                              <textarea name="publish2" cols="45" rows="3" id="publish2"></textarea>
                            </label></td>
                          </tr>
						  <tr> 
							<td align = "center" colspan = "2" > <input name="Submit" type="submit" class="txtbox" value=" ตกลง "> 
							<input name="command" type="hidden" value="ADD"> 
							<input name="Fame" type="hidden" value="2">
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