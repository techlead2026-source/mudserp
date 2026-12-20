<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where company='".$_SESSION['company']."' order by sno";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
$clead='';
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['sno'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['sno']=>$ci); 
       //echo $clead_id[$sn];
        $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';  
    }
    else{
    $clead_id += array($row_clead_id['sno']=>$ci);
    //echo $clead_id[$sn];
    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
         $all_as = get_s_user($db);
        $pewr = implode("','", $all_as);
       
		$qrytra="select *  from lead_info where assign_to in ('$pewr') and company='".$_SESSION['company']."' group by lead_company";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $company='';
	 
      while($rst = mysql_fetch_assoc($rstr))
      {
          $company.='<option value="'.$rst['lead_company'].'">'.$rst['lead_company'].'</option>';
		 
      }            
               
         
		 $qryuser="select name,reporting_level from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
//	  echo $rsuser['name'].'<br>';
	  $qrytra="select * from lead_info where assign_to in ('$pewr') and company='".$_SESSION['company']."' group by assign_to";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $assign_to='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $assign_to.='<option value="'.$rst['assign_to'].'">'.$rst['assign_to'].'</option>';
      }
	  $userid = "'".$rsuser['name']."'";
          $ne_level2 = $rsuser['reporting_level'];
          $ne_level2=$ne_level2-1;
//	  $userid1 ='<option value="'.$rsuser['name'].'">'.$rsuser['name'].'( Label '.$ne_level2.')</option>';
          $userid1='';
	   $qryuser="select name,reporting_level from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
       $rsuser = mysql_query($qryuser) or die (mysql_error($db));
        $i=1;
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	 
//	  $manager2 .= ','."'".$rowuser['name']."'";
	  if($i==1)
	  {
	  $manager2 .= "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ",'".$rowuser['name']."'";
	  }
           $ne_level1 = $rowuser['reporting_level'];
           if($ne_level1=='0'){} else{$ne_level1 =$ne_level1-1;}
	  $userid1 .='<option value="'.$rowuser['name'].'">'.$rowuser['name'].'( Label '.$ne_level1.')</option>';
	  $i++;
	  }
			$rowuser_no = mysql_num_rows($rsuser);
			
	if(isset($manager2))
	  {
	  $qryuser1="select name,reporting_level from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
//      echo $qryuser1;
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
          $ne_level = $rowuser1['reporting_level'];
          if($ne_level=='0'){} else{ $ne_level=$ne_level-1;}
	  $userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'( Label '.$ne_level.')</option>';
	  }
	  }
		 
	$qrytra="select distinct lead_company from lead_info where lead_company<>'' and company='".$_SESSION['company']."' order by lead_company";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $company='';
	 
      while($rst = mysql_fetch_assoc($rstr))
      {
          $company.='<option value="'.$rst['lead_company'].'">'.$rst['lead_company'].'</option>';
		 
      }
	  
	  	$qrytra="select distinct product from lead_info where company='".$_SESSION['company']."' and product <>'' order by product";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $product='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $product.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
      }
      
