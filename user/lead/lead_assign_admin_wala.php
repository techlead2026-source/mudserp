<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Assign Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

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
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
      <!-- Content Wrapper. Contains page content -->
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
                  <li class="active">
                       <a href="lead_assign.php?p=1">Assign Lead</a>
                  </li>
                  <li class="">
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
                    <form class="mart15" method="get" action="lead_assign.php?p=1">
                      <div class="col-md-1 no-padding">
                        <div class="form-group">
                            <select class="form-control" name="clead" id="clead" >
                              <option value="%%">-LID-</option>
                              <?php echo $clead ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input class="form-control" type="text" name="L_id" id="L_id" placeholder="Tracking id">
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="hidden" name="p" value="1">
			    <select name="lead_company" id="lead_company" class="form-control" >
                                <option value="%%">Company/Person Name</option>
                                <?php echo $company ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <select name="product" id="product" class="form-control" placeholder="Product/service">
                                <option value="%%">Product/service</option>
                                <?php echo $product ?>
                            </select>
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date">
                        </div>
                      </div>
                      <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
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
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="form-inline" method='post' action='lead_assign_update.php'>
                      <div class="form-group">
                          <select class="form-control" name="level" id="level" onchange="showUser(this.value)" required>
                            <option value="">-- Select Level --</option> 
                            <option value="4">Level-4 Manager</option>
                            <option value="3">Level-3 Manager</option>
                            <option value="2">Level-2 Manager</option>
                            <option value="1">Level-1 Sales</option>
                          </select>
                      </div>
                      <div class="form-group">
                          <select name="s_name" id="s_name" class="form-control" style="width:200px;float:left;margin-right:20px;" required>
                              <option value="">-- Select Name --</option>
                          </select>
                      </div>
                      <div class="form-group">
                        <button class="btn blue" type="submit" name="update">Assign Lead</button>
                      </div>
                    
                  </div>
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-cogs"></i>Lead Distribution
                        </div>
                        <div class="tools pull-right">
                          <a title="" data-original-title="" href="javascript:;" class="reload">
                            <i class="fa fa-refresh"></i>
                          </a>
                        </div>
                      </div>
                      <div class="portlet-body" style="display: block;">
                        <div class="table-scrollable">
                          <table class="table table-hover" id="lead_info">
                            <thead>
                              <tr>
                                <th><input type="checkbox" value="checkall" id="setall">All</th>
                                <th>L-ID</th>
                                <th>T-ID</th>
                                <th>Added By</th>
                                <th>Assign To</th>
                                <th>Contact No.</th>
                                <th>Contact Person</th>
                                <th>Reporting Date</th>
                                <th>Lead Status</th>
                                <!--
                                <th>Follow Up</th>
                                <th>Company/Person Name</th>
                                <th>Email ID</th>
                                <th>Product/service</th>
                                <th>Category</th>
                                <th>Lead Source</th>
                                <th>State</th>
                                <th>City</th>
                                <th>Remark</th>
								-->
                              </tr>
                            </thead>
                            <tbody>
                              <?php   // --- MAIN QUERY FOR RESULT STARTS HERE

if(isset($_GET['submit']))
              {
				  
                  $aaa="date between '".$s_date."' and '".$e_date."' and lead_company like '%".$_GET['lead_company']."%' and product like '%". mysql_real_escape_string($_GET['product'])."%' and sno like '%".$_GET['L_id']."%' and sno like '".$_GET['clead']."' and company='".$_SESSION['company']."'";
                  $checked = '';
              }
		else{
			$aaa="company='".$_SESSION['company']."'";
			$checked = '';
		}
  
$qrytrans="select * from lead_info where $aaa order by sno DESC";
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
$qrytrans="select * from lead_info where $aaa order by sno DESC limit $s,15";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$i=1;
$o=0;
while ($rowtrans = mysql_fetch_array($rstrans))
{
    $cno=$rowtrans['sno'];
    echo"<tr>";
if($rowtrans['status']=='Converted'){ echo "<td>&nbsp;</td>"; }else{
   echo  "<td><input type='checkbox' name='check_list[]' value=".$rowtrans['sno']." $checked style='height:13px;'></td>";
}
            echo "<td>".$clead_id[$cno]."</td><td>".$rowtrans['sno']."</td><td>".mb_substr($rowtrans['lead_adder'],0,12)."</td><td>".mb_substr($rowtrans['assign_to'],0,12)."</td><td>".$rowtrans['contact']."</td><td>".$rowtrans['person_name']."</td><td>".date('d-m-Y',strtotime($rowtrans['date']))."</td><td>".$rowtrans['status']."</td>";
    //echo"<td>".$rowtrans['product_s']."</td><td>".$rowtrans['source']."</td><td>".$rowtrans['state']."</td><td>".$rowtrans['city']."</td><td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,35)."</td></tr>";
    $i++;
}

?>
  </form>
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
		1.	Assign lead facilitates supervisor/Manager/Super User to assign any Lead/s to any of the team members reporting to them to follow-up &amp; conversion.
		<br>2.	Make a selection of lead/s to be assigned to any of the team members based on level shown just above the lead list table.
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
  
<script type="text/javascript">
$(document).ready(function(){		

//================== Select All =================
    $('#setall').click(function() {
            var checkedStatus = this.checked;
            $('#lead_info tbody tr').find('td input[name="check_list[]"]').each(function() {
                    $(this).prop('checked', checkedStatus);
            });
    });

});
</script>
<script>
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
                document.getElementById("s_name").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","gets_name.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

<?php
} //end of check login if condition
?>
        