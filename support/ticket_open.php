<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Open Ticket Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

	  $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = $conn->query($qrycat);
      $cat='';
	  while($rowcat = $rscat->fetch_assoc())
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	  
	  $qry_department="select name from department where company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysql_query($qry_department) or die (mysql_error($db));
      $department='';
	  while($row_department = mysql_fetch_assoc($rs_department))
      {
          $department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
	  } 
	 ?>
<html lang="en">
  <head>
	<?php include_once('head.php'); ?>
     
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
        xmlhttp.open("GET","getcategory.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
<script language="javascript">
	

	function addRow(tableID){var table=document.getElementById(tableID);var rowCount=table.rows.length;var row=table.insertRow(rowCount);var colCount=table.rows[0].cells.length;for(var i=0;i<colCount;i++){var newcell=row.insertCell(i);newcell.innerHTML=table.rows[0].cells[i].innerHTML;switch(newcell.childNodes[0].type){case"text":newcell.childNodes[0].value="";break;case"checkbox":newcell.childNodes[0].checked=false;break;case"select-one":newcell.childNodes[0].selectedIndex=0;break;}}}
function deleteRow(tableID){try{var table=document.getElementById(tableID);var rowCount=table.rows.length;for(var i=0;i<rowCount;i++){var row=table.rows[i];var chkbox=row.cells[0].childNodes[0];if(null!=chkbox&&true==chkbox.checked){if(rowCount<=1){alert("Cannot delete all the rows.");break;}
table.deleteRow(i);rowCount--;i--;}}}catch(e){alert(e);}}

</script>
</head>
  <body>
	 <div id="main">
    
	<?php include_once('header1.php'); ?> 
	<?php include_once('submenu.php'); ?> 
	<div id="page-content-wrapper">
	    <div style="margin:1.5%;">        
            <ol class="breadcrumb">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="active">Open Ticket</li>
            </ol>
            </div>
            <div class="container">
        
        <div class="row centered-form">
                <!--
                <div style="background-color:#e1e8f0; padding-top:0px; margin-top:-10px; min-height:60px;">
		</div>
                -->
		<center>
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>OPEN TICKET</b> </h3>
			 			</div>
			 			<div class="panel-body">
			    		
			    				<form role="form" method="post" action="ticket_open_submit.php?p=1" enctype="multipart/form-data">			
                                                                        <div class="row">
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                                                                            <label>Name</label>
									<input type="text" name="name" class="form-control input-sm" readonly="true" value="<?php echo $row_name['userid']; ?>" required>
			    					</div>
									
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Email</label>
									<input type="text" name="email" class="form-control input-sm" readonly="true" value="<?php echo $_SESSION['user_id']; ?>" required>
			    					</div>
                                                                </div>
									<div class="row">
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Subject</label>
									<input type="text" name="subject" class="form-control input-sm" required>
			    					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Department</label>
			    					<select name="department" class="form-control input-sm" required>
									<option value="">-- Select Department --</option>
									<?php echo $department; ?>
									</select>
			    					</div>
								</div>	
									<div class="row">
									<div class="form-group col-xs-4 col-md-offset-1">
									<label>Select Category</label>
			    						<select name="category" id="category" class="form-control input-sm" onchange="showCategory(this.value)" required><option value="">-- Select Category --</option>
										<?php echo $cat; ?>
										</select>
									
			    					</div>
									<div class="form-group col-xs-4">
										<label>Select Product/Service</label>
										<select name="service" id="service" class="form-control input-sm" required><option value="">-- Select Product/Service --</option></select>
									</div> 
			    					
									
									<div class="form-group col-xs-2">
									<label>Select Priority Level</label>
									<select name="p_level" class="form-control input-sm" required>
									<option value="">Priority Level</option>
									<option>Critical</option>
                                                                        <option>High</option>
									<option>Medium</option>
									<option>Low</option>
                                                                        <option>Very Low</option>
									</select>
			    					</div>
									</div>
									
									<div class="row">
									<div class="form-group col-xs-10 col-md-offset-1">
										<label>Incident Description</label>
			    						<textarea name="description" class="form-control input-sm" placeholder="Incident Description" style="height:200px;" required></textarea>
									</div>
									</div>
									
									<div class="row">
										<!--
											<div class="form-group col-xs-11 col-md-offset-1">
											<label> Attach File (If Any):</label>
										</div> --->
										<div class="form-group col-xs-6 col-sm-6 col-md-6 col-md-offset-1" style="position:relative;">       
											<label style="float:left !important; width:30%;"> Attach File (Max 4KB File):</label>
											<input style="float:right !important;width:70%;" type="file" name="fileToUpload" id="fileToUpload" class="form-control input-sm">
										</div>
										<!--<input type="button" value="+Add more" onclick="addRow('dataTable')" style="float:left;">-->
										<!---- Mobile option is removed by niraj : 09/01/16 ------------ 
											<div class="form-group col-xs-4">
											<label>Verify Your Registered Mobile No.</label>
											<input type="number" name="mobile" min="1000000000" max="9999999999" class="form-control input-sm" placeholder="Verify Your Registered Mobile No." required>
											</div> 
										----->
										<div class="form-group col-xs-1 col-sm-1 col-md-1 ">			    			
											<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-md">
										</div>
										
										<div class="form-group col-xs-2 col-sm-2 col-md-2">
											<input type="submit" name="submit" value="Submit Ticket" class="btn btn-primary btn-md">
										</div>
										
									</div>
									
									<?php
          /*** recaptcha code */   
          //echo '<div class="form-group form-control input-sm" style="width:80%; height:140px; text-align:center; padding-left:25%">';
		  //require_once('recaptchalib.php');
          //$publickey = "6LfJowwTAAAAADl9LmlIwBXhkRMBflgW3CNUMPio"; // you got this from the signup page
          //echo recaptcha_get_html($publickey);
		 // echo '</div>';
        ?>
							
							<div class="row">
							<!--
							<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-4">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-2 col-sm-2 col-md-2">
			    			<input type="submit" name="submit" value="Submit Ticket" class="btn btn-primary btn-block">
							</div>
							-->
							</div>
			    		</form>
			    	</div>
	    		</div>
    		</div>
			</center>
    	</div>

    </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>