//     $qrystate="select distinct state from lead_info where company='".$_SESSION['company']."' order by state";
//      $rstrstate = mysql_query($qrystate) or die (mysql_error($db));
//      
//	  $state='';
//      while($rststate = mysql_fetch_assoc($rstrstate))
//      {
//         
//		  $state.='<option value="'.$rststate['state'].'">'.$rststate['state'].'</option>';
//      } 
      
    $qrytra="select distinct state from lead_info where company='".$_SESSION['company']."' and state<>'' order by state";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $states='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $states.='<option value="'.$rst['state'].'">'.$rst['state'].'</option>';
      }  
      
                //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
		if(isset($_GET['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}
 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li class="active">Lead Distribution</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Lead Distribution</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
        
        
        <?php 
       $all_as = get_s_user($db);
        $pewr = implode("','", $all_as);
	if(isset($_GET['submit']))
              {
				$aaa="assign_to in ('$pewr') and   date between '".$s_date."' and '".$e_date."' and lead_company like '%".$_GET['lead_company']."%' and product like '%". mysql_real_escape_string($_GET['product'])."%' and state like '%". mysql_real_escape_string($_GET['state'])."%' and sno like '%".$_GET['L_id']."%' and sno like '".$_GET['clead']."' and company='".$_SESSION['company']."'";
                 
              }
			 elseif (isset($_GET['c_search'])) {
              $erer='';
              $key_data=$_GET['keyword'];
              if($key_data){
                $erer .=" or extra_col1 like '%".$key_data."%'";
                $erer .=" or extra_col2 like '%".$key_data."%'";
                $erer .=" or extra_col3 like '%".$key_data."%'";
                $erer .=" or extra_col4 like '%".$key_data."%'";
                $erer .=" or extra_col5 like '%".$key_data."%'";
                $erer .=" or extra_col6 like '%".$key_data."%'";
                $erer .=" or extra_col7 like '%".$key_data."%'";
                $erer .=" or extra_col8 like '%".$key_data."%'";
                $erer .=" or extra_col9 like '%".$key_data."%'";
                $erer .=" or extra_col10 like '%".$key_data."%'";
                $erer .=" or extra_col11 like '%".$key_data."%'";
                $erer .=" or extra_col12 like '%".$key_data."%'";
                $erer .=" or extra_col13 like '%".$key_data."%'";
                $erer .=" or extra_col14 like '%".$key_data."%'";
                $erer .=" or extra_col15 like '%".$key_data."%'"; 
              }

        $aaa = "(lead_company like '%" . $_GET['keyword'] . "%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and company='" . $_SESSION['company'] . "'";
    }
	else {
        $aaa = "company='" . $_SESSION['company'] . "'";
    }
             $qrytrans="select * from lead_info where $aaa order by assign_to";
			 $result1=  mysql_query($qrytrans);
			$t_leads = mysql_num_rows($result1);
                        
           
                           
                        
                        
                        
                        
	?> 
<?php
/*************************************
*BEGIN Data form excel download form *
**************************************/
	if(isset($_GET['L_id']))         { $L_id_select=$_GET['L_id'];                   }  else{  $L_id_select='%%'; }     
    if(isset($_GET['lead_company'])) {  $lead_company_select=$_GET['lead_company'];  }  else{$lead_company_select='%%'; }
	if(isset($_GET['product']))      { $product_select=$_GET['product'];             }  else{ $product_select='%%'; } 
	if(isset($_GET['state']))   	 { 	$state_select=$_GET['state'];         		 }  else{$state_select='%%';  } 				
    if(isset($_GET['s_date']))       { $excel_s_date=$s_date;                }  else{ $excel_s_date=''; }
	if(isset($_GET['e_date']))       {  $excel_e_date=$e_date;               }  else{ $excel_e_date=date("Y-m-d");  }
    
/***********************************
*END Data form excel download form *
***********************************/
        ?>
 <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>       
     

        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="lead_assign.php?p=1">
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="clead" id="clead" class="form-control" ><option value="%%">LID</option><?php echo $clead ?></select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="text" name="L_id" id="L_id" class="form-control" placeholder="Tracking Id">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="lead_company" id="lead_company" class="form-control" placeholder="Customer Name"><option value="%%">Company Name</option><?php echo $company ?></select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="product" id="product" class="form-control" placeholder="Product/service"><option value="%%">Product/service</option><?php echo $product ?></select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="state" id="state" class="form-control" placeholder="select state"><option value="%%">Select State</option><?php echo $states ?></select>
                                </div>
                            </div>
                            <div class="col-md-3 no-padding">
                                <div class="form-group" style="width:45%; float:left;">
                                    <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date">
                                </div>
                            
                                <div class="form-group" style="width:45%; margin-left:5%;float:left;">
                                    <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                            
                        </form>
                        
                    </div>
                     <?php 
		if($rowuser_no > 0)
		{
			?>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        
                        <form class="form-inline" method="get" action="lead_assign.php?p=1" style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>      
                        
                        
                        
                        
                        <form class="form-inline" method='post' action='lead_assign_update.php'>
                      <div class="form-group">
                          <select name="s_name" id="s_name" class="form-control" style="width:250px;float:left;margin-right:20px;" required>
                              <option value="">-- Select Name --</option>
							  <?php echo $userid1; ?>
                          </select>
					</div>
                      <div class="form-group">
                        <button class="btn blue" type="submit" name="update">Assign Lead</button>
                      </div>                     
                        
                    
                  </div>
                    		  <?php 
		}
		?>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Lead Distribution
                                </div>
                                
                               <?php 
                                $qry_total = "select * from lead_info where $aaa and assign_to IN (".$userid.") order by sno DESC";
                        $data = mysql_query($qry_total, $db) or die(mysql_error($db));
                        $total_records = mysql_num_rows($data);
           //          print'<script>alert ("Total records= '. $total_records .'")</script>';

                    ?>                                
                                <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>       
                          
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            
                                            <tr>
                                                <?php if($rowuser_no > 0){	?>
                                <th><input type="checkbox" value="checkall" id="setall">All</th>
                                <?php }	?>
                                                <th>L-ID</th>
                                                <th>T-ID</th>
                                                <th>Added By</th>
                                                <th>Assign To</th>
                                                <th>Contact No.</th>
                                                <th>Contact Person</th>
                                                <th>Product/Service</th>
                                                <th>Reporting Date</th>
                                                <th>Lead Status</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // --- MAIN QUERY FOR RESULT STARTS HERE

                                           
$qrytrans = "select * from lead_info where $aaa and assign_to IN (".$userid.") order by sno DESC";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);
    $max = ceil($a / 15);
    if (isset($_GET['p'])) {
        if ($_GET['p'] < 1) {
            $p = 1;
        } else {
            $p = $_REQUEST['p'];
        }
    } else {
        $p = 1;
    }

    if ($p >= $max) {
        if ($p == 1) {
            $q = $r = 1;
        } else {
            $q = $p - 1;
            $r = $p;
        }
    } elseif ($p == "1") {
        $q = $p;
        $r = $p;
    } else {
        $q = $p - 1;
        $r = $p;
    }

    $s = ($p - 1) * 15;
    $t = ($r * 15);
     $qrytrans = "select * from lead_info where $aaa and assign_to IN (".$userid.") order by date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
     
//   while ($rowtrans = mysql_fetch_array($rstrans)) {
////        -------------------------------
//        $name_user='';
//         $qrytrans_1 = "select * from user where userid='".$rowtrans['lead_adder']."' limit 1";
//        $rstrans_1 = mysql_query($qrytrans_1, $db) or die(mysql_error($db));
//        while ($user_data = mysql_fetch_array($rstrans_1)) {
//        $name_user =$user_data['name']; 
//        }
//        if($name_user==''){
//            $name_user = $rowtrans['lead_adder'];
//        }
//          $name_user;
////          $name_user = $rowtrans['lead_adder'];
////        -------------------------------
//        $j = (($_REQUEST['p'] - 1) * 15) + $i;
//        $cno = $rowtrans['sno'];
//         
    
    
  while ($rowtrans = mysql_fetch_array($rstrans))
{
        $cno=$rowtrans['sno'];
    echo"<tr>";
	if($rowuser_no > 0){
            if($rowtrans['status']=='Converted'){ echo "<td>&nbsp;</td>"; }else{
            echo  "<td><input type='checkbox' name='check_list[]' value=".$rowtrans['sno']." $checked style='height:13px;'></td>";
         }
//	echo"<td><input type='checkbox' name='check_list[]' value=".$rowtrans['sno']." $checked style='height:13px;'></td>";
	}


       echo"<td>" . $clead_id[$cno] . "</td><td>" . $rowtrans['sno'] . "</td>";
        echo"<td>" . mb_substr($rowtrans['lead_adder'], 0, 12) . "</td>";
        echo"<td>" . mb_substr($rowtrans['assign_to'], 0, 12) . "</td>";
        echo"<td>" . $rowtrans['contact'] . "</td>";
        //echo"<td>".$rowtrans['person_name']."</td>";
        //echo'<td>' . $rowtrans['person_name'] . '</td>';
        echo"<td title='".$rowtrans['person_name']."'>" .mb_substr($rowtrans['person_name'],0,15). "</td>";
        // echo"<td>" . $rowtrans['product'] . "</td>";
        echo"<td title='".$rowtrans['product']."'>" . mb_substr($rowtrans['product'],0,13) . "</td>";
        echo"<td>" . date('d-m-Y',strtotime($rowtrans['date'])) . "</td>";
        echo"<td>" . $rowtrans['status'] . "</td>";
        echo"<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='lead_view.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
		echo"<a style='margin-right:5px;'  href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' class='btn btn-default btn-xs'><i class='fa fa-file-text'></i></a>";
//		echo"<a style='margin-right:5px;' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#chatmodal' href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' class='btn btn-default btn-xs'><i class='fa fa-file-text'></i></a>";
        echo"<a href='update_lead.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."' class='btn btn-default btn-xs'><i class='fa fa-pencil'></i></a></td>"; //--- edit button
        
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

								<!-- View lead Modal -->
                                <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /view lead Model -->
                                
                                <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php
                                            $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
                                                <?php
                                                $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
                                                $pag = 'p=' . $_REQUEST['p'];
                                                $lop = $_REQUEST['p'] - 1;
                                                $pop = $_REQUEST['p'] + 1;
                                                $amla = 'p=' . $lop;
                                                $amlp = 'p=' . $pop;
                                                $frt = 'p=1';
                                                $lst = 'p=' . $max;

                                                echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                                if ($_REQUEST['p'] > 1) {

                                                    echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
                                                }
                                                for ($i = 1; $i <= $max; $i++) {
                                                    if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
                                                        $pag = 'p=' . $_REQUEST['p'];
                                                        $aml = 'p=' . $i;
                                                        if ($i == $_REQUEST['p']) {
                                                            $active = 'active';
                                                        } else {
                                                            $active = '';
                                                        }
                                                        echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
                                                        echo $i;

                                                        echo "</a></li>";
                                                    }
                                                }

                                                if ($_REQUEST['p'] < $max) {
                                                    echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
                                                }

                                                echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
                                                ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>


                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
    
    <?php
} //end of check login if condition
?>