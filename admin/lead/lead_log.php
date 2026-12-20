<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Tracking Logs Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    /*********************************
     * BEGIN Company wise leadId
     *********************************/
    $qry_clead_id = "SELECT * FROM lead_info where company='" . $_SESSION['company'] . "' order by sno";
    $rs_clead_id =  mysql_query($qry_clead_id);
    $ci = 1;
    $clead = '';
    while ($row_clead_id = mysql_fetch_array($rs_clead_id)) {
        $sn = $row_clead_id['sno'];
        if ($ci == 1) {

            $clead_id = array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead .= '<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        } else {
            $clead_id += array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead .= '<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        }

        $ci++;
    }
    //print_r($clead_id);
    /*********************************
     * END Company wise leadId
     *********************************/



    $qryuser = "select name from user where userid='" . $_SESSION['user_id'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser1 = mysql_query($qryuser) or die(mysql_error($db));
    $rsuser = mysql_fetch_assoc($rsuser1);

    $userid = "'" . $_SESSION['user_id'] . "'";
    $qryuser = "select userid from user where manager='" . $rsuser['name'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser = mysql_query($qryuser) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $userid .= ',' . "'" . $rowuser['userid'] . "'";
    }

    if (isset($_GET['submit'])) {
        $aaa = '';
        if ($_REQUEST['L_id'] && !empty($_REQUEST['s_date']) ) {
            $aaa .= "lead_id='" . $_REQUEST['L_id'] . "' AND ";
        }else{
          if(!empty($_REQUEST['L_id'])){
            $aaa .= "lead_id='" . $_REQUEST['L_id'] . "'  ";

          }
         
        }
       
        if ($_REQUEST['s_date']) {

           if ($_REQUEST['s_date'] == $_REQUEST['e_date'] ) {
          
          $aaa .= "date = '" . $_REQUEST['s_date'] . "' ";

        }else{



            $aaa .= "date >= '" . $_REQUEST['s_date'] . "' AND date <= '" . $_REQUEST['e_date'] . "'  ";
        }
        }
    }

    if (!empty($aaa)) {
        $qrytra = "select * from lead_logs_trans where company='" . $_SESSION['company'] . "' AND $aaa order by sno DESC";
    } else {
        $qrytra = "select * from lead_logs_trans where company='" . $_SESSION['company'] . "'  order by sno DESC";
    }






$result1=  mysql_query($qrytra);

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


if (!empty($aaa)) {
        $qrytra = "select * from lead_logs_trans where company='" . $_SESSION['company'] . "' AND $aaa order by sno DESC";
    } else {
        $qrytra = "select * from lead_logs_trans where company='" . $_SESSION['company'] . "'  order by sno DESC limit $s,15";
    }







    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $chat_logs = '';
    while ($row_log = mysql_fetch_assoc($rstr)) {
        $qry_user = "select name from user where userid='" . $row_log['user_id'] . "'";
        $rs_user = mysql_query($qry_user);
        $row_user = mysql_fetch_assoc($rs_user);
        $user_name = display_usernamebyuserid($row_user['name']);
        $qry_lead = "select * from lead_info where sno='" . $row_log['lead_id'] . "' and company='" . $_SESSION['company'] . "'";
        $rs_lead = mysql_query($qry_lead) or die(mysql_error($db));
        $row_lead = mysql_fetch_assoc($rs_lead);
        $date = date('h:i:sa d-m-Y', strtotime($row_log['date']));
        $sno = $row_log['lead_id'];
        $cno = $clead_id[$sno];
        $chat_logs .= "<b>Lead ID: " . $cno . ", Tracking ID: " . $row_log['lead_id'] . ", Sales Person: " . $user_name . ", Customer: " . $row_lead['person_name'] . ", For: " . $row_lead['product'] . ", Time: " . $date . "</b><br>" . $row_log['comment'] . "<br><br>";
    }

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/
    include_once("head.php");        /*----------*/
    /*-------------*/
    include_once("header.php");     /*----------*/
    /*-------------*/
    include_once("sidebar.php");     /*----------*/
    //==============================================================// 
    $s_date = date('Y-m-d', strtotime($_GET['s_date']));

    if (isset($_GET['e_date'])) {
        $e_date = date('Y-m-d', strtotime($_GET['e_date']));
    } else {
        $e_date = date('Y-m-d');
    }
?>

    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->


    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">Marketing & Sales</a></li>
                <li class="active">Tracking Logs</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Tracking Logs</h1>
            <div class="call-action pull-right">
                <form method="get" action="export_log.php">
                  <input type="hidden" name="s_date" value="<?php echo $_REQUEST['s_date'] ?>">
                  <input type="hidden" name="e_date" value="<?php echo $_REQUEST['e_date'] ?>">
                  <input type="hidden" name="L_id" value="<?php echo $_REQUEST['L_id'] ?>">
                    <button type="submit" name="export" class="btn blue">Export All Logs</button>
                </form>
            </div>
            <div class="row">

                <form class="mart12" method="get" action="lead_log.php">
                    <div class="form-group">

                        <input style="    width: 10%; margin: 0px 4px 0px 15px;
                                        float: left;" class="form-control" type="text" name="L_id" id="L_id" placeholder="Tracking ID">
                    </div>
                    <div class="col-md-3 no-padding">
                        <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" value="<?php echo $_REQUEST['s_date'] ?>" placeholder="Select Start Date" style="width:50%;float:left;
                                ">
                            <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php if (!empty($_REQUEST['e_date'])) {
                              echo $_REQUEST['e_date'];
                                } else {
                                echo date("Y-m-d");
                            } ?>" placeholder="Select End Date" style="width:50%;">
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="submit" name="submit" value="Search" class="btn blue">
                    </div>




                </form>

            </div>





        </section>




        <section class="wrap_logs ">
            <div class="container-fluid ">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="log-file">
                            <pre style="margin:0px; height:100%;"><?php echo $chat_logs; ?></pre>
                        </div>
                    </div>
                    <br>
                     <div class="col-md-7 col-sm-12 pull-right">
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
        </section>
        <!-- Important Note about page -->
        <div class="col-md-12" style="margin-top:10px;">
            <div class="box box-default no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                    <h3 class="box-title">User Guidelines:</h3>
                </div>
                <div class="box-body">
                    1. -Tacking logs are follow-up logs by all team members as a whole. If individual lead tracking log is required, Go to View all Lead &amp; use middle action icon in the right most of every lead.
                </div>
            </div>
        </div>
        <!-- /Important Note about page -->
    </div>
    <!----------------------- End : Your page Content ----------------------->
    <?php include_once("footer.php"); ?>
<?php
}

?>


<script>
    $(function() {
        $('#s_date').datepick({
            dateFormat: 'yyyy-mm-dd'
        });
        $('#e_date').datepick({
            dateFormat: 'yyyy-mm-dd'
        });
        $('#s_date').datepick();
        $('#e_date').datepick();
    });
</script>