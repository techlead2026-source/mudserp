<?php 
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin/Screenshot Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		
		// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
		
	
$whereClause = ''; 

if (isset($_GET['search'])) {
    $conditions = []; 


    
    if (!empty($_GET['userid'])) {
        $conditions[] = "user_id = '" . mysqli_real_escape_string($conn, $_GET['userid']) . "'";
    }

    
    

     if (!empty($_GET['from_date'])) {
        $conditions[] = "date(created_at) between '" . mysqli_real_escape_string($conn, $_GET['from_date']) . "' and '" . mysqli_real_escape_string($conn, $_GET['to_date']) . "'";
    }

    
   

    
    if (!empty($conditions)) {
        $whereClause = ' and ' . implode(' AND ', $conditions);
    }
}

		
		
		
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>
<style>
.new-uom {
    width: 25px;
    height: 25px;
    line-height: 25px;
    text-align: center;
    display: inline-block;
}

.add-new_uom {
    display: none;
}
#search-form{
	float:right;
	margin-top:10px;
}
 .content-header h1 {
        margin: -15px 0px 10px !important;
    }
@media (max-width: 768px) {
    
	
	#myModal{
		margin-top:80px;
	}
	.col-md-offset-2{
		display:flex;
		float:right;
	}
	.btn.btn-circle.default{
		margin-right:10px;
	}
	#submit{
		margin-right: 10px;
	} 
	.form-horizontal .form-group {
		margin-left: -10px;
	}
	#search-form{
		float:left;
		display:flex;
	}
	
	.content-header .navbar-nav {
       margin-left: 2px;
       margin-right: 0px;
	   float:right;
    }
	.blue.btn {
		margin-left:10px;
	}
	#keyword {
       margin-top: 0px;
     }
	     .content-header h1 {
        margin: 15px 0px 10px !important;
    }
}


</style>

<style>
.box-default{
    border:1px solid #ddd;
    padding:10px;
    border-radius:4px;
    background:#fff;
}

