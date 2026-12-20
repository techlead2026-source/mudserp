<!DOCTYPE html>
<?php
include_once 'chklogin.php';
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Add Task Management/Add Event Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);




      if (isset($_POST['submit'])) {
        # code...

        // print_r($_POST);
        $assign = $_POST['Assignee'];
        $assign = implode(",", $assign);


        $from_date = $_POST['from_date'];
        $from_date = new DateTime($from_date);

        $from_date =  $from_date->format('Y-m-d H:i:s');

        $to_date = $_POST['to_date'];
        $to_date = new DateTime($to_date);
        $to_date =  $to_date->format('Y-m-d H:i:s');


           $query = "INSERT INTO tbl_events set company_id = '".$_SESSION['company_id']."', company = '".$_SESSION['company']."'  , assign_by = '".$assign."' , from_date = '".$from_date."' , to_date = '".$to_date."' , title = '".$_POST['task']."'  , customer_id = '".$_POST['Customer']."' , content = '".$_POST['content']."' , added_by = '".$_SESSION['user_id']."' ";

         ($rstrans = mysqli_query($conn,$query)) or
                        die(mysqli_error($conn));    

                       // $emp_code = $_POST['Assignee'];
                      //  echo $emp_code;
            // if (!empty($emp_code)) {
                // foreach ($emp_code as $key => $value) {
                    // $qrytrans111111 =
                        // "Select access_token,refresh_token from `google_token` where userid = '" .
                        // $value .
                        // "'  ";
                    // ($rstr11111111 = mysqli_query($conn,$qrytrans111111)) or
                        // die(mysqli_error($conn));
                    // $rowtrans11111 = mysqli_fetch_assoc($rstr11111111);

                    // if ($rowtrans11111) {

                        // $url = "http://wasms2.leadofy.com/google/add_events.php";
                        // $postData = [
                            // "id" => $value,
                            // "summary" =>$_POST['task'],
                            // "description" => '',
                            // "start" => $from_date,
                            // "end" => $to_date,
                        // ];

                        // $curl = curl_init();

                        // curl_setopt_array($curl, array(
                          // CURLOPT_URL => 'http://wasms2.leadofy.com/google/add_events.php',
                          // CURLOPT_RETURNTRANSFER => true,
                          // CURLOPT_ENCODING => '',
                          // CURLOPT_MAXREDIRS => 10,
                          // CURLOPT_TIMEOUT => 0,
                          // CURLOPT_FOLLOWLOCATION => true,
                          // CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                          // CURLOPT_CUSTOMREQUEST => 'POST',
                          // CURLOPT_POSTFIELDS => array( 
                                                    // "id" => $value,
                                                    // "summary" =>$_POST['task'],
                                                    // "description" => '',
                                                    // "start" => $from_date,
                                                    // "end" => $to_date,
                                                // ),
                          // CURLOPT_HTTPHEADER => array(
                            // 'Cookie: PHPSESSID=9ioj12ehstdd0gd2qohpepno7r'
                          // ),
                        // ));

                        // $response = curl_exec($curl);

                        

                       
                    // }
                // }
            // }

            // die;
			visited($_SERVER['REMOTE_ADDR'], 'Added:Task Management/Added Event ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
            echo "<script>alert('Event is added successfully');" .
                "window.location='all_event.php?p=1';" .
                "</script>";
                
      }



    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");       /*----------*/
    /*-------------*/   include_once("header.php");     /*----------*/
    /*-------------*/   include_once("sidebar.php");    /*----------*/
    //==============================================================// 


    ?>
	
	<style>
	.content-header{
			text-align:center;
			margin-top:-30px;
		}
		
	@media screen and (max-width:700px){
		.content-header{
			margin-top:15px;
			text-align:left;
		}
	}
	</style>

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="#"><i class="fa fa-pencil"></i>Add New Event </a></li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add New Event </h1>
		  <a class="btn btn-danger close-buttonnn1" href="#" onclick="closeref()" style=""><?= BACK_BUTTON?></a>
        </section>

        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form action="add_events.php" method="post" enctype="multipart/form-data" name="add_task" >
                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Add New Event </h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                                <?php
                                  
                                       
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
                                   ?>
                               
                                  
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Event Headline</label>
                                        <input class="form-control no-border-radius" placeholder="Event Headline" type="text" name="task" >
                                      </div>
                                    </div>
                                   
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Event details</label>
										                                        
                                        <textarea id="editor112" class="form-control" name="content" rows="4" cols="200"></textarea>
                                    </div>
                                </div>

                             
                                 <div class="col-md-6">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Customer</label>
                                          <select  class="form-control no-border-radius selects2" name="Customer" required >
                                                <option>Select Customer</option>
                                            <?php
                                                $qrytra = "select * from customer where company_id='" . $_SESSION['company_id'] . "'  order by name";
                                                $rstr   = mysqli_query($conn,$qrytra) or die(mysqli_error($conn));
                                                while ($rst = mysqli_fetch_assoc($rstr)) {
                                                    ?>
                                                    <option value="<?php echo $rst['name']; ?>"><?php echo $rst['name']; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                  </div>


                                  <div class="col-md-3">
                                         <label class="control-label no-border-radius">From Date</label>

                                      <input type="" class="form-control" id="com_date" name="from_date">
                                  </div>
                                  <div class="col-md-3">
                                    <label class="control-label no-border-radius">To Date</label>
                                      <input type="" class="form-control" id="com_date1" name="to_date">
                                  </div>


                                  <div class="col-md-12">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Assignee</label>
                                          <!-- <select class="form-control no-border-radius" name="Assignee" >
                                                <option value="">Select Assignee</option>
                                                <?php //echo $assign; ?>
                                          </select> -->
                                          <select id="assignee_select" multiple="multiple" class="form-control no-border-radius" name="Assignee[]" required >
                                                <!-- <option value="">Please select at least one option</option> -->
                                            <?php
                                                $qrytra = "select * from user where company_id='" . $_SESSION['company_id'] . "' and user_status='Active' order by name";
                                                $rstr   = mysqli_query($conn,$qrytra) or die(mysqli_error($conn));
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
                                   
                                    
                                <!--</div>-->

                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add New Event </button>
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


 </script>
<script>
$(function() {
// $('#com_date').datepick({dateFormat: 'yyyy-mm-dd'});
// $('#com_date').datepick();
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
                    required: false,
                },
                content: {
                    required: false,
                },
                com_date: {
                    required: false,
                },
                "Assignee[]": {
                    required: false,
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
            maxHeight: 100
        });

        $("#com_date").datetimepicker();
        $("#com_date1").datetimepicker();

        
    });
</script>
<?php
}
?>