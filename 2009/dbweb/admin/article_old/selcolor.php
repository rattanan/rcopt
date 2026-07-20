
<HTML>
<HEAD>
<TITLE> Select Color for the Content Editor</TITLE>

<STYLE TYPE="text/css">
BODY   {margin-left:10; font-family:Verdana; font-size:92%; background:menu}
BUTTON {width:5em}
P      {text-align:center}
TABLE  {cursor:hand}
INPUT  {font-family:Verdana; font-size: 92%}
</STYLE>

<SCRIPT LANGUAGE=JavaScript FOR=ColorTable EVENT=onclick>
<!--
SelColor.value = event.srcElement.title;
// -->
</SCRIPT>

<SCRIPT LANGUAGE=JavaScript FOR=ColorTable EVENT=onmouseover>
<!--
RGB.innerText = event.srcElement.bgColor;
// -->
</SCRIPT>

<SCRIPT LANGUAGE=JavaScript FOR=ColorTable EVENT=onmouseout>
<!--
RGB.innerText = " ";
// -->
</SCRIPT>

<SCRIPT LANGUAGE=JavaScript FOR=Ok EVENT=onclick>
<!--
window.returnValue = SelColor.value;
window.close();
// -->
</SCRIPT>

</HEAD>

<BODY onload="SelColor.focus()">
<br>
<TABLE ID=ColorTable
 BORDER=0
 BORDERCOLOR=SILVER
 BORDERCOLORLIGHT=WHITE
 BORDERCOLORDARK=BLACK
 CELLSPACING=0
 CELLPADDING=0>
  <tr>
