<!DOCTYPE html>
<?php

include_once 'chklogin.php';
if ($val == 1) {
	
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Add Task Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    include "head.php";
    include "header.php";
    include "sidebar.php";
    include "task_new.php";
	
	$qry_user= "select sno,name,display_username from user where userid='".$_SESSION['user_id']."'";
	$qry_info_u= mysqli_query($db,$qry_user);
	$user_name= mysqli_fetch_assoc($qry_info_u);
    ?>
<style>
@media only screen and (max-width: 900px) {
	.modal {
		top: 120px !important;
	}
}
</style>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="#"><i class="fa fa-pencil"></i>Add New General Task</a></li>
         </ol>
        </section>
        <section class="content-header" style="text-align: center;">
          <h1>Add New General Task </h1>
		  <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
        </section>

        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">                             
                <div class="col-md-8 col-md-offset-2">
                    <form action="add_task.php" method="post" enctype="multipart/form-data" name="add_task" id="add_task">
					<?php 
if (isset($_GET['task_type']) && $_GET['task_type'] == 'sub_task') {

    ?>
    <input type="hidden" name="sub_task" value="Sub-Task">
    <?php

    if (isset($_GET['task_sn'])) {
        ?>
        <input type="hidden" name="task_sn" value="<?php echo htmlspecialchars($_GET['task_sn']); ?>">
        <?php
    }
}
?>

                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Add New General Task</h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                                <?php
                                    //echo "@@2";
                                    $ticket_id = '';
                                    if(isset($_GET['s_id']) && $_GET['s_id']!=""){
                                        $ticket_id = $_GET['s_id'];
                                        $sql = "SELECT * FROM support_tktdetails where tkt_id={$ticket_id} LIMIT 1";
                                        //$result = mysqli_query($db,$sql, $link) or die(mysqli_error());
                                        $result = mysqli_query($db,$sql) or die (mysqli_error($db));                                                                               
                                        $ticket_row = mysqli_fetch_assoc($result);
										
										$cust_id= $ticket_row['cust_id'];
										$qry_cst= "select name from customer where email='$cust_id' and company_id='".$_SESSION['company_id']."'";
										$rowre_cst= mysqli_query($db,$qry_cst);
										$rowcus= mysqli_fetch_assoc($rowre_cst);
										$customer_name= $rowcus['name']; 
                                        ?>
                                        <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
                                        <?php                                                                                                   
                                    }
                                    if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=""){
                                        $ticket_id = $_GET['u_s_id'];
                                        $sql = "SELECT * FROM support_tktdetails where tkt_id={$ticket_id} LIMIT 1";
                                        //$result = mysqli_query($db,$sql, $link) or die(mysqli_error());
                                        $result = mysqli_query($db,$sql) or die (mysqli_error($db));
                                        $ticket_row = mysqli_fetch_assoc($result);
										$cust_id= $ticket_row['cust_id'];
										$qry_cst= "select name from customer where email='$cust_id' and company_id='".$_SESSION['company_id']."'";
										$rowre_cst= mysqli_query($db,$qry_cst);
										$rowcus= mysqli_fetch_assoc($rowre_cst);
										$customer_name= $rowcus['name']; 
                                        ?>
                                        <input type="hidden" name="ticket_user_id" value="<?php echo $ticket_id; ?>">
                                        <?php                                                                                                         
                                    } 
									
									 if(isset($_GET['l_id']) && $_GET['l_id']!=""){
                                        $sales_id = $_GET['l_id'];
                                        
                                        ?>
                                        <input type="hidden" name="tid" value="<?php echo $sales_id; ?>">
                                        
                                        <?php                                                                                                         
                                    } 
									
									if(isset($_GET['o_id']) && $_GET['o_id']!=""){
                                        $order_id = $_GET['o_id'];
                                        
                                        ?>
                                        <input type="hidden" name="ord_id" value="<?php echo $order_id; ?>">
                                        
                                        <?php                                                                                                         
                                    } 
									
                                    if (isset($_SESSION['errors']) && $_SESSION['errors'] != "") {
                                        echo '<div class="col-md-12">';
                                        foreach ($_SESSION['errors'] as $value) {
                                            ?>
                                                <div class="alert alert-danger">
                                                <?php echo $value; ?>
                                                </div>
                                                <?php                                                              
                                        }
                                        unset($_SESSION['errors']); 
                                        echo '</div>';
                                    }
                                    if(isset($_GET['r']) && $_GET['r']!=''){                             
                                      ?>
                                      <input type="hidden" name="redirect_url" value="<?php echo $_GET['r']; ?>">
                                      <?php
                                  }
                                ?>
                                <?php                            
                                if(!empty($ticket_id) && !empty($ticket_row)){
                                    ?>
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline</label>
                                        <input class="form-control no-border-radius" id="input1" placeholder="Task Headline" type="text" name="task" value="Service Task-<?php echo $ticket_row['subject'];?>" readonly>
                                        <input type="hidden" name="ticket_subject" value="Service Task-<?php echo $ticket_row['subject'];?>">
                                      </div>                                           
                                    </div>
                                    <?php                                                                        
                                }else{                  
                                    ?>             
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline</label>
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" name="task" id="input1" >
                                            <!--<span onclick="startSpeechRecognition('input1')"><i class="fa fa-microphone"></i></span>-->

                                        <?php include '../admin/voice_text/voice_typing.php'; ?>

                                      </div>                    
                                    </div>
                                    <?php                                      
                                }?>
                                                                                                          

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Task details</label>
                                      <textarea id="input2" class="form-control editorTextarea" name="content" rows="7" cols="200"></textarea> 
                                      <!--  <textarea id="input2" class="form-control editorTextarea" name="content" rows="4" cols="200"></textarea>-->
                                            
                                            <span onclick="startSpeechRecognition('input2')"><i class="fa fa-microphone"></i></span>

                                    </div>
                                </div>
                                 <div class="col-md-6">
                                    <div class="form-group">
                                      <label class="control-label"> Attachment</label>
                                      <input class="form-control no-border-radius" type="file" accept="image/*" id="fileToUpload1" name="task_file"  autocomplete="off" >
                                     <!-- <span id="addsaurav" class="btn btn-primary" style="margin-top:10px">Upload Drive</span>

            <br><br>
           <input type="text" readonly class="form-control" name="task_file" id="url_drive">-->
                                    </div>
                                </div>
                                 <script>


								   // document.getElementById('addsaurav').addEventListener('click', handleFileSelect, false);

									// function handleFileSelect(evt) {
									  // var file = document.getElementById("fileToUpload1").files[0];   // ****
									  // console.log(file);
									   // const fr = new FileReader();
										// fr.readAsArrayBuffer(file);
										// fr.onload = (f) => {
										  // const url = "https://script.google.com/a/macros/borgerp.com/s/AKfycbwfn0xAjrootie99faF1g2z0uRUydY5DSMLKEp-A_AUuYerL79HklwZmaXqGu5bcOv8/exec"; 
										  // const qs = new URLSearchParams({
											// filename: file.name,
											// mimeType: file.type,
										  // });
										  // fetch(`${url}?${qs}`, {
											// method: "POST",
											// body: JSON.stringify([...new Int8Array(f.target.result)]),
										  // })
											// .then((res) => res.json())
											// .then((responseJson) => console.log(responseJson['fileUrl'])
											  // .then(function(response){ 
									  // return reive").val(data['fileUrl'])
									  
									// }).catch(error => console.error('Error:', error)); 

											// .then(console.log)
											// .catchsponse.json()})
                    // .then(function(data)
                    // {
                    // console.log(data)

                    // $("#url_dr(console.log); 
										// };
									// }                                                                                          
									
									document.getElementById('addsaurav').addEventListener('click', handleFileSelect, false);

