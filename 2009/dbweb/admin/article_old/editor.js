// JavaScript Document
<!--
function button_over(eButton)	{
	eButton.style.backgroundColor = "#B5BDD6";
	eButton.style.borderColor = "darkblue darkblue darkblue darkblue";
}

function button_out(eButton) {
	eButton.style.backgroundColor = "#efedde";
	eButton.style.borderColor = "#efedde";
}

function button_down(eButton) {
	eButton.style.backgroundColor = "#8494B5";
	eButton.style.borderColor = "darkblue darkblue darkblue darkblue";
}

function button_up(eButton) {
	eButton.style.backgroundColor = "#B5BDD6";
	eButton.style.borderColor = "darkblue darkblue darkblue darkblue";
	eButton = null; 
}

var isHTMLMode=false

function document.onreadystatechange() {
  	idContent.document.designMode = "On";
}

function cmdExec(cmd,opt) {
  	if (isHTMLMode) {
		alert("Please uncheck 'Edit HTML'");
		return;
	}
  	idContent.document.execCommand(cmd,"",opt);
	idContent.focus();
}

function setMode(bMode) {
	var sTmp;
  	isHTMLMode = bMode;
  	if (isHTMLMode) {
		sTmp=idContent.document.body.innerHTML;
		idContent.document.body.innerText=sTmp;
	} else {
		sTmp=idContent.document.body.innerText;
		idContent.document.body.innerHTML=sTmp;
	}
  	idContent.focus();
}

function createLink() {
	if (isHTMLMode) {
		alert("Please uncheck 'Edit HTML'");
		return;
	}
	cmdExec("CreateLink");
}

function insertImageLink() {
	if (isHTMLMode) {
		alert("Please uncheck 'Edit HTML'");
		return;
	}
	var sImgSrc=prompt("Insert Image File (You can use your local image file) : ", "http://www.microsoft.com/library/homepage/images/mslogo-blue.gif");
	if(sImgSrc!=null) cmdExec("InsertImage",sImgSrc);
}

function insertImageLocal() {
	if (isHTMLMode) {
		alert("Please uncheck 'Edit HTML'");
		return;
	}
	var sImgSrc = showModalDialog("selectimage.php?","","dialogHeight: 500px; dialogWidth: 400px; dialogTop: px; dialogLeft: px; edge: Raised; center: Yes; help: No; resizable: Yes; status: No;");
	if(sImgSrc!=null) cmdExec("InsertImage",sImgSrc);
}

function uploadImages() {
	var newWindow;
	var props = 'scrollBars=yes,resizable=yes,toolbar=no,menubar=no,location=no,directories=no,width=350,height=180,top=110,left=200';
	newWindow = window.open('upload.php?user=<?=$user?>', 'Upload_Images_to_server', props);
}



function SubmitContent() {
	if (isHTMLMode) {
		alert("Please uncheck 'Edit HTML'");
		return (false);
	} 
	document.form1.detail.value = idContent.document.body.innerHTML;
	
	document.form1.submit();
	
}

function foreColor()	{
	var arr = showModalDialog("selcolor.php","","font-family:Verdana; font-size:12; dialogWidth:38em; dialogHeight:22em" );
	if (arr != null) cmdExec("ForeColor",arr);	
}

function re()

{

	idContent.document.body.innerHTML = document.form1.textarea.value;

}

-->