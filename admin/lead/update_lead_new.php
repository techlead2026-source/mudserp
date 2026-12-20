<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 


		
		if (isset($_POST['submit']))
         {
		 
		 $qrystate="select * from states where sno='".$_POST['state']."'";
      $rsstate = mysql_query($qrystate) or die (mysql_error($db));
      $rowstate = mysql_fetch_assoc($rsstate);
      
$s_date = date('Y-m-d',strtotime($_POST['s_date']));
$p_date = date('Y-m-d',strtotime($_POST['p_date']));   
$closing_date = date('Y-m-d',strtotime($_POST['closing_date']));   

$source_chk = "SELECT * FROM lead_source WHERE name='".$_POST['source']."' and (company_id=0 or company_id='".$_SESSION['company_id']."')";
$rs_source_chk = mysql_query($source_chk);
$source_num = mysql_num_rows($rs_source_chk);
if($source_num == 0)
{
$source_insert = "INSERT INTO lead_source(name,company_id) values('".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company_id']."')";
$rs_source_insert = mysql_query($source_insert);
}
$qrylead_k="select * from lead_info where  sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$rslead_k = mysql_query($qrylead_k) or die (mysql_error($db));
$rowlead_k = mysql_fetch_assoc($rslead_k);
if($_REQUEST['status'] != $rowlead_k['status']){
    $cnt_log="Lead status has been updated from ". $rowlead_k['status']."  to ".$_REQUEST['status'];
     $qryupdt1="insert into lead_logs_trans (visits,lead_id,user_id,comment,company) values ('".$_REQUEST['status']."','".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log."','".$_SESSION['company']."')";
      $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
}
if($_REQUEST['s_date'] != date('d-m-Y',strtotime($rowlead_k['next_call']))){
    $cnt_log1 ="Next follow up date has been updated from ".$rowlead_k['next_call']." to ".$s_date;
     $qryupdt1_k="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log1."','".$_SESSION['company']."')";
    $rsupdt1_k = mysql_query($qryupdt1_k) or die (mysql_error($db));  
}
$last_update= date('Y-m-d H:i:s');
 $er='';  $er1='';
       
        if($_POST['person_name']){
           $er.="person_name='".mysql_real_escape_string($_POST['person_name'])."',";
          }
        if($rowuser['name']){
           //$er.="lead_adder='".mysql_real_escape_string($rowuser['name'])."',";
        }
        if($rowuser['name']){
           //$er.="assign_to='".$rowuser['name']."',";
          }
        if($_POST['alert']){
           $er.="greeting_alert='".mysql_real_escape_string($_POST['alert'])."',";
          }
        if($_POST['designation']){
           $er.="designation='".mysql_real_escape_string($_POST['designation'])."',";
          }
       
       
        if($p_date){
           $er.="date='".mysql_real_escape_string($p_date)."',";
          }
        if($_POST['product']){
           $er.="product='".mysql_real_escape_string($_POST['product'])."',";
            $er1.="lead_product='".mysql_real_escape_string($_POST['product'])."',";
          }
        if($_POST['product_s']){
           $er.="product_s='".mysql_real_escape_string($_POST['product_s'])."',";
            $er1.="lead_service='".mysql_real_escape_string($_POST['product_s'])."',";
          }
        if($type){
           $er.="product_ss='".mysql_real_escape_string($type)."',";
          }
        if($_POST['source']){
           $er.="source='".mysql_real_escape_string($_POST['source'])."',";
            $er1.="lead_source='".mysql_real_escape_string($_POST['source'])."',";
          }
        if($_POST['status']){
            if($_POST['status']=='Converted'){
                $er.="converted_date='".date('Y-m-d')."',"; 
            }
           $er.="status='".mysql_real_escape_string($_POST['status'])."',";
          }
        if($s_date){
           $er.="next_call='".mysql_real_escape_string($s_date)."',";
          }
        if($closing_date){
           $er.="closing_date='".mysql_real_escape_string($closing_date)."',";
          }
        if($rowstate['name']){
           $er.="state='".mysql_real_escape_string($rowstate['name'])."',";
          }
        if($_POST['city']){
           $er.="city='".mysql_real_escape_string($_POST['city'])."',";
          }
        if($_POST['address']){
           $er.="address='".mysql_real_escape_string($_POST['address'])."',";
          }
        if($_POST['remark']){
           $er.="remark='".mysql_real_escape_string($_POST['remark'])."',";
          }
        if($_POST['dealsize']){
           $er.="dealsize='".mysql_real_escape_string($_POST['dealsize'])."',";
          }
        if($_POST['col_1']){
           $er.="extra_col1='".mysql_real_escape_string($_POST['col_1'])."',";
           $er1.="lead_col1='".mysql_real_escape_string($_POST['col_1'])."',";
          }
        if($_POST['col_2']){
           $er.="extra_col2='".mysql_real_escape_string($_POST['col_2'])."',";
           $er1.="lead_col2='".mysql_real_escape_string($_POST['col_2'])."',";
          }
        if($_POST['col_3']){
           $er.="extra_col3='".mysql_real_escape_string($_POST['col_3'])."',";
           $er1.="lead_col3='".mysql_real_escape_string($_POST['col_3'])."',";
          }
        if($_POST['col_4']){
           $er.="extra_col4='".mysql_real_escape_string($_POST['col_4'])."',";
           $er1.="lead_col4='".mysql_real_escape_string($_POST['col_4'])."',";
          }
        if($_POST['col_5']){
           $er.="extra_col5='".mysql_real_escape_string($_POST['col_5'])."',";
           $er1.="lead_col5='".mysql_real_escape_string($_POST['col_5'])."',";
          }
        if($_POST['col_6']){
           $er.="extra_col6='".mysql_real_escape_string($_POST['col_6'])."',";
           $er1.="lead_col6='".mysql_real_escape_string($_POST['col_6'])."',";
          }
        if($_POST['col_7']){
           $er.="extra_col7='".mysql_real_escape_string($_POST['col_7'])."',";
           $er1.="lead_col7='".mysql_real_escape_string($_POST['col_7'])."',";
          }
        if($_POST['col_8']){
           $er.="extra_col8='".mysql_real_escape_string($_POST['col_8'])."',";
           $er1.="lead_col8='".mysql_real_escape_string($_POST['col_8'])."',";
          }
        if($_POST['col_9']){
           $er.="extra_col9='".mysql_real_escape_string($_POST['col_9'])."',";
           $er1.="lead_col9='".mysql_real_escape_string($_POST['col_9'])."',";
          }
        if($_POST['col_10']){
           $er.="extra_col10='".mysql_real_escape_string($_POST['col_10'])."',";
           $er1.="lead_col10='".mysql_real_escape_string($_POST['col_10'])."',";
          }
        if($_POST['col_11']){
           $er.="extra_col11='".mysql_real_escape_string($_POST['col_11'])."',";
           $er1.="lead_col11='".mysql_real_escape_string($_POST['col_11'])."',";
          }
        if($_POST['col_12']){
           $er.="extra_col12='".mysql_real_escape_string($_POST['col_12'])."',";
           $er1.="lead_col12='".mysql_real_escape_string($_POST['col_12'])."',";
          }
        if($_POST['col_13']){
           $er.="extra_col13='".mysql_real_escape_string($_POST['col_13'])."',";
           $er1.="lead_col13='".mysql_real_escape_string($_POST['col_13'])."',";
          }
        if($_POST['col_14']){
           $er.="extra_col14='".mysql_real_escape_string($_POST['col_14'])."',";
           $er1.="lead_col14='".mysql_real_escape_string($_POST['col_14'])."',";
          }
        if($_POST['col_15']){
           $er.="extra_col15='".mysql_real_escape_string($_POST['col_15'])."',";
           $er1.="lead_col15='".mysql_real_escape_string($_POST['col_15'])."',";
          }
