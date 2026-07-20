
<table width="95%" border="1" cellspacing="0" cellpadding="3" align="center" id="ImageList" bordercolor="#006600">
  <tr> 
    <td> 
      <div align="center"><b><font face="MS Sans Serif" size="1"><br>
        <?php
	if ($img_name == "") {
print "Please Select  Images Try Again";
}else{
$imgdate = date("h-i-s");
$directory = "../../spaw_images/";
		if (!copy($img, $directory.$imgdate."-".$img_name)) {
		 print("failed to copy $userfile...<br>\n");
		}else{
		$imgname = "$imgdate-$img_name";	
		print "<img src=\"$directory$imgname\" border=0><br>";
		print "Upload Images Sucessful.";
		}
}
?>
        <br>
        <br>
        <input type="button" value="Close Window" onClick="self.close()">
        <br>
        <br>
        </font></b> </div>
    </td>
  </tr>
</table>





