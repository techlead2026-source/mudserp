<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	      $qryuser="select * from customer where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1); 
//      echo "KKR".$rsuser['lead_col6'];
        $qry_cust="select * from customer_setup where company_id='".$_SESSION['company_id']."'";
        $rst_cust = mysql_query($qry_cust, $db) or die (mysql_error($db));
        $row_cust = mysql_fetch_assoc($rst_cust); 
        
        $custom_field_1=$custom_field_2=$custom_field_3=$custom_field_4=$custom_field_5=$custom_field_6=$custom_field_7=$custom_field_8=$custom_field_9=$custom_field_10='';
        $custom_field_val_1=$custom_field_val_2=$custom_field_val_3=$custom_field_val_4=$custom_field_val_5=$custom_field_val_6=$custom_field_val_7=$custom_field_val_8=$custom_field_val_9=$lead_field_val_10='';
       
        $lead_field_1=$lead_field_2=$lead_field_3=$lead_field_4=$lead_field_5=$lead_field_6=$lead_field_7=$lead_field_8=$lead_field_9=$lead_field_10='';
        $lead_field_val_1=$lead_field_val_2=$lead_field_val_3=$lead_field_val_4=$lead_field_val_5=$lead_field_val_6=$lead_field_val_7=$lead_field_val_8=$lead_field_val_9=$lead_field_val_10='';
        
        $qrycat="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
           $rscat = mysql_query($qrycat) or die (mysql_error($db));
           $cat='';
           $ipi=0;
           while($row_cat = mysql_fetch_assoc($rscat))
           { 
               $r_c =$row_cat['col_order'];
               if($r_c==1){ $lead_field_1=$row_cat['field_name']; $lead_field_val_1=$rsuser['lead_col'.$r_c];} 
               if($r_c==2){ $lead_field_2=$row_cat['field_name']; $lead_field_val_2=$rsuser['lead_col'.$r_c];} 
               if($r_c==3){ $lead_field_3=$row_cat['field_name']; $lead_field_val_3=$rsuser['lead_col'.$r_c];} 
               if($r_c==4){ $lead_field_4=$row_cat['field_name']; $lead_field_val_4=$rsuser['lead_col'.$r_c];} 
               if($r_c==5){ $lead_field_5=$row_cat['field_name']; $lead_field_val_5=$rsuser['lead_col'.$r_c];} 
               if($r_c==6){ $lead_field_6=$row_cat['field_name'];  $lead_field_val_6=$rsuser['lead_col'.$r_c];} 
               if($r_c==7){ $lead_field_7=$row_cat['field_name']; $lead_field_val_7=$rsuser['lead_col'.$r_c];} 
               if($r_c==8){ $lead_field_8=$row_cat['field_name']; $lead_field_val_8=$rsuser['lead_col'.$r_c];} 
               if($r_c==9){ $lead_field_9=$row_cat['field_name']; $lead_field_val_9=$rsuser['lead_col'.$r_c];} 
               if($r_c==10){ $lead_field_10=$row_cat['field_name']; $lead_field_val_10=$rsuser['lead_col'.$r_c];} 
               
               
           }
        $qrycat_3="select * from customer_extra_info where company_id='".$_SESSION['company_id']."' order by col_order asc";
           $rscat_3 = mysql_query($qrycat_3) or die (mysql_error($db));
           $cat_3='';
           $ipi_3=0;
           while($row_cat_3 = mysql_fetch_assoc($rscat_3))
           { 
               $r_c =$row_cat_3['col_order'];
                 if($r_c==1){ $custom_field_1=$row_cat_3['field_name']; $custom_field_val_1=$rsuser['extra_col'.$r_c];} 
               if($r_c==2){ $custom_field_2=$row_cat_3['field_name']; $custom_field_val_2=$rsuser['extra_col'.$r_c];} 
               if($r_c==3){ $custom_field_3=$row_cat_3['field_name']; $custom_field_val_3=$rsuser['extra_col'.$r_c];} 
               if($r_c==4){ $custom_field_4=$row_cat_3['field_name']; $custom_field_val_4=$rsuser['extra_col'.$r_c];} 
               if($r_c==5){ $custom_field_5=$row_cat_3['field_name']; $custom_field_val_5=$rsuser['extra_col'.$r_c];} 
               if($r_c==6){ $custom_field_6=$row_cat_3['field_name']; $custom_field_val_6=$rsuser['extra_col'.$r_c];} 
               if($r_c==7){ $custom_field_7=$row_cat_3['field_name'];  $custom_field_val_7=$rsuser['extra_col'.$r_c];} 
               if($r_c==8){ $custom_field_8=$row_cat_3['field_name']; $custom_field_val_8=$rsuser['extra_col'.$r_c];} 
               if($r_c==9){ $custom_field_9=$row_cat_3['field_name']; $custom_field_val_9=$rsuser['extra_col'.$r_c];} 
               if($r_c==10){ $custom_field_10=$row_cat_3['field_name']; $custom_field_val_10=$rsuser['extra_col'.$r_c];} 
               
           }
	 ?>
  
