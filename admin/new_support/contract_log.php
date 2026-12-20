<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	  $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysqli_query($db,$qryuser) or die (mysqli_error($db));
      $rsuser = mysqli_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysqli_query($db, $qryuser) or die (mysqli_error($db));
      while($rowuser = mysqli_fetch_array($rsuser))
	  {
	  $userid .= ','."'".$rowuser['name']."'";
	 
	  }

/*********************************
 * BEGIN Company wise leadId
 *********************************/
//$qry_clead_id="SELECT * FROM lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno";
//$rs_clead_id=  mysqli_query($db, $qry_clead_id);
//$ci=1;
//$clead=$r_status='';
//while ($row_clead_id = mysqli_fetch_array($rs_clead_id))
//{
//    $r_status =$row_clead_id['status'];
//    $r_next_call =$row_clead_id['next_call'];
////    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
//}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
	  
 if(isset($_POST['submit']))
	  {
		  $qrytra="select * from lead_info where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysqli_query($db, $qrytra) or die (mysqli_error($db));
     $row_log = mysqli_fetch_assoc($rstr);
	 
	 $qry_user="select name from user where userid='".$_SESSION['user_id']."'";
	 $rs_user=mysqli_query($db, $qry_user);
	 $row_user=mysqli_fetch_assoc($rs_user);
	 $user_name=$row_user['name'];
	 
	 $n_log = mysqli_real_escape_string($db, $row_log['logs']."<b>Contract  ID: ".$_POST['id'].", User Name: ".$user_name.", Time: ".date('h:i:sa d-m-Y')."</b><br>".$_POST['n_logs']."<br>");
		  
		  $qryupdt="update contract set last_update='".date('Y-m-d h:i:s')."', logs='".mysqli_real_escape_string($db, $n_log)."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $rsupdt = mysqli_query($db, $qryupdt) or die (mysqli_error($db));
	  
      $qryupdt1="insert into contract_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".mysqli_real_escape_string($db, $_POST['n_logs'])."','".$_SESSION['company']."')";
      $rsupdt1 = mysqli_query($db, $qryupdt1) or die (mysqli_error($db));  
      
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Insert AMC Contract Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	 header('Location: contract_log.php?id='.$_POST['id']);      
	  }
	  
//          =====================
          $aaa_c='';
          if($_REQUEST['keyword']){
            $aaa_c=" and (a.user_id like '%" . $_GET['keyword'] . "%' or b.distributor like '%" . $_GET['keyword'] . "%' or b.service like '%" . mysqli_real_escape_string($db, $_GET['keyword']) . "%' or u.name like '" . mysqli_real_escape_string($db, $_GET['keyword']) . "%' or a.date like '%" . mysqli_real_escape_string($db, $_GET['keyword']) . "%' or a.comment like '%" . mysqli_real_escape_string($db, $_GET['keyword']) . "%')";
          } 
        $qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.distributor,b.service,u.name,a.date, a.comment, a.company from contract_logs_trans a join contract b on b.sno = a.lead_id INNER JOIN user u on a.user_id = u.userid and a.lead_id='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."' $aaa_c order by a.sno desc";
         
        $rslead = mysqli_query($db, $qrylead) or die (mysqli_error($db));
        $chat_logs2='';
        while($info = mysqli_fetch_assoc( $rslead )) 	
            {

                $date = date('h:i:sa d-m-Y', strtotime($info['date']));
                $chat_logs2 .="<b>Contract ID: ".$info['lead_id'].", User Name: ".$info['name'].", "
                        . "Customer: ".$info['distributor'].", For: ".$info['service'].", Time: ".$date."</b><br><b>Comment:</b> ".$info['comment']."<br><br>";
	
            } 
           
            $menu_active="contract_log";
	   //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 

	 ?>
<script>
$(document).ready(function(){
$('#p_log').scrollTop($('#p_log')[0].scrollHeight);
});
		</script>

       
    
    
    <!--============-->
<section class="tab-info">
    <div class="container-fluid">
        <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12 mar-t-20">
                        <!-- common search -->
						<form class="form-inline" method='get' action='contract_log.php?p=1' >
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                                <input type="hidden" name="id" value="<?php echo $_REQUEST['id'];?>">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                   
                    </div>

            <div id="home" class="tab-pane fade in active">
                <div class="col-md-12 col-sm-12 col-xs-12">
                   <!---<div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-gift"></i>Previous Tracking Logs
                            </div>
                                                      
                            
                        </div>
                        <div class="portlet-body form">-->
                        <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Previous Tracking Logs</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                             <div class="modal-body ">
                <div class="row centered-form" >
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
                    
		<div id="p_log" style="height:200px; width:100%;border-radius: 5px; border:1px solid #BDBDBD; padding:20px; overflow-y:scroll; padding:0px;"><pre style="margin:0px; height:100%;"><?php echo $chat_logs2; ?></pre></div>
		</div>
		<form role="form" method="post" action="contract_log.php?p=1">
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
                <!--<div class="portlet box yellow">
<div class="portlet-body form">

       
<div class="modal-header buk-bg">
                      <h4 class="modal-title" id="myModalLabel">AMC Dues Details</h4>
                    </div>
                    <div class="modal-body">-->
                    <div class="box box-primary ">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">AMC Dues Details</h4>
                      </div>
                      
                    </div>
                  <div class="box-body table-scrollable">
                        <table border="1" class="table table-bordered">
					  <?php
        
	  
	  $qrydist="select a.*,b.inst_date,b.inst_amt,b.rcp_amt,b.status as b_status  from contract a join installment_details b on b.amc_id = a.sno where a.sno ='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."' and b.status!='received' order by b.inst_date asc ";
                                $rsdist = mysqli_query($db, $qrydist) or die (mysqli_error($db));
                                $dist='';
                                  while($rowdist = mysqli_fetch_assoc($rsdist))
                                  {
                                      echo "<tr>";
                                      echo "<th>Contract Id</th><td>".$rowdist['sno']."</td>";
                                      echo "<th>Customer</th><td>".$rowdist['distributor']."</td>";                                      
                                      echo "<th>Category</th><td>".$rowdist['category']."</td></tr><tr>";                                      
                                      echo "<th>Service</th><td>".$rowdist['service']."</td>";
                                       echo "<th>Start Date</th><td>".$rowdist['c_date']."</td>";
                                  echo "<th>End Date</th><td>".$rowdist['e_date']."</td>";
                                      echo "</tr><tr>";
                                    $date =date('Y-m-d');
                                     $sd_due_amt =$rowdist['inst_amt'] -$rowdist['rcp_amt'];
//                                     $sd =get_installment_details($rowdist['sno'],$date,$db);
                                 
                                      echo "<th>Dues($currency)</th><td>".sprintf('%0.2f', $sd_due_amt)."</td>";                              
                                      echo "<th>Due Date</th><td>".$rowdist['inst_date']."</td>";
                                      echo "<th>Status</th><td>".$rowdist['b_status']."</td>"; 
                                      echo "</tr>"; 
                                  $i++;
                                        
                                  }?>
                   
				</table>
				  
                        
 

	</div>

                
                
                <!--====================-->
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
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/AMC Contract Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

	 ?>