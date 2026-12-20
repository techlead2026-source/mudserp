<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/List Tickets Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                
        
      $qry_status="select distinct status from support_tktdetails where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."' order by status";
      $rs_status = $conn->query($qry_status);
      $status='';
      while($row_status = $rs_status->fetch_assoc())
      {
          $status.='<option>'.$row_status['status'].'</option>';
      }
      
      $qry_department="select distinct department from support_tktdetails where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."' order by department";
      $rs_department = $conn->query($qry_department);
      $department='';
      while($row_department = $rs_department->fetch_assoc())
      {
          $department.='<option>'.$row_department['department'].'</option>';
      }
      
      $qry_level="select distinct level from support_tktdetails where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."' order by level";
      $rs_level = $conn->query($qry_level);
      $level='';
      while($row_level = $rs_level->fetch_assoc())
      {
          $level.='<option>'.$row_level['level'].'</option>';
      }
    
  
   ?>
<html lang="en">
  <head>
  <style>
  .form-group{
  text-align:left;
  }
  </style>


    <?php include_once('head.php'); ?>

<script>
function showCategory(str) {
  str = encodeURIComponent(str);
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
        document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

  </head>
  <body>
   <div id="main">
    
  <?php include_once('header1.php'); ?> 
  <?php include_once('submenu.php'); ?> 
             <div id="page-content-wrapper" style="min-height:490px;">
  <div style="margin:1.5%;">        
            <ol class="breadcrumb">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="active">List Tickets</li>
            </ol>
            </div>

        <div class="container">
    <div class="row centered-form ">
      <div class="row centered-form" style="background-color:#e1e8f0; width:100%; margin-top:-10px; padding-top:20px;margin-left: 0px;">
                  <form role="form" method="get" action="ticket_list.php?p=1">
                  
                  <div class="form-group col-xs-1">
                                                                            <input type="hidden" name="p" value="1">
                                                                            <input type="text" name="tkt_id" class="form-control input-sm" placeholder="Ticket ID">
                    </div> 
                                                            
                                                            <div class="form-group col-xs-2">
                      <select name="status" class="form-control input-sm" ><option value="%%">-- Select Status --</option><?php echo $status ?></select>
                    </div> 
                                                            
              <div class="form-group col-xs-2">
                      <select name="department" class="form-control input-sm" ><option value="%%">-- Select Department --</option><?php echo $department ?></select>
                    </div> 
              
                                                        <div class="form-group col-xs-2">
                      <select name="level" class="form-control input-sm" ><option value="%%">-- Select Priority --</option><?php echo $level ?></select>
                    </div> 
                                                            
                                                            <div class="form-group col-xs-2">
                      <input type="text" name="s_date" id="s_date" class="form-control input-sm" placeholder="Select Start Date">
                    </div>
                  <div class="form-group col-xs-2">
                      <input type="text" name="e_date" id="e_date" class="form-control input-sm" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date">
                    </div>
                  
                <div class="form-group col-xs-1">
                <input type="submit" name="search" value="Search" class="btn btn-primary btn-block">
              </div>
              </form>
      </div>
    <div>
    <?php
    
    if(isset($_GET['search']))
              {
                  $aaa="where date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and tkt_id like '%".$_GET['tkt_id']."%' and status like '". mysql_real_escape_string($_GET['status'])."%' and department like '%".  mysql_real_escape_string($_GET['department'])."%' and level like '%".  mysql_real_escape_string($_GET['level'])."%' and company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."'";
                  
              }
              else {
                  $aaa="where company_id='".$_SESSION['company_id']."' and cust_id='".$_SESSION['user_id']."'";
                
              }
        /*
        $qrytrans1="select sum(total) as total, sum(paid) as paid, sum(od) as od, sum(unit) as unit, sum(samt) as samt, sum(tds) as tds from sales $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
  $rowtrans1 = mysql_fetch_array($rstrans1);
$total=0.00+$rowtrans1['total'];
$paid =0.00+$rowtrans1['paid'];
$od =0.00+$rowtrans1['od'];
$unit=0.00+$rowtrans1['unit'];
$samt =0.00+$rowtrans1['samt'];
$tds =0.00+$rowtrans1['tds'];

echo "<table cellspacing=0px cellpadding=4px width=100% align=right style='margin:5px 0; text-align:center;'><tr><b><th style='text-align:left; background-color:#007aa3; color:white; padding-left:5px;'>00<br>Total Units</th><th> &nbsp;</th><th style='text-align:left;background-color:#0095c7; color:white; padding-left:5px;'>00<br>VAT/S.Tax</th><th> &nbsp;</th><th style='text-align:left; background-color:#ebb134; color:white; padding-left:5px;'>00<br>Net Payable</th><th> &nbsp;</th><th style='text-align:left;background-color:#de3c41; color:white; padding-left:5px;'>00<br>Paid Amount</th><th> &nbsp;</th><th style='text-align:left;background-color:#53ad47; color:white; padding-left:5px;'>00<br>TDS</th><th> &nbsp;</th><th style='text-align:left;background-color:#ff7700; color:white; padding-left:5px;'>00<br>Over Draft</th></b></tr></table><br>";
*/
echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';   
$qrytrans="select * from support_tktdetails $aaa";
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
$qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC limit $s,15";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
echo "<table cellspacing=0px cellpadding=4px width=120% align=center style='border:1px solid lightgrey; margin:15px 0; text-align:center;'><tr style='color:white; background-color:#007ca6; height:30px;'><b><th style='text-align:center;width:7%;'>Ticket ID</th><th style='width:7%;'>Priority</th><th style='text-align:left;width:12%;'>Date & Time</th><th style='width:16%'>Subject</th><th style='width:10%'>Status</th><th style='text-align:left;width:7%;'>Department</th><th style='text-align:left;width:7%;'>Escalation</th><th style='text-align:left;width:14%'>Service</th><th style='text-align:left;width:14%'>Category</th></b></tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<tr";
      if ($o==0)
    {
       $o=1;
    }
    else{
    echo' style="background-color:#cfeafc; "';
        $o=0;
    }

/**
if($rowtrans['status']=='Closed')
{
echo"><td style='text-align:center;'><a data-toggle='modal' href='ticket_update.php?id=".$rowtrans['tkt_id']."' data-target='#ModalUpdate' data-backdrop='static' data-keyboard='false'>".$rowtrans['tkt_id']."</a></td>";
}
else
{
 * 
 */

if($rowtrans['esc_lvl']==4)
  {
  $level='Level-4';
  }
  elseif($rowtrans['esc_lvl']==3)
  {
  $level='Level-3';
  }
  elseif($rowtrans['esc_lvl']==2)
  {
  $level='Level-2';
  }
  elseif($rowtrans['esc_lvl']==1 || $rowtrans['esc_lvl']==0)
  {
  $level='Level-1';
  }

echo"><td style='text-align:center;'>".$rowtrans['tkt_id']."</td>";   
//}
echo"<td  style='text-align:left;'><b>".$rowtrans['level']."</b></td><td  style='text-align:left;'>".$rowtrans['date']."</td>";
echo "<td title='".$rowtrans['subject']."' style='text-align:left;'><a data-toggle='modal' href='ticket_view.php?id=".$rowtrans['tkt_id']."' data-target='#ModalView' data-backdrop='static' data-keyboard='false'>".substr($rowtrans['subject'],0,25)."</a></td><td style='text-align:left;'><b>".$rowtrans['status']."</b></td>";
  
echo "<td title='".$rowtrans['department']."' style='text-align:left;'>".substr($rowtrans['department'],0,18)."</td><td style='text-align:left;'>".$level."</td><td title='".$rowtrans['service']."' style='text-align:left;'>".substr($rowtrans['service'],0,20)."</td><td title='".$rowtrans['category']."' style='text-align:left;'>".substr($rowtrans['category'],0,20)."</td></tr>";

    $i++;
}
echo '</table></div>';