//$query1="update lead_info set last_update='".$last_update."', dealsize ='".mysql_real_escape_string($_POST['dealsize'])."', lead_company='".mysql_real_escape_string($_POST['lead_company'])."', person_name='".mysql_real_escape_string($_POST['person_name'])."', email='".mysql_real_escape_string($_POST['email'])."', product='".mysql_real_escape_string($_POST['product'])."', product_s='".mysql_real_escape_string($_POST['product_s'])."', source='".mysql_real_escape_string($_POST['source'])."', status='".mysql_real_escape_string($_POST['status'])."', next_call='".mysql_real_escape_string($s_date)."', date='".mysql_real_escape_string($p_date)."', state='".mysql_real_escape_string($rowstate['name'])."', city='".mysql_real_escape_string($_POST['city'])."', remark='".mysql_real_escape_string($_POST['remark'])."', address='".mysql_real_escape_string($_POST['address'])."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";

//$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
           $comp_name = $_REQUEST['lead_company'];
            $mobile = $_REQUEST['contact'];
            $email = $_REQUEST['email'];
  if($mobile){
        $qrytrans="select * from lead_info where contact='".$mobile."' and company='".$_SESSION['company']."'";
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
        $num=  mysql_num_rows($rstrans);
        if ($num==0)
        {
             if($_POST['contact']){
           $er.="contact='".mysql_real_escape_string($_POST['contact'])."',";
          }
           }
    }
            if($email){
                $qrytrans="select * from lead_info where email='".$email."' and company='".$_SESSION['company']."'";
                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
                $num=  mysql_num_rows($rstrans);
                if ($num==0)
                {
                     if($_POST['email']){
                        $er.="email='".mysql_real_escape_string($_POST['email'])."',";
                       } 
                  }

                }
                if($comp_name){
                        $qrytrans="select * from lead_info where lead_company='".$comp_name."' and company='".$_SESSION['company']."'";
                       $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
                       $num=  mysql_num_rows($rstrans);
                       if ($num==0)
                       {
                        if($_POST['lead_company']){
                            $er.="lead_company='".mysql_real_escape_string($_POST['lead_company'])."',";
                           }
                       }
            }   
       
  $ddadr="last_update='$last_update',country_code = '".$_POST['country_code']."', $er" 
        . "company='".$_SESSION['company']."'";
