   <!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {




        // IVR Accounts
        $acc_activate="0";
        $deskphone="";
        $authcode = "";
        $qry_exist = "select * from tbl_ivr_acc_setting where company_id = '".$_SESSION['company_id']."'";
        $dataExist = mysql_query($qry_exist);
        while($info = mysql_fetch_assoc( $dataExist )){
            $acc_activate = $info['acc_activate'];
            $deskphone = $info['deskphone'];
            $authcode = $info['authcode'];
        }


    $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
    //echo $rsuser['name'].'<br>';
    
    $userid = "'".$rsuser['name']."'";
    $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
    {
    $userid .= ','."'".$rowuser['name']."'";
   
    }

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
$clead=$r_status='';
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
    $r_status =$row_clead_id['status'];
    $r_next_call =$row_clead_id['next_call'];
//    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
    
 if(isset($_POST['submit']))
    {

// print_r($_POST);
//       die;

      $comment = $_POST['n_logs'];
      $ticket_id = $_POST['id'];

      
         $date = date("Y-m-d h:i:sa");
        $qry_update="Insert INTO stage_status_log set comment ='".mysql_real_escape_string($comment)."' ,cruent_updated = '".$date."', ticket_id='".$ticket_id."' , created_by='".$_SESSION['user_id']."'";
        $exe_update=$conn->query($qry_update);
      
   header('Location: stage_status_log.php?id='.$ticket_id);      
    }
    
  //$qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      //$rstr = mysql_query($qrytra) or die (mysql_error($db));
     //$row_log = mysql_fetch_assoc($rstr);

//          =====================
          $aaa_c='';
          if($_REQUEST['keyword']){
//              $key_d =$_REQUEST['keyword'];
//            $aaa_c = "(lead_company like '%" . $_GET['keyword'] . "%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and company='" . $_SESSION['company'] . "'";
            $aaa_c=" and (a.user_id like '%" . $_GET['keyword'] . "%' or b.person_name like '%" . $_GET['keyword'] . "%' or b.product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or u.name like '" . mysql_real_escape_string($_GET['keyword']) . "%' or a.date like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or a.comment like '%" . mysql_real_escape_string($_GET['keyword']) . "%')";
//              $qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.person_name,b.product,u.name,a.date, a.comment, a.company from lead_logs_trans a join lead_info b on b.sno = a.lead_id INNER JOIN user u on a.user_id = u.userid and a.lead_id='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."'  order by a.sno desc";
          } 
        $qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.person_name,b.product,u.name,a.date, a.comment, a.company, a.recording_url from lead_logs_trans a join lead_info b on b.sno = a.lead_id INNER JOIN user u on a.user_id = u.userid and a.lead_id='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."' $aaa_c order by a.sno desc";
         
        $rslead = mysql_query($qrylead) or die (mysql_error($db));
        $chat_logs2='';
        while($info = mysql_fetch_assoc( $rslead ))   
            {

                $date = date('h:i:sa d-m-Y', strtotime($info['date']));
                $chat_logs2 .="<b>Lead ID: ".$info['lead_id'].", Tracking ID: ".$info['sno'].", Sales Person: ".$info['name'].", "
                        . "Customer: ".$info['person_name'].", For: ".$info['product'].", Time: ".$date."</b><br><b>Comment:</b> ".$info['comment'];
                
                if(!empty($info['recording_url'])){
                    $chat_logs2 .="<audio controls style='height: 10px;'>
                            <source src=". $info['recording_url'] ." type='audio/ogg'>
                            <source src=". $row['recording_url'] ." type='audio/mpeg'>
                            <source src=". $row['recording_url'] ." type='audio/wav'>
                            Your browser does not support the audio element.
                        </audio>";
                }  
                $chat_logs2 .="<br><br>";
  
            } 
           if (isset($_POST['submit1']))
            {
               $s_date = date('Y-m-d',strtotime($_POST['s_date']));
              $qrylead_k="select * from lead_info where  sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$rslead_k = mysql_query($qrylead_k) or die (mysql_error($db));
$rowlead_k = mysql_fetch_assoc($rslead_k);
if($_REQUEST['status']){
    if($_REQUEST['status'] != $rowlead_k['status']){
        $cnt_log="Lead status has been updated from ". $rowlead_k['status']."  to ".$_REQUEST['status'];
         $qryupdt1="insert into lead_logs_trans (visits,lead_id,user_id,comment,company) values ('".$_REQUEST['status']."','".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log."','".$_SESSION['company']."')";
          $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
//          --------------
          $query1="update lead_info set last_update='".date('Y-m-d h:i:s')."', status='".mysql_real_escape_string($_POST['status'])."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//          --------------
          
          
    }
}
//if($_REQUEST['s_date'] != date('d-m-Y',strtotime($rowlead_k['next_call']))){
if($_POST['s_date']){
    if($s_date != $rowlead_k['next_call']){
        $cnt_log1 ="Next follow up date has been updated from ".$rowlead_k['next_call']." to ".$s_date;
         $qryupdt1_k="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log1."','".$_SESSION['company']."')";
        $rsupdt1_k = mysql_query($qryupdt1_k) or die (mysql_error($db));  
        //          --------------
          $query1="update lead_info set last_update='".date('Y-m-d h:i:s')."', next_call='".mysql_real_escape_string($s_date)."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
//          --------------
        
    }
}


 

visited($_SERVER['REMOTE_ADDR'], 'Updated Lead/ Lead ID '.$_REQUEST['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                
    print'<script>alert ("Lead successfully updated");</script>';  
  print'<script>window.location="lead_chat.php?p=1&id='.$_REQUEST['id'].'"</script>';
  
           }
//          =====================
//  $qrytra="select * from lead_logs_trans where lead_id='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno DESC";
//      $rstr = mysql_query($qrytra) or die (mysql_error($db));
//     $chat_logs = '';
//    while($row_log = mysql_fetch_assoc($rstr))
//    {
//      $qry_user="select name from user where userid='".$row_log['user_id']."'";
//      $rs_user=mysql_query($qry_user);
//      $row_user=mysql_fetch_assoc($rs_user);
//      $user_name=$row_user['name'];
//                        
//    $qry_lead="select * from lead_info where sno='".$row_log['lead_id']."' and company='".$_SESSION['company']."'";
//    $rs_lead = mysql_query($qry_lead) or die (mysql_error($db));
//    $row_lead = mysql_fetch_assoc($rs_lead);
//      
//      $date = date('h:i:sa d-m-Y', strtotime($row_log['date']));
//      $sno=$row_log['lead_id'];
//      $cno=$clead_id[$sno];
//      $chat_logs .="<b>Lead ID: ".$cno.", Tracking ID: ".$row_log['lead_id'].", Sales Person: ".$user_name.", Customer: ".$row_lead['person_name'].", For: ".$row_lead['product'].", Time: ".$date."</b><br><b>Comment:</b> ".$row_log['comment']."<br><br>";
//    }
     //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar1.php");  /*----------*/
    //==============================================================// 

   ?>
<script>
$(document).ready(function(){
$('#p_log').scrollTop($('#p_log')[0].scrollHeight);
});
    </script>


         <section class="content-header col-md-12">




        <section class="content-header">
          <h1>Status Logs</h1>
        </section>
    
    
    <!--============-->
<section class="tab-info">
    <div class="container-fluid">
        <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- common search -->
            <form class="form-inline" method='get' action='stage_status_log.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                                <input type="hidden" name="id" value="<?php echo $_REQUEST['id'];?>">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
            </form>
                        <!-- /common search -->
                    <?php
                    $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                    $rowre = mysql_fetch_assoc($rstransv); 
                    $r_status1='';
                    $data_additional_information='';
                      if($rowre['sales_setup_custom'] =='Activate'){ 
                             if($rowre['lead_status'] =='Yes'){
                              
                                 $qrycat1="select * from custom_lead_status where company_id='".$_SESSION['company_id']."'";
                                  $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
                                  $lead_st='<option value="New Lead">New Lead</option>';
                                  $lead_st.='<option value="Visited">Visited</option>';
                                  $lead_field='';
                                  while($row_cat1 = mysql_fetch_assoc($rscat1))
                                  {  
                                      $lead_field = $row_cat1['field_name'];
                                  $df =  json_decode($row_cat1['status_data']);
                                      foreach($df as $re)
                                      {
                                          $df='';
                                          if($r_status1 ==$re){ $df="selected";}
                                          $lead_st .="<option $df value='$re'>$re</option>";
                                      }
                                  }
                             }
                      }  else{
                          $lead_st ="<option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Confirm</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>";
                      } 
                                                ?>


                    </div>

            <div id="home" class="tab-pane fade in active">
                <div class="col-md-12 col-sm-12 col-xs-12">
                   <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-gift"></i>Previous Status Logs <?php echo " (".$_GET['id']." )" ?>
                            </div>
                             <?php
                         $aaa = "lead_id='".$_REQUEST['id']."' and company='" . $_SESSION['company'] . "'";
                        $qry_total = "select * from lead_logs_trans where visits<>'' AND $aaa order by sno DESC";
                        $data = mysqli_query($conn, $qry_total);
                        $total_visits = mysqli_num_rows($data);
//                        print'<script>alert ("Total records= '. $total_records .'")</script>';

                    ?> 
                    
                    <?php

// Lead Score NCE --


// print_r($r_status);

// Lead Score NCE #END --
?>
                            
                        </div>
                        <div class="portlet-body form">
                             <div class="modal-body ">
                <div class="row centered-form" >
    <div class="form-group col-xs-12 col-sm-12 col-md-12">
                    
    <div id="p_log" style="height:200px; width:100%;border-radius: 5px; border:1px solid #BDBDBD; padding:20px; overflow-y:scroll; padding:0px;"><pre style="margin:0px; height:100%;"><?php

    $chat_logs2 = "";

if ($_GET['keyword']) {
  # code...
   // $agg="where (sno like '%".$_REQUEST['keyword']."%' or task like '%".$_REQUEST['keyword']."%' or status like '%". $_REQUEST['keyword']."%' or content like '%".$_REQUEST['keyword']."%' $erer) and $s_id $user_id company_id='".$_SESSION['company_id'];

  $qrytransNCE = "select * from stage_status_log where (comment like '%".$_REQUEST['keyword']."%' or last_status like '%".$_REQUEST['keyword']."%' or cruent_status like '%". $_REQUEST['keyword']."%' ) and ticket_id = '".$_GET['id']."' AND status_type = '0'";

}else{

$qrytransNCE = "select * from stage_status_log where ticket_id = '".$_GET['id']."' AND status_type = '0'";
}
$qrytransNCE .= "  order by cruent_updated DESC"; 
$rstransNCE = mysql_query($qrytransNCE, $db) or die(mysql_error($db));
while ($rowtransNCE = mysql_fetch_array($rstransNCE)) {

// $chat_logs2 = $rowtransNCE['cruent_status'];
echo "<b>Ticket ID: " .$rowtransNCE['ticket_id']."  Person Name: ". $rowtransNCE['created_by']."  Update Time: ".$rowtransNCE['cruent_updated'] ." </b><br>";

if ($rowtransNCE['comment']) {
  # code...
  echo "Comment:  ".$rowtransNCE['comment'];
}
else if($rowtransNCE['next_follow_date'] != ""  && $rowtransNCE['stage_number'] == ""){
echo "</b><b>Previous Follow Date </b> :  ".$rowtransNCE['last_update']. " <b> Next Follow Date  </b> : ".$rowtransNCE['next_follow_date']." ";
}
else{


echo "Comment: <b> Stage".$rowtransNCE['stage_number']. " </b> Last Status <b> From: </b>".$rowtransNCE['last_status']."<b>  To: </b>". $rowtransNCE['cruent_status'];
  }
  echo "<br><br>";

   }

     ?></pre></div>
    </div>

<!--------->
<?php
    // Get Data===
    $budgetChk = 0;
    $authorityChk = 0;
    $needChk = 0;
    $time_frameChk = 0;
    $qrytrans = "select * from lead_info_score where lead_id = '".$_GET['id']."'";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $budgetChk = $rowtrans['budget'];
        $authorityChk = $rowtrans['authority'];
        $needChk = $rowtrans['need'];
        $time_frameChk = $rowtrans['time_frame'];
    }
    // Get Data #END -====
    // Lead Score NCE --
    $emailNCE="";
    $person_nameNCE="";
    $contactNCE="";
    $qrytransNCE = "select email, person_name, contact from lead_info where sno = '".$_GET['id']."' ";
    $rstransNCE = mysql_query($qrytransNCE, $db) or die(mysql_error($db));
    while ($rowtransNCE = mysql_fetch_array($rstransNCE)) {
        $emailNCE = $rowtransNCE['email'];
        $person_nameNCE = $rowtransNCE['person_name'];
        $contactNCE = $rowtransNCE['contact'];
    }
    // Lead Score NCE #END --
?>


    <form role="form" method="post" action="stage_status_log.php?p=1">
            <!--
            <div class="row">
                <label class="col-md-1">LeadScore:-</label>
                <div class="col-md-8">
                    <input type="hidden" name="lead_id" value="<?=$_GET['id'];?>">
                    <label><input type="checkbox" name="budget" value="2" <?php if($budgetChk == '2'){ echo "checked"; } ?> > Budget </label> &nbsp;&nbsp;
                    <label><input type="checkbox" name="authority" value="2" <?php if($authorityChk == '2'){ echo "checked"; } ?> > Authority </label> &nbsp;&nbsp;
                    <label><input type="checkbox" name="need" value="2" <?php if($needChk == '1'){ echo "checked"; } ?> > Need </label> &nbsp;&nbsp;
                    <label><input type="checkbox" name="time_frame" value="2" <?php if($time_frameChk == '1'){ echo "checked"; } ?> > Time Frame </label>
                </div>
            </div>
            -->
           
    <div class="form-group col-xs-12 col-sm-12 col-md-12">
    <label>Enter New Status Logs</label>
    <textarea name="n_logs" class="form-control input-sm" placeholder="Enter New Log"></textarea>
    <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
                <input type="hidden" name="p" value="<?php echo $_REQUEST['p']; ?>">
    </div>
    
    <div class="form-group col-xs-2 col-sm-2 col-md-2">
        
            <button class="btn btn-primary btn-block" type="submit" name="submit" value="Submit">Submit</button>
        
    <!--<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">-->
    </div>
    
    </form>

    </div>
 

  </div>
                        </div>
                    </div>
                </div>
            </div>
            
             <div class="col-md-12">
                <div class="portlet box yellow">
<div class="portlet-body form">

                <!--====================-->
                <?php
        
    
  $qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
     $row = mysql_fetch_assoc($rstr);
   $cno = $row['sno']; 
$custom_field_1=$custom_field_2=$custom_field_3=$custom_field_4=$custom_field_5=$custom_field_6=$custom_field_7=$custom_field_8=$custom_field_9=$custom_field_10='';
$custom_field_val_1=$custom_field_val_2=$custom_field_val_3=$custom_field_val_4=$custom_field_val_5=$custom_field_val_6=$custom_field_val_7=$custom_field_val_8=$custom_field_val_9=$custom_field_val_10='';
        
        $qrycat="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
           $rscat = mysql_query($qrycat) or die (mysql_error($db));
           $cat='';
           $ipi=0;
           while($row_cat = mysql_fetch_assoc($rscat))
           { 
               $r_c =$row_cat['col_order'];
               if($r_c==1){ $custom_field_1=$row_cat['field_name']; $custom_field_val_1=$row['extra_col'.$r_c];} 
               if($r_c==2){ $custom_field_2=$row_cat['field_name']; $custom_field_val_2=$row['extra_col'.$r_c];} 
               if($r_c==3){ $custom_field_3=$row_cat['field_name']; $custom_field_val_3=$row['extra_col'.$r_c];} 
               if($r_c==4){ $custom_field_4=$row_cat['field_name']; $custom_field_val_4=$row['extra_col'.$r_c];} 
               if($r_c==5){ $custom_field_5=$row_cat['field_name']; $custom_field_val_5=$row['extra_col'.$r_c];} 
               if($r_c==6){ $custom_field_6=$row_cat['field_name']; $custom_field_val_6=$row['extra_col'.$r_c];} 
               if($r_c==7){ $custom_field_7=$row_cat['field_name']; $custom_field_val_7=$row['extra_col'.$r_c];} 
               if($r_c==8){ $custom_field_8=$row_cat['field_name']; $custom_field_val_8=$row['extra_col'.$r_c];} 
               if($r_c==9){ $custom_field_9=$row_cat['field_name']; $custom_field_val_9=$row['extra_col'.$r_c];} 
               if($r_c==10){ $custom_field_10=$row_cat['field_name']; $custom_field_val_10=$row['extra_col'.$r_c];} 
               if($r_c==11){ $custom_field_11=$row_cat['field_name']; $custom_field_val_11=$row['extra_col'.$r_c];} 
               if($r_c==12){ $custom_field_12=$row_cat['field_name']; $custom_field_val_12=$row['extra_col'.$r_c];} 
               if($r_c==13){ $custom_field_13=$row_cat['field_name']; $custom_field_val_13=$row['extra_col'.$r_c];} 
               if($r_c==14){ $custom_field_14=$row_cat['field_name']; $custom_field_val_14=$row['extra_col'.$r_c];} 
               if($r_c==15){ $custom_field_15=$row_cat['field_name']; $custom_field_val_15=$row['extra_col'.$r_c];} 
               
               
           }
		   
		    $id= $_GET['id'];
		   
		    $qrycats = "select * from support_tktdetails where company_id='".$_SESSION['company_id']."' and tkt_id='$id'";
      $rscats = mysqli_query($conn, $qrycats) or die (mysqli_error($conn));

     
     $rowcats = mysqli_fetch_assoc($rscats);
	 $cust_email= $rowcats['cust_id'];
	 
	 
	  $qry_name1 = "select * from customer where email='$cust_email' AND company_id = '".$_SESSION['company_id']."'";

  $rs_name1 = mysqli_query($conn, $qry_name1);
  $row_name1 = mysqli_fetch_array($rs_name1);
  $customer_name = $row_name1['name'];	
  $email = $row_name1['email'];
  $contact = $row_name1['contact'];
  $spoc_contact = $row_name1['spoc_contact'];
   $contact = str_replace(' ', '', $contact);
   $spoc_contact = str_replace(' ', '', $spoc_contact);
     

   ?>
   
   
              
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!--<div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Call Details Report
                                </div>
                                
                            </div>
                            <div class="portlet-body">-->

                            <div class="box box-primary">
                                <div class="box-header">
                                    <div class="caption pull-left">
                                    <h4 class="box-title">Call Details Report</h4>
                                    </div>
                                </div>
                                    <div class="box-body">

                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
                                              <th>From</th>
                                              <th>To</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Result</th>
                                                 <th>direction</th>
                                                 <th>Call Status</th>
                                                <th>Duration</th>
                                                <th width="1">Recording</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
    if($spoc_contact != ''){
		$spoc_condition = "or exective_no  = '$spoc_contact' or test = '$spoc_contact'";
	}else{
		$spoc_condition  = "";
	}
    $qrytrans = "select * from tbl_tata_ivr where 1 and company_id='".$_SESSION['company_id']."' and (exective_no  = '$contact' or test = '$contact' $spoc_condition) order by id DESC";

    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;   
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
        echo"<tr><td>".$rowtrans['exective_no']."</td>";
        echo"<td>".$rowtrans['test']."</td>";
        echo"<td>".date('d-m-Y',strtotime($rowtrans['test_date']))."</td>"; ?>
        <td><?php echo date('H:i:s',strtotime($rowtrans['call_start_time']));?></td>
		<td>Call <?=$rowtrans['status'];?> By <?=$rowtrans['agent_name'];?> </td>
		<td>		
        <?php 
        echo ($rowtrans['direction'] == '') ? 'Outbound' : $rowtrans['direction'];
		?>
		</td><?php
        echo"<td>" .$rowtrans['call_status']. "</td>";
        echo"<td>" .$rowtrans['duration']. "</td>";
        echo"<td><pre style='margin:0px; height:100%;'><audio controls style='height: 10px;'>
		<source src=". $rowtrans['recording_url'] ." type='audio/ogg'>
		<source src=". $rowtrans['recording_url'] ." type='audio/mpeg'>
		<source src=". $rowtrans['recording_url'] ." type='audio/wav'>
		 Your browser does not support the audio element.
		</audio></pre></td>";
        echo '</tr>';
        $i++;
    }
    ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Model for tacking log entry -->
                                <!-- Download Modal -->
                                <div class="modal fade" id="chatmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /Model for tracking log entry -->

                                
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    


</section>
    </div>
    <!--============-->
      <?php include_once("footer.php"); ?>
  
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy',minDate: 0});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy',minDate: 0});
  $('#s_date').datepick();
  $('#p_date').datepick();
});
</script>
<?php
 visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Lead Tracking Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

   ?>


<script type="text/javascript">
    <?php
        $group_name = "Sales Team";
    ?>
    function click_to_call(caller_no, calling_no){
        $.ajax({
        url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a="+caller_no+"&calling_party_b="+calling_no+"&deskphone=<?=$deskphone;?>&authcode=<?=$authcode;?>&call_from_did=1&group_name=<?=$group_name;?>",
        type: "GET",
        success: function (response) {
            alert(response);
        },
      });
    }
</script>

<script type="text/javascript">
document.getElementById("updatenodeal").addEventListener("click", function(event){
  event.preventDefault()
});

document.getElementById("dealsizenodeal").addEventListener("click", function(event){
  event.preventDefault()
});
</script>