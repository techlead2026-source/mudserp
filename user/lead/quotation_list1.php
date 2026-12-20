<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
visited($_SERVER['REMOTE_ADDR'], 'Visited:View Quotation Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

$qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['name']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  //$userid1 .='<option value="'.$rowuser['name'].'">'.$rowuser['name'].'</option>';
	  
	  $i++;
	  }
	  
	  if(isset($manager2))
	  {
	  $qryuser1="select name from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
      //echo $qryuser1;
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
	  //$userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'</option>';
	  }
	  }
		 
		 
		$qrytra="select distinct lead_company from lead_info where company='".$_SESSION['company']."' and assign_to IN (".$userid.") order by lead_company";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $company='';
	 
      while($rst = mysql_fetch_assoc($rstr))
      {
          $company.='<option value="'.$rst['lead_company'].'">'.$rst['lead_company'].'</option>';
		 
      }
	  
	  	$qrytra="select distinct product_s from lead_info where product_s<>'' and company='".$_SESSION['company']."' order by product_s";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $category='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $category.='<option value="'.$rst['product_s'].'">'.$rst['product_s'].'</option>';
      }
	  
	  $qrytra="select distinct person_name from lead_info where company='".$_SESSION['company']."' order by person_name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
	  $person_name='';
      while($rst = mysql_fetch_assoc($rstr))
      {
         
		  $person_name.='<option value="'.$rst['person_name'].'">'.$rst['person_name'].'</option>';
      }
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
		
 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Marketing & Sales</a></li>
                                <li><a href="lead_add.php?p=1">Add New Lead</a></li>
                                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                                <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                                <li><a href="quotation_list.php?p=1">Manage Quotation</a></li>
                                <li><a href="lead_assign.php">Lead Distribution</a></li>
                                 
                                     <?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="lead_add.php?p=1">Add New Lead</a></li>
                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                <li><a href="lead_assign.php?p=1">Lead Distribution</a></li>
                <li><a href="quotation_list.php?p=1">Manage Quotation</a></li>
                
                    
                    <?php
}
?>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Quotation</h1>
          
         <ul class="nav navbar-nav navbar-right">
             <li class="cus-btn"><a href="generate_quote.php"><i class="fa fa-plus"></i></a> </li>    
            </ul>
        </section>
        <!-- BEGIN TAB SECTION-->
      <!--
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="">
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
                  <li class="active">
                       <a href="quotation_list.php?p=1">View Quotation</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>
        <!--END TAB SECTION-->

        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="get" action="quotation_list.php?p=1">
                      <div class="col-md-2 no-padding">
                        <div class="form-group">
                            <input type="text" name="q_no" id="q_no" class="form-control" placeholder="Quote No">
                        </div>
                      </div>
                      <div class="col-md-3 no-padd-rht">
                        <div class="form-group">
                            <input type="hidden" name="p" value="1">
                            <select name="lead_company" id="lead_company" class="form-control">
                                <option value="%%">Company Name</option>
                                <?php echo $company ?>
                            </select>
			</div>
                      </div>
                      <div class="col-md-3 no-padd-rht">
                        <div class="form-group">
                            <select name="person_name" id="person_name" class="form-control">
                                <option value="%%">Contact Person</option>
                                <?php echo $person_name ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-3 no-padd-rht">
                        <div class="form-group">
                            <select name="category" id="category" class="form-control">
                                <option value="%%">Category Name</option>
                                <?php echo $category ?>
                            </select>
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
 if(isset($_GET['submit']))
              {
				  
                  $aaa="lead_info.lead_company like '%".$_GET['lead_company']."%' and lead_quotepro.q_no like '%". mysql_real_escape_string($_GET['q_no'])."%' and lead_info.person_name like '%".$_GET['person_name']."%' and lead_quotepro.category like '%".$_GET['category']."%' and lead_quotepro.company='".$_SESSION['company']."' and lead_quotepro.lead_id=lead_info.sno";
                  
              }
              else {
                  $aaa="lead_quotepro.company='".$_SESSION['company']."' and lead_quotepro.lead_id=lead_info.sno";
                
              }
			  
			  $qrytrans="select lead_quotepro.sno as sno,lead_quotepro.q_adder as q_adder, lead_quotepro.q_no as q_no, lead_quotepro.q_type as q_type, lead_quotepro.category as category, lead_info.lead_company as lead_company, lead_info.person_name as person_name from lead_quotepro,lead_info where $aaa and lead_quotepro.q_adder IN (".$userid.") order by lead_quotepro.sno DESC";
			$result1=  mysql_query($qrytrans);
			$t_leads = mysql_num_rows($result1);
                
              ?>
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <!--BEGIN SAMPLE TABLE PORTLET-->
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-cogs"></i>View Quotation
                        </div>
                        <div class="tools pull-right">
                          <a title="" data-original-title="" href="javascript:;" class="reload">
                            <i class="fa fa-refresh"></i>
                          </a>
                        </div>
                      </div>
                      <div class="portlet-body">
                        <div class="table-scrollable" style="overflow-x:scroll;">
                          <table class="table table-hover" id="lead_info">
                            <thead>
                              <tr>
                                <th>Sno</th>
                                <th>Quote No</th>
                                <th>Quote Type</th>
                                <th>L-ID</th>
                                <th>T-ID</th>
                                <th>Quote By</th>
                                <th>Company Name</th>
                                <th>Contact person</th>
                                <th>Category</th>
                                <th>ACTION</th>
                              </tr>
                            </thead>
                            <tbody>