$query1 = "update `lead_info` SET $ddadr where sno='".$_POST['id']."' and company='".$_SESSION['company']."' "; 
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

// If Converted ==

if($_POST['status']=='Converted'){
    $queryck="select * from customer where name= '".mysql_real_escape_string($_POST['lead_company'])."' and company='".$_SESSION['company']."'";
    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
    $num=  mysql_num_rows($rstrans);

    if ($num==0 && $_POST['lead_company']!='' && $_POST['lead_company']!=' '){

      if($_POST['email']==''){
        $num_email=0;  
      } else{
        $qry_email="select * from customer where email='".$_POST['email']."'";
        $rs_email=mysql_query($qry_email, $db);
        $num_email=mysql_num_rows($rs_email);  
      }

      if($num_email==0){
        $ddadr="name='".mysql_real_escape_string($_POST['lead_company'])."', $er1" 
                    . "userid='".mysql_real_escape_string($_POST['person_name'])."',"
                    . "contact='".mysql_real_escape_string($_POST['contact'])."',"
                    . "email='".mysql_real_escape_string($_POST['email'])."',"
                    . "address='".mysql_real_escape_string($_POST['address'])."',"
                    . "source='".mysql_real_escape_string($_POST['source'])."',"
                    . "converter='".$_SESSION['user_id']."',"
                    . "company_id='".$_SESSION['company_id']."',"
                    . "company='".$_SESSION['company']."'";
          $query1 = "INSERT INTO `customer` SET $ddadr "; 

         
  	
//        $query1="insert into customer (name,userid,adder,converter,contact,email,address,source,company,company_id) 
//	values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."',"
//        . "'".mysql_real_escape_string($_POST['lead_adder'])."','".$_SESSION['company_id']."',
//		'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
          $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
      }else{
        echo "<script>alert('Email ID Already Exists');</script>"; 
    }


}







	  $qrytra2="select * from user_lead where company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  $from_name = $_SESSION['company'];
	  $from_mail = $rst2['wlcm_note_email'];
	  $headers = "From: ".$from_name." <".$from_mail.">\r\n";
	  $subject = $rst2['wlcm_note_sub'];
	  $message = $rst2['wlcm_note']; 
	  
	  $to = $_POST['email'];
	  
		
		$headers .= "Content-type: text/html\r\n";
		
                //                -------------------old code-------------------
//		mail($to,$subject,$message,$headers);
//                 -------------------New Mail Function with api-------------------
                if(($message!='')&& ($subject!='') && ($to!='') && ($from_mail!=''))
                {
                    $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
                 $message3 = str_replace("#Company_name", $from_name, $message2); 
                    //send_mail($message3,$subject,$to,$from_mail,$from_name); 
                    leadofy_mail_api("YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=", $subject, $to, '1', $message3, "#", $from_name, $from_mail);
                }
	  
//          echo "<script>alert('Test');</script>";


}
$page_url =$_REQUEST['page_url'];
visited($_SERVER['REMOTE_ADDR'], 'Updated Lead/ Lead ID '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
    print'<script>alert ("Lead successfully updated");</script>';  
	print'<script>window.location="'.$page_url.'"</script>';
 
}

$qrycat="select * from pr_category where company='".$_SESSION['company']."'";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	  
	  $qrystate="select * from states;";
      $rsstate = mysql_query($qrystate) or die (mysql_error($db));
      $state='';
	  while($rowstate = mysql_fetch_assoc($rsstate))
      {
          $state.='<option value="'.$rowstate['sno'].'">'.$rowstate['name'].'</option>';
	  }
		
