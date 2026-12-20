<!DOCTYPE html>
 <!--<body class="skin-blue sidebar-mini">--> 
<?php
//include_once('chklogin.php');
include_once('../chklogin.php');
     if ($val==1){
		 if (!has_permissions('SD_4')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
	
  	visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Admin Chat Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
  $menu_active="admin_chat";
	 	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
	 ?>

 <style>
   @media only screen and (max-width: 991px) {
	 .first_admin_support {
		    margin-top: 145px;
	}
	#page-content-wrapper{
		margin-top:-30px;
	}
  }
  #chat-box3{
	      overflow-y: scroll !important;
  }
 </style>
        
	<div id="page-content-wrapper">
	    
        <div class="container-fluid">
	 
        <div class="row ">
            
		<div class="col-md-3">
                    <div class="box box-primary mar-t-20 first_admin_support">
                        <div class="box-header with-border">
                            <h3 class="box-title">User  List</h3>
                          </div>
                         <div class="chat" id="chat-box3">
                      <div class="box-body box-profile">
                        <ul class="list-group list-group-unbordered">
                            <?php
                            $sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and user_status='Active' and (level='user' or level='admin_right') ";
                              $result=  mysqli_query($db,$sql);
                              while($row = mysqli_fetch_assoc($result)){
                                  $rollno=$row['sno'];
                                  $name=$row['display_username'];
								  if(!empty($row['userid'])){
	$qry_dep = "select department from employee where eid='".$row['userid']."' AND company='".$_SESSION['company']."'";
	$rs_dep = mysqli_query($conn,$qry_dep);
	$row_dep = mysqli_fetch_assoc($rs_dep);
	}
	
                                      $department=display_department_name($row_dep['department']);
                                      if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = ""; }
                                      echo '<li onclick="selectMeFor(\''.$rollno."','".$name.'\')" class="list-group-item">
                                          <b>'.$name.'</b> <a class="pull-right" style="cursor:pointer;">'.$department.'</a>
                                        </li>';
                              }
                            ?>
                        </ul>
                      </div>
                         </div>
                         <div class="box-footer">
              &nbsp;
            </div>
                    </div>
                </div> 
		<div class="col-md-4">
                    <div class="box box-danger direct-chat direct-chat-danger mar-t-20">
                        <div class="box-header with-border">
                            <h3 class="box-title">User/Customer List</h3>
                          </div>
                        <div class="chat" id="chat-box">
                            <div class="box-body box-profile " >
                                <ul class="list-group list-group-unbordered" id="emp_customer">

                                </ul>
                              </div>
                        </div>
                            
                      
                    <div class="box-footer">
                        &nbsp;
                      </div>
                    </div>
                </div> 
            <div class="col-md-5 ">
                <div class="box box-warning direct-chat direct-chat-warning mar-t-20">
            <div class="box-header with-border">
              <h3 class="box-title">Direct Chat</h3>              
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <!-- Conversations are loaded here -->
              <div class="direct-chat-messages" id="chat-box1">
               
             
              </div>
            </div>
            <div class="box-footer">
              &nbsp;
            </div>
            <!-- /.box-footer-->
          </div>
             
          
            </div>
    	</div>

    </div>
      </div>
      </div>
     <style>
         .direct-chat-messages{
          height: 450px;   
         }
     </style>
     <script>
         function selectMeFor(r_id,r_name){
                var dt="usr_id="+r_id+"&usr_name="+r_name;
                $.ajax({
                   url: 'get_user_list.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                     $('#emp_customer').html(result);
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
           }
           function selectMeForchat(u_id,usr_name,c_id,cu_name){
               var dt="usr_id="+u_id+"&usr_name="+usr_name+"&c_type=user&cu_id="+c_id+"&cu_name="+cu_name;
                $.ajax({
                   url: 'get_chat_list.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                     $('#chat-box1').html(result);
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
           }
           function selectMeForchatcus(u_id,usr_name,c_id,cu_name){
               var dt="usr_id="+u_id+"&usr_name="+usr_name+"&c_type=customer&cu_id="+c_id+"&cu_name="+cu_name;
                $.ajax({
                   url: 'get_chat_list.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                     $('#chat-box1').html(result);
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
           }
           $(function () {
                $('#chat-box').slimScroll({
                    height: '450px'
                  });
                $('#chat-box1').slimScroll({
                    height: '450px'
                  });
                $('#chat-box3').slimScroll({
                    height: '450px'
                  });
            });
     </script>
    <?php include_once('footer.php'); ?>
	
 </body>
 
</html>
<?php
}
	 ?>