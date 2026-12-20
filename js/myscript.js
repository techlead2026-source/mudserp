function checkInvoice(str,elementid) {
	str = encodeURIComponent(str);
    if (str == "") {
        document.getElementById(elementid).innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("psw_rspns").value = xmlhttp.responseText;
				validpsw();
            }
        }
        xmlhttp.open("GET","password_check.php?q="+str,true);
        xmlhttp.send();
    }
}
