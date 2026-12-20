<?php


include_once('chklogin.php');


if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/Edit User Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	
      
	 if (isset($_POST['update_customer']))
         {
	 
           $query1="update customer set name='".mysql_real_escape_string($_POST['ename'])."',"
                   . " userid='".$_POST['name']."', contact='".mysql_real_escape_string($_POST['phone'])."'"
                   . " ,email='".mysql_real_escape_string($_POST['e_email'])."',"
                   . "gst='".mysql_real_escape_string($_POST['gst_no'])."',"
                   . "tin='".mysql_real_escape_string($_POST['tin_no'])."', "
                   . "address='".mysql_real_escape_string($_POST['address'])."', "
                   . "pan='".mysql_real_escape_string($_POST['pan_no'])."' "
                   . "where sno='".$_GET['sno_id']."' and company='".$_SESSION['company']."'";
           
    
   
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/User Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
    print'<script>alert ("Updated Successfully");</script>'; 
$xyz = 	"customers.php?p=".$_GET['p'];
//echo $xyz;
 echo "<script language=javascript>window.location = '$xyz'</script>";  
      
        
}
/*
$qrymngr="select * from user where company='".$_SESSION['company']."'";
      $rsmngr = mysql_query($qrymngr) or die (mysql_error($db));
      $mngr='';
	  while($rowmngr = mysql_fetch_assoc($rsmngr))
      {
          $mngr.='<option value="'.$rowmngr['name'].'">'.$rowmngr['name'].'</option>';
	  }
*/	  
	  	 
	 $qrytransv="select * from customer where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
       
      


		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
 
   <!-- Content Wrapper. Contains page content -->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="customers.php?p=1"><i class="fa fa-user"></i>User Management</a></li>
            <li class="active">Update Customer</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Customer</h1>
        </section> 
          <section class="user-info">
            <div class="container-fluid">
              <div class="row">
                
                  <!--add user starts here-->
                  <div>
                    <!--add user contact form starts here-->
                    
		<!--  **************************************** ADD USER FORM***************************************************************** -->

                      <div class="col-md-12">
                        <div class="portlet box yellow">
                          <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-user"></i> Update Customer
                            </div>
                          </div>
                          <div class="portlet-body form">			 			  
                          <form class="horizontal-form" action="edit_customer.php?sno_id=<?php echo $_GET['id'];?>&&p=1" id="addUser" method="post">
                            <div class="form-body">
                                <div class="row">
                                    <div class="form-group">
                                    <div class="col-md-4">
                                      <label class="col-md-12 text-left">Company Name</label>
                                        <div class="col-md-12">
                                          <div class="input-group padr20">
                                            <span class="input-group-addon input-circle-left">
                                              <i class="fa fa-building"></i>
                                            </span>
                                              <input  type="text" class="form-control input-circle-right" name="ename" value="<?php echo $rowre['name']; ?>" required>
                                            <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 25px; top: 5px;" id="span_name"></span><!---Alredy exists  ! -->
                                          </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="col-md-12 text-left">Contact Person Name</label>
                                        <div class="col-md-12">
                                          <div class="input-group padr20">
                                            <span class="input-group-addon input-circle-left">
                                            <i class="fa fa-user"></i>
                                            </span>
                                            <input class="form-control input-circle-right" name="name" type="text" value="<?php echo $rowre['userid']; ?>" required>
                                                                            <span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                                          </div>
                                        </div>
                                    </div>

                               
                                  <div class="col-md-4">
                                       <label class="col-md-12 text-left">Mobile No</label>
                                        <div class="col-md-12">
                                          <div class="input-group padr20">
                                            <span class="input-group-addon input-circle-left">
                                            <i class="fa fa-mobile"></i>
                                            </span>
                                            <input class="form-control input-circle-right" name="phone" type="number" pattern="{0-9}" value="<?php echo $rowre['contact']; ?>" min="7000000000" max="9999999999" required>
                                          </div>
                                        </div>
                                  </div>
                                        <div class="clearfix"></div>
                                  <div class="col-md-4">                                   
                                        <label class="col-md-12 text-left">Email Address</label>
                                        <div class="col-md-12">
                                          <div class="input-group padr20">
                                            <span class="input-group-addon input-circle-left">
                                            <i class="fa fa-envelope"></i>
                                            </span>
                                              <input class="form-control input-circle-right" name="e_email" type="email" value="<?php echo $rowre['email']; ?>" required>
                                            <span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                                          </div>
                                        </div>
                                  </div>
                              
                                  <div class="col-md-4">
                                       <label class="col-md-12 text-left">GSTIN No</label>
                                        <div class="col-md-12">
                                          <div class="input-group padr20">
                                            <span class="input-group-addon input-circle-left">
                                            <i class="fa fa-shield"></i>
                                            </span>
                                              <input class="form-control input-circle-right" type="text" name="gst_no" value="<?php echo $rowre['gst']; ?>" placeholder="GSTIN No" required>
                                          </div>
                                        </div>
                                  </div>
                                  <div class="col-md-4">
                                       <label class="col-md-12 text-left">PAN No</label>
                                        <div class="col-md-12">
                                          <div class="input-group padr20">
                                            <span class="input-group-addon input-circle-left">
                                            <i class="fa fa-shield"></i>
                                            </span>
                                              <input class="form-control input-circle-right" type="text" name="pan_no" value="<?php echo $rowre['pan']; ?>" placeholder="PAN No" required>
                                          </div>
                                        </div>
                                  </div>

                               <div class="clearfix"></div>
                                    <div class="col-md-4">
                                        <label class="col-md-12 text-left">State Code</label>
                                         <div class="col-md-12">
                                           <div class="input-group padr20">
                                             <span class="input-group-addon input-circle-left">
                                             <i class="fa fa-shield"></i>
                                             </span>
                                            <input class="form-control input-circle-right" type="text" name="tin_no" value="<?php echo $rowre['tin']; ?>" placeholder="State Code" required>
                                           </div>
                                         </div>
                                   </div>
                                    <div class="col-md-4">
                                        <label class="col-md-12 text-left">Billing Address</label>
                                         <div class="col-md-12">
                                           <div class="input-group padr20">
                                             <span class="input-group-addon input-circle-left">
                                             <i class="fa fa-home"></i>
                                             </span>
                                            <input class="form-control input-circle-right" type="text" name="address" value="<?php echo $rowre['address']; ?>" required>
                                           </div>
                                         </div>
                                   </div>
                               <div class="clearfix"></div>
                                    <?php
                                    $qry_cust="select * from customer_setup where company_id='".$_SESSION['company_id']."'";
                                    $rst_cust = mysql_query($qry_cust, $db) or die (mysql_error($db));
                                    $row_cust = mysql_fetch_assoc($rst_cust); 
                                      if($row_cust['setup_custom'] =='Activate'){ 
                                          if($row_cust['dob_set'] =='Yes'){ 
                                        ?>
                                        <div class="col-md-4">
                                            <label class="col-md-12 text-left">DOB</label>
                                             <div class="col-md-12">
                                               <div class="input-group padr20">
                                                 <span class="input-group-addon input-circle-left">
                                                 <i class="fa fa-calendar"></i>
                                                 </span>
                                                <input class="form-control input-circle-right" type="text" id="c_dob" name="c_dob" value="<?php echo $rowre['c_dob']; ?>" required>
                                               </div>
                                             </div>
                                       </div>
                                        <?php
                                          }
                                           if($row_cust['dom_set'] =='Yes'){ 
                                        ?>
                                        <div class="col-md-4">
                                            <label class="col-md-12 text-left">DOM</label>
                                             <div class="col-md-12">
                                               <div class="input-group padr20">
                                                 <span class="input-group-addon input-circle-left">
                                                 <i class="fa fa-calendar"></i>
                                                 </span>
                                                <input class="form-control input-circle-right" type="text" id="c_dom" name="c_dom" value="<?php echo $rowre['c_dom']; ?>" required>
                                               </div>
                                             </div>
                                       </div>
                                        <?php
                                          }
                                           if($row_cust['other_info'] =='Yes'){ 
                                                $qrycat="select * from customer_extra_info where company_id='".$_SESSION['company_id']."' order by col_order asc";
                                $rscat = mysql_query($qrycat) or die (mysql_error($db));
                                $cat='';
                                $ipi=2;
                                while($row_cat = mysql_fetch_assoc($rscat))
                                { $ipi++;
                                    if($row_cat['type'] == 'select'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                               <div class="col-md-4">
                                            <label class="col-md-12 text-left"><?php echo $row_cat['field_name'];?></label>
                                             <div class="col-md-12">
                                               <div class="input-group padr20">
                                                 <span class="input-group-addon input-circle-left">
                                                 <i class="fa fa-bar-chart"></i>
                                                 </span>
                                                    <select class="form-control no-border-radius" name="col_<?php echo $row_cat['col_order'];?>"  >
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    echo "<option value='$re'>$re</option>";
//                                                        echo $re;
                                                    }
                                                    ?>
                                              </select>
                                               </div>
                                             </div>
                                       </div>
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                            <select class="form-control no-border-radius" name="col_<?php echo $row_cat['col_order'];?>"  >
                                                <option value="">Select <?php echo $row_cat['field_name'];?></option>
                                                <?php  foreach($df as $re)
                                                    {
                                                    echo "<option value='$re'>$re</option>";
//                                                        echo $re;
                                                    }
                                                    ?>
                                              </select>
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'radio'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="radio" name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>      
                                    <?php
                                    }elseif($row_cat['type'] == 'checkbox'){
                                        $df =  json_decode($row_cat['value']);
                                          ?> 
                                    <div class="col-md-4">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                             <div class="checkbox">
                                                  <?php  foreach($df as $re)
                                                    {
                                                      echo ' <label>
                                                    <input type="checkbox" name="col_'.$row_cat['col_order'].'"  value="'.$re.'">
                                                  '.$re.'
                                                </label>';
                                                    }
                                                    ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>     
                                    <?php
                                    }elseif($row_cat['type'] == 'textarea'){
                                          ?> 
                                <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <textarea class="form-control no-border-radius"  name="col_<?php echo $row_cat['col_order'];?>" ><?php echo $row_cat['value'];?></textarea>
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    else{
                                 ?> 
                                <div class="col-md-4">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat['field_name'];?></label>
                                        <input class="form-control no-border-radius" type="<?php echo $row_cat['type'];?>" name="col_<?php echo $row_cat['col_order'];?>"  autocomplete="off" value="<?php echo $row_cat['value'];?>" placeholder="<?php echo $row_cat['field_name'];?>">
                                      </div>
                                  </div>     
                                <?php
                                    }
                                    if($ipi%3==0){
                                        echo ' <div class="clearfix"></div>';
                                    }
                                }
                                          }
                                      }
                                    ?>
                                </div>
                                </div>
                            </div>
                            <div class="form-actions left">                               
                              <button class="btn blue" type="submit" name="update_customer">Update customer</button>
                            </div>
                          </form>
	
                          </div>
                        </div>
                      </div>




                          
                    <!--add user contact form starts here-->
                  </div>
                
              </div>
            </div>
          </section>
        <!--ends section here---->
      </div>
      
<!----------------------- End : Your page Content ----------------------->
		<?php include_once("footer.php");
	}
 ?>
 <script>
$(function() {
$('#c_dob').datepick({dateFormat: 'dd-mm-yyyy'});
$('#c_dom').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#c_dob').datepick();
	$('#c_dom').datepick();
});