.box-default img:hover{
    transform:scale(1.03);
    transition:.3s;
}
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
         
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
         <h1>Screenshot Monitoring</h1>
          
		      <div class="container-fluid s_filter">
  <form action="all_screenshots.php?p=1" method="GET">
  <div class="row">
  
  

  
				<?php
				if(logged_userdata('level')=='admin'){
					?>
				  <div class="col-md-2 col-6">
				<select name="userid" id="userid" class="form-control">
				<option value="">Select User</option>
				<?php
				$v = mysqli_query($conn,"SELECT userid,name,display_username 
				FROM user 
				WHERE company_id='".$_SESSION['company_id']."'") 
				or die(mysqli_error($conn));

				while($row=mysqli_fetch_assoc($v)){
					?>
					<option value = "<?php echo $row['userid']?>"><?php echo $row['display_username'];?></option>
					<?php

				}
				?>
				</select>
				  </div>
  <?php 
}
?>
  
   
				
  
			  <div class="col-md-2"> 
			  <input type="text" class="form-control" name="from_date" placeholder="Screenshot Date From" id="s_date" >
                    </div>
             
				<div class="col-md-2"> 
                      <input type="text" class="form-control" name="to_date" placeholder="Booking Date To" id="datepicker" value ="<?php echo date('Y-m-d')?>" >
                    </div>
  


  <button class="btn btn-primary" name="search" style="">Search</button>

  </form>
  </div>
  </div>
        </section>

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Screenshot Monitoring
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                   <div class="row">

<?php
if(logged_userdata('level')=='admin'){
 $qry_ss =
    "SELECT * 
     FROM screenshot_logs
     WHERE company_id='".$_SESSION['company_id']."' and user_id NOT IN ('Borg Team','Dummy User','borgcst','K P SINGH') $whereClause
     ORDER BY id DESC";
}
else{
	$qry_ss =
    "SELECT * 
     FROM screenshot_logs
     WHERE company_id='".$_SESSION['company_id']."' and user_id = '".$_SESSION['user_id']."' $whereClause
     ORDER BY id DESC";
}
	$rowre =  mysqli_query($conn,$qry_ss);
$counter = 0;
while($row_ss = mysqli_fetch_assoc($rowre))
{
	 $counter++;
?>

<?php
$base_url = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://')
          . $_SERVER['HTTP_HOST'] . '/admin/';
?>

<div class="col-md-3 screenshot-item"
     <?php if($counter > 12){ ?>style="display:none;margin-bottom:20px;"<?php } else { ?>style="margin-bottom:20px;"<?php } ?>>


    <div class="box box-default">

        <div class="box-body">

          <a href="javascript:void(0);" 
   onclick="openImageModal('<?php echo $base_url . $row_ss['image_path']; ?>')">

    <img
        src="<?php echo $base_url . $row_ss['image_path']; ?>"
        style="width:100%;height:180px;border:1px solid #ddd;cursor:pointer;"
    >

</a>

            <br><br>

            <b>Username :</b>
            <?php echo display_usernamebyuserid($row_ss['user_id']); ?>

            <br>

            <b>Date :</b>
            <?php echo $row_ss['created_at']; ?>



        </div>

    </div>

</div>

<?php
}
?>

<div class="col-md-12 text-center" style="margin-top:20px;">
    <button id="viewMoreBtn" class="btn btn-primary">
        View More
    </button>
</div>

</div>
         
                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
		
					<div id="imageModal" style="
					display:none;
					position:fixed;
					top:0;
					left:0;
					width:100%;
					height:100%;
					background:rgba(0,0,0,0.9);
					z-index:99999;
					">

						<span onclick="closeImageModal()" style="
						position:absolute;
						top:35px;
						right:25px;
						color:white;
						font-size:40px;
						cursor:pointer;
						z-index:100000;
						">×</span>

						<div style="
						width:100%;
						height:100%;
						display:flex;
						justify-content:center;
						align-items:center;
						">

							<img id="modalImage"
								 src=""
								 style="
								 max-width:95%;
								 max-height:95%;
								 border:2px solid #fff;
								 ">

						</div>

					</div>


        <!--ENDS SERVICES LISTS-->
		
		<!-- Important Note about page -->
        <section class="content-header">
		<div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
					<div class="box-body">
			1. Screenshots are captured automatically while users are working within the ERP system.
			<br>2. Screenshots help administrators review user activity and troubleshoot operational issues.
			<br>3. Click on any screenshot to view the full-size image.
			<br>4. Use date and user filters to quickly locate specific screenshots.
			<br>5. Screenshot records are maintained for monitoring and audit purposes.
			</div>
		</div>
		</div>
		</div>
		</section>
		<!-- /Important Note about page -->
		
      </div>
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/servicesScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
 
<script>
function openImageModal(src)
{
    document.getElementById('imageModal').style.display = 'block';
    document.getElementById('modalImage').src = src;
}

function closeImageModal()
{
    document.getElementById('imageModal').style.display = 'none';
}
</script>
 
 <script>
var visibleItems = 12;

document.getElementById('viewMoreBtn').addEventListener('click', function() {

    var hiddenItems = document.querySelectorAll('.screenshot-item[style*="display:none"]');

    for (var i = 0; i < 12 && i < hiddenItems.length; i++) {
        hiddenItems[i].style.display = 'block';
    }

    if (document.querySelectorAll('.screenshot-item[style*="display:none"]').length === 0) {
        document.getElementById('viewMoreBtn').style.display = 'none';
    }
});
</script>


  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>


<script>
$(document).ready(function() {
    
    var today = $.datepicker.formatDate('yy-mm-dd', new Date());
    
   
    $("#datepicker").datepicker({
        dateFormat: "yy-mm-dd", 
        changeMonth: true,     
        changeYear: true,     
        defaultDate: today    
    }).val(today);
});


$("#s_date").datepicker({
        dateFormat: "yy-mm-dd", 
        changeMonth: true,     
        changeYear: true,     
            
    });
	</script>
	


 
 


 