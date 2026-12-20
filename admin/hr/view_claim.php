<!--################## CLAIM VIEW PAGE ######################-->
<!DOCTYPE html>
<?php
include_once('chklogin.php');
if(isset($_REQUEST['p']))
{
    $rtp =$_REQUEST['p'];
}
else{
    
    $rtp =1;
}
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:View All Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

    //-- Employees & Emp-Code Name Query 
    $qrytra="select * from claim_trans where company='".$_SESSION['company']."' GROUP BY empname ORDER BY empname ASC";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $employee = $ecode = '';
    while($rst = mysql_fetch_assoc($rstr))
    {
        $employee.='<option value="'.$rst['empname'].'">'.$rst['empname'].'</option>';
        $ecode.='<option value="'.$rst['empcode'].'">'.$rst['empcode'].'</option>';
        
    }

    //-- Particulars List  Query 
    $qrytra="select DISTINCT particulars from claim_trans where company='".$_SESSION['company']."' ORDER BY particulars ASC";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $particular = '';
    while($rst = mysql_fetch_assoc($rstr))
    {
        $particular.='<option value="'.$rst['particulars'].'">'.$rst['particulars'].'</option>';
    }

    //--- Date Updation
    $s_date = date('Y-m-d',strtotime($_POST['s_date']));
    if(isset($_POST['e_date'])) {
        $e_date = date('Y-m-d',strtotime($_POST['e_date']));
    }else {
        $e_date = date('Y-m-d');
    }
  
?>

<html>

<head>

    
 
    
    

</head>
<body > 



