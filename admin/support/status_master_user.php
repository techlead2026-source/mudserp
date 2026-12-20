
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
            <h4 class="box-title">Status Master</h4>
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
                      <label for="ticket_subject">Status 1 </label>
                      <input class="form-control" placeholder="Enter Ticket Subject" name="subject" value="" id="ticket_subject" type="text" required>
                  </div>
                </div>

                <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Status 2</label>
                    
                    <select name="cust_id" class="form-control" required>
                      <option value="">Select Customer Name/Contact</option>
                      <?php echo $cus; ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Status 3</label>
                    <select name="department" class="form-control" required>
                      <!--<option value="">Select Department</option>-->
                      <?php echo department_list($db,$_SESSION['company_id']); ?>
                      <?php // echo $department; ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Status 4</label>
                    <select name="category" id="category" class="form-control" onchange="showCategory(this.value)" required>
                      <option value="">Select Category</option>
                      <?php echo $cat; ?>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-right">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Status 5</label>
                    <select name="service" id="service" class="form-control" required>
                    <option value="">Select Product / Service</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Status 6</label>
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

                 <div class="col-md-6 no-padding-left">
                  <div class="form-group">
                    <label for="department_id" class="control-label">Status 7</label>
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

            
              </div>
            </div>
            </form>
                <!--END SAMPLE TABLE PORTLET-->
             
          </div>
        </section>
      </div>
<!-- End : Your page Content -->
 



   <script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
 <script>
  CKEDITOR.replace('description', {
    
      extraPlugins: 'colorbutton',
      colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16, FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF, 008080,0000FF,000080,FF00FF,800080',
      colorButton_enableAutomatic: true 
    });  </script>
 