	
	<style>
  
    .ck-editor__branding {
        display: none;
    }
	.ck .ck-powered-by{
		display:none;
	}

</style>
	<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.2/ckeditor5.css">
<?php
    $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = $conn->query($qrycat) or die (mysqli_error($conn));

      $cat='';
      while($rowcat = $rscat->fetch_assoc())
        {
            $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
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
		
		
		
		    $all_country="select * from all_countries order by name";
      $rs_country = mysqli_query($conn, $all_country) or die (mysqli_error($conn));

      $country_name='';
      while($row_country = mysqli_fetch_assoc($rs_country))
        {
            $country_name.='<option value="'.$row_country['name'].'">'.$row_country['name'].'</option>';
        } 
     
    
   
         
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

<div class="box box-primary">
        <div class="box-header">
          <div class="caption pull-left">
            <h4 class="box-title">Add Tickets</h4>
          </div>
          <div class="caption pull-right">
            <span onclick="openTicket()" class="fa fa-times-circle-o fa-2x ticket-cross"></span>
          </div>
        </div>
      <div class="box-body">

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      
        
        <section class="cus-list pad-15">
          <div class="">
            <div class="row">
              <div class="">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                
                
                <form role="form" method="post"  action="support_ticket_open.php?p=1" enctype="multipart/form-data"> 
                <div class="col-md-6">
				          <div class="form-group">
                      <label for="ticket_subject">Subject </label>
                      <input class="form-control" placeholder="Enter Ticket Subject" name="subject" value="" id="ticket_subject" type="text" required>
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
                      <!--<option value="">Select Department</option>-->
                      <?php echo department_list($db,$_SESSION['company_id']); ?>
                      <?php // echo $department; ?>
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
                      <option>Super Prime</option>
                      <option>Prime</option>
                      <option>Regular</option>
                      <option>Associate</option>
                      <!--<option>Very Low</option>-->
                    </select>
                  </div>
                </div>
				
				<div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="country_id" class="control-label">Select Country</label>
                    <select name="country_name" id="country" class="form-control" onchange="getstate(this.value)" required>
                    <option value="">Select Country</option>
					<?php echo $country_name;?>
                    </select>
                  </div>
                </div>
				
				<div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="state_id" class="control-label">Select State</label>
                    <select name="state_name" id="state" class="form-control" required>
                    <option value="">Select State</option>
					
                    </select>
                  </div>
                </div>
				
				<script>
$(document).ready(function() {
    $('#country').change(function() {
        var countryName = $(this).val();
		
        if (countryName) {
            $.ajax({
                url: 'get_states.php',
                type: 'GET',
                data: { country: countryName },
                success: function(response) {
                    $('#state').html(response);
                },
                error: function() {
                    console.error('Failed to fetch states.');
                }
            });
        } else {
            $('#state').html('<option value="">Select State</option>');
        }
    });
});
</script>


                <div class="col-md-12">
                  <div class="form-group no-padding">
                    <label for="ticket_description">Description</label>
                       <textarea name="description" class="form-control" id="description" placeholder="Description" style="height:100px;" required></textarea>
                  </div>
                </div>

                  <?php

                  $qrytransv="select * from add_ticket_information where company_id='".$_SESSION['company_id']."'";

      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv); 
      if($rowre){
//          print_r($rowre);




                                $qrycat =
                                    "select * from add_ticket_information where company_id='" .
                                    $_SESSION["company_id"] .
                                    "' order by col_order asc";
                                ($rscat = mysql_query($qrycat)) or
                                    die(mysql_error($db));
                                $cat = "";
                                $ipi = 0;
                                while ($row_cat = mysql_fetch_assoc($rscat)) {
                                    $ipi++;
                                    if ($row_cat["type"] == "select") {
                                        $df = json_decode(
                                            $row_cat["value"]
                                        ); ?> 
                                    <div class="col-md-6">
                                         <div class="form-group">
                                            <label class="control-label"><?php echo $row_cat[
                                                "field_name"
                                            ]; ?></label>
                                            <select class="form-control no-border-radius" name="col_<?php echo $row_cat["col_order"]; ?>" <?php echo $row_cat["field_r"]; ?> >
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
                                        <textarea style="    height: 34px;" class="form-control no-border-radius" <?php echo $row_cat[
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
                                        <input class="form-control no-border-radius" <?php echo $row_cat[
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
                                ?> 
                            
                              <?php
                            } ?>

            

                <div class="col-md-6"> 
                  <div class="form-group">      
                    <label for="file_upload">Attach File(Max 4KB File):</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" >
                  </div>
                </div>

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
        </section>
      </div>
<!-- End : Your page Content -->
 





   <script type="importmap">
            {
                "imports": {
                    "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.2/ckeditor5.js",
                    "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.2/"
                }
            }
        </script>
       <script type="module">
            import {
                ClassicEditor,
                Essentials,
                Paragraph,
                Bold,
                Italic,
                Font,
				 List
            } from 'ckeditor5';

            ClassicEditor
                .create( document.querySelector( '#description' ), {
                    plugins: [ Essentials, Paragraph, Bold, Italic, Font,List ],
                    toolbar: [
						'undo', 'redo', '|', 'bold', 'italic', '|',
						'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor','|',
            'numberedList', 'bulletedList'
                    ]
                } )
                .then( editor => {
                    window.editor = editor;
                } )
                .catch( error => {
                    console.error( error );
                } );
        </script>
        <!-- A friendly reminder to run on a server, remove this during the integration. -->
        <script>
		        window.onload = function() {
		            if ( window.location.protocol === "file:" ) {
		                alert( "This sample requires an HTTP server. Please serve this file with a web server." );
		            }
		        };
		</script>
        <!-- A friendly reminder to run on a server, remove this during the integration. -->
        <script>
		        window.onload = function() {
		            if ( window.location.protocol === "file:" ) {
		                alert( "This sample requires an HTTP server. Please serve this file with a web server." );
		            }
		        };
		</script>
 