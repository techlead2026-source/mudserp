<!DOCTYPE html>
<?php
include_once 'chklogin.php';
if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Add Task Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /*-------------*/include_once "head.php"; /*----------*/
    /*-------------*/include_once "header.php"; /*----------*/
    /*-------------*/include_once "sidebar.php"; /*----------*/
    //==============================================================//

    include_once "task.php";
    ?>

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="#"><i class="fa fa-pencil"></i>Add New General Task</a></li>
         </ol>
        </section>
        <section class="content-header" style="text-align: center;">
          <h1>Add New General Task</h1>
        </section>

        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form action="add_task1.php" method="post" enctype="multipart/form-data" name="add_task" id="add_task">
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
                                        //$result = mysqli_query($sql, $link) or die(mysqli_error());
                                        $result = mysqli_query($sql) or die (mysqli_error($db));
                                        $ticket_row = mysqli_fetch_assoc($result);
                                        ?>
                                        <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
                                        <?php
                                    }
                                    if(isset($_GET['u_s_id']) && $_GET['u_s_id']!=""){
                                        $ticket_id = $_GET['u_s_id'];
                                        $sql = "SELECT * FROM support_tktdetails where tkt_id={$ticket_id} LIMIT 1";
                                        //$result = mysqli_query($sql, $link) or die(mysqli_error());
                                        $result = mysqli_query($sql) or die (mysqli_error($db));
                                        $ticket_row = mysqli_fetch_assoc($result);
                                        ?>
                                        <input type="hidden" name="ticket_user_id" value="<?php echo $ticket_id; ?>">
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
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" name="task" value="Service Task-<?php echo $ticket_row['subject'];?>" readonly>
                                        <input type="hidden" name="ticket_subject" value="Service Task-<?php echo $ticket_row['subject'];?>">
                                      </div>
                                    </div>
                                    <?php
                                }else{
                                    ?>
                                    <div class="col-md-12">
                                      <div class="form-group">
                                        <label class="control-label">Task Headline</label>
                                        <input class="form-control no-border-radius" placeholder="Task Headline" type="text" name="task" >
                                      </div>
                                    </div>
                                    <?php
                                }?>
                                
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Task details</label>
                                        <textarea id="editor1" class="form-control" name="content" rows="4" cols="200"></textarea>
                                    </div>
                                </div>
                                 <div class="col-md-12">
                                    <div class="form-group">
                                      <label class="control-label"> Attachment</label>
                                      <input class="form-control no-border-radius" type="file" name="task_file"  autocomplete="off" >
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"> Deadline*</label>
                                        <div class="form-group">
                                             <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="Today" >
                                            Today
                                          </label>

                                          <label>
                                            <input type="radio" onclick="cu_date_h()" name="com_date" value="ASAP" >
                                            ASAP
                                          </label>

                                          <label>
                                              <input type="radio" onclick="cu_date_h()" name="com_date" value="Ongoing" checked="" >
                                            Ongoing
                                          </label>
                                          <label>
                                              <input type="radio" onclick="cu_date()" name="com_date" value="Custom Date" >
                                            Custom Date
                                          </label>
                                            <label style="display: none" id="cus_date">&nbsp;&nbsp;&nbsp;
                                                <input class="form-control no-border-radius" type="text" name="com_data" id="com_date" autocomplete="off" placeholder="Custom Date">
                                            </label>
                                        </div>

                                    </div>
                                    </div>
                                     <div class="<?php if($_SESSION['level'] !='user'){ echo "col-md-11"; } else { echo "col-md-12"; } ?>">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Select Category</label>
                                          <select class="form-control no-border-radius" name="category"  id="category" required="">
                                                <option value="">Select Category</option>
                                          </select>

                                        </div>
                                    </div>
                                    <?php if($_SESSION['level'] !='user'){ ?>
                                    <div class="col-md-1">
                                        <label class="control-label no-border-radius col-md-12">&nbsp;</label>
                                        <span class="btn btn-primary btn-sm" onclick="a_category();"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <?php } ?>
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
                                                $rstr   = mysqli_query($qrytra) or die(mysqli_error($db));
                                                //$assign='';
                                                while ($rst = mysqli_fetch_assoc($rstr)) {
                                                    ?>
                                                    <option value="<?php echo $rst['sno']; ?>"><?php echo $rst['name']; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                <!--</div>-->

                            </div>
                            <!-- /.box-body -->
                          
                                





                                      <div class="container-fluid">
                                  
                                      <div class="row">
                                      <div class="col-xs-12 col-lg-12 col-md-12">
                                       
                                          <div class="portlet-body form">

                                              
                   
                
                                   
                                         <div class="col-md-12">
                                            
                                        <?php $dat='';
                                        ?>
                                        <div class="form-group col-md-12">
                                            <table id="custom-field-value" class="table table-striped table-bordered table-hover" style="display: <?php echo $dat;?>">
                                            <thead>
                                              <tr>
                                                <td class="text-left"><b>Sub Task</b></td>
                                                <td></td>
                                              </tr>
                                            </thead>
                                            <tbody>
                                                
                          
                        
                                    <tr id="custom"> 
                                        
                                        <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="text" name="custom[]" value="" class="form-control" maxlength="20">
                                          </div> 

                                        </td>
                                         <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="date" name="custom[]" value="" class="form-control" maxlength="20">
                                          </div> 
                                          
                                        </td>
                                          <td class="text-left" style="">    
                                          <div class="input-group1"> 
                                                <input type="time" name="custom[]" value="" class="form-control" maxlength="20">
                                          </div> 
                                          
                                        </td>
                                        <td class="text-left">
                                            <button type="button" onclick="$('#custom<?php echo $upo;?>').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button>
                                        </td>
                                   </tr>
                        
                        </tbody>
                        <tfoot>
                          <tr>
                            
                            <td class="text-left"><button type="button" onclick="addCustomFieldValue();"  data-toggle="tooltip" title="Add Custom Field" class="btn btn-primary"><i class="fa fa-plus-circle"></i></button></td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                   
                    
                
                            
                              
        
      </div>

  </div>
  <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add New General Task</button>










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
     function a_category1(){
        $('#categoryModal1').modal('show');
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
    /*$('#editor1').summernote({
        height: 200
    });*/
});
</script>
<script type="text/javascript" src="<?php echo SITE_URL; ?>js/jquery.validate.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-multiselect.css">
<script src="<?php echo SITE_URL; ?>js/bootstrap-multiselect.js"></script>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-wysihtml5.css">
<script src="<?php echo SITE_URL; ?>js/wysihtml5-0.3.0.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-wysihtml5.js"></script><script type="text/javascript">
    