<?php
			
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
 
  if(isset($_GET['submit']))
              {
				  
                  $aaa="lead_info.lead_company like '%".$_GET['lead_company']."%' and lead_quotepro.q_no like '%". mysql_real_escape_string($_GET['q_no'])."%' and lead_info.person_name like '%".$_GET['person_name']."%' and lead_quotepro.category like '%".$_GET['category']."%' and lead_quotepro.company='".$_SESSION['company']."' and lead_quotepro.lead_id=lead_info.sno";
                  
              }
              else {
                  $aaa="lead_quotepro.company='".$_SESSION['company']."' and lead_quotepro.lead_id=lead_info.sno";
                
              }
			  
$qrytrans="select lead_quotepro.sno as sno,lead_quotepro.q_adder as q_adder, lead_quotepro.q_no as q_no, lead_quotepro.q_type as q_type, lead_quotepro.category as category, lead_info.lead_company as lead_company, lead_info.person_name as person_name from lead_quotepro,lead_info where $aaa and lead_quotepro.q_adder IN (".$userid.") order by lead_quotepro.sno DESC";
$result1=  mysql_query($qrytrans);
			  
$a = mysql_num_rows($result1);
$max= ceil($a/15);
if (isset($_GET['p']))
   { 
    if ($_GET['p']<1)
        { $p=1; }
        else{
    $p= $_REQUEST['p']; }}
else
   { $p=1; }

if ($p>=$max)
   { if ($p==1)
        { $q=$r=1; }
        
     else
        { $q= $p-1;
          $r= $p;
		}
   }
elseif ($p=="1") 
       { $q= $p;
         $r= $p;
       } 
else 
   { $q= $p-1;
     $r= $p;
   }

$s=($p-1)*15;
$t=($r*15);
$qrytrans="select lead_quotepro.sno as sno,lead_quotepro.lead_id as lead_id,lead_quotepro.q_adder as q_adder, lead_quotepro.q_no as q_no, lead_quotepro.q_type as q_type, lead_quotepro.category as category, lead_info.lead_company as lead_company, lead_info.person_name as person_name from lead_quotepro,lead_info where $aaa and lead_quotepro.q_adder IN (".$userid.") order by lead_quotepro.sno DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
     
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    
    if($rowtrans['q_type']=='service')
	{
	$page = "quotation_ser_print.php?id=".$rowtrans['sno'];
	$editpage = "quotation_ser_edit.php?id=".$rowtrans['sno'];
	$q_type = 'Type-2';
	}
	elseif($rowtrans['q_type']=='product')
	{
		$page = "quotation_pro_print.php?id=".$rowtrans['sno'];
		$editpage = "quotation_pro_edit.php?id=".$rowtrans['sno'];
		$q_type = 'Type-1';
	}
	elseif($rowtrans['q_type']=='custom')
	{
		$page = "quotation_cus_print.php?id=".$rowtrans['sno'];
		$editpage = "quotation_cus_edit.php?id=".$rowtrans['sno'];
		$q_type = 'Custom';
	}
	$cno=$rowtrans['lead_id'];
    echo'<tr><td>'.$i.'</td>';
	
	echo"<td>".$rowtrans['q_no']."</td><td>".$q_type."</td><td>".$clead_id[$cno]."</td><td>".$rowtrans['lead_id']."</td><td>".display_usernamebyuserid($rowtrans['q_adder'])."</td><td>".$rowtrans['lead_company']."</td><td>".$rowtrans['person_name']."</td><td>".$rowtrans['category']."</td><td><a style='margin-right:5px;' href='".$page."' target='_blank' class='btn btn-default btn-xs'><span class='fa fa-print'></span></a><a style='margin-right:5px;' href='".$editpage."' class='btn btn-default btn-xs'><span class='fa fa-edit'></span></td><!--<th><a href=dlt_quote.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."><span class='fa fa-remove'></span></a></th></tr>-->";
        echo'</tr>';
    $i++;
}


?>
                            </tbody>
                          </table>
                        </div>
                        <div class="row">
                          <div class="col-md-5 col-sm-12">
                            <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                              <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                            </div>
                          </div>
                          <div class="col-md-7 col-sm-12">
                            <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                              <ul style="visibility: visible;" class="pagination">
                                <?php
                            $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
                            $pag='p='.$_REQUEST['p'];
                            $lop=$_REQUEST['p']-1;
                            $pop=$_REQUEST['p']+1;
                            $amla='p='.$lop;
                            $amlp='p='.$pop;
                            $frt ='p=1';
                            $lst='p='.$max;

                            echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                            if ($_REQUEST['p']>1)
                            { 

                            echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
                            }
                            for($i=1; $i<=$max; $i++)
                            { 
                                     if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
                                      {
                                    $pag='p='.$_REQUEST['p'];
                                      $aml='p='.$i;
                                      if($i==$_REQUEST['p'])
                                      {
                                      $active='active';
                                      }
                                      else{$active='';}
                                     echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
                                      echo $i;

                                      echo "</a></li>";
                                    }
                                    }

                            if ($_REQUEST['p']<$max)
                            { 
                            echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
                            }

                             echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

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
            <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Goodpick BORG facilitates you to generate quotation for reported lead.
		<br>2.	All Quotations prepared by your team members would be listed here &amp; can be downloaded any time any where when required.
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>

<script src="js/quotation.js"></script>  <!------------quotation_list Page Script ------------>

<?php
} //end of check login if condition
?>