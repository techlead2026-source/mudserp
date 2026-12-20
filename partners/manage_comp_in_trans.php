<?php 
include_once('chklogin.php');
     if ($val==1)
     {
       
//         $qry_api="SELECT partners.sms_api as api,sms_userid,sms_password FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//echo $qry_api;
//$rs_api=$conn->query($qry_api);
//$row_api=$rs_api->fetch_assoc();
//echo $sms_api=$row_api['api'];
//echo "<br>";
//echo $senderid = $row_api['sms_userid']."=";
//echo $userid = $row_api['sms_password'];

        $myqry2 = "select * from product_type";
        $rs2 = mysql_query($myqry2,$db);
        $type = '';
        while($row1 = mysql_fetch_array($rs2))
        {
        $type .= '<option value="'.$row1['type'].'">'.$row1['type'].'</option>';
        }
         
         $product_type =$_REQUEST['product_type'];
         if($product_type){
              $rrr='and product_type="'.$product_type.'"'; 
         }else{ $rrr=''; }
               $myqry = "select * from user where r_type='".$_COOKIE['user_id']."' $rrr group by company";
		$rs = mysql_query($myqry,$db);
		$company = '';
		while($row = mysql_fetch_array($rs))
		{
		$company .= '<option value="'.$row['company'].'">'.$row['company'].'</option>';
		}
		   
                
//                $myqry ="select * from licence_info where partner_id='".$_SESSION['user_id']."'";
//		$rs = mysql_query($myqry,$db);
//		$company = '';
//		while($row = mysql_fetch_array($rs))
//		{
//		$company .= '<option>'.$row['company'].'</option>';
//		}
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/*-------------*/   include_once("head.php");		/*----------*/
	/*-------------*/   include_once("header.php"); 	/*----------*/
	/*-------------*/   include_once("sidebar.php"); 	/*----------*/
	//==============================================================// 
 ?>
  
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Dashboard</li>
          </ol>
          
        </section>
        <section class="content-header">
          <h1>Add Admin License</h1>
       
        </section>
        <!--BEGIN DASHBOARD ROW-->
            <div class="container-fluid">
                <div class="row centered-form">
                    <div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
                    <h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
                    </div>
                    <div class="box box-info">
            <div class="box-header ui-sortable-handle" style="cursor: move;">
              <i class="fa fa-envelope"></i>

              <h3 class="box-title">Add Admin License </h3>
            </div>  
                       <?php
                          if($product_type){
                             ?>
                                <form action="ins_comp_lic_trans.php" target="_blank" method="post">
                <div class="box-body">
                    <div class="col-md-3">
                        <input type="hidden" name="duration" value="1">
                        <select name="company" id="comp_list" class="form-control input-sm" required>
		<option value="">Select Company</option>
		<?php echo $company; ?>
		</select>
                    </div>
                    <div class="col-md-3">
                        <input type="hidden" name="product_type" value="<?php echo $product_type; ?>">
                        <input type="submit" name="submit" value="Assign License" class="pull-right btn btn-default" />
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-md-12">&nbsp;
                    </div> <div class="clearfix"></div>
                       <?php
$qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and status='Unassigned' and comp_type='company' and product_type='".$product_type."'";
$result1=  mysql_query($qrytrans);   

echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';       
$a = mysql_num_rows($result1);
$max= ceil($a/50);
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

$s=($p-1)*50;
$t=($r*50);
$qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and comp_type='company'  and status='Unassigned' and product_type='".$product_type."' order by expired_date desc limit $s,50";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table id='lic_info' style='border:1px solid lightgrey; margin:0 0 15px; width:100%; text-align:center;'>"
      . "<tr style='color:white; background-color:#007ca6; height:30px;'>";
      echo ' <th>Sno</th>';
      echo "<!--th style='text-align:center'>Sno</th-->"
              . "<th style='text-align:left;'>License Price</th>"
    . "<th style='text-align:center'>License Key</th>"
    . "<th style='text-align:center'>License Credited Date</th>"
    . "<th style='text-align:center'>Expired Date</th>"   
    . "<th style='text-align:center'>License Status</th>"
              . "<th style='text-align:center'>Product Type</th>" 
                   . "<th style='text-align:center'>Expiry Status</th>" 
              . "</tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<tr";
      if ($o==0)
    {
        echo' style="background-color:#cfeafc; "';
    
        $o=1;
    }
    else{
        $o=0;
    }
    $e_date = date('Y-m-d',strtotime($rowtrans['expired_date']));
    $dat  =date('Y-m-d');
    echo "><td><input type='radio' name='check_list' value=".$rowtrans['sno']."></td>";
    echo""
    . "<!--td>".$i."</td-->"
            . "<td>".$rowtrans['lic_price']."</td>"            
            . "<td>".$rowtrans['lic_key']."</td>"
             . "<td>".$rowtrans['cre_date']."</td>"
            . "<td>".$rowtrans['expired_date']."</td>"
           
            . "<td>".$rowtrans['status']."</td>"
            ;
   // echo "<td>".$rowtrans['comp_type']."</td>";
echo "<td>".$rowtrans['product_type']."</td>". "<td>";
//    echo $e_date;
    if($e_date>=$dat)
    {
      echo "Live";  
    }
    else{
        echo "Expired";
    }
        //$rowtrans['status'];
//            echo "</td><td>".$rowtrans['cre_date']."</td>";
   echo "</tr>";
    $i++;
}
echo '</table></div>';

?><div class="clearfix"></div>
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
 ?></center>


                </div>
                <div class="box-footer clearfix">&nbsp;</div>
            </form>
                              <?php
                          }else{
                            ?>
                        <form action="manage_comp_in_trans.php?p=1"  method="get">
                            <div class="box-body">
                                <div class="col-md-3">
                        <input type="hidden" name="p" value="1">
                        <select name="product_type" class="form-control input-sm" required>
		<option value="">Select type</option>
		<?php echo $type; ?>
		</select>
                    </div>
                                <div class="col-md-3">
                    <input type="submit" name="submit" value="Search" class="pull-right btn btn-default" />
                </div>
                            </div>
                        </form>
                            <?php
                          }
                       ?>
                      
          </div>		 
           </div>
    </div>
</div>

	 <?php include_once("footer.php");
	 
	}

 ?> 
       <link rel="stylesheet" href="select2.css">

       <script src="select2.js"></script>
      <script type='text/javascript'> 
(function(){  $("#comp_list").select2({ maximumSelectionSize: 1 }); })();  
</script> <script type="text/javascript">
$(document).ready(function(){		

//================== Select All =================
    $('#setall').click(function() {
            var checkedStatus = this.checked;
            $('#lic_info tr').find('td input[name="check_list[]"]').each(function() {
                    $(this).prop('checked', checkedStatus);
            });
    });

});
</script>