$qrylead="select * from lead_info where sno='".$_GET['id']."'";
$rslead = mysql_query($qrylead) or die (mysql_error($db));
$rowlead = mysql_fetch_assoc($rslead);

$qrystate1="select * from states where name='".$rowlead['state']."'";
$rsstate1 = mysql_query($qrystate1) or die (mysql_error($db));
$rowstate1 = mysql_fetch_assoc($rsstate1);

 /*---------------Currency Query for deal size---------*/
            
            $qrycur="select * from company_info where company_id='".$_SESSION['company_id']."'";
         $qrycurres=  mysql_query($qrycur);
         $curre = mysql_fetch_assoc($qrycurres); 
         $cur= $curre['currency'];
         //----------------------------Query end--------------*/



/*********************
*start lead source list
**********************/
$qry_source="SELECT * FROM lead_source WHERE company_id=0 or company_id='".$_SESSION['company_id']."';";
$rs_source = mysql_query($qry_source) or die (mysql_error($db));
$source_list='';
while($row_source = mysql_fetch_assoc($rs_source))
{
  $source_list.="<option value='".$row_source['name']."'>";
}
/*********************
*stop lead source list
**********************/
visited($_SERVER['REMOTE_ADDR'], 'Visited:Update Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

         //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#closing_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#closing_date').datepick();
	$('#p_date').datepick();
});
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li><a href="lead.php?p=1">Manage All Leads</a></li>
            <li class="active">Update Lead</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Lead</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
    <!---    <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                      <a href="lead.php?p=1">View All Lead</a>
                  </li>
                  <li class="">
                      <a href="lead_mis.php?p=1">View Miss Call Lead</a>
                  </li>
                  <li class="">
                      <a href="lead_add.php">Add New Lead</a>
                  </li>
                   <li class="">
                       <a href="lead_assign.php?p=1">Assign Lead</a>
                  </li>
                  <li class="">
                       <a href="quotation_list.php?p=1">View Quotation</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>  -->
        <!--END TAB SECTION-->
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <?php
             $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
            $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
            $rowre = mysql_fetch_assoc($rstransv); 
             $data_additional_information='';
              if($rowre['sales_setup_custom'] =='Activate'){ 
                  $data_additional_information='Additional Information'; 
                   include 'custom_update_lead_new.php'; 
              }  else{
                  include 'update_lead_form.php';
              }
            ?>
          
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
  
	  <script>
            function check_email(){
               var email =$('#email').val();
                var dt="email="+email;
                $.ajax({
                   url: 'check_lead_du.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                      if(result.email=='FALSE'){
                        $('#ema_msg').html(result.email_msg);
                      }else{
                        $('#ema_msg').html(result.email_msg);
                      }
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
           }
            function check_mobile(){
               var mobile =$('#contact').val();
                var dt="mobile="+mobile;
                $.ajax({
                   url: 'check_lead_du.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                      if(result.mob=='FALSE'){
                        $('#pho_msg').html(result.mob_msg);
                      }else{
                        $('#pho_msg').html(result.mob_msg);
                      }
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
           }
        function check_company(){
               var lead_company =$('#lead_company').val();
                var dt="comp_name="+lead_company;
                $.ajax({
                   url: 'check_lead_du.php',
                   type: 'GET',
                   cache: false,
                   contentType: false,
                   processData: false,
                   data: dt, 
                  success: function(result){ 
                      if(result.company=='FALSE'){
                        $('#comp_msg').html(result.comp_msg);
                      }else{
                        $('#comp_msg').html(result.comp_msg);
                      }
                   },
                   error: function (e){
                       alert(JSON.stringify(e));
                   }
               });
           }
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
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
                document.getElementById("product").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getservices.php?q="+str,true);
        xmlhttp.send();
    }
}

function showCity(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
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
                document.getElementById("city").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcity.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

   <script type="text/javascript">
            window.onload = function()
            {
                // The plain javascript api is very similar to the jquery version with some exceptions.
                // There is no chaining like in the jquery api. So when you create a instance it
                // will return all methods and properties.
                //
                var $scrollbar = document.getElementById("scrollbar1")
                ,   scrollbar  = tinyscrollbar($scrollbar)
                ;

                // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

                // Here is a example how you can bind the move event to the scrollbar container.
                //
                $scrollbar.addEventListener("move", function()
                {
                    console.log(scrollbar.contentPosition);
                }, false);
            }
        </script>
        
<?php
} //end of check login if condition
?>