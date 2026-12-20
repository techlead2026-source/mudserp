<!DOCTYPE html>
<?php

include_once('chklogin.php');
if ($val == 1) {
	if (!has_permissions('SD_17')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
	
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/ AMC Dues List and Received Dues Amount', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

     
    $qry_currency = "select currency from company_info where company_name='".$_SESSION['company']."'";
    $rs_currency = mysqli_query($db,$qry_currency) or die (mysqli_error($db));
    $row_currency = mysqli_fetch_assoc($rs_currency);
    $currency = $row_currency['currency'];   
 
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			 

$menu_active="list-amc-dues";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 
function ins_log_ins($inst_id,$installment_amt,$log_cnt,$db){
    $er.="inst_id='".$inst_id."',";
        $ddadr="installment_amt='".$installment_amt."', $er" 
               . "log_cnt='".$log_cnt."'";
       $query1 = "INSERT INTO `installment_log` SET $ddadr "; 
       $rstrans = mysqli_query($db, $query1) or die (mysqli_error($db)); 
}
if (isset($_POST['submit']))
{
   
    $qry_ins="select * from installment_details where amc_id='".$_REQUEST['amc_id']."' and company_id='".$_SESSION['company_id']."' order by sno ASC";
    $rs_inst = mysqli_query($db, $qry_ins) or die (mysqli_error($db));
    $dist='';$i=0;$t=0;
     $total_dues_amt =$_REQUEST['dues_amt'];
     $total_dues_amt_2 =$total_dues_amt;
    $date_1 =date('Y-m-d');
    while($row_2 = mysqli_fetch_assoc($rs_inst))
    {
         $inst_am = $row_2['inst_amt']-$row_2['rcp_amt']; 
//        echo "==".$row_2['inst_amt']."==".$row_2['status']."<br>";
          $remarks =$_REQUEST['remarks'];
        if(($row_2['status']=='Due') && ($total_dues_amt_2>0)){
//             $total_dues_amt_2   =$total_dues_amt_2-$inst_am;
             if($inst_am<=$total_dues_amt_2){
                  $total_dues_amt_2  =$total_dues_amt_2-$inst_am;
//                  echo "<br>KKR INDIA ===";
                  $t +=$row_2['inst_amt']; //echo "===KKR INDIA<br>";
                 $remarks.=" & Total Pay Amount:".$_REQUEST['dues_amt']."and ".$total_dues_amt;
                 $er.="rcp_amt='".$row_2['inst_amt']."',";
                 $er.="remarks='".$remarks."',";
                    $ddadr="payment_date='".$date_1."', $er" 
                           . "status='received',company_id='".$_SESSION['company_id']."'";
                    $query1 = "update `installment_details` SET $ddadr  where sno='".$row_2['sno']."' "; 
                   $rstrans = mysqli_query($db, $query1) or die (mysqli_error($db));
                   ins_log_ins($row_2['sno'],$row_2['inst_amt'],$remarks,$db);
             }else{
                 $total_dues_amt3 =$total_dues_amt-$t;
                 $t+=$total_dues_amt3;
                 $a_f =abs($total_dues_amt3);
                 $total_dues_amt312 = ($row_2['rcp_amt']+$_REQUEST['dues_amt']);
                 $remarks.=" & Total Pay Amount:".$_REQUEST['dues_amt']."and ".$a_f;
                $er.="rcp_amt='".$total_dues_amt312."',";
                $er.="remarks='".$remarks."',";
                     $ddadr="payment_date='".$date_1."', $er" 
                           . "company_id='".$_SESSION['company_id']."'";
                    $query1 = "update `installment_details` SET $ddadr where sno='".$row_2['sno']."' "; 
                  
                   $rstrans = mysqli_query($db, $query1) or die (mysqli_error($db));
                   ins_log_ins($row_2['sno'],$a_f,$remarks,$db);
                    $total_dues_amt_2 = $total_dues_amt_2- $inst_am;
             }
            $er='';
              
        } 
    }
	visited($_SERVER['REMOTE_ADDR'], 'Added:Help Desk Management/ AMC Dues Installment Payment Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

     echo "<script>alert('Installment Payment add successfully');"
//                . "window.location='update_list-amc-dues.php?id=".$_REQUEST['amc_id']."';"
                . "</script>";
}
 ?>
<!----------------------- Start : Your page Content ----------------------->
 


        
        
        <section class="tab-info">
          <div class="container-fluid">
		  	   <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">AMC Dues Details</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                    
                      <!-- BEGIN FORM-->
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-bordered">
                                    
                                <?php 
                                function get_installment_details($id,$date,$db){
                                      $qrytra="select * from installment_details where amc_id='$id' and status='Due' and inst_date>='$date' limit 1";
                                    $rstr = mysqli_query($db, $qrytra) or die (mysqli_error($db));
                                    $cr_amt =$dr_amt=0;
                                    while($rst = mysqli_fetch_assoc($rstr))
                                    {
                                        $status = $rst['status'];
                                        $cr_amt +=$rst['inst_amt'];
                                        $inst_date = $rst['inst_date'];
                                        $dr_amt += $rst['rcp_amt'];
                                        $qrytra_1="select * from installment_details where amc_id='$id' and status='Due' and inst_date<'$date'";
                                        $rstr_1 = mysqli_query($db, $qrytra_1) or die (mysqli_error($db));
                                        while($rst_1 = mysqli_fetch_assoc($rstr_1))
                                        {
                                            $dr_amt += $rst_1['rcp_amt'];
                                            $cr_amt +=$rst_1['inst_amt'];
                                        }
                                       
                                    }  
                                    $due_amt =$cr_amt-$dr_amt;
                                    $inst_data=array('status'=>$status,'inst_date'=>$inst_date,'due_amt'=>$due_amt);
                                    return $inst_data;
                                }
 
//                                $qrydist="select * from contract where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno desc";
                                $qrydist="select a.*,b.inst_date,b.inst_amt, b.rcp_amt,b.status as b_status  from contract a join installment_details b on b.amc_id = a.sno where a.sno ='".$_REQUEST['id']."' and a.company='".$_SESSION['company']."' and b.status!='received' order by b.sno DESC LIMIT 0, 1 ";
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
$total_Duess = "0";
$qry_insSum="select SUM(inst_amt) as inst_amt, SUM(rcp_amt) as rcp_amt from installment_details where amc_id='".$_REQUEST['id']."' and company_id='".$_SESSION['company_id']."'";
$rs_instSum = mysqli_query($db, $qry_insSum) or die (mysqli_error($db));
while($row_i_sm = mysqli_fetch_assoc($rs_instSum)){
    $total_Duess = ($row_i_sm['inst_amt']-$row_i_sm['rcp_amt']);
}
                                 
                                      echo "<th>Total Dues($currency)</th><td>".sprintf('%0.2f', $total_Duess)."</td>";                              
                                      echo "<th>Due Date</th><td>".$rowdist['inst_date']."</td>";
                                      echo "<th>Status</th><td>".$rowdist['b_status']."</td>"; 
                                      echo "</tr>"; 
                                  $i++;
                                        
                                  }
                                
                                ?>
                            </table>
                            
                        </div>
                                       

                        </div>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>

        <!------------>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="box box-primary">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Installment Details</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                    
                      <!-- BEGIN FORM-->
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            
                            <table class="table table-bordered">
                                <tr>  
                                    <th>Sno</th>
                                    <th>Dues (<?php echo $currency;?>)</th>
                                    <th>Due Date</th>
                                    <th>Received Amount</th>
                                    <th>Dues Amount</th>
                                    <th>Received Date</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>

                                <?php 
                                $qry_ins="select * from installment_details where amc_id='".$_REQUEST['id']."' and company_id='".$_SESSION['company_id']."' order by sno ASC";
                                $rs_inst = mysqli_query($db, $qry_ins) or die (mysqli_error($db));
                                $dist='';$i=0; $k=0;
                                  while($row_i = mysqli_fetch_assoc($rs_inst))
                                  {
                                      $i++;
                                      echo "<tr>";
                                      echo "<td>".$i."</td>";
                                        echo "<td>".sprintf('%0.2f', $row_i['inst_amt'])."</td>";
                                        echo "<td>".$row_i['inst_date']."</td>";
                                      echo "<td>".sprintf('%0.2f', $row_i['rcp_amt'])."</td>"; 
                                      echo "<td>".sprintf('%0.2f', ($row_i['inst_amt']-$row_i['rcp_amt']))."</td>";                              
                                      echo "<td>".$row_i['payment_date']."</td>";
                                      echo "<td>".$row_i['status']."</td>";
                                      echo "<td>".mb_substr($row_i['remarks'],0,20)."</td>";  
                                      echo "<td>"; 
                                      $due_amt1 =$row_i['inst_amt']-$row_i['rcp_amt'];
                                      if($row_i['status'] =='Due') { $as ='disabled'; if($k ==0) { $as=''; }?>
                                <button type="button"  class="btn btn-info popover-dismiss" <?php echo $as; ?>
                                    data-container="body" data-toggle="popover"  title="Are you sure?"
                                    data-placement="top" data-content="
                                   <form class='form-control-marginss' role='form' name='set_status' action='update_list-amc-dues.php?id=<?php echo $row_i['amc_id'];?>' method='post'>
                                   <div class='col-md-12'>
                                   <div class='form-group'>
                                   <input class='form-control no-border-radius' value='<?php echo $due_amt1?>' type='number' name='dues_amt'>
                                   <input type='hidden' name='amc_id' value='<?php echo $row_i['amc_id'];?>' />
                                   <input type='hidden' name='amc_sno' value='<?php echo $row_i['sno'];?>' />
                                   <textarea name='remarks' Class='form-control no-border-radius' placeholder='Remarks'></textarea>
                                    </div></div>
                                    <input type='submit' name='submit' class='btn btn-info' value='Pay Now'>
                                   <a class='btn btn-default' href='update_list-amc-dues.php?id=<?php echo $row_i['amc_id'];?>'>
                                        Cancel</a>
                                    </form>
                                     " >
                                    <i class="fa fa-play fa-sm"></i> Pay Now
                                </button>
      
                                      <?php $k++; 
                                      
                                      }
                                      echo "</td></tr>"; 
                                
                                        
                                  }
                                
                                ?>
                            </table>
                        </div>
                                        <script type="text/javascript">
                                           $(document).ready(function(){
                                               $('.popover-dismiss').popover({
                                                   //trigger : 'focus',
                                                   html : true
                                               });
                                           });
                                        </script> 

                        </div>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>

        <!------------->
      </div> 
 <?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>