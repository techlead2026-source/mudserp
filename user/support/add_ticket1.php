<?php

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

      
    
    $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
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
<!--<script language="javascript">
  

  function addRow(tableID)
  {
    var table=document.getElementById(tableID);
    var rowCount=table.rows.length;
    var row=table.insertRow(rowCount);
    var colCount=table.rows[0].cells.length;
    for(var i=0;i<colCount;i++)
      {var newcell=row.insertCell(i);
        newcell.innerHTML=table.rows[0].cells[i].innerHTML;
        switch(newcell.childNodes[0].type)
        {
          case"text":newcell.childNodes[0].value="";
          break;
          case"checkbox":newcell.childNodes[0].checked=false;
          break;
          case"select-one":newcell.childNodes[0].selectedIndex=0;
          break;
        }
      }
    }
function deleteRow(tableID)
{
  try
  {
    var table=document.getElementById(tableID);
    var rowCount=table.rows.length;
    for(var i=0;i<rowCount;i++)
      {
        var row=table.rows[i];
        var chkbox=row.cells[0].childNodes[0];
        if(null!=chkbox&&true==chkbox.checked)
          {
            if(rowCount<=1)
              {
                alert("Cannot delete all the rows.");
                break;
              }
table.deleteRow(i);rowCount--;i--;
}
}
}
catch(e)
{
  alert(e);
}
}

</script>-->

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
      
        
        <section class="cus-list">
          <div class="">
            <div class="row">
              <div class="col-md-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
        
               
                <form role="form" method="post"  action="support_ticket_open.php?p=1" enctype="multipart/form-data"> 
                  <div class="form-group col-md-6">
                      <label for="ticket_subject">Subject <?php // print_r($_SESSION); echo $_SESSION['user_sno'];?></label>
                      <input class="form-control" placeholder="Enter Ticket Subject" name="subject" value="" id="ticket_subject" type="text" required>
                  </div>
                

                
                  <div class="form-group col-md-6">
                    <label for="department_id" class="control-label">Customer Name</label>
                    
                    <select name="cust_id" class="form-control" required>
                      <option value="">Select Customer Name</option>
                      <?php echo $cus; ?>
                    </select>
                  </div>
                

               
                  <div class="form-group col-md-6">
                    <label for="department_id" class="control-label">Department</label>
                    <select name="department" class="form-control" required>
                        <?php // echo $_SESSION['company_id']."KKR INDIA";?>
                      <!--<option value="">Select Department</option>-->
                       <?php echo department_list($db,$_SESSION['company_id']); ?>
                    </select>
                  </div>
              

                
                  <div class="form-group col-md-6">
                    <label for="department_id" class="control-label">Select Category</label>
                    <select name="category" id="category" class="form-control" onchange="showCategory(this.value)" required>
                      <option value="">Select Category</option>
                      <?php echo $cat; ?>
                    </select>
                  </div>
               

                
                  <div class="form-group col-md-6">
                    <label for="department_id" class="control-label">Select Product/Service</label>
                    <select name="service" id="service" class="form-control" required>
                    <option value="">Select Product / Service</option>
                    </select>
                  </div>
               

               
                  <div class="form-group col-md-6">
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
               

               
                  <div class="form-group col-md-12">
                    <label for="ticket_description">Description</label>
                       <textarea name="description" id="description" class="form-control" placeholder="Description" style="height:100px;" required></textarea>           
                  <!--<div class="summernote"></div>-->
                  </div>
                

               
                  <div class="form-group col-md-12">      
                    <label for="file_upload">Attach File (Max 4KB File):</label>
                    <input type="file" name="fileToUpload" id="fileToUpload" class="form-control">
                  </div>
               

               
				          <div class="form-actions right col-md-12">
                    <input class="btn btn-primary no-border-radius" value="Create" type="submit" name="submit">
                    <button type="reset" class="btn default no-border-radius">Reset</button>
                  </div> 
				 
                
            
            </form>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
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


   <!--<script>
    $('.summernote').summernote({
  height: 200,                 // set editor height
  minHeight: null,             // set minimum height of editor
  maxHeight: null,             // set maximum height of editor
  focus: true                  // set focus to editable area after initializing summernote
});
  </script>-->