function handleFileSelect(evt) { 
  var file = document.getElementById("fileToUpload1").files[0];   
  console.log(file);
    const fr = new FileReader();
  fr.readAsArrayBuffer(file);
  
  fr.onload = (f) => {
    const url = "https://script.google.com/a/macros/borgerp.com/s/AKfycbwfn0xAjrootie99faF1g2z0uRUydY5DSMLKEp-A_AUuYerL79HklwZmaXqGu5bcOv8/exec"; 
    const qs = new URLSearchParams({
      filename: file.name,
      mimeType: file.type,
    });
    
    fetch(`${url}?${qs}`, {
      method: "POST",
      body: JSON.stringify([...new Int8Array(f.target.result)]),
    })
    .then(function(response) { 
      return response.json(); // Return the JSON response
    })
    .then(function(data) {
      console.log(data);
      $("#url_drive").val(data['fileUrl']); // Update the input with the file URL
    })
    .catch(error => console.error('Error:', error)); // Proper error handling
  };
}


								</script>
                                 <div class="col-md-6">                        
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Customer</label>
                                          <select  class="form-control no-border-radius selects2" name="Customer" id="customer" required >
										  <?php 
										  if($customer_name!=''){
											  ?>
											  <option value="<?php echo $customer_name?>"><?php echo $customer_name?></option>
											  <?php
										  }
										  
										  ?>  
										 <option value="<?php echo $_SESSION['company']?>"><?php echo $_SESSION['company']?></option>
                                               <!- <option value="">Select Customer</option>-->
                                            <?php
                                                $qrytra = "select * from customer where company_id='" . $_SESSION['company_id'] . "'  order by name";
                                                $rstr   = mysqli_query($db,$qrytra) or die(mysqli_error($db));
                                                while ($rst = mysqli_fetch_assoc($rstr)) {
                                                    ?>
                                                    <option value="<?php echo $rst['name']; ?>"><?php echo $rst['name']; ?></option>
                                                <?php
                                                }
                                                ?>                         
                                            </select>
                                        </div>                                                                                          
                                  </div>
                                  <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"> Deadline*</label>
                                        <div class="form-group">            
                                             <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" id="today" value="Today" >
                                            Today
                                          </label>

                                          <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" id="asap" value="ASAP" >
                                            ASAP                      
                                          </label>
              
                                          <label>
                                              <input type="radio" onclick="cu_date_h()" name="com_date" id="ongoing" value="Ongoing">
                                            Ongoing
                                          </label>
                                          <label>
                                              <input type="radio" onclick="cu_date()" name="com_date" id="custom_dates" value="Custom Date" checked="">
                                            Custom Date
                                          </label>
                                            <label style="" id="cus_date">&nbsp;&nbsp;&nbsp;
                                                <input class="form-control no-border-radius" type="text" name="com_data" id="com_date" autocomplete="off" placeholder="Custom Date">
                                            </label>
                                        </div>
                                                              
                                    </div>
                                    </div>
									<div class="col-md-12">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Assignee</label>
                                          <!-- <select class="form-control no-border-radius" name="Assignee" >
                                                <option value="">Select Assignee</option>
                                                <?php //echo $assign; ?>
                                          </select> -->
                                          <select id="assignee_select" multiple="multiple" class="form-control no-border-radius" name="Assignee[]" required >
                                             <option value="<?php echo $user_name['sno']; ?>" selected><?= $user_name['display_username']; ?></option>
                                            <?php                       
                                                $qrytra = "select * from user where company_id='" . $_SESSION['company_id'] . "' and user_status='Active' and userid!='" . $_SESSION['user_id'] . "' order by name";
                                                $rstr   = mysqli_query($db,$qrytra) or die(mysqli_error($db));
                                                //$assign='';
                                                while ($rst = mysqli_fetch_assoc($rstr)) {
                                                    ?>
                                                    <option value="<?php echo $rst['sno']; ?>"><?php echo $rst['display_username']; ?></option>
                                                <?php
                                                }                                                      
                                                ?>
                                            </select>
                                        </div>
                                    </div>       
                                     <div class="<?php if($_SESSION['level'] !='user'){ echo "col-md-12"; } else { echo "col-md-12"; } ?>">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Select Category</label>
                                          <select class="form-control no-border-radius selects2" name="category"  id="" required="">
                                                <option value="">Select Category</option>
												
                                            <?php
                                           
                                            $qrytransv="select * from task_category_normalized where company_id='".$_SESSION['company_id']."'";
    $rstransv = mysqli_query($db,$qrytransv) or die (mysqli_error($db));
      while($rowre= mysqli_fetch_assoc($rstransv)){
   
        ?>
		<option value="<?php echo $rowre['category_name']?>"><?php echo $rowre['category_name']?></option>
		<?php
    }
   
    ?>
                                          </select>

                                        </div>                  
                                    </div>
									
									<style>
									
									@media screen and (max-width:700px){
									.plus{
										margin-left:-35px;
									}	
									}                     
									       
									</style>
									
                                    <!--<?php if($_SESSION['level'] !='user'){ ?>
                                    <div class="col-md-1 plus">
                                        <label class="control-label no-border-radius col-md-12">&nbsp;</label>
                                        <span class="btn btn-primary btn-sm" onclick="a_category();"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <?php } ?>-->
                                    
                                <!--</div>-->

                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" id="submitBtn" class="btn btn-primary pull-right">Submit</button>
								
                            </div>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </section>
        <!--END TAB INFO-->
      </div>
	  
      <!-- End : Your page Content -->
    <!--- Category ----------->
    <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">                                    
        <div class="modal-dialog" role="document" >
            <div class="modal-content">
                <div class="modal-body col-md-12">
                    <?php include_once("add_category.php"); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--- Category ----------->
