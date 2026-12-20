<!DOCTYPE html>
<?php
include_once('chklogin.php');
         if ($val==1)
     {

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info_pre where company='".$_SESSION['company']."' order by sno";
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
	  
	$qrytra="select * from lead_info_pre where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
     $row = mysql_fetch_assoc($rstr);
	 $cno = $row['sno']; 
	 $add_date_lead = $row['add_date'];
	 $update_date_lead = $row['last_update'];
$custom_field_1=$custom_field_2=$custom_field_3=$custom_field_4=$custom_field_5=$custom_field_6=$custom_field_7=$custom_field_8=$custom_field_9=$custom_field_10='';
$custom_field_val_1=$custom_field_val_2=$custom_field_val_3=$custom_field_val_4=$custom_field_val_5=$custom_field_val_6=$custom_field_val_7=$custom_field_val_8=$custom_field_val_9=$custom_field_val_10='';
        
        $qrycat="select * from add_extra_information where company_id='".$_SESSION['company_id']."' order by col_order asc";
           $rscat = mysql_query($qrycat) or die (mysql_error($db));
           $cat='';
           $ipi=0;
           while($row_cat = mysql_fetch_assoc($rscat))
           { 
               $r_c =$row_cat['col_order'];
               if($r_c==1){ $custom_field_1=$row_cat['field_name']; $custom_field_val_1=$row['extra_col'.$r_c];} 
               if($r_c==2){ $custom_field_2=$row_cat['field_name']; $custom_field_val_2=$row['extra_col'.$r_c];} 
               if($r_c==3){ $custom_field_3=$row_cat['field_name']; $custom_field_val_3=$row['extra_col'.$r_c];} 
               if($r_c==4){ $custom_field_4=$row_cat['field_name']; $custom_field_val_4=$row['extra_col'.$r_c];} 
               if($r_c==5){ $custom_field_5=$row_cat['field_name']; $custom_field_val_5=$row['extra_col'.$r_c];} 
               if($r_c==6){ $custom_field_6=$row_cat['field_name']; $custom_field_val_6=$row['extra_col'.$r_c];} 
               if($r_c==7){ $custom_field_7=$row_cat['field_name']; $custom_field_val_7=$row['extra_col'.$r_c];} 
               if($r_c==8){ $custom_field_8=$row_cat['field_name']; $custom_field_val_8=$row['extra_col'.$r_c];} 
               if($r_c==9){ $custom_field_9=$row_cat['field_name']; $custom_field_val_9=$row['extra_col'.$r_c];} 
               if($r_c==10){ $custom_field_10=$row_cat['field_name']; $custom_field_val_10=$row['extra_col'.$r_c];} 
                if($r_c==11){ $custom_field_11=$row_cat['field_name']; $custom_field_val_11=$row['extra_col'.$r_c];} 
               if($r_c==12){ $custom_field_12=$row_cat['field_name']; $custom_field_val_12=$row['extra_col'.$r_c];} 
               if($r_c==13){ $custom_field_13=$row_cat['field_name']; $custom_field_val_13=$row['extra_col'.$r_c];} 
               if($r_c==14){ $custom_field_14=$row_cat['field_name']; $custom_field_val_14=$row['extra_col'.$r_c];} 
               if($r_c==15){ $custom_field_15=$row_cat['field_name']; $custom_field_val_15=$row['extra_col'.$r_c];} 
               
               
           }

	 ?>

<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Lead ID-<?php echo $clead_id[$cno]; ?> </h4>
                    </div>
                    <div class="modal-body">
                    <table border="1" class="table table-hover">
					<tr>
                        <td style="width: 16%"><b>Tracking ID</b></td>
                        <td style="width: 17%"><?php echo $cno; ?></td>
                        <td style="width: 16%"><b>Lead Status</b></td>
                        <td style="width: 17%"><?php echo $row['status']; ?></td>
                        <td style="width: 16%"><b><?php echo $custom_field_1; ?></b></td>
                        <td style="width: 17%"><?php echo $custom_field_val_1; ?></td>         
                    </tr>
					
					<tr>
                        <td><b>Added By</b></td>
                        <td><?php echo display_usernamebyuserid($row['lead_adder']); ?></td>
                        <td><b>Assigned To</b></td>
                        <td><?php echo display_usernamebyuserid($row['assign_to']); ?></td>                    
                        <td><b><?php echo $custom_field_9; ?></b></td>
                        <td><?php echo $custom_field_val_9; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Contact Person</b></td>
                        <td><?php echo $row['person_name']; ?></td>
                        <td><b>Designation </b></td>
                        <td><?php echo $row['designation']; ?></td>
                        <td><b><?php echo $custom_field_2; ?></b></td>
                        <td><?php echo $custom_field_val_2; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Contact No.</td>
                        <td><?php echo $row['contact']; ?></td>
                        <td><b>Email</b></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><b><?php echo $custom_field_3; ?></b></td>
                        <td><?php echo $custom_field_val_3; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Reporting Date</b></td>
                        <td><?php echo date('d-m-Y',strtotime($row['date'])); ?></td>
                        <td><b>Next Follow Date</b></td>
                        <td><?php echo date('d-m-Y',strtotime($row['next_call'])); ?></td>
                        <td><b><?php echo $custom_field_4; ?></b></td>
                        <td><?php echo $custom_field_val_4; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Category</b></td>
                        <td><?php echo $row['product_s']; ?></td>
                        <td><b>Product/Service</b></td>
                        <td><?php echo $row['product']; ?></td>
                        <td><b><?php echo $custom_field_5; ?></b></td>
                        <td><?php echo $custom_field_val_5; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Lead Source</b></td>
						<?php if(logged_userdata('level') == 'admin'){?>
                        <td><?php echo $row['source']; ?></td>
						<?php }else{?>
						<td><?php echo display_lead_source($row['source']); ?></td>
						<?php }?>
                        <td><b><?php echo $custom_field_6; ?></b></td>
                        <td><?php echo $custom_field_val_6; ?></td>
                        <td><b>Deal Size (<?php echo $curre['currency'];?>)</b></td>
                        <td><?php echo $row['dealsize']; ?></td>
                    </tr>
					<tr>
                        <td><b>Company Name</b></td>
                        <td><?php echo $row['lead_company']; ?></td>
                        <td><b><?php echo $custom_field_7; ?></b></td>
                        <td><?php echo $custom_field_val_7; ?></td>
                        <td><b>State</b></td>
                        <td><?php echo $row['state']; ?></td>
                    </tr>
					
					<tr>
                        <td><b>City</b></td>
                        <td><?php echo $row['city']; ?></td>
                        <td><b>Address</b></td>
                        <td><?php echo $row['address']; ?></td>
                        <td><b><?php echo $custom_field_8; ?></b></td>
                        <td><?php echo $custom_field_val_8; ?></td>
                    </tr>
					
					<tr>
                        <td><b>Remark</b></td>
                        <td colspan="5"><?php echo $row['remark']; ?></td>
						
                    </tr>
					
					<tr>
                        
						<td><b>Lead Add Date</b></td>
                        <td><?php echo $add_date_lead; ?></td>
						<td><b>Lead Last Updated At</b></td>
                        <td><?php echo $update_date_lead ?></td>
                    </tr> 
					
					<tr>
                        <td><b><?php echo $custom_field_9; ?></b></td>
                        <td><?php echo $custom_field_val_9; ?></td>
                        <td><b><?php echo $custom_field_10; ?></b></td>
                        <td><?php echo $custom_field_val_10; ?></td>
                        <td><b><?php echo $custom_field_11; ?></b></td>
                        <td><?php echo $custom_field_val_11; ?></td>
                    </tr>
                    <tr>
                        
                        <td><b><?php echo $custom_field_12; ?></b></td>
                        <td><?php echo $custom_field_val_12; ?></td>
                        <td><b><?php echo $custom_field_13; ?></b></td>
                        <td><?php echo $custom_field_val_13; ?></td>
                        <td><b><?php echo $custom_field_14; ?></b></td>
                        <td><?php echo $custom_field_val_14; ?></td>
                    </tr>
                    <tr>
                        
                        <td><b><?php echo $custom_field_15; ?></b></td>
                        <td><?php echo $custom_field_val_15; ?></td>
                        <td><b>First Call Recording</b></td>
                        <td colspan="3">
                            <audio controls>
                                <source src="<?php echo $row['recording_url']; ?>" type="audio/ogg">
                                <source src="<?php echo $row['recording_url']; ?>" type="audio/mpeg">
                                <source src="<?php echo $row['recording_url']; ?>" type="audio/wav">
                                Your browser does not support the audio element.
                            </audio>
                        </td>
                    </tr>
                   
				</table>
				  
				  
                        
 

	</div>

<?php
}


	 ?>