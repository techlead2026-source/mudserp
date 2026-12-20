<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Task Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);          
        

    if (isset($_POST['submit'])) {

        // print_r($_POST);
       $task_sno = base64_decode($_REQUEST['sno']);
        $variable = array(1,2,3,4,5,6,7,8);
        foreach ($variable as $key => $value) {
            $headline = $_POST['sub_headline'.$value];
            $sub_com_date = $_POST['sub_com_date'.$value];
            $content = $_POST['content'.$value];

            if (!empty($headline)) {

                      $qrytra="Insert into sub_task set headline = '".$headline."', task_id = '".$task_sno."' , text = '".$content."', date = '".$sub_com_date."' , company='".$_SESSION['company']."' ";
              $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
                      
               $qrytra="select * from tbl_googel_task_id where task_id='".$task_sno."' ";
            $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
            $assign='';
            while($rst = mysqli_fetch_assoc($rstr))
              {




                $curl = curl_init();

                          curl_setopt_array($curl, array(
                            CURLOPT_URL => 'http://wasms2.leadofy.com/google/sub_googel_task_add.php',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'POST',
                            CURLOPT_POSTFIELDS => array('google_task_list_id' => $rst['google_task_list_id'],'googel_task_id' => $rst['googel_task_id'],'title' => $headline,'datet' => $sub_com_date,'content' => $content),
                            CURLOPT_HTTPHEADER => array(
                              'Accept: application/json',
                              'Cookie: PHPSESSID=9i6gtp3v7t307eoircp554opeo'
                            ),
                          ));

                          $response = curl_exec($curl);
                          curl_close($curl);
                          echo $response;

              }
            }
        }
        // print_r($task_sno);
        // die;
    }


        // die;
    $emp_array=[];
    $qrytra="select * from user where company='".$_SESSION['company']."' order by name";
    $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
    $assign='';
    while($rst = mysqli_fetch_assoc($rstr))
    {
        $rst1 =$rst['name'];
        $rst2 =$rst['sno'];
        $emp_array[$rst1]=$rst2;
    } 
    $task_sno = base64_decode($_REQUEST['sno']);
    include_once("update_task.php"); 
    /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar.php");    /*----------*/
        //==============================================================// 
 ?> 

       <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Edit Task </li>
          </ol>
        </section> 
        <section class="content-header text-center">
          <h1>Edit Task (Task ID : <?php echo $task_sno; ?>)</h1>
        </section>
           <?php
            $agg = "where sno='$task_sno' and  company_id='".$_SESSION['company_id'];
            $qrytrans = "select * from task_content ".$agg."' order by sno desc limit 1";   
            $rstrans = mysqli_query($db,$qrytrans) or die (mysqli_error($db));
            $row = mysqli_fetch_assoc($rstrans);
            //  while ($row = mysqli_fetch_array($rstrans))
            // {
            //     
            // }
            // echo $row['category'];
            //echo "KKR INDIA";
            $qrytra="select * from user where company='".$_SESSION['company']."' and user_status='Active' order by name";
            $rstr = mysqli_query($db,$qrytra) or die (mysqli_error($db));
            $assign='';
            while($rst = mysqli_fetch_assoc($rstr))
            {
                $act='';
                if($row['emp_id'] == $rst['sno']) { $act='selected';}
              $assign.='<option '.$act .' value="'.$rst['sno'].'">'.$rst['name'].'</option>';
            }
            ?>
           <!-- <h1>&nbsp;</h1> -->
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                 <div class="col-md-12 ">
                    <?php 
                    if ($row['task_type'] != 'Yes')
                    {
                        $form_name = 'edit_task' ;
                    }else{
                        $form_name = 'edit_task_group' ;
                    }
                    ?>
                              <form action="sub_task_add.php?sno=<?php echo $_GET['sno'] ?>" method="POST" enctype="multipart/form-data" >

<!--                                         <form action="edit_task.php" method="post" enctype="multipart/form-data" name="edit_task" id="<?php echo $form_name;?>">
 -->
                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Edit Task</h3>
                              <h3 onclick="add_row()" class="box-title pull-right btn btn-primary" >Add More</h3>
                            </div>
                            <!-- /.box-header -->
<script>
    var x = 1;
    function add_row(){
        x++;
        $("#table").append(`<tr>
                    <td>
                       <input placeholder="Enter headline" type="" class='form-control' name="sub_headline`+x+`">
                    </td>
                    <td> 
                        <input class="form-control" type='date' name="sub_com_date`+x+`">
                    </td>
                    <td>
                        <textarea style='resize:none';  class='form-control' height: 100px; width: 400px; name="content`+x+`" placeholder="Optional Note about where your are or your schedule"></textarea>
                    </td>
                </tr>`);
    }
</script>

 <div class="table-scroll" style="overflow-x:scroll;">
        <table class= 'table table-hover'>
            <tbody id='table'>
            <!--Create rows here -->
                <tr>
                    <th>Sub TasK Headline </th>
                    <th class>Date</th>
                    <th>Content</th>
                </tr>

                <tr>
                    <td>
                       <input placeholder="Enter headline" type="" class="form-control" name="sub_headline1">
                    </td>
                    <td> 
                        <input type='date' class="form-control" name="sub_com_date1">
                    </td>
                    <td>
                        <textarea class="form-control" name="content1" style="resize:none; " placeholder="Optional Note about where your are or your schedule"></textarea>
                    </td>
                </tr>
           
                   
            </tbody>

        </table>
         <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add Sub Task</button>
                            </div>

                        </form>

    </div>

                          


                                 
                            <!--</div>-->
                            <!-- /.box-body -->
                            
                        </div>
                    </form>
                </div>
               
              
            </div>
          </div>
        </section>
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
 <?php include_once("footer.php"); ?>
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
    $('#editor11').summernote({
        height: 200
    });
});
$(document).ready(function() {
    $('#editor100').summernote({
        height: 200
    });
});
</script>
<script type="text/javascript">
    $(document).ready(function() {
        /*$('#editor1').summernote({
            height: 200
        });
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass   : 'iradio_minimal-blue'
        })*/
        
    });
 </script>
  