<?php include_once "footer.php";?>


<script>
$(document).ready(function(){
    $("#add_task").submit(function(e){
        var isValid = true; 
        var errorMessage = ""; 

        var taskHeadline = $.trim($("#input1").val());
       // var taskDetails = $.trim($("#editor112").val());
        var customer = $("#customer").val();
        var assignee = $("#assignee_select").val();

      
        if(taskHeadline === "") {
            errorMessage += "❌ Please fill Task Headline.\n";
            isValid = false;
        }

        
        // if(taskDetails === "") {
            // errorMessage += "❌ Please fill Task Details.\n";
            // isValid = false;
        // }

        
        // if(customer === "" || customer === null) {
            // errorMessage += "❌ Please select a Customer.\n";
            // isValid = false;
        // }

        
        if(assignee === null || assignee.length === 0) {
            errorMessage += "❌ Please select at least one Assignee.\n";
            isValid = false;
        }

       
        if(!isValid) {
            alert(errorMessage);
            e.preventDefault();
        }
    });
});

</script>

   <!----------------------- Start : Your page Content ----------------------->
<script type="text/javascript">
    function cu_date(){
        $('#cus_date').show();
    }
    function cu_date_h(){
        $('#cus_date').hide();
    }
    function a_category(){                                    
        $('#categoryModal').modal('show');
    }
    function add_category(){
      var t_category =$('#ad_category').val();
      if(t_category ==''){
         $('#ad_category').focus();
         $('#categoryModal').modal('show');
      }else{
           var dt="category="+t_category+"&c_type=add";
          $.ajax({
             url: 'list_category.php',
             type: 'GET',
             cache: false,
             contentType: false,
             processData: false,
             data: dt,
            success: function(result){
                 $('#category').html(result.cat_msg);
                  $('#categoryModal').modal('hide');
                  $('#ad_category').val('');
             },
             error: function (e){
                 alert(JSON.stringify(e));
             }
         });
      }
    }
    list_category();
    function list_category(){
      //        var t_category =$('#category').val();
     var dt="c_type=list";
     $.ajax({
        url: 'list_category.php',
        type: 'GET',  
        cache: false,
        contentType: false,
        processData: false,
        data: dt,
       success: function(result){
            $('#category').html(result.cat_msg);
        },
        error: function (e){
            alert(JSON.stringify(e));
        }
    });
    }

 </script>
