<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Add Task Management/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
    $qrytra="select * from user where company='".$_SESSION['company']."' and user_status='Active' order by name";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $assign='';
    while($rst = mysql_fetch_assoc($rstr))
    {
      $assign.='<option value="'.$rst['sno'].'">'.$rst['name'].'</option>';
    }
include_once("task.php"); 
 ?> 

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="#"><i class="fa fa-pencil"></i>Add Task Management</a></li>
         </ol>
        </section>
        <section class="content-header">
          <h1>Add Task Management</h1>
        </section>
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <form action="add_task.php" method="post" enctype="multipart/form-data">
                         <div class="box box-primary">
                            <div class="box-header">
                              <i class="ion ion-clipboard"></i>
                              <h3 class="box-title">Task Management</h3>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                                <div class="col-md-12">
                                  <div class="form-group">
                                    <label class="control-label">Task</label>
                                    <input class="form-control no-border-radius" placeholder="Task" type="text" name="task" >
                                  </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">Task details</label>
                                        <textarea id="editor1" class="form-control" name="content" rows="10"><p><br></p></textarea>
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
                                    <div class="col-md-10 col-sm-10 col-xs-10">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Select Category</label>
                                          <select class="form-control no-border-radius" name="category"  id="category" required="">
                                                <option value="">Select Category</option> 
                                          </select>
                                          
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-2 col-xs-2">
                                      <span onclick="a_category();"><i class="fa fa-plus"></i></span>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Assignee</label>
                                          <select class="form-control no-border-radius" name="Assignee" >
                                                <option value="">Select Assignee</option> 
                                                <?php echo $assign; ?>
                                          </select>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                            <!-- /.box-body -->
                            <div class="box-footer clearfix no-border">
                                <button type="submit" name="submit" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add Task Management</button>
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
  <div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Add Category</h4>
              </div>
              <div class="modal-body">
                <div class="col-md-12">
                    <div class="form-group">
                      <label class="control-label">Category</label>
                      <input class="form-control no-border-radius" placeholder="Category" type="text" name="ad_category" id="ad_category" >
                    </div>
                  </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                <span class="btn btn-default pull-right" onclick="add_category();">Add Category</span>
              </div>
                
            </div>
        </div>
    </div>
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
$('#com_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#com_date').datepick();
});
</script> 
<script type="text/javascript">
            $(document).ready(function() {
                $('#editor1').summernote({
                    height: 200
                });
            });
         </script>
<?php
}  
?>