<!DOCTYPE html>
<link href="chat.css" rel="stylesheet">
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("../customer/head.php");		/*----------*/
		/*-------------*/   include_once("../customer/header.php"); 	/*----------*/
		/*-------------*/   include_once("../customer/sidebar.php"); 	/*----------*/
		//==============================================================// 
      
      
    
	?>
	         

     


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="#"><i class="fa fa-home"></i>Rapid Action Chat</a></li>
			
          </ol>
        </section>
        <section class="content-header">
          <h1>Rapid Action Chat</h1>
        </section>
        <div class="container-fluid">
          <div class="row" id="chaDiv" style="height:600px; overflow:hidden;">
			<div class="col-md-8" id="showSendMsgDiv"  class="padding:0px;margin:0px; height:100%;">
				<div id="showMsgDiv" style="margin:5px 0px; mheight:100%;">
					<div id="showMsgDivHeader" class="chat-header text-info" style="color:white;text-align: center">Rapid Action Conversation <span id="msgUser" style="font-weight:bold;"></span>  </div>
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
					<div id="usersListDivHeader" class="click-box" ><p>Online Rapid Action Partner</p></div>
					<div id="usersListDivUsers" style="height:550px;overflow-y:scroll; " class="chat-list-info">
						<ul id="onlinet_users">
						
						</ul>
					</div>
				</div>
			</div>	
		</div>
        </div>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <div class="clearfix"></div>
           <div id="currentuserdiv"></div>
            <div style="visibility: hidden;" id="chattingwithdiv"></div>
      </div>
    <?php include_once("../customer/footer.php"); ?>
 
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
        function sendMessage()
        {
            if(document.getElementById("chattingwithdiv").innerHTML=="")
            {
				audio.play();
                alert("Please select Rapid Action Partner to start conversation.");
                return ;
            }
            msg=document.getElementById("txtmsg").value;
			if(msg == "" || msg == " " || msg == "   "){
				audio.play();
				alert("Please write something in message box");
				return;
			}
			else{
				url="insertMessage.php?msg=" + msg + "&to=" + encodeURIComponent(document.getElementById("chattingwithdiv").innerHTML);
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
                //alert("Message sent successfully");
				audio.play();
                document.getElementById("txtmsg").value="";
                document.getElementById("txtmsg").focus();
                $("#chat-content").animate({ scrollTop: $("#chat-content").scrollHeight }, "slow");
                return ;
            }
            //alert("Not sent")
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
        
        setInterval("getOnlineUsers()",10000);
        getCurrentUserInfo();
        getOnlineUsers();
		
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
			//document.getElementById("chat_message").innerHTML = "";
            document.getElementById("chat_message").innerHTML=abc.responseText;

        }
		function setMsgUser(id){
			//alert(id);
			var def=new XMLHttpRequest();
			url="getUserInfo.php?to=" + id;
            def.open("POST",url,true);
            def.onreadystatechange=function (){ document.getElementById("msgUser").innerHTML = def.responseText; };
            def.send(null);
		}
        showMessage();
        setInterval("showMessage()",1000);
            </script>
           


<?php
}

	 ?>