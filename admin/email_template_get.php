<?php
include_once('chklogin.php');      
$abc = $_REQUEST['sno'];
$ticket = $_REQUEST['ticket'];
header("Content-Type: application/json;charset=utf-8"); 
$qrytrans="select * from stage_email_template where sno='".$abc."' ";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$get_template = mysql_fetch_array($rstrans);

$qrytransv="select * from stage_master_status where cust_id = '".$ticket."' and company_id = '".$_SESSION['company_id']."' ";
                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                    $rowre = mysql_fetch_assoc($rstransv);
                    $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      $get_script_name = mysql_fetch_assoc($rstransv2); 
 $vars = array(
                '{$ticket_id}'       => $rowre['cust_id'],
                '{$company_name}'        => $get_script_name['name_of_script'],
                '{$stage_status}'        => $rowre['stage'],
                '{$name}'        => $get_script_name['subject'],
                '{$stage_status_1}'        => $rowre['stage1'],
                '{$stage_status_2}'        => $rowre['stage2'],
                '{$stage_status_3}'        => $rowre['stage3'],
                '{$stage_status_4}'        => $rowre['stage4'],
                '{$stage_status_5}'        => $rowre['stage5'],
                '{$stage_status_6}'        => $rowre['stage6'],
                '{$stage_status_7}'        => $rowre['stage7'],
                '{$srn_number}'        => $rowre['srn_number'],
                '{$POD}'        => $rowre['POD'],
                '{$Date}'        => $rowre['delivered'],
              );

                  $message =  strtr($get_template['text'],$vars);



    // $hsn=$rowre['text'];
    // $formula =googlefinance('500008',"price");
 echo json_encode(array('message'=>$message,'uom'=>''));


// if(empty($rowtrans))
// {
//   $qrytrans1="select * from products where product='".$abc."' and company='".$_SESSION['company']."'";
//     $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
//     while ($rowtrans1 = mysql_fetch_array($rstrans1))
//     {
//       $hsn= $rowtrans1['hsn'];  
//       $uom= $rowtrans1['uom'];  
//       echo json_encode(array('hsn'=>$hsn,'uom'=>$uom));
//     }  
// } 