<script>
$(function() {
/*$('#com_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#com_date').datepick();*/
});
</script>
<script type="text/javascript">
$(document).ready(function() {
    $('#editor112').summernote({
        height: 200
    });
});
</script>

<script type="text/javascript" src="<?php echo SITE_URL; ?>js/jquery.validate.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-multiselect.css">
<script src="<?php echo SITE_URL; ?>js/bootstrap-multiselect.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-wysihtml5.css">
<script src="<?php echo SITE_URL; ?>js/wysihtml5-0.3.0.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-wysihtml5.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
                                                                                          
        /*$("#editor1").Editor();*/
        /*$('#editor1').wysihtml5();*/
        
        $('#add_task').validate({
            ignore: "input[type=hidden]",
            rules: {
                task: {
                    required: true,
                },
                content: {
                    required: true,
                },
                com_date: {
                    required: true,
                },
                "Assignee[]": {
                    required: true,
                    // minlength: 1,
                },
            },
            messages :{
                task : {
                    required : 'Please enter task headline'
                },
                content: {
                    required: 'Please enter task details',
                    // minlength: 'Please enter task details minimum 5 characters'
                },
                com_date: {
                    required: 'Please enter task deadline date'
                },
                "Assignee[]": {
                    required: 'Please select atlease one assignee'
                },
            },                                                                                                                                           
            errorElement: "em",
            errorPlacement: function(error, element) {
                error.addClass("help-block");
                if (element.prop("type") === "checkbox") {
                    error.insertAfter(element.parent("label"));
                }else if(element.prop("type") == "select-multiple"){
                    error.insertAfter(element.parent("div"));
                }else if(element.prop("type") == "textarea"){
                    error.insertAfter(element.parent("div"));
                }else {
                    error.insertAfter(element);
                }
            },
            /*highlight: function(element, errorClass, validClass) {
                $(element).parents(".col-md-12").addClass("has-error").removeClass("has-success");
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).parents(".col-md-12").addClass("has-success").removeClass("has-error");
            }*/
        });

        $('#assignee_select').multiselect({
            includeSelectAllOption: true,
            buttonWidth: '100%',
            maxHeight: 160
        });

        $(document).ready(function () {
			 var isCustomChecked = $('#custom_dates').is(':checked');
			// alert(isCustomChecked);
			 if (isCustomChecked) {
    $('#com_date').datetimepicker(); 
    var now = new Date();
    now.setHours(0, 0, 0, 0); 
    $('#com_date').data("DateTimePicker").date(now);
			 }
			 
});


        
    });
	
$('#today').on('change', function () {
    var isCustomCheckedtoday = $(this).is(':checked');
   if(isCustomCheckedtoday){
	  $('#com_date').val('');
   }
  });
  $('#asap').on('change', function () {
    var isCustomCheckedasap = $(this).is(':checked');
   if(isCustomCheckedasap){
	  $('#com_date').val('');
   }
  });
  $('#ongoing').on('change', function () {
    var isCustomCheckedongoing = $(this).is(':checked');
   if(isCustomCheckedongoing){
	  $('#com_date').val('');
   }
  });
</script>

<script>
$(document).ready(function(){

    $("#add_task").on("submit", function(e) {
        // Only disable if validation passes
        if ($(this).valid()) {
            // Use a tiny delay to ensure the form actually submits before disabling button
            setTimeout(function() {
                $("#submitBtn").prop("disabled", true);
            }, 100);
        } else {
            e.preventDefault(); // stop submission if invalid
        }
    });

});
</script>

 

<?php
}
?>