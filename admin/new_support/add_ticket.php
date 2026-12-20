
<?php
include_once('chklogin.php'); 

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
if (!has_permissions('SD_1')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
	
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Help Desk Management/Add New Ticket Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		 function ticket_form_permission($lead_permissionss, $type = 'field'){
    $db = $GLOBALS['db'];
    $querys = "SELECT * FROM custom_ticket_form WHERE userid = '" . $_SESSION['user_id'] . "' and company_id='" . $_SESSION['company_id'] . "'";
    $rs_selects = mysqli_query($db,$querys) or die(mysqli_error($db));

    $rows = mysqli_fetch_assoc($rs_selects);

    if(!empty($rows)){
        $f_per = explode(',',$rows['field_per']);  // for field visibility
        $e_per = explode(',',$rows['edit_per']);   // for field editability
    } else {
        $query = "SELECT * FROM custom_ticket_form WHERE userid = '0'";
        $rs_select = mysqli_query($db,$query) or die(mysqli_error($db));
        $row = mysqli_fetch_assoc($rs_select);
       if (!empty($row)) {
            $f_per = explode(',', $row['field_per']);
            $e_per = explode(',', $row['edit_per']);
        } else {
            // If no default is found, assume all fields are visible/editable
            $f_per = [];
            $e_per = [];
        }
    }

    if ($type == 'field') {
        return empty($f_per) || in_array($lead_permissionss, $f_per) || ($_SESSION['level'] == 'admin') || ($_SESSION['level'] == 'admin_right');
    }
    elseif ($type == 'edit') {
        return empty($e_per) || in_array($lead_permissionss, $e_per) || ($_SESSION['level'] == 'admin') || ($_SESSION['level'] == 'admin_right');
    }

    return false;
}




    $cat='';
		 //$qrycat="select * from pr_category where company='".$_SESSION['company']."'";
		 $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
            $rscat = mysqli_query($db,$qrycat) or die (mysqli_error($db));
           
            while($rowcat = mysqli_fetch_assoc($rscat))
                    {
              $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
            }
			
                  //$qrycat="select distinct(category) from products where company='".$_SESSION['company']."'";
				$qrycat="select distinct(category) from products where company='".$_SESSION['company']."' order by category";
		   $rscat = mysqli_query($db,$qrycat) or die (mysqli_error($db));
            
            while($rowcat = mysqli_fetch_assoc($rscat))
                    {
              $cat.='<option value="'.$rowcat['category'].'">'.$rowcat['category'].'</option>';
            }
    
    $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      $cus='';
      while($rst = mysqli_fetch_assoc($rstr))                
        {
            $cus.='<option value="'.$rst['email'].'">'.$rst['name'].' ('.$rst['contact'].') </option>';
        }
      
    $qry_department="select DISTINCT department from user where (level='user' or level='admin_right') and company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
        {
            $department.='<option value="'.$row_department['department'].'">'.$row_department['department'].'</option>';
        }     


/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		
  ?>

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
                document.getElementById("service").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","get_category.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<style>
			.fa.fa-microphone{
					font-size: 27px;
					float: inline-end;
					bottom: 30px;
					right: 20px;
					position: relative;
					cursor: pointer;
					margin-bottom: -50px;
			}
			@media screen and (max-width:1024px){
				.ticket-formm{
					padding:0;
					margin-top:10px;
				}
			}
		</style>
		
		<style>
 .cross-buttonnn{
	 display:none;
 }
 @media only screen and (max-width:768px){
 .cross-buttonnn{
	 display:inline-block;
 
    color: #fb6c6c;
    font-size: 15px;
	margin-top:0px;
   
	float:right;
 }
 .cross-buttonnn:hover{
	 color:red;
 }
 }
 </style>
<section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12 ticket-formm">
                  <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Add New Ticket</h4>
                      </div>
					  <div style="float:right">
                      <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
                    </div>
                    </div>
                  <div class="box-body">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                
                
                <form role="form" method="post"  action="support_ticket_open.php?p=1" enctype="multipart/form-data"> 
                <div class="col-md-6">
				          <div class="form-group">
                      <label for="ticket_subject">Subject </label>
                      <input class="form-control" placeholder="Enter Ticket Subject" name="subject" value="" id="output" type="text" required>                         
						<span onclick="startSpeechRecognition('output')"><i class="fa fa-microphone"></i></span>
						<?php include_once '../voice_text/voice_typing.php'; ?>
                  </div>
				  
                </div>
 
                <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Customer Name</label>
                    
                    <select name="cust_id" class="form-control" required>
                      <option value="">Select Customer Name/Contact</option>
                      <?php echo $cus; ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Department</label>
                    <select name="department" class="form-control" required>
					 <option value="">Select Department</option>
                       <?= display_department(
        $_SESSION['company_id']
    ); ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Select Category</label>
                    <select name="category" id="category" class="form-control" onchange="showCategory(this.value)" required>
                      <option value="">Select Category</option>
                      <?php echo $cat; ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Select Product/Service</label>
                    <select name="service" id="service" class="form-control" required>
                    <option value="">Select Product / Service</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Select Priority Level</label>
                    <select name="p_level" class="form-control" required>
                      <option value="">Select Priority Level</option>
                      <?php echo display_priority($_SESSION['company_id'])?>
                    </select>
                  </div>
                </div>



                  <?php

                  $qrytransv="select * from add_ticket_information where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
      $rowre = mysqli_fetch_assoc($rstransv); 
      if($rowre){
//          print_r($rowre);




                                $qrycat =
                                    "select * from add_ticket_information where company_id='" .
                                    $_SESSION["company_id"] .
                                    "' order by col_order asc";
                                ($rscat = mysqli_query($db,$qrycat)) or
                                    die(mysqli_error($db));
                                $cat = "";
                                $ipi = 0;
								$edt=0;
                                while ($row_cat = mysqli_fetch_assoc($rscat)) {
                                    $ipi++;
									$edt++;
									
									if(ticket_form_permission('edt_'.$edt)){
                                    if ($row_cat["type"] == "select") {
                                        $df = json_decode(
                                            $row_cat["value"]
                                        ); ?> 
											
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat[
                                                "field_name"
                                            ]; ?></label>
                                            <select class="form-control no-border-radius" <?php echo ticket_form_permission('eet_'.$edt, 'edit') ? '' : 'disabled'; ?> name="col_<?php echo $row_cat["col_order"]; ?>" <?php echo $row_cat["field_r"]; ?> >
                                                <option value="">Select <?php echo $row_cat[                            
                                                    "field_name"
                                                ]; ?></option>
                                                <?php foreach ($df as $re) {
                                                    echo "<option value='$re'>$re</option>";
                                                    //                                                        echo $re;
                                                } ?>
                                              </select>
                                          </div>
                                      </div>     
                                    <?php
                                    } elseif ($row_cat["type"] == "radio") {
                                        $df = json_decode(
                                            $row_cat["value"]
                                        ); ?> 
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat[
                                                "field_name"
                                            ]; ?></label>
                                             <div class="checkbox">
                                                  <?php foreach ($df as $re) {
                                                      echo ' <label>
                                                    <input type="radio" name="col_' .
                                                          $row_cat[
                                                              "col_order"
                                                          ] .
                                                          '"  value="' .
                                                          $re .
                                                          '">
                                                  ' .
                                                          $re .
                                                          '
                                                </label>';
                                                  } ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>      
                                    <?php
                                    } elseif ($row_cat["type"] == "checkbox") {
                                        $df = json_decode(
                                            $row_cat["value"]
                                        ); ?> 
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat[
                                                "field_name"
                                            ]; ?></label>
                                             <div class="checkbox">
                                                  <?php foreach ($df as $re) {
                                                      echo ' <label>
                                                    <input type="checkbox" name="col_' .
                                                          $row_cat[
                                                              "col_order"
                                                          ] .
                                                          '"  value="' .
                                                          $re .
                                                          '">
                                                  ' .
                                                          $re .
                                                          '
                                                </label>';
                                                  } ?>
                                               
                                              </div>
                                           
                                          </div>
                                      </div>     
                                    <?php
                                    } elseif (
                                        $row_cat["type"] == "textarea"
                                    ) { ?>                                                          
                                <div class="col-md-6">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat[
                                            "field_name"
                                        ]; ?></label>
                                        <textarea style="height: 34px;" class="form-control no-border-radius" <?php echo ticket_form_permission('eet_'.$edt, 'edit') ? '' : 'readonly'; ?> <?php echo $row_cat[
                                            "field_r"
                                        ]; ?>  name="col_<?php echo $row_cat["col_order"]; ?>" ><?php echo $row_cat["value"]; ?></textarea>
                                      </div>
                                  </div>     
                                <?php } else { ?> 
                                <div class="col-md-6">
                                     <div class="form-group">
                                        <label class="control-label"><?php echo $row_cat[
                                            "field_name"
                                        ]; ?></label>
                                        <input class="form-control no-border-radius" <?php echo ticket_form_permission('eet_'.$edt, 'edit') ? '' : 'readonly'; ?>  <?php echo $row_cat[
                                            "field_r"
                                        ]; ?> type="<?php echo $row_cat[
     "type"
 ]; ?>" name="col_<?php echo $row_cat[
    "col_order"
]; ?>"  autocomplete="off" value="<?php echo $row_cat[
    "value"
]; ?>" placeholder="<?php echo $row_cat["field_name"]; ?>">
                                      </div>
                                  </div>     
                                <?php }
                                    if ($ipi % 4 == 0) {
                                        //                                        echo ' <div class="clearfix"></div>';
                                    }
									}    
								}  
                                ?> 
                            
                              <?php
                            } ?>

   <div class="col-md-6">
                        <div class="form-group">
                          <label>Select Templates</label>
                              <select name="template" class="form-control" onchange="selectTemplate(this.value)">
                                  <option value="">Select Template</option>
                                  <?php
								
                                  $qrytrans="select * from tbl_sev_template WHERE company_id = '".$_SESSION['company_id']."' order by id DESC";
                                  $rstrans = mysqli_query($db, $qrytrans) or die (mysqli_error($conn));
                                  while ($rowT = mysqli_fetch_array($rstrans))
                                  {
                                  ?>
                                  <option value="<?=$rowT['id'];?>"><?=$rowT['name'];?></option>
                                  <?php } ?>
                              </select>
                          </div>
                      </div> 
					  
                <div class="col-md-12">
                  <div class="form-group no-padding">
                    <label for="ticket_description">Description</label>
                       <textarea name="description" id="summernote" class="form-control" placeholder="Description" style="height:100px;" required></textarea>
                  </div>
                </div>

                <div class="col-md-6"> 
                  <div class="form-group">      
                    <label for="file_upload">Attach File: <span style="font-size:11px">(Only JPG,JPEG,PNG,webp Image less than 1 MB)</span></label>
                    <input type="file" accept="image/*" name="fileToUpload" id="fileToUpload" >
                  </div>
                </div>
				
				 <script>
		   document.getElementById('fileToUpload').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    const maxSize = 1 * 1024 * 1024;
    if (!allowedTypes.includes(file.type)) {
        alert('Invalid file type. Only jpg, jpeg, png, WEBP are allowed.');
        this.value = '';
        return;
    }
	
    if (file.size > maxSize) {
        alert('File is too large. Maximum allowed size is 1MB.');
        this.value = '';
        return;
    }
});
		   </script>

                <div class="col-md-6">
				          <div class="form-actions right" style="text-align:right;">
                    <label class="col-md-12"></label>
                    <input class="btn btn-primary no-border-radius" value="Create" type="submit" name="submit">
                    <button type="reset" class="btn default no-border-radius">Reset</button>
                 </div> 
				          <br>
                </div>
				
              </div>
            </div>
            </form>
                <!--END SAMPLE TABLE PORTLET-->
             
          </div>
                </div>
          </div>
        </section>  
      </div>
<!-- End : Your page Content -->
 
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <script>
function selectTemplate(temp_id) {
    if (temp_id !== "") {
        $.ajax({
            url: 'get_tempdata.php',
            type: 'GET',
            data: { temp_id: temp_id },
            success: function(response) {
                $('#summernote').summernote('code', response); 
            }
        });
    }
}

</script>

  <!-- <script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
 <script>
  CKEDITOR.replace('description', {
    
      extraPlugins: 'colorbutton',
      colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16, FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF, 008080,0000FF,000080,FF00FF,800080',
      colorButton_enableAutomatic: true 
    });  </script>-->
 