<!DOCTYPE html>

<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Open New Ticket Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                   

    $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = $conn->query($qrycat) or die (mysqli_error($conn));

      $cat='';
      while($rowcat = $rscat->fetch_assoc())
        {
            $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
        }
    /*$sql="select * from pr_category where company='".$_SESSION['company']."' order by name";
    $data = mysqli_query($conn, $sql);
    $cat='';
    while($row = mysqli_fetch_assoc($data))
    {
      $cat = '<option value="'.$row['name'].'">'.$row['name'].'</option>';
    }*/

      
    
    $qrytra="select * from customer where company='".$_SESSION['company']."' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      
      $cus='';
      while($rst = mysqli_fetch_assoc($rstr))
        {
            $cus.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
        }
      
    $qry_department="select DISTINCT department from user where (level='user' or level='admin_right') and company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysqli_query($conn, $qry_department) or die (mysqli_error($conn));

      $department='';
      while($row_department = mysqli_fetch_assoc($rs_department))
        {
            $department.='<option value="'.$row_department['department'].'">'.$row_department['department'].'</option>';
        } 
     
    
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");  /*----------*/
    //==============================================================// 
         
  ?>
<html lang="en">
<head>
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

</head>


<!----------------------- Start : Your page Content ----------------------->
<style>
    .ab_color{
            background-color: #21988d !important;
    float: left;
    width: 100%;
    color: #fff !important;
    font-weight: 600 !important;
    }
</style>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Add Tickets</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Tickets</h1>
        </section>
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default  " >             
                    <div class="panel-heading ab_color">
                         Add Tickets
                    </div>
                    <form role="form" method="post" action="support_ticket_open.php?p=1" enctype="multipart/form-data">			
			
                    <div class="panel-body">
                        <div class="col-md-12" style="padding-top:5px;">&nbsp;</div>
                        <div class="col-md-6 no-padding-left" >
                  <div class="form-group">
                    <label for="department_id" class="control-label">Name</label>
                    <input type="text" name="name" class="form-control" readonly="true" value="<?php echo $row_name['userid']; ?>" required>
                  </div>
                </div>

                <div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Email</label>
                    <input type="text" name="email" class="form-control" readonly="true" value="<?php echo $_SESSION['user_id']; ?>" required>
                  </div>
                </div>
				
				
                <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Subject</label>
                    <input type="text" name="subject" class="form-control" placeholder="Enter Ticket Subject" required>
                  </div>
                </div>
	<div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Department</label>
                    <select name="department" class="form-control" required>
                      <!--<option value="">Select Department</option>-->
                       <?php echo department_list($db,$_SESSION['company_id']); ?>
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
                      <option>Critical</option>
                      <option>High</option>
                      <option>Medium</option>
                      <option>Low</option>
                      <option>Very Low</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-12 no-padding-left">
                  <div class="form-group">
                    <label for="ticket_description">Description</label>
                       <textarea name="description" class="form-control" placeholder="Description" id="description" style="height:200px;" required></textarea>           
                  <!--<div class="summernote"></div>-->
                  </div>
                </div>

                <div class="col-md-12 no-padding-left"> 
                  <div class="form-group">      
                    <label for="file_upload">Attach File (If Any):</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" class="form-control">
                  </div>
                </div>

                
                    
                          
                    </div>
                        <div class="panel-footer text-right">
                            <input class="btn btn-primary btn-sm" value="Submit Ticket" type="submit" name="submit">
                            <input type="reset" class="btn btn-danger btn-sm" name="reset_ticket" value="Reset" >
                        </div>
                </form>
                </div> 
                    
               
              
            </div>
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 
<?php
}

   ?>
   <!--<script>
    $('.summernote').summernote({
  height: 200,                 // set editor height
  minHeight: null,             // set minimum height of editor
  maxHeight: null,             // set maximum height of editor
  focus: true                  // set focus to editable area after initializing summernote
});
  </script>-->


  <script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
 <script>
  CKEDITOR.replace('description', {
    
      extraPlugins: 'colorbutton',
      colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16, FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF, 008080,0000FF,000080,FF00FF,800080',
      colorButton_enableAutomatic: true 
    });  </script>