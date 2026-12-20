<?php
   include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Customer Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Customer Details .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php
if(isset($_GET['search']))
    {
				 
        $aaa="and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
                  
    }
    else 
	{
        $aaa="";
                
    }
	 $custom_field_1=$custom_field_2=$custom_field_3=$custom_field_4=$custom_field_5=$custom_field_6=$custom_field_7=$custom_field_8=$custom_field_9=$custom_field_10='';
        $custom_field_val_1=$custom_field_val_2=$custom_field_val_3=$custom_field_val_4=$custom_field_val_5=$custom_field_val_6=$custom_field_val_7=$custom_field_val_8=$custom_field_val_9=$lead_field_val_10='';
       
        $lead_field_1=$lead_field_2=$lead_field_3=$lead_field_4=$lead_field_5=$lead_field_6=$lead_field_7=$lead_field_8=$lead_field_9=$lead_field_10='';
        $lead_field_val_1=$lead_field_val_2=$lead_field_val_3=$lead_field_val_4=$lead_field_val_5=$lead_field_val_6=$lead_field_val_7=$lead_field_val_8=$lead_field_val_9=$lead_field_val_10='';
       $col_det='';
        $qrycat="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
           $rscat = mysql_query($qrycat) or die (mysql_error($db));
           $cat='';
           $ipi=0;
           while($row_cat = mysql_fetch_assoc($rscat))
           { 
               $r_c =$row_cat['col_order'];
               if($r_c==1){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==2){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==3){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==4){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==5){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==6){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==7){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==8){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==9){ $col_det .=$row_cat['field_name']." \t"; } 
               if($r_c==10){ $col_det .=$row_cat['field_name']." \t";} 
               
               
           }
        $qrycat_3="select * from customer_extra_info where company_id='".$_SESSION['company_id']."' order by col_order asc";
           $rscat_3 = mysql_query($qrycat_3) or die (mysql_error($db));
           $cat_3='';
           $ipi_3=0;
           while($row_cat_3 = mysql_fetch_assoc($rscat_3))
           { 
//               $r_c =$row_cat_3['col_order'];
                 if($r_c==1){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==2){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==3){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==4){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==5){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==6){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==7){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==8){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==9){ $col_det .=$row_cat_3['field_name']." \t"; } 
               if($r_c==10){ $col_det .=$row_cat_3['field_name']." \t"; } 
               
           }		  
//$col_det .=
$qrytrans="select * from customer where company='".$_SESSION['company']."'"; //and name like '%".$_GET['userid']."%' and contact like '%".$_GET['mobile']."%'";
$result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

$header = "SNo\tCompany Name\tContact Person\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $header .= "Mobile\tEmail\tShipping Address\tBilling Address\t";
}

$header .= "GST\tPAN No\tD.O.B\tD.O.M\tCategory\tProduct / Service\tLead Source\t$col_det\n";

echo $header;

//echo "SNo" ."\t". "Company Name" ."\t". "Contact Person" ."\t". "Mobile" ."\t". "Email" ."\t". "Shipping Address" ."\t". "Billing Address  \t GST  \t PAN No \t D.O.B  \t D.O.M  \t Category  \t Product / Service  \t Lead Source   \t $col_det" ."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
    $data_sho='';
     $data_sho .=date('d-m-Y',strtotime($rowtrans['c_dom']))."\t";
     $data_sho .=date('d-m-Y',strtotime($rowtrans['c_dom']))."\t";
    $data_sho .=$rowtrans['lead_product']."\t";
    $data_sho .=$rowtrans['lead_service']."\t";
    $data_sho .=$rowtrans['lead_source']."\t";
    $data_sho .=$rowtrans['lead_col1']."\t"; 
    $data_sho .=$rowtrans['lead_col2']."\t"; 
    $data_sho .=$rowtrans['lead_col3']."\t"; 
    $data_sho .=$rowtrans['lead_col4']."\t"; 
    $data_sho .=$rowtrans['lead_col5']."\t"; 
    $data_sho .=$rowtrans['lead_col6']."\t"; 
    $data_sho .=$rowtrans['lead_col7']."\t"; 
    $data_sho .=$rowtrans['lead_col8']."\t"; 
    $data_sho .=$rowtrans['lead_col9']."\t"; 
    $data_sho .=$rowtrans['lead_col10']."\t"; 
    $data_sho .=$rowtrans['extra_col1']."\t"; 
    $data_sho .=$rowtrans['extra_col2']."\t"; 
    $data_sho .=$rowtrans['extra_col3']."\t"; 
    $data_sho .=$rowtrans['extra_col4']."\t";  
    $data_sho .=$rowtrans['extra_col5']."\t";  
    $data_sho .=$rowtrans['extra_col6']."\t"; 
    $data_sho .=$rowtrans['extra_col7']."\t"; 
    $data_sho .=$rowtrans['extra_col8']."\t"; 
    $data_sho .=$rowtrans['extra_col9']."\t"; 
    $data_sho .=$rowtrans['extra_col10']."\t"; 
   // echo $i."\t".$rowtrans['name']."\t".$rowtrans['userid']."\t".$rowtrans['contact']."\t".$rowtrans['email']."\t".$rowtrans['shipped_to']."\t".$rowtrans['address']."\t".$rowtrans['gst']."\t".$rowtrans['pan']."\t"."$data_sho \n";
// $data_sho='';
// $i++; 

$rowData = $i."\t".$rowtrans['name']."\t".$rowtrans['userid']."\t";

if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
    $rowData .= $rowtrans['contact']."\t"
             . $rowtrans['email']."\t"
             . $rowtrans['shipped_to']."\t"
             . $rowtrans['address']."\t";
}

$rowData .= $rowtrans['gst']."\t"
          . $rowtrans['pan']."\t"
          . $data_sho."\n";

echo $rowData;

$data_sho = '';
$i++;
     
}

?>



<?php
}
?>