<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" id="scrollbar1">
    <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">Reimbursement</a></li>
                <li class="active">View Claim</li>
            </ol>              
    </section>    
 
    <section class="content-header">
        <h1>View Claim</h1>
        <!-- common search -->
        <form class="form-inline" method='post' action='view_claim.php?p=1' style="float:right;">
              <div class="form-group">
                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                <input type="hidden" name="p" value="1">
            </div>
            <div class="form-group">
                <button class="btn blue" type="submit" name="c_search">Search</button>
            </div>
        </form>
        <!-- /common search -->
    </section>
    
    <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="post" action="view_claim.php?p=1">
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control" name="empname" id="empname" >
                                    <option value="%%">-Employee Name-</option>
                                    <?php echo $employee ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control" name="empcode" id="empcode" >
                                    <option value="%%">-Employee Code-</option>
                                    <?php echo $ecode ?>
                                </select>
                            </div>
                        </div>
                    
                        <div class="col-md-2 no-padding">
                            <div class="form-group">
                                <select class="form-control" name="particulars" id="particulars" >
                                    <option value="%%">-Particular-</option>
                                    <?php echo $particular ?>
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
                                <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="" placeholder="Select End Date">
                            </div>
                        </div>
                    
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" name="submit" value="Search" class="btn blue">
                            </div>
                        </div>
                    </form>
                </div>
            </div> 
        </div>              
    </section>                 
    <!--Search Section Ends Here-->
    
    
    
    
    <!--View Claim Table Starts Here-->        
  
                        <!--BEGIN SAMPLE TABLE PORTLET-->
  
                                    
            <!--Table Section Start-->  
    <section class="tab-info">
        <div class="container-fluid">
        <div class="row">
            <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-gift"></i>View Claim
                            </div>
                             <div class="tools pull-right">
                              <a title="" data-original-title="" href="javascript:;" class="reload">
                               <i class="fa fa-refresh"></i>
                              </a>
                            </div>
                        </div>  <!--Close Portlet Title-->    
    
                                 
            <div class="portlet-body" style="display: block;">
                <style>
                    .input{
                        height: 20px !important;
                    }
                </style>
                    <div class="table-scrollable table_scroll" style="overflow-x:scroll;">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Employee Name</th>
                                    <th>Employee Code</th>
                                    <th>Designation</th>
                                    <th>Particular</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Total Claim</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>     

                            <?php
                                // --- MAIN QUERY FOR RESULT STARTS HERE

                                if(isset($_POST['submit']))  {
                                    $sDate = date('Y-m-d',strtotime($_POST['s_date']));
                                    $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');
                                    $aaa = "date between '" . $sDate . "' and '" . $eDate . "' and (empname like '%" . $_POST['empname'] . "%' and empcode like '%" . $_POST['empcode'] . "%' and particulars like '%" . $_POST['particulars'] . "%') and company='" . $_SESSION['company'] . "'";
                                    $checked = '';
                                }
                                elseif (isset($_POST['c_search'])) {
                                    $aaa = "(empname like '%" . $_POST['keyword'] . "%' or empcode like '%" . $_POST['keyword'] . "%' or particulars like '%" . $_POST['keyword'] . "%' or amount like '%" . $_POST['keyword'] . "%' or descrip like '%" . mysql_real_escape_string($_POST['keyword']) . "%') and company='" . $_SESSION['company'] . "'";
                                }  
                                else{
                                    $aaa="company='".$_SESSION['company']."'";
                                    $checked = '';
                                }

                                //Code for number of entries & Paging 
                                /*
                                if (isset($_GET['submit'])) {

                                $aaa = "date between '" . $_GET['s_date'] . "' and '" . $_GET['e_date'] . "' and (empname like '%" . $_GET['empname'] . "%' or empcode like '%" . $_GET['empcode'] . "%' or particulars like '%" . $_GET['particulars'] . "%') and company='" . $_SESSION['company'] . "'";
                                } else {
                                $aaa = "company='" . $_SESSION['company'] . "'";
                                }
                                */          
                                $qrytrans="select * from `claim_trans` where $aaa";
                                $result1 = $conn->query($qrytrans);
                                $total_cus=  $result1->num_rows;
                                $a = $total_cus;
                                $max= ceil($a/15);
                                if (isset($_GET['p']))
                                { 
                                    if ($_GET['p']<1){
                                        $p=1;
                                    }
                                    else{
                                        $p= $rtp; }
                                }
                                else{ 
                                    $p=1;
                                }

                                if ($p>=$max)
                                { 
                                    if ($p==1){ 
                                        $q=$r=1; 
                                    }

                                    else
                                    { 
                                        $q= $p-1;
                                        $r= $p;
                                    }
                                }
                                elseif ($p=="1") {
                                    $q= $p;
                                    $r= $p;
                                } 
                                else {
                                    $q= $p-1;
                                    $r= $p;
                                }

                                $s=($p-1)*15;
                                $t=($r*15);


                                //  Value to call for Table  Starts
                                /*

                                $qry_id = "select (id) as id from claim_trans where $aaa order by id limit $s,15 and company='".$_SESSION['company']."'";
                                $rs_id=$conn->query($qry_id);
                                $row_id=$rs_id->fetch_assoc();
                                $id=$row_id['id'];
                                */
                                $qrytrans = "select * from claim_trans where $aaa order by id limit $s,15";
                                $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
                                $i = 1;
                                $o = 0;
                                while ($rowtrans = mysql_fetch_array($rstrans)) {
								
								 $qry_desig = "select designation,eid from employee where name ='".$rowtrans['empname']."'";
								$rs_desig = mysqli_fetch_assoc(mysqli_query($conn,$qry_desig));
                                    $j = (($rtp - 1) * 15) + $i; 
                                    echo '<tr id="row'.$j.'">';
                                    //echo '<td>'.$j.'</td>';       
                                    echo"<td>" . $rowtrans['empname'] . "</td>";
                                    echo"<td>".$rs_desig['eid']."</td>";
                                    echo"<td>".$rs_desig['designation']."</td>";
                                    echo'<td>' . $rowtrans['particulars'] . '</td>';  
                                    echo"<td><input style='width:80%;' type='text' readonly='readonly' class='input' name='descrip".$j."' id='descrip".$j."' value ='".$rowtrans['descrip']."'></td>";
                                    //echo"<td><input type='text' name='e_date".$j."' id='e_date".$j."' class='form-control' value='".date('d-m-Y',strtotime($rowtrans['date']))."'>";
                                    echo "<td><input type='text' name='tydate".$j."' id='tydate".$j."' style='width:70%;' readonly='readonly'  class='tydate input' autocomplete='off' value='".date('d-m-Y',strtotime($rowtrans['date']))."' ></td>";
                                    echo"<td><input class='wd50 input' type='text' style='width:50%;' readonly='readonly' name='amount".$j."' id='amount".$j."' value ='".$rowtrans['amount']."'></td>";
                                    echo"<td>"
                                    . "<select class='input' name='status$j' id='status$j'>";
                                    if($rowtrans['status'] == 'New') { $a1='selected'; } else { $a1=''; }
                                    if($rowtrans['status'] == 'Approved') { $b1='selected'; } else { $b1=''; }
                                    if($rowtrans['status'] == 'UnApproved') { $c1='selected'; } else { $c1=''; }
                                    if($rowtrans['status'] == 'Modify') { $d1='selected'; } else { $d1=''; }
                                          echo  "<option value='New' $a1>New</option>";
                                          echo  "<option value='Approved' $b1>Approved</option>";
                                          echo  "<option value='UnApproved' $c1>UnApproved</option>";
                                          echo  "<option value='Modify' $d1>Modify</option>";
                                          echo "</selected>";
//                                    echo "<input class='wd50' type='text' style='width:50%;' readonly='readonly' name='status".$j."' id='status".$j."' value ='".$rowtrans['status']."'></td>";
                                          echo "</td>";
                                    echo '<td style="width:70px;"><button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\','.$rowtrans['id'].')  type="button" value="Edit" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></button>';
                                echo '<button id="cancel'.$j.'" onclick=rowCancel('.$j.',\'nwbtn'.$j.'\') type="button" class="hide-btn btn btn-default btn-xs"><i class="fa fa-close"></i></button>
                                        <button id="delbtn'.$j.'" onclick=claim_del('.$j.','.$rowtrans['id'].')  type="button" class="btn btn-default btn-xs" title="Delete"><i class="fa fa-trash"></i></button>
                                      </td>';
                                echo '</tr>';
                                    $i++;
                                }
                                echo '</form>';
                                //  --- MAIN QUERY FOR RESULT ENDS HERE
                            ?>
                            <!-- Code for Paging -->                              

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
                                $pag='p='.$rtp;
                                $lop=$rtp-1;
                                $pop=$rtp+1;
                                $amla='p='.$lop;
                                $amlp='p='.$pop;
                                $frt ='p=1';
                                $lst='p='.$max;

                                echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                if ($rtp>1){ 
                                    echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
                                }
                                for($i=1; $i<=$max; $i++)
                                { 
                                    if($i>=($rtp-4) && $i<=($rtp+4) )
                                    {
                                        $pag='p='.$rtp;
                                        $aml='p='.$i;
                                        if($i==$rtp)
                                        {
                                        $active='active';
                                        }
                                        else{$active='';}
                                        echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
                                        echo $i;

                                        echo "</a></li>";
                                    }
                                }

                                if ($rtp<$max){ 
                                    echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
                                }
                                echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

                            ?>

                            </div>      
                        </div>
                        </div>       
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
          
  </section>
    
    <!--Claim Table Ends Here-->
    
    </div>

<?php include_once("footer.php"); ?>
<script type="text/javascript" src="js/view_claim.js" ></script>
</body>
</html>

<?php } ?>
