<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=windows-874">
<link href="../../script/textbase.css" rel="stylesheet" type="text/css">
</head>

<body topmargin="20">
<table width="100%" border="0" cellpadding="0" cellspacing="3" class="naomaltext">
  <tr> 
    <td width="98%" height="39" valign="top"> <div align="center"><br>
        <table width="652" border="0" align="center" cellpadding="0" cellspacing="0">
          <!-- fwtable fwsrc="Untitled" fwbase="border.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
          <tr> 
            <td width="11"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
            <td width="595"><img src="spacer.gif" width="163" height="1" border="0" alt=""></td>
            <td width="11"><img src="spacer.gif" width="11" height="1" border="0" alt=""></td>
          </tr>
          <tr> 
            <td>&nbsp;</td>
            <td class="naomaltext"><div align="center"> 
                <table width="100%" border="0" cellspacing="0" cellpadding="0">
                  <tr> 
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                  </tr>
                </table>
              </div></td>
            <td>&nbsp;</td>
          </tr>
          <tr> 
            <td><img name="border_r1_c1" src="../images/border_r1_c1.gif" width="11" height="11" border="0" alt=""></td>
            <td background="../images/border_r1_c2.gif"></td>
            <td><img name="border_r1_c3" src="../images/border_r1_c3.gif" width="11" height="11" border="0" alt=""></td>
          </tr>
          <tr> 
            <td background="../images/border_r2_c1.gif">&nbsp;</td>
            <td height="0"> <div align="center"> 
                <table width="100%" border="0" cellpadding="0" cellspacing="1" class="naomaltext">
                  <tr class="naomaltextbold"> 
                    <td height="14" colspan="4"><table width="100%" border="0" cellpadding="0" cellspacing="0" class="naomaltext">
                        <tr> 
                          <td width="51%"><strong>ข้อมูลไฟล์เอกสาร</strong></td>
                          <td width="49%"><div align="right"><a href="addnew.php">เพิ่มข้อมูลใหม่</a></div></td>
                        </tr>
                      </table></td>
                  </tr>
                  <tr bgcolor="#E4E4E4" class="naomaltextbold"> 
                    <td width="7%" height="16"> <div align="center">ID</div></td>
                    <td> <div align="center">ชื่อไฟล์</div></td>
                    <td width="8%"> <div align="center">Hit</div></td>
                    <td width="10%"> <div align="center">คำสั่ง</div></td>
                  </tr>
                  <? 
			
							$sql1="SELECT * FROM download";
					
					$result1=mysql_query($sql1);
					
					while($data=mysql_fetch_array($result1)) {
		
		?>
                  <tr> 
                    <td bgcolor="#F3F3F3"> <div align="center"> 
                        <?  echo $data["Id"]; ?>
                      </div></td>
                    <td bgcolor="#FFFFFF">&nbsp; 
                      <a href="<?   if($data['url']!="") {echo $data["url"];} else {echo "../../download/".$data["file"];}?>" target="_blank"> <? echo $data["download_name"] ;?></a>
                    </td>
                    <td bgcolor="#FFFFFF"> <div align="center"> 
                        <?  echo $data["Hit"]; ?>
                      </div></td>
                    <td bgcolor="#FFFFFF"> <div align="center"><a href="Edit.php?id=<?  echo $data["Id"];  ?>"><img src="../images/npdbr1.gif" width="22" height="22" border="0"></a> 
                        <a href=# onclick="if (confirm('คุณต้องการลบข้อมูลนี้ใช้หรือไม่?')) location.href='sql.php?id=<?  echo  $data["Id"];   ?>&command=DELETE&file=<? echo $data["file"]; ?>';"><img src="../images/OFF-Status.gif" width="24" height="22" border="0"></a> 
                      </div></td>
                  </tr>
                  <? }  ?>
                </table>
              </div></td>
            <td background="../images/border_r2_c3.gif">&nbsp;</td>
          </tr>
          <tr> 
            <td><img name="border_r3_c1" src="../images/border_r3_c1.gif" width="11" height="11" border="0" alt=""></td>
            <td background="../images/border_r3_c2.gif"></td>
            <td><img name="border_r3_c3" src="../images/border_r3_c3.gif" width="11" height="11" border="0" alt=""></td>
          </tr>
        </table>
      </div></td>
  </tr>
</table>
</body>
</html>
