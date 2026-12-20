 <?PHP  
include_once('chklogin.php');

        if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Apply on Duty Manager Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

 $qrytra = "select name,eid from employee where eid<>'' and company='". $_SESSION['company'] . "' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $emp_name = '';

    while ($rst = mysql_fetch_assoc($rstr)) 
	{
        $emp_name .='<option value="' . $rst['eid'] . '">' . $rst['name'] .'('.$rst['eid']. ')</option>';
    }
      
	if(isset($_POST['submit'])){
		$of_date = date('Y-m-d',strtotime($_POST['of_date']));
		$to_date = date('Y-m-d',strtotime($_POST['to_date']));
		$company_id = $_SESSION['company_id'];

		$updated_count = 0;

		// 1. Get all attendance from of_date
		$select_qry = "
		SELECT id, empid 
		FROM attendance 
		WHERE date = '$of_date' 
		AND company_id = '$company_id'
		";

		$res = mysqli_query($conn, $select_qry) or die(mysqli_error($conn));

		while ($row = mysqli_fetch_assoc($res)) {
			
			$empid = $row['empid'];
			$id = $row['id'];

			// 2. Check if attendance already exists on to_date
			$check_qry = "
			SELECT id 
			FROM attendance 
			WHERE empid = '$empid'
			AND date = '$to_date'
			AND company_id = '$company_id'
			LIMIT 1
			";

			$check_res = mysqli_query($conn, $check_qry);

			if (mysqli_num_rows($check_res) == 0) {

				// 3. Update only if not exists
				$update_qry = "
				UPDATE attendance 
				SET 
					date = '$to_date',
					day = DAY('$to_date'),
					month = MONTH('$to_date'),
					year = YEAR('$to_date'),
					last_update = '".date('Y-m-d H:i:s')."'
				WHERE id = '$id'
				";

				mysqli_query($conn, $update_qry) or die(mysqli_error($conn));

				$updated_count++;
			}
		}
		
		 $update_logs = "
        UPDATE biometric_attendance_logs
        SET attendance_date = '$to_date'
        WHERE attendance_date = '$of_date'
        ";

        mysqli_query($conn, $update_logs) or die(mysqli_error($conn));

		// 4. Final count
		// echo "Total attendance shifted: " . $updated_count;

		if($updated_count > 0){
			echo "<script>alert('$updated_count Attendance updated from $of_date to $to_date');window.location.href='shift_attendance.php?p=1'</script>";
		}else{
			echo "<script>alert('No Attendance Found in $of_date');window.location.href='shift_attendance.php?p=1'</script>";
		}
	}
       

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>

<!----------------------- Start : Your page Content ----------------------->
   

<style>
    .mar_btm{
	margin-bottom:0px;
     }
     </style>
<html>
<head>

</head>

<body>


</body>
</html>
      <!-- Content Wrapper. Contains page content -->
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Shift Attendance</li>
          </ol>
        </section>
		         
        <section class="content-header">
            <h1>Shift Attendance</h1>
			
			
	
	
            </section>
      
       <!--Search Section Starts Here-->
     <section class="tab-info">
        <div class="container-fluid">  
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="POST" action="shift_attendance.php?p=1">
                       
                                           
                  
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="of_date" id="of_date" class="form-control" autocomplete="off" placeholder="Select Date" >
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <input type="text" name="to_date" id="to_date" class="form-control" autocomplete="off" value="<?php echo date('Y-m-d')?>" placeholder="Select End Date">
                            </div>
                        </div>
                    
                        <div class="col-md-2">
							<div class="form-group">
								<input type="submit" name="submit" value="Update" class="btn blue"
									   onclick="return confirm('Do you want to update attendance?');">
							</div>
						</div>
                    </form>
                </div>
            </div> 
        </div>              
    </section>                 
    <!--Search Section Ends Here-->
      
      
      
      
      
      
      

		
		
		
			
			
</div>    <!----Close Main Height----->
<?php include_once("footer.php"); ?>

	<script>
		$(function() {
			$('#of_date').datepick({dateFormat: 'dd-mm-yyyy'});
			$('#to_date').datepick({dateFormat: 'dd-mm-yyyy'});
			$('#of_date').datepick();
			$('#to_date').datepick();
		});
	</script>
<!--------------------starts : SELECT  --------------->
    <script src="plugins/ang/select/select2.full.min.js"></script>
 <!---------- Ends : SELECT2 LIST LIBRARY ----------------->
 
   <script type="text/javascript">
   //----------- STarts : SELECT  ==============
	$(".select2").select2();
	$(function() {
    var data = [
        [{id:0,text:'black'},{id:1,text:'blue'}],
        [{id:0,text:'9'},{id:1,text:'10'}]
    ];

    $('.select2').select2().on('change', function() {
        $('#value').select2({data:data[$(this).val()]});
    }).trigger('change');
	
   });
   //----------- Ends : SELECT  ================
   //----------- Starts : PF/ESI  ==============

   //----------- Ends : PF/ESI  ==============
  

  </script>


   
		<script src="js/attendanceScript.js"></script><!------------attendance Page Script ------------>  
		<script type="text/javascript" src="js/jquery-confirm.js"></script>
   

   
   
	<?php
	}
	?>  
      
        