var custom_field_value_row = 100; 

function addCustomFieldValue() {
  html  = '<tr id="custom' + custom_field_value_row + '">'; 
    html += '  <td class="text-left" style="">';
    html += '    <div class="input-group1">';
  html += '     <input type="text" name="custom[]" value="" placeholder="Category" class="form-control" maxlength="20" />';
    html += '    </div>';
    html += '  </td>';

      html += '  <td class="text-left" style="">';
    html += '    <div class="input-group1">';
  html += '     <input type="date" name="custom[]" value="" placeholder="Category" class="form-control" maxlength="20" />';
    html += '    </div>';
    html += '  </td>';



      html += '  <td class="text-left" style="">';
    html += '    <div class="input-group1">';
  html += '     <input type="time" name="custom[]" value="" placeholder="Category" class="form-control" maxlength="20" />';
    html += '    </div>';
    html += '  </td>';



  html += '  <td class="text-left"><button type="button" onclick="$(\'#custom' + custom_field_value_row + '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger"><i class="fa fa-minus-circle"></i></button></td>';
  html += '</tr>';  
  
  $('#custom-field-value tbody').append(html);
  
  custom_field_value_row++;
}
</script>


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
            maxHeight: 100
        });

        $("#com_date").datetimepicker();

        
    });
</script>
<?php
}
?>