<script type="text/javascript">
    function GetDynamicTextBox(value){
    return '<div class="col-md-11"><div class="form-group"> ' + 
    '<input class="form-control no-border-radius" placeholder="" type="text" name="content[]" ></div></div> ' + 
    '<div class="form-group col-md-1"><span class="btn btn-sm btn-danger" type="button"  onclick = "RemoveTextBox(this)" ><i class="fa fa-trash"></i></span></div>'
    }
    function AddTextBox() {
       var div = document.createElement('DIV');
       div.innerHTML = GetDynamicTextBox("");
       document.getElementById("TextBoxContainer[]").appendChild(div);
    }

    function RemoveTextBox(div) {
        var dd=div.parentNode;
        document.getElementById("TextBoxContainer[]").removeChild(dd.parentNode);
    }

    function RecreateDynamicTextboxes() {
       var values = eval('');
       if (values != null) {
           var html = "";
           for (var i = 0; i < values.length; i++) {
               html += "<div>" + GetDynamicTextBox(values[i]) + "</div>";
           }
           document.getElementById("TextBoxContainer[]").innerHTML = html;
       }
    }
    window.onload = RecreateDynamicTextboxes;
</script>
<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL;?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    var date_select = '<?php echo $com_data;?>';
    $("#com_date").datetimepicker();
    $('#com_date').val(date_select);

    /*$('#editor1').summernote({
        height: 200
    });*/
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-multiselect.css">
<script type="text/javascript" src="<?php echo SITE_URL;?>js/jquery.validate.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-multiselect.js"></script>


<link rel="stylesheet" href="<?php echo SITE_URL;?>css/bootstrap-wysihtml5.css">
<script src="<?php echo SITE_URL;?>js/wysihtml5-0.3.0.js"></script>
<script src="<?php echo SITE_URL;?>js/bootstrap-wysihtml5.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    /*if($('#editor1').summernote('isEmpty')){
       //$('#editor1').val('');
    }*/
   /* var editor_disable = '<?php echo $wysihtml5_readonly; ?>';
    var editor = $('#editor1').wysihtml5();

    if(editor_disable){
        function enforceInactiveStates() {
            var disabled = this.textareaElement.disabled;
            var readonly = !!this.textareaElement.getAttribute('readonly');

            if (readonly) {
                this.composer.element.setAttribute('contenteditable', false);
                this.toolbar.commandsDisabled = true;
            }

            if (disabled) {
                this.composer.disable();
                this.toolbar.commandsDisabled = true;
            }
        }
        editor.on( 'load', enforceInactiveStates );
    }*/
    $('#edit_task').validate({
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
            },
            comment: {
                required: true,
            },
            status: {
                required: true,
            },
        },
        messages: {
            task: {
                required: 'Please enter task headline'
            },
            content: {
                required: 'Please enter task details',
            },
            com_date: {
                required: 'Please enter task deadline date'
            },
            "Assignee[]": {
                required: 'Please select atlease one assignee'
            },
            comment: {
                required: 'Please enter comment'
            },
            status: {
                required: 'Please select task status'
            },
        },
        errorElement: "em",
        errorPlacement: function(error, element) {
            error.addClass("help-block");
            if (element.prop("type") === "checkbox") {
                error.insertAfter(element.parent("label"));
            } else if (element.prop("type") == "select-multiple") {
                error.insertAfter(element.parent("div"));
            } else if (element.prop("type") == "textarea") {
                error.insertAfter(element.parent("div"));
            }else if (element.prop("type") == "radio") {
                error.insertAfter(element.parent("label").parent('span'));
            } else {
                error.insertAfter(element);
            }
        },
    });

    $('#edit_task_group').validate({
        ignore: "input[type=hidden]",
        rules: {
            task: {
                required: true,
            },
            "content[]": {
                required: true,
            },
            com_date: {
                required: true,
            },
            "Assignee[]": {
                required: true,
            },
            comment: {
                required: true,
            },
        },
        messages: {
            task: {
                required: 'Please enter task headline'
            },
            "content[]": {
                required: 'Please enter task details',
            },
            com_date: {
                required: 'Please enter task deadline date'
            },
            "Assignee[]": {
                required: 'Please select atlease one assignee'
            },
            comment: {
                required: 'Please enter comment'
            },
        },
        errorElement: "em",
        errorPlacement: function(error, element) {
            error.addClass("help-block");
            if (element.prop("type") === "checkbox") {
                error.insertAfter(element.parent("label"));
            } else if (element.prop("type") == "select-multiple") {
                error.insertAfter(element.parent("div"));
            } else if (element.prop("type") == "textarea") {
                error.insertAfter(element.parent("div"));
            } else {
                error.insertAfter(element);
            }
        },
    });

    $('#example-single').multiselect({
        includeSelectAllOption: true,
        buttonWidth: '100%',
        maxHeight: 135
    });

     $('.checklist_task_content').on('keypress', function (e) {
          var ingnore_key_codes = [34, 39];
          if ($.inArray(e.which, ingnore_key_codes) >= 0) {
              e.preventDefault();
              $(".error").html("only valid characters are allowed").show();
          } else {
              $(".error").hide();
          }
        });

        $('.checklist_task_content').on('paste', function () {
            var element=$(this);
            setTimeout(function () {
              element.val(element.val().replace(/['"]/g, ""));
            }, 1);
        });

});
</script>
<?php
}  
?>