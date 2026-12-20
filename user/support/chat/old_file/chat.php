<!DOCTYPE html>
<link href="chat.css" rel="stylesheet">
 <body class="skin-blue sidebar-mini"> 
<?php
//include_once('chklogin.php');
include_once('../../chklogin.php');
     if ($val==1)
     {
	visited($_SERVER['REMOTE_ADDR'], 'Visited Support Manager/chat Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	
	 	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("../head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("../sidebar.php"); 	/*----------*/
		//==============================================================// 
	 ?>

 <div style="height: auto;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Support Desk</a></li>
            <li class="active">Manage Ticket</li>
          </ol>
        </section>
     
	<div id="page-content-wrapper">
	
        <div class="container">
		
<ol class="breadcrumb">
                <li><a href="index.php">Dashboard</a></li>
                <li class="active">Chat</li>
            </ol>


		

        <div class="row centered-form" style="margin-top:0px;">
		
		<center>
		<div class="row" id="chaDiv" style="height:600px; overflow:hidden;">
			<div class="col-md-8" id="showSendMsgDiv"  class="padding:0px;margin:0px; height:100%;">
				<div id="showMsgDiv" style="margin:5px 0px; mheight:100%;">
					<div id="showMsgDivHeader" class="chat-header text-info" style="color:white;">Message <span id="msgUser" style="font-weight:bold;"></span>  </div>
					<div class="chat-content" style=" height:500px;overflow-y:scroll; ">
						<ul id="chat_message">
						
						</ul>
					</div>
				</div>
				<div id="sendMsgDiv"  style="margin:5px 0px;">
					<div id="button" class="type-box">
						<input id="txtmsg" type="text" required="" placeholder="Enter your Message">
						<input type="button" value="Send" onclick="sendMessage()">
					</div>
				</div>
			</div>
			<div class="col-md-4" id="usersListDiv" class="border:1px solid grey; padding:0px;margin:0px; height:100%;">
				<div id="showUsersDiv" style="margin:5px 0px; height:100%;">
					<div id="usersListDivHeader" class="click-box" ><p>Online Faculty</p></div>
					<div id="usersListDivUsers" style="height:550px;overflow-y:scroll; " class="chat-list-info">
						<ul id="onlinet_users">
						
						</ul>
					</div>
				</div>
			</div>	
		</div>
		
		</center>
    	</div>

    </div>
      </div>
 </div>
    <?php include_once('../footer.php'); ?>
	
 </body>
  <script type="text/javascript">
		var audio = new Audio('ping.mp3');
        function getOnlineUsers()
        {
            var xhr=new XMLHttpRequest();
            xhr.open("GET","onlineuserslist.php",true);
            xhr.onreadystatechange=function (){getOnlineUsersResponse(xhr);};
            xhr.send(null);
        }
      function   getOnlineUsersResponse(xhr)
      {
          if(xhr.readyState!=4)
              return ;
          document.getElementById("onlinet_users").innerHTML=xhr.responseText;
      }
	  //------------------ All Send Message functionality -------------------------------------
		$("#txtmsg").keypress(function (e) {
			if (e.which == 13) {
				//alert('enter key is pressed');//	console.log('enter key is pressed');
				sendMessage();
			}
		});
		function sendMessage(){
            if(document.getElementById("chattingwithdiv").innerHTML=="")
            {
				audio.play();
                alert("Please select a faculty to chat");
                return ;
            }
            msg=document.getElementById("txtmsg").value;
			if(msg == "" || msg == " " || msg == "   "){
				audio.play();
				alert("Please write something in message box");
				return;
			}
			else{
				url="insertMessage.php?msg=" + msg + "&to=" + document.getElementById("chattingwithdiv").innerHTML;
				var xhr=new XMLHttpRequest();
				xhr.open("GET",url,true);
				xhr.onreadystatechange=function (){sendMessageResponse(xhr)};
				xhr.send(null);
			}            
        }
        function sendMessageResponse(xhr)
        {
            if(xhr.readyState!=4)
				return ;
            if(xhr.responseText==1)
            {
				audio.play();
                document.getElementById("txtmsg").value="";
                document.getElementById("txtmsg").focus();
				$("#chat-content").animate({ scrollTop: $("#chat-content")[0].scrollHeight }, "slow");
				//$("#chat-content").animate({  scrollTop: $("#chat-content").offset().top }, 1000);
                return ;
            }
        }
		//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		var permaid = "";
        function selectMeForChat(rollno)
        {
		 document.getElementById("chattingwithdiv").innerHTML="";
         document.getElementById("chattingwithdiv").innerHTML=rollno;
		 permaid = rollno;
		 setMsgUser(rollno);
        }
		function setMsgUser(id){
			//alert(id);
			var def=new XMLHttpRequest();
			url="getUserInfo.php?to=" + id;
            def.open("POST",url,true);
            def.onreadystatechange=function (){ document.getElementById("msgUser").innerHTML = def.responseText; };
            def.send(null);
		}
	//>>>>>>>>>>>>>>>>>> show All Mesaage <<<<<<<<<<<<<<<<<<<<<<<
		function showMessage()
        {
            var abc=new XMLHttpRequest();
			url="chatmessages.php?to=" + permaid;
            abc.open("GET",url,true);
            abc.onreadystatechange=function (){showMessageResponse(abc); };
            abc.send(null);	
            
        }
        function showMessageResponse(abc)
        {
            document.getElementById("chat_message").innerHTML=abc.responseText;
        }
		
	//>>>>>>>>>>>>>>>>>> Running Common Function <<<<<<<<<<<<<<<<<<<<<<
		getOnlineUsers();
		setInterval("getOnlineUsers()",10000);	
        
        showMessage();
        setInterval("showMessage()",1000);
		/*
        function getCurrentUserInfo()
        {
           // alert("Called");
             var xhr=new XMLHttpRequest();
            xhr.open("GET","getCurrentUserName.php",true);
            xhr.onreadystatechange=function (){getCurrentUserInfoResponse(xhr)};
            xhr.send(null);
            
        }
        function getCurrentUserInfoResponse(xhr)
        {
            if(xhr.readyState!=4)
                return ;
          document.title=(xhr.responseText);
        }
		getCurrentUserInfo();
		*/
        
            </script>
            <div id="currentuserdiv"></div>
            <div style="visibility: hidden;" id="chattingwithdiv"></div>
</html>
<?php
}
	 ?>