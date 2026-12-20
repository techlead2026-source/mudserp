<?php
session_start();
if(!isset($_SESSION['rollno']))
{
    header('Location:index.php');
}
?>
<html>
    <head>
        <title>
            Chat
        </title>
        <link rel="stylesheet" href="chat.css">
   
     </head>
     <body>
         <div id="bg">
             
             <div id="header_left"><p style="font-family: sans-serif;color: cadetblue;text-align: center;font-size: 20px;">Message&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="logout.php">Logout</a></p></div>
             <div id="header_right"><p  style="font-family: sans-serif;color: cadetblue;text-align: center;font-size: 20px;">Online User</p></div>
             <div id="chat_message"></div>
             <div id="onlinet_users"></div>
             <div id="enter_text"><input id="txtmsg" type="text" required="" placeholder="Enter your Message" size="120"></div>
             <div id="button"><input type="button" value="Send" onclick="sendMessage()" ></div>
         </div>
         
     </body>
          <script type="text/javascript">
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
        function sendMessage()
        {
            if(document.getElementById("chattingwithdiv").innerHTML=="")
            {
                alert("Please select an user to chat");
                return ;
            }
            msg=document.getElementById("txtmsg").value;
            url="insertMessage.php?msg=" + msg + "&to=" + document.getElementById("chattingwithdiv").innerHTML;
            var xhr=new XMLHttpRequest();
            xhr.open("GET",url,true);
            xhr.onreadystatechange=function (){sendMessageResponse(xhr)};
            xhr.send(null);
            
        }
        function sendMessageResponse(xhr)
        {
            if(xhr.readyState!=4)
                return ;
            if(xhr.responseText==1)
            {
                alert("Message sent successfully");
                document.getElementById("txtmsg").value="";
                document.getElementById("txtmsg").focus();
                return ;
            }
            alert("Not sent")
        }
		var permaid = "";
        function selectMeForChat(rollno)
        {
		 document.getElementById("chattingwithdiv").innerHTML="";
         document.getElementById("chattingwithdiv").innerHTML=rollno;
		 permaid = rollno;
		 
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
            abc.onreadystatechange=function (){showMessageResponse(abc)};
            abc.send(null);
            
        }
        function showMessageResponse(abc)
        {
			document.getElementById("chat_message").innerHTM = "";
            document.getElementById("chat_message").innerHTML=abc.responseText;
            
        }
        showMessage();
        setInterval("showMessage()",1000);
            </script>
            <div id="currentuserdiv"></div>
            <div style="visibility: hidden;" id="chattingwithdiv"></div>
</html>