?>

<!-- Modal for Update ticket details-->
<div class="modal fade" id="ModalUpdate" tabindex="-1" role="dialog" aria-labelledby="ModalUpdate" aria-hidden="true">
   <div class="modal-dialog modal-md">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
</div>
 <!-- /.modal -->
 
<!-- Modal for view ticket details-->
<div class="modal fade" id="ModalView" tabindex="-1" role="dialog" aria-labelledby="ModalView" aria-hidden="true">
   <div class="modal-dialog modal-md">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<center> <?php
    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$pag='p='.$_REQUEST['p'];
$lop=$_REQUEST['p']-1;
$pop=$_REQUEST['p']+1;
$amla='p='.$lop;
$amlp='p='.$pop;
$frt ='p=1';
$lst='p='.$max;
echo "<a href='".str_replace($pag, $frt, $change)."'>First</a> | ";
//if ($_REQUEST['p']>1)
//{ 
 echo "<a href='".str_replace($pag, $amla, $change)."'>Previous</a> | "; 
//}
for($i=1; $i<=$max; $i++)
{ 
   if($i>=($_REQUEST['p']-3) && $i<=($_REQUEST['p']+8) )
    {
  $pag='p='.$_REQUEST['p'];
    $aml='p='.$i;
    echo " <a href='".str_replace($pag, $aml, $change)."'>";
   
    echo $i;
    
    echo "</a> |";
  }}

//if ($_REQUEST['p']<$max)
//{ 
 echo "<a href='".str_replace($pag, $amlp, $change)."'>Next</a> | <a href='".str_replace($pag, $lst, $change)."'>Last</a>"; 
//}
    ?><p style="float:right;">Page No:<?php echo $p ?></p></center>
    </div>
    </div>
    </div>
      </div>
    <?php include_once('footer.php'); ?>
  </div>
  </body>
</html>
<?php
}
   ?>