<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Customer ID-<?php echo $rsuser['sno']; ?> </h4>
                    </div>
                    <div class="modal-body">
                        <table border="1" class="table table-hover">
					<tr>
					<td><b>Company Name</b></td>
                    <td><?php echo $rsuser['name']; ?></td>
                    
                    <td><b><?php echo $custom_field_1; ?></b></td>
                    <td><?php echo $custom_field_val_1; ?></td>
                    <td><b><?php echo $lead_field_1; ?></b></td>
                    <td><?php echo $lead_field_val_1; ?></td>
                                        
                    </tr>
					
					<tr>
					<td><b>Contact Person Name</b></td>
                    <td><?php echo $rsuser['userid']; ?></td>
                    
                                        
                    <td><b><?php echo $custom_field_9; ?></b></td>
                    <td><?php echo $custom_field_val_9; ?></td>
                    <td><b><?php echo $lead_field_9; ?></b></td>
                    <td><?php echo $lead_field_val_9; ?></td>
                    </tr>
					
					<tr>
					<td><b>Mobile No</b></td>
                    <td><?php

           $var = $rsuser['contact'];
$newstring = substr($var, -6);
$var = str_replace($newstring, "XXXXXX", $var);   


                     echo $var;








                      ?></td>
                    
                    <td><b><?php echo $custom_field_2; ?></b></td>
                    <td><?php echo $custom_field_val_2; ?></td>
                    <td><b><?php echo $lead_field_2; ?></b></td>
                    <td><?php echo $lead_field_val_2; ?></td>
                    </tr>
					
					<tr>
                                            <td><b>Email Address</b></td>
                    <td><?php echo $rsuser['email']; ?></td>
                     
                    <td><b><?php echo $custom_field_3; ?></b></td>
                    <td><?php echo $custom_field_val_3; ?></td>
                    <td><b><?php echo $lead_field_3; ?></b></td>
                    <td><?php echo $lead_field_val_3; ?></td>
                    </tr>
					
					<tr>
					<td><b>GSTIN No</b></td>
                    <td><?php echo $rsuser['gst']; ?></td>
                    
                    
                      <td><b><?php echo $custom_field_4; ?></b></td>
                    <td><?php echo $custom_field_val_4; ?></td>
                      <td><b><?php echo $lead_field_4; ?></b></td>
                    <td><?php echo $lead_field_val_4; ?></td>
                                        </tr>
					
					<tr>
					<td><b>PAN No</b></td>
                    <td><?php echo $rsuser['pan']; ?></td>
                     
                    <td><b><?php echo $custom_field_5; ?></b></td>
                    <td><?php echo $custom_field_val_5; ?></td>
                    <td><b><?php echo $lead_field_5; ?></b></td>
                    <td><?php echo $lead_field_val_5; ?></td>
                    </tr>
					
					<tr>
					<td><b>State Code</b></td>
                    <td><?php echo $rsuser['tin']; ?></td>
                    
                    <td><b><?php echo $custom_field_6; ?></b></td>
                    <td><?php echo $custom_field_val_6; ?></td>
                    <td><b><?php echo $lead_field_6; ?></b></td>
                    <td><?php echo $lead_field_val_6; ?></td>
                    </tr>
					
					<tr>
					<td><b>Billing Address</b></td>
                    <td><?php echo $rsuser['address']; ?></td>
                    
                    <td><b><?php echo $custom_field_7; ?></b></td>
                    <td><?php echo $custom_field_val_7; ?></td>
                    <td><b><?php echo $lead_field_7; ?></b></td>
                    <td><?php echo $lead_field_val_7; ?></td>
                    </tr>
					
					<tr>
					<td><b>D.O.B</b></td>
                                       <td><?php echo date('d-m-Y',strtotime($rsuser['c_dob'])); ?></td>
                    <td><b><?php echo $custom_field_8; ?></b></td>
                    <td><?php echo $custom_field_val_8; ?></td>
                    <td><b><?php echo $lead_field_8; ?></b></td>
                    <td><?php echo $lead_field_val_8; ?></td>
                                        </tr>
					<tr>
                    <td><b>D.O.M</b></td>
                    <td><?php echo date('d-m-Y',strtotime($rsuser['c_dom'])); ?></td>
                    <td><b><?php echo $custom_field_9; ?></b></td>
                    <td><?php echo $custom_field_val_9; ?></td>
                    <td><b><?php echo $lead_field_9; ?></b></td>
                    <td><?php echo $lead_field_val_9; ?></td>
                    </tr>
					<tr>
                    <td><b>Category</b></td>
                    <td><?php echo $rsuser['lead_product']; ?></td> 
                    <td><b>Product / Service</b></td>
                    <td><?php echo $rsuser['lead_service']; ?></td> 
                    <td><b>Lead Source</b></td>
                    <td><?php echo $rsuser['lead_source']; ?></td> 
                    </tr>
					
					<tr>
                    <td><b>SPOC Mobile No</b></td>
                    <td><?php echo $rsuser['spoc_contact']; ?></td> 
                    <td><b>SPOC Email Address</b></td>
                    <td><?php echo $rsuser['spoc_email']; ?></td> 
                    <td><b></b></td>
                    <td></td> 
                    </tr>
                   
				</table>
				  
                        
 

	</div>
<?php

}

	 ?>