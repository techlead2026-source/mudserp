<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Add Checklist Task/Dashboard Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 


	 
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


 ?> 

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
                                    <input class="form-control no-border-radius" placeholder="Task" type="text" name="task[]" >
                                  </div>
                                </div>
                                <div id="TextBoxContainer[]">
                                        <!--Textboxes will be added here -->
                                        </div>
                                 <div class="form-group col-sm-3">
                                         <input id="btnAdd" type="button" class="btn btn-info btn-sm" value="Add Module" onclick="AddTextBox()" />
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
                                            <input type="radio" name="com_date" value="Today" >
                                            Today
                                          </label>
                                        
                                          <label>
                                            <input type="radio" name="com_date" value="ASAP" >
                                            ASAP
                                          </label>
                                        
                                          <label>
                                              <input type="radio" name="com_date" value="Ongoing" checked="" >
                                            Ongoing
                                          </label>
                                            <label>&nbsp;&nbsp;&nbsp;
                                                <input class="form-control no-border-radius" type="text" name="com_date" id="com_date" autocomplete="off" placeholder="Custom Date">
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                          <label class="control-label no-border-radius">Select Category</label>
                                          <select class="form-control no-border-radius" name="category"  id="category">
                                                <option value="">Select Category</option> 
                                          </select>
                                        </div>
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
 <?php include_once("footer.php"); ?>
   <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#com_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#com_date').datepick();
});
</script>
<script type="text/javascript">
//    function GetDynamicTextBox(value){
//    return ' <div class="col-md-12"><label class="control-label">&nbsp;</label><div class="row"><div class="form-group"><div class="form-group col-md-9"><input class="form-control no-border-radius" placeholder="Task" type="text" name="task[]" > </div>' +
//    ' ' + 
//    '<div class="form-group col-md-3"><input class="btn btn-sm btn-danger" type="button" value="Remove" onclick = "RemoveTextBox(this)" /></div></div></div></div>'
//    }
    function GetDynamicTextBox(value){
    return '<div class="form-group col-md-3"><select name="module[]" class="form-control"> <option value="">Select Module</option>'+
                        '<option value="11"> ERP Software</option>'+
                            '<option value="4">Web Development</option>'+
                            '<option value="5">E-commerce Development</option>'+
                            '<option value="6">Bulk SMS</option>'+
                            '<option value="7">Software Development</option>'+
                            '<option value="8">Domain Hosting</option>'+
                            '<option value="9">Digital Marketing</option>'+
                            '<option value="10">Website Designing</option>'+
                            '<option value="12">CRM Software</option>'+
                            '<option value="13">Custom Application Development</option>'+
                            '<option value="14">IT Consulting Services</option>'+
                            '<option value="15">Inventory Management Software</option>'+
                            '<option value="16">Technical Support</option>'+
                            '<option value="30">website development</option>'+
                            '<option value="29">Website Designing</option>'+
                            '<option value="31">E-Commerce Solutions</option>'+
                            '<option value="32">seo services</option>'+
             

    '</select></div>' +
    '<div class="form-group col-md-2"><select name="module_positions[]" class="form-control">'+ 
        '<option value="">Select module alignment</option>'+ 
        '<option value="left">Left</option>'+ 
        '<option value="right">Right</option>'+
        '<option value="top">Top</option>'+
        '<option value="bottom">Bottom</option>'+
    '</select></div>' + 
    '<div class="form-group col-md-1"><input class="btn btn-sm btn-danger" type="button" value="Remove" onclick = "RemoveTextBox(this)" /></div>'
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
       var values = eval('<%=Values%>');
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
<?php
}  
?>