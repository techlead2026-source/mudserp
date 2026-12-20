<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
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
		  $qrytra="select * from lead_info where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
     $row_log = mysql_fetch_assoc($rstr);
	 
	 $qry_user="select name from user where userid='".$_SESSION['user_id']."'";
	 $rs_user=mysql_query($qry_user);
	 $row_user=mysql_fetch_assoc($rs_user);
	 $user_name=$row_user['name'];
	 
	 $n_log = mysql_real_escape_string($row_log['logs']."<b>Lead ID: ".$_POST['id'].", User Name: ".$user_name.", Time: ".date('h:i:sa d-m-Y')."</b><br>".$_POST['n_logs']."<br>");
		  
		  $qryupdt="update lead_info set last_update='".date('Y-m-d h:i:s')."', logs='".mysql_real_escape_string($n_log)."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
	  
      $qryupdt1="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['n_logs'])."','".$_SESSION['company']."')";
      $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
      
        visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Insert Lead Tracking Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	 header('Location: lead_chat.php?id='.$_POST['id']);      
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
        $qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.person_name,b.product,u.name,a.date, a.comment, a.company from lead_logs_trans a join lead_info b on b.sno = a.lead_id INNER JOIN user u on a.user_id = u.userid and a.lead_id='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."' $aaa_c order by a.sno desc";
         
        $rslead = mysql_query($qrylead) or die (mysql_error($db));
        $chat_logs2='';
        while($info = mysql_fetch_assoc( $rslead )) 	
            {

                $date = date('h:i:sa d-m-Y', strtotime($info['date']));
                $chat_logs2 .="<b>Lead ID: ".$info['lead_id'].", Tracking ID: ".$info['sno'].", Sales Person: ".$info['name'].", "
                        . "Customer: ".$info['person_name'].", For: ".$info['product'].", Time: ".$date."</b><br><b>Comment:</b> ".$info['comment']."<br><br>";
	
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
//	$qrytra="select * from lead_logs_trans where lead_id='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno DESC";
//      $rstr = mysql_query($qrytra) or die (mysql_error($db));
//	   $chat_logs = '';
//	  while($row_log = mysql_fetch_assoc($rstr))
//	  {
//			$qry_user="select name from user where userid='".$row_log['user_id']."'";
//			$rs_user=mysql_query($qry_user);
//			$row_user=mysql_fetch_assoc($rs_user);
//			$user_name=$row_user['name'];
//                        
//    $qry_lead="select * from lead_info where sno='".$row_log['lead_id']."' and company='".$_SESSION['company']."'";
//    $rs_lead = mysql_query($qry_lead) or die (mysql_error($db));
//    $row_lead = mysql_fetch_assoc($rs_lead);
//		  
//		  $date = date('h:i:sa d-m-Y', strtotime($row_log['date']));
//		  $sno=$row_log['lead_id'];
//		  $cno=$clead_id[$sno];
//		  $chat_logs .="<b>Lead ID: ".$cno.", Tracking ID: ".$row_log['lead_id'].", Sales Person: ".$user_name.", Customer: ".$row_lead['person_name'].", For: ".$row_lead['product'].", Time: ".$date."</b><br><b>Comment:</b> ".$row_log['comment']."<br><br>";
//	  }
	   //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

	 ?>
<script>
$(document).ready(function(){
$('#p_log').scrollTop($('#p_log')[0].scrollHeight);
});
		</script>
<div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <!--<li><a href="lead.php?p=1">View All Lead</a></li>-->
            <li class="active">Lead Tracking Logs</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Lead Tracking Logs</h1>
        </section>
    
    
    <!--============-->
<section class="tab-info">
    <div class="container-fluid">
        <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- common search -->
						<form class="form-inline" method='get' action='lead_chat.php?p=1' style="float:right;">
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
						<form class="form-inline" method='post' action='lead_chat.php'>
                            <div class="form-group">
                                 <input type="hidden" name="id" value="<?php echo $_REQUEST['id'];?>">
                                 <select name="status" id="status" class="form-control" placeholder="Product/service">
                                     <?php $r_status1='';?>
                                    <option value="">Update Status</option>
                                    <?php echo $lead_st;?>
                                    
                                    <!--<option>Converted</option>-->
                                    </select>
                                 
                            </div>
                                                    <div class="form-group">
                                                        <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" value="" autocomplete="off" placeholder="Update Followup Date">
                                
                                                    </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="submit1">submit</button>
                            </div>
                                                </form>

                    </div>

            <div id="home" class="tab-pane fade in active">
                <div class="col-md-12 col-sm-12 col-xs-12">
                   <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-gift"></i>Previous Tracking Logs
                            </div>
                             <?php
                         $aaa = "lead_id='".$_REQUEST['id']."' and company='" . $_SESSION['company'] . "'";
                        $qry_total = "select * from lead_logs_trans where visits<>'' AND $aaa order by sno DESC";
                        $data = mysqli_query($conn, $qry_total);
                        $total_visits = mysqli_num_rows($data);
//                        print'<script>alert ("Total records= '. $total_records .'")</script>';

                    ?>                                
                            <div class="caption pull-right">Current Status:-<?php echo $r_status;?>&nbsp;&nbsp;|&nbsp;&nbsp;Next Follow:- <?php echo $r_next_call; ?>&nbsp;&nbsp;|&nbsp;&nbsp;
                        Total Visits: <?php echo $total_visits; ?>
                    </div>
                        </div>
                        <div class="portlet-body form">
                             <div class="modal-body ">
                <div class="row centered-form" >
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
                    
		<div id="p_log" style="height:200px; width:100%;border-radius: 5px; border:1px solid #BDBDBD; padding:20px; overflow-y:scroll; padding:0px;"><pre style="margin:0px; height:100%;"><?php echo $chat_logs2; ?></pre></div>
		</div>
		<form role="form" method="post" action="lead_chat.php?p=1">
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
		<label>Enter New Tracking logs</label>
		<textarea name="n_logs" class="form-control input-sm" placeholder="Enter New Log"></textarea>
		<input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
                <input type="hidden" name="p" value="<?php echo $_REQUEST['p']; ?>">
		</div>
		
		<div class="form-group col-xs-2 col-sm-2 col-md-2">
		<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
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

	 ?>

<div class="modal-header buk-bg">
                      <h4 class="modal-title" id="myModalLabel">Lead Details </h4>
                    </div>
                    <div class="modal-body">
                        <table border="1" class="table table-bordered">
					<tr>
					<td><b>Tracking ID</b></td>
                    <td><?php echo $cno; ?></td>
                    <td><b>Lead Status</b></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><b><?php echo $custom_field_1; ?></b></td>
                    <td><?php echo $custom_field_val_1; ?></td>
                                        
                    </tr>
					
					<tr>
					<td><b>Added By</b></td>
                    <td><?php echo $row['lead_adder']; ?></td>
                    <td><b>Assigned To</b></td>
					<td><?php echo $row['assign_to']; ?></td>
                                        
                                         <td><b><?php echo $custom_field_9; ?></b></td>
                    <td><?php echo $custom_field_val_9; ?></td>
                    </tr>
					
					<tr>
                                            <td><b>Contact Person</b></td>
					<td><?php echo $row['person_name']; ?></td>
					<td><b>Designation </b></td>
                    <td><?php echo $row['designation']; ?></td>
                    
                                        <td><b><?php echo $custom_field_2; ?></b></td>
                    <td><?php echo $custom_field_val_2; ?></td>
                    </tr>
					
					<tr>
					<td><b>Contact No.</td>
                    <td><?php echo $row['contact']; ?></td>
                    <td><b>Email</b></td>
					<td><?php echo $row['email']; ?></td>
                                          <td><b><?php echo $custom_field_3; ?></b></td>
                    <td><?php echo $custom_field_val_3; ?></td>
                    </tr>
					
					<tr>
					<td><b>Reporting Date</b></td>
                    <td><?php echo date('d-m-Y',strtotime($row['date'])); ?></td>
                    <td><b>Next Follow Date</b></td>
					<td><?php echo date('d-m-Y',strtotime($row['next_call'])); ?></td>
                      <td><b><?php echo $custom_field_4; ?></b></td>
                    <td><?php echo $custom_field_val_4; ?></td>
                                        </tr>
					
					<tr>
					<td><b>Category</b></td>
                    <td><?php echo $row['product_s']; ?></td>
                    <td><b>Product/Service</b></td>
					<td><?php echo $row['product']; ?></td>
                                          <td><b><?php echo $custom_field_5; ?></b></td>
                    <td><?php echo $custom_field_val_5; ?></td>
                    </tr>
					
					<tr>
					<td><b>Lead Source</b></td>
                    <td><?php echo $row['source']; ?></td>
                    <td><b>Lead Status</b></td>
					<td><?php echo $row['status']; ?></td>
                                          <td><b><?php echo $custom_field_6; ?></b></td>
                    <td><?php echo $custom_field_val_6; ?></td>
                    </tr>
					<tr>
					 <td><b>Deal Size</b></td>
					<td><?php echo $row['dealsize']; ?></td>
                    <td><b>Company Name</b></td>
					<td><?php echo $row['lead_company']; ?></td>
                                          <td><b><?php echo $custom_field_7; ?></b></td>
                    <td><?php echo $custom_field_val_7; ?></td>
                    </tr>
					
					<tr>
					<td><b>State</b></td>
                    <td><?php echo $row['state']; ?></td>
                    <td><b>City</b></td>
					<td><?php echo $row['city']; ?></td>
                                          <td><b><?php echo $custom_field_8; ?></b></td>
                    <td><?php echo $custom_field_val_8; ?></td>
                    </tr>
					
					<tr>
					<td><b>Address</b></td>
                                        <td colspan="3"><?php echo $row['address']; ?></td>
                                          <td><b><?php echo $custom_field_9; ?></b></td>
                    <td><?php echo $custom_field_val_9; ?></td>
                                        </tr>
					<tr>
                                        <td><b>Remark</b></td>
                                        <td colspan="3"><?php echo $row['remark']; ?></td>
                                       
                                          <td><b><?php echo $custom_field_10; ?></b></td>
                    <td><?php echo $custom_field_val_10; ?></td>
                    </tr>
                    <tr>
                        <td><b><?php echo $custom_field_11; ?></b></td>
                        <td><?php echo $custom_field_val_11; ?></td>
                        <td><b><?php echo $custom_field_12; ?></b></td>
                        <td><?php echo $custom_field_val_12; ?></td>
                        <td><b><?php echo $custom_field_13; ?></b></td>
                        <td><?php echo $custom_field_val_13; ?></td>
                    </tr>
                    <tr>
                        <td><b><?php echo $custom_field_14; ?></b></td>
                        <td><?php echo $custom_field_val_14; ?></td>
                        <td><b><?php echo $custom_field_15; ?></b></td>
                        <td><?php echo $custom_field_val_15; ?></td>
                        <td><b>&nbsp;</b></td> 
                        <td>&nbsp;</td> 
                    </tr>
                   
				</table>
				  
                        
 

	</div> 
            </div>
            </div>
            </div>
            
        </div>
    </div>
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