<td bgcolor="#000000" title="#000000">&nbsp;&nbsp;</td>
<td bgcolor="#000033" title="#000033">&nbsp;&nbsp;</td>
<td bgcolor="#000066" title="#000066">&nbsp;&nbsp;</td>
<td bgcolor="#000099" title="#000099">&nbsp;&nbsp;</td>
<td bgcolor="#0000CC" title="#0000CC">&nbsp;&nbsp;</td>
<td bgcolor="#0000FF" title="#0000FF">&nbsp;&nbsp;</td>
<td bgcolor="#003300" title="#003300">&nbsp;&nbsp;</td>
<td bgcolor="#003333" title="#003333">&nbsp;&nbsp;</td>
<td bgcolor="#003366" title="#003366">&nbsp;&nbsp;</td>
<td bgcolor="#003399" title="#003399">&nbsp;&nbsp;</td>
<td bgcolor="#0033CC" title="#0033CC">&nbsp;&nbsp;</td>
<td bgcolor="#0033FF" title="#0033FF">&nbsp;&nbsp;</td>
<td bgcolor="#006600" title="#006600">&nbsp;&nbsp;</td>
<td bgcolor="#006633" title="#006633">&nbsp;&nbsp;</td>
<td bgcolor="#006666" title="#006666">&nbsp;&nbsp;</td>
<td bgcolor="#006699" title="#006699">&nbsp;&nbsp;</td>
<td bgcolor="#0066CC" title="#0066CC">&nbsp;&nbsp;</td>
<td bgcolor="#0066FF" title="#0066FF">&nbsp;&nbsp;</td>
<td bgcolor="#009900" title="#009900">&nbsp;&nbsp;</td>
<td bgcolor="#009933" title="#009933">&nbsp;&nbsp;</td>
<td bgcolor="#009966" title="#009966">&nbsp;&nbsp;</td>
<td bgcolor="#009999" title="#009999">&nbsp;&nbsp;</td>
<td bgcolor="#0099CC" title="#0099CC">&nbsp;&nbsp;</td>
<td bgcolor="#0099FF" title="#0099FF">&nbsp;&nbsp;</td>
<td bgcolor="#00CC00" title="#00CC00">&nbsp;&nbsp;</td>
<td bgcolor="#00CC33" title="#00CC33">&nbsp;&nbsp;</td>
<td bgcolor="#00CC66" title="#00CC66">&nbsp;&nbsp;</td>
<td bgcolor="#00CC99" title="#00CC99">&nbsp;&nbsp;</td>
<td bgcolor="#00CCCC" title="#00CCCC">&nbsp;&nbsp;</td>
<td bgcolor="#00CCFF" title="#00CCFF">&nbsp;&nbsp;</td>
<td bgcolor="#00FF00" title="#00FF00">&nbsp;&nbsp;</td>
<td bgcolor="#00FF33" title="#00FF33">&nbsp;&nbsp;</td>
<td bgcolor="#00FF66" title="#00FF66">&nbsp;&nbsp;</td>
<td bgcolor="#00FF99" title="#00FF99">&nbsp;&nbsp;</td>
<td bgcolor="#00FFCC" title="#00FFCC">&nbsp;&nbsp;</td>
<td bgcolor="#00FFFF" title="#00FFFF">&nbsp;&nbsp;</td>
</tr>
<tr>
<td bgcolor="#330000" title="#330000">&nbsp;&nbsp;</td>
<td bgcolor="#330033" title="#330033">&nbsp;&nbsp;</td>
<td bgcolor="#330066" title="#330066">&nbsp;&nbsp;</td>
<td bgcolor="#330099" title="#330099">&nbsp;&nbsp;</td>
<td bgcolor="#3300CC" title="#3300CC">&nbsp;&nbsp;</td>
<td bgcolor="#3300FF" title="#3300FF">&nbsp;&nbsp;</td>
<td bgcolor="#333300" title="#333300">&nbsp;&nbsp;</td>
<td bgcolor="#333333" title="#333333">&nbsp;&nbsp;</td>
<td bgcolor="#333366" title="#333366">&nbsp;&nbsp;</td>
<td bgcolor="#333399" title="#333399">&nbsp;&nbsp;</td>
<td bgcolor="#3333CC" title="#3333CC">&nbsp;&nbsp;</td>
<td bgcolor="#3333FF" title="#3333FF">&nbsp;&nbsp;</td>
<td bgcolor="#336600" title="#336600">&nbsp;&nbsp;</td>
<td bgcolor="#336633" title="#336633">&nbsp;&nbsp;</td>
<td bgcolor="#336666" title="#336666">&nbsp;&nbsp;</td>
<td bgcolor="#336699" title="#336699">&nbsp;&nbsp;</td>
<td bgcolor="#3366CC" title="#3366CC">&nbsp;&nbsp;</td>
<td bgcolor="#3366FF" title="#3366FF">&nbsp;&nbsp;</td>
<td bgcolor="#339900" title="#339900">&nbsp;&nbsp;</td>
<td bgcolor="#339933" title="#339933">&nbsp;&nbsp;</td>
<td bgcolor="#339966" title="#339966">&nbsp;&nbsp;</td>
<td bgcolor="#339999" title="#339999">&nbsp;&nbsp;</td>
<td bgcolor="#3399CC" title="#3399CC">&nbsp;&nbsp;</td>
<td bgcolor="#3399FF" title="#3399FF">&nbsp;&nbsp;</td>
<td bgcolor="#33CC00" title="#33CC00">&nbsp;&nbsp;</td>
<td bgcolor="#33CC33" title="#33CC33">&nbsp;&nbsp;</td>
<td bgcolor="#33CC66" title="#33CC66">&nbsp;&nbsp;</td>
<td bgcolor="#33CC99" title="#33CC99">&nbsp;&nbsp;</td>
<td bgcolor="#33CCCC" title="#33CCCC">&nbsp;&nbsp;</td>
<td bgcolor="#33CCFF" title="#33CCFF">&nbsp;&nbsp;</td>
<td bgcolor="#33FF00" title="#33FF00">&nbsp;&nbsp;</td>
<td bgcolor="#33FF33" title="#33FF33">&nbsp;&nbsp;</td>
<td bgcolor="#33FF66" title="#33FF66">&nbsp;&nbsp;</td>
<td bgcolor="#33FF99" title="#33FF99">&nbsp;&nbsp;</td>
<td bgcolor="#33FFCC" title="#33FFCC">&nbsp;&nbsp;</td>
<td bgcolor="#33FFFF" title="#33FFFF">&nbsp;&nbsp;</td>
</tr>
<tr>
<td bgcolor="#660000" title="#660000">&nbsp;&nbsp;</td>
<td bgcolor="#660033" title="#660033">&nbsp;&nbsp;</td>
<td bgcolor="#660066" title="#660066">&nbsp;&nbsp;</td>
<td bgcolor="#660099" title="#660099">&nbsp;&nbsp;</td>
<td bgcolor="#6600CC" title="#6600CC">&nbsp;&nbsp;</td>
<td bgcolor="#6600FF" title="#6600FF">&nbsp;&nbsp;</td>
<td bgcolor="#663300" title="#663300">&nbsp;&nbsp;</td>
<td bgcolor="#663333" title="#663333">&nbsp;&nbsp;</td>
<td bgcolor="#663366" title="#663366">&nbsp;&nbsp;</td>
<td bgcolor="#663399" title="#663399">&nbsp;&nbsp;</td>
<td bgcolor="#6633CC" title="#6633CC">&nbsp;&nbsp;</td>
<td bgcolor="#6633FF" title="#6633FF">&nbsp;&nbsp;</td>
<td bgcolor="#666600" title="#666600">&nbsp;&nbsp;</td>
<td bgcolor="#666633" title="#666633">&nbsp;&nbsp;</td>
<td bgcolor="#666666" title="#666666">&nbsp;&nbsp;</td>
<td bgcolor="#666699" title="#666699">&nbsp;&nbsp;</td>
<td bgcolor="#6666CC" title="#6666CC">&nbsp;&nbsp;</td>
<td bgcolor="#6666FF" title="#6666FF">&nbsp;&nbsp;</td>
<td bgcolor="#669900" title="#669900">&nbsp;&nbsp;</td>
<td bgcolor="#669933" title="#669933">&nbsp;&nbsp;</td>
<td bgcolor="#669966" title="#669966">&nbsp;&nbsp;</td>
<td bgcolor="#669999" title="#669999">&nbsp;&nbsp;</td>
<td bgcolor="#6699CC" title="#6699CC">&nbsp;&nbsp;</td>
<td bgcolor="#6699FF" title="#6699FF">&nbsp;&nbsp;</td>
<td bgcolor="#66CC00" title="#66CC00">&nbsp;&nbsp;</td>
<td bgcolor="#66CC33" title="#66CC33">&nbsp;&nbsp;</td>
<td bgcolor="#66CC66" title="#66CC66">&nbsp;&nbsp;</td>
<td bgcolor="#66CC99" title="#66CC99">&nbsp;&nbsp;</td>
<td bgcolor="#66CCCC" title="#66CCCC">&nbsp;&nbsp;</td>
<td bgcolor="#66CCFF" title="#66CCFF">&nbsp;&nbsp;</td>
<td bgcolor="#66FF00" title="#66FF00">&nbsp;&nbsp;</td>
<td bgcolor="#66FF33" title="#66FF33">&nbsp;&nbsp;</td>
<td bgcolor="#66FF66" title="#66FF66">&nbsp;&nbsp;</td>
<td bgcolor="#66FF99" title="#66FF99">&nbsp;&nbsp;</td>
<td bgcolor="#66FFCC" title="#66FFCC">&nbsp;&nbsp;</td>
<td bgcolor="#66FFFF" title="#66FFFF">&nbsp;&nbsp;</td>
</tr>
<tr>
<td bgcolor="#990000" title="#990000">&nbsp;&nbsp;</td>
<td bgcolor="#990033" title="#990033">&nbsp;&nbsp;</td>
<td bgcolor="#990066" title="#990066">&nbsp;&nbsp;</td>
<td bgcolor="#990099" title="#990099">&nbsp;&nbsp;</td>
<td bgcolor="#9900CC" title="#9900CC">&nbsp;&nbsp;</td>
<td bgcolor="#9900FF" title="#9900FF">&nbsp;&nbsp;</td>
<td bgcolor="#993300" title="#993300">&nbsp;&nbsp;</td>
<td bgcolor="#993333" title="#993333">&nbsp;&nbsp;</td>
<td bgcolor="#993366" title="#993366">&nbsp;&nbsp;</td>
<td bgcolor="#993399" title="#993399">&nbsp;&nbsp;</td>
<td bgcolor="#9933CC" title="#9933CC">&nbsp;&nbsp;</td>
<td bgcolor="#9933FF" title="#9933FF">&nbsp;&nbsp;</td>
<td bgcolor="#996600" title="#996600">&nbsp;&nbsp;</td>
<td bgcolor="#996633" title="#996633">&nbsp;&nbsp;</td>
<td bgcolor="#996666" title="#996666">&nbsp;&nbsp;</td>
<td bgcolor="#996699" title="#996699">&nbsp;&nbsp;</td>
<td bgcolor="#9966CC" title="#9966CC">&nbsp;&nbsp;</td>
<td bgcolor="#9966FF" title="#9966FF">&nbsp;&nbsp;</td>
<td bgcolor="#999900" title="#999900">&nbsp;&nbsp;</td>
<td bgcolor="#999933" title="#999933">&nbsp;&nbsp;</td>
<td bgcolor="#999966" title="#999966">&nbsp;&nbsp;</td>
<td bgcolor="#999999" title="#999999">&nbsp;&nbsp;</td>
<td bgcolor="#9999CC" title="#9999CC">&nbsp;&nbsp;</td>
<td bgcolor="#9999FF" title="#9999FF">&nbsp;&nbsp;</td>
<td bgcolor="#99CC00" title="#99CC00">&nbsp;&nbsp;</td>
<td bgcolor="#99CC33" title="#99CC33">&nbsp;&nbsp;</td>
<td bgcolor="#99CC66" title="#99CC66">&nbsp;&nbsp;</td>
<td bgcolor="#99CC99" title="#99CC99">&nbsp;&nbsp;</td>
<td bgcolor="#99CCCC" title="#99CCCC">&nbsp;&nbsp;</td>
<td bgcolor="#99CCFF" title="#99CCFF">&nbsp;&nbsp;</td>
<td bgcolor="#99FF00" title="#99FF00">&nbsp;&nbsp;</td>
<td bgcolor="#99FF33" title="#99FF33">&nbsp;&nbsp;</td>
<td bgcolor="#99FF66" title="#99FF66">&nbsp;&nbsp;</td>
<td bgcolor="#99FF99" title="#99FF99">&nbsp;&nbsp;</td>
<td bgcolor="#99FFCC" title="#99FFCC">&nbsp;&nbsp;</td>
<td bgcolor="#99FFFF" title="#99FFFF">&nbsp;&nbsp;</td>
</tr>
<tr>
<td bgcolor="#CC0000" title="#CC0000">&nbsp;&nbsp;</td>
<td bgcolor="#CC0033" title="#CC0033">&nbsp;&nbsp;</td>
<td bgcolor="#CC0066" title="#CC0066">&nbsp;&nbsp;</td>
<td bgcolor="#CC0099" title="#CC0099">&nbsp;&nbsp;</td>
<td bgcolor="#CC00CC" title="#CC00CC">&nbsp;&nbsp;</td>
<td bgcolor="#CC00FF" title="#CC00FF">&nbsp;&nbsp;</td>
<td bgcolor="#CC3300" title="#CC3300">&nbsp;&nbsp;</td>
<td bgcolor="#CC3333" title="#CC3333">&nbsp;&nbsp;</td>
<td bgcolor="#CC3366" title="#CC3366">&nbsp;&nbsp;</td>
<td bgcolor="#CC3399" title="#CC3399">&nbsp;&nbsp;</td>
<td bgcolor="#CC33CC" title="#CC33CC">&nbsp;&nbsp;</td>
<td bgcolor="#CC33FF" title="#CC33FF">&nbsp;&nbsp;</td>
<td bgcolor="#CC6600" title="#CC6600">&nbsp;&nbsp;</td>
<td bgcolor="#CC6633" title="#CC6633">&nbsp;&nbsp;</td>
<td bgcolor="#CC6666" title="#CC6666">&nbsp;&nbsp;</td>
<td bgcolor="#CC6699" title="#CC6699">&nbsp;&nbsp;</td>
<td bgcolor="#CC66CC" title="#CC66CC">&nbsp;&nbsp;</td>
<td bgcolor="#CC66FF" title="#CC66FF">&nbsp;&nbsp;</td>
<td bgcolor="#CC9900" title="#CC9900">&nbsp;&nbsp;</td>
<td bgcolor="#CC9933" title="#CC9933">&nbsp;&nbsp;</td>
<td bgcolor="#CC9966" title="#CC9966">&nbsp;&nbsp;</td>
<td bgcolor="#CC9999" title="#CC9999">&nbsp;&nbsp;</td>
<td bgcolor="#CC99CC" title="#CC99CC">&nbsp;&nbsp;</td>
<td bgcolor="#CC99FF" title="#CC99FF">&nbsp;&nbsp;</td>
<td bgcolor="#CCCC00" title="#CCCC00">&nbsp;&nbsp;</td>
<td bgcolor="#CCCC33" title="#CCCC33">&nbsp;&nbsp;</td>
<td bgcolor="#CCCC66" title="#CCCC66">&nbsp;&nbsp;</td>
<td bgcolor="#CCCC99" title="#CCCC99">&nbsp;&nbsp;</td>
<td bgcolor="#CCCCCC" title="#CCCCCC">&nbsp;&nbsp;</td>
<td bgcolor="#CCCCFF" title="#CCCCFF">&nbsp;&nbsp;</td>
<td bgcolor="#CCFF00" title="#CCFF00">&nbsp;&nbsp;</td>
<td bgcolor="#CCFF33" title="#CCFF33">&nbsp;&nbsp;</td>
<td bgcolor="#CCFF66" title="#CCFF66">&nbsp;&nbsp;</td>
<td bgcolor="#CCFF99" title="#CCFF99">&nbsp;&nbsp;</td>
<td bgcolor="#CCFFCC" title="#CCFFCC">&nbsp;&nbsp;</td>
<td bgcolor="#CCFFFF" title="#CCFFFF">&nbsp;&nbsp;</td>
</tr>
<tr>
<td bgcolor="#FF0000" title="#FF0000">&nbsp;&nbsp;</td>
<td bgcolor="#FF0033" title="#FF0033">&nbsp;&nbsp;</td>
<td bgcolor="#FF0066" title="#FF0066">&nbsp;&nbsp;</td>
<td bgcolor="#FF0099" title="#FF0099">&nbsp;&nbsp;</td>
<td bgcolor="#FF00CC" title="#FF00CC">&nbsp;&nbsp;</td>
<td bgcolor="#FF00FF" title="#FF00FF">&nbsp;&nbsp;</td>
<td bgcolor="#FF3300" title="#FF3300">&nbsp;&nbsp;</td>
<td bgcolor="#FF3333" title="#FF3333">&nbsp;&nbsp;</td>
<td bgcolor="#FF3366" title="#FF3366">&nbsp;&nbsp;</td>
<td bgcolor="#FF3399" title="#FF3399">&nbsp;&nbsp;</td>
<td bgcolor="#FF33CC" title="#FF33CC">&nbsp;&nbsp;</td>
<td bgcolor="#FF33FF" title="#FF33FF">&nbsp;&nbsp;</td>
<td bgcolor="#FF6600" title="#FF6600">&nbsp;&nbsp;</td>
<td bgcolor="#FF6633" title="#FF6633">&nbsp;&nbsp;</td>
<td bgcolor="#FF6666" title="#FF6666">&nbsp;&nbsp;</td>
<td bgcolor="#FF6699" title="#FF6699">&nbsp;&nbsp;</td>
<td bgcolor="#FF66CC" title="#FF66CC">&nbsp;&nbsp;</td>
<td bgcolor="#FF66FF" title="#FF66FF">&nbsp;&nbsp;</td>
<td bgcolor="#FF9900" title="#FF9900">&nbsp;&nbsp;</td>
<td bgcolor="#FF9933" title="#FF9933">&nbsp;&nbsp;</td>
<td bgcolor="#FF9966" title="#FF9966">&nbsp;&nbsp;</td>
<td bgcolor="#FF9999" title="#FF9999">&nbsp;&nbsp;</td>
<td bgcolor="#FF99CC" title="#FF99CC">&nbsp;&nbsp;</td>
<td bgcolor="#FF99FF" title="#FF99FF">&nbsp;&nbsp;</td>
<td bgcolor="#FFCC00" title="#FFCC00">&nbsp;&nbsp;</td>
<td bgcolor="#FFCC33" title="#FFCC33">&nbsp;&nbsp;</td>
<td bgcolor="#FFCC66" title="#FFCC66">&nbsp;&nbsp;</td>
<td bgcolor="#FFCC99" title="#FFCC99">&nbsp;&nbsp;</td>
<td bgcolor="#FFCCCC" title="#FFCCCC">&nbsp;&nbsp;</td>
<td bgcolor="#FFCCFF" title="#FFCCFF">&nbsp;&nbsp;</td>
<td bgcolor="#FFFF00" title="#FFFF00">&nbsp;&nbsp;</td>
<td bgcolor="#FFFF33" title="#FFFF33">&nbsp;&nbsp;</td>
<td bgcolor="#FFFF66" title="#FFFF66">&nbsp;&nbsp;</td>
<td bgcolor="#FFFF99" title="#FFFF99">&nbsp;&nbsp;</td>
<td bgcolor="#FFFFCC" title="#FFFFCC">&nbsp;&nbsp;</td>
<td bgcolor="#FFFFFF" title="#FFFFFF">&nbsp;&nbsp;</td>
</tr>

</table>
<P> <LABEL FOR=SelColor><font face="MS Sans Serif" size="1">Color:</font></LABEL> 
  <INPUT TYPE=TEXT SIZE=20 ID=SelColor>

<SPAN ID=RGB>&nbsp;</SPAN>

<P> <BUTTON ID=Ok TYPE=SUBMIT><font face="MS Sans Serif" size="1">OK</font></BUTTON> 
<font face="MS Sans Serif" size="1"><BUTTON ONCLICK="window.close();">Cancel</BUTTON> 
  </font>
</BODY>
</HTML>
