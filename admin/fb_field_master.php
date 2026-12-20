<?php  require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val==1){
	
	


function selectSingleData($table, $where = array()) {
    global $conn;
    $sql = "SELECT * FROM `$table`";

    if (!empty($where)) {
        $conditions = array();

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
        }

        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " LIMIT 1";


    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Error: " . mysqli_error($conn));
    }


    if (!empty($where)) {

        $types = '';
        $bindValues = array();

        foreach ($where as $value) {
            $types .= 's';
            $bindValues[] = $value;
        }

        
        $params = array();
        $params[] = &$types;

        foreach ($bindValues as $key => $value) {
            $params[] = &$bindValues[$key];
        }

        call_user_func_array(array($stmt, 'bind_param'), $params);
    }

    // Execute
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $data;
}



function insertData($table, $data) {

    global $conn;

   
    foreach ($data as $key => $value) {

        if ($value === '' || $value === null) {
            $data[$key] = null;
        }
    }

  
    $columns = array_keys($data);

  
    $placeholders = array_fill(0, php8_count($columns), '?');

    $sql = "INSERT INTO `$table` (`" . implode("`,`", $columns) . "`)
            VALUES (" . implode(",", $placeholders) . ")";

   
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("SQL Error: " . mysqli_error($conn));
    }

   
    $types = '';
    $bindValues = array_values($data);

    foreach ($bindValues as $value) {
        $types .= 's'; 
    }

   
    $params = array();
    $params[] = &$types;

    foreach ($bindValues as $key => $value) {
        $params[] = &$bindValues[$key];
    }

    call_user_func_array(array($stmt, 'bind_param'), $params);

   
    if (mysqli_stmt_execute($stmt)) {

        $insertId = mysqli_insert_id($conn);

        mysqli_stmt_close($stmt);

        return $insertId;

    } else {

        die("Execution failed: " . mysqli_stmt_error($stmt));
    }
}



	
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
	
	visited($_SERVER['REMOTE_ADDR'], 'Visited Facebook Custom Fields Mapping With ERP Custom Fields Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);	
	$tday=date("Y-m-d");
	$yday=date("Y-m-d",strtotime("-1 days"));
	

    // Store Data 

    if (isset($_POST['submit'])) {
		$add_extra_information = selectSingleData('facebook_field_mapping',['custom_field_id'=>$_POST['custom_field_name']]);
		
		if(empty($add_extra_information)){
		$add_extra_information = selectSingleData('add_extra_information',['sno'=>$_POST['custom_field_name']]);
		$custom_field_name = 'extra_col'.$add_extra_information['col_order'];
		$fb_field_label = $_POST['fb_field_label'];
		$custom_field_id = $_POST['custom_field_name'];
		$fb_field_name = strtolower(str_replace(' ', '_', $fb_field_label));
		$company = logged_userdata('company');
		$company_id = logged_userdata('company_id');
		$post = [
					'fb_field_name'  	=> $fb_field_name,
					'fb_field_label'  	=> $fb_field_label,
					'custom_field_name'	=> $custom_field_name,
					'company_id'		=> $company_id,
					'company'			=> $company,
					'custom_field_id'	=> $custom_field_id	
				];
		$insert = insertData('facebook_field_mapping',$post);

		print'<script>alert ("Field Added Successfully.");</script>';  

		echo "<script language=javascript>window.location = 'fb_field_master.php?p=1'</script>";
		}else{
			print'<script>alert ("Field Already Exist.");</script>';  

			echo "<script language=javascript>window.location = 'fb_field_master.php?p=1'</script>";
		}

    }


    if (isset($_GET['del'])) {
		$query = "Delete from facebook_field_mapping where id = '".$_GET['del']."'  ";
		$rscat = mysqli_query($conn,$query) or die (mysqli_error($conn));
		print'<script>alert ("Deleted successfully.");</script>';  
		echo "<script language=javascript>window.location = 'fb_field_master.php?p=1'</script>";
    }


		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$company_id = logged_userdata('company_id');
		$qrycat="select * from add_extra_information where company_id ='$company_id' order by col_order ASC;";
		$rscat = mysqli_query($conn,$qrycat) or die (mysqli_error($conn));
		$extra_col ='<option value="" > Select Custom Field</option>';
		while($rowcat = mysqli_fetch_assoc($rscat))
		{
          $extra_col.='<option value="'.$rowcat['sno'].'">'.$rowcat['field_name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		
		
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
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Facebook Custom Fields</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Facebook Custom Fields Mapping With ERP Custom Fields</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->  
            
            <li class="cus-btn"><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Map Facebook Custom Fields to ERP</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal"  action="fb_field_master.php?p=1" method="post"><!----------- Form Starts here ----------------->
                        <div class="form-body">
							<div class="form-group">
						  
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Facebook Field Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="fb_field_label" id="fb_field_name" placeholder="Enter Facebook Field Name" type="text" >
                              </div>
                            </div>
                          </div>
              
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">ERP Custom Lead column</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
									<select class="form-control" name="custom_field_name">
										<?php echo $extra_col;?>
									</select>
                              </div>
                            </div>
                          </div> 
                         
                          <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                <input type="reset" id="reset" class="btn btn-circle default">
                                <button type="submit" id="submit" class="btn btn-circle blue" value="Submit" name="submit">Submit</button>
								
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>				<!----------- Form Ends here ----------------->
                    </div>
                  </div>
                </div>
              </div>
            </li>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
          
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <!--CONTENT HEADER ENDS-->
			
        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Custom Fields
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <table class="table table-bordered  table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Facebook Field Name</th>
							<th>ERP Custom Field Name</th>
                            <th>Action</th>
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
                          <?php
           
						$agg = "where company_id='".$_SESSION['company_id'];
						
						$qrytrans = "select * from facebook_field_mapping ".$agg."' order by id ASC";
						$rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
								 
							$i=1; /// intializing for row generation
								  while ($rowtrans = mysqli_fetch_array($rstrans))
							{
								$add_extra_information = selectSingleData('add_extra_information',['sno'=>$rowtrans['custom_field_id']]);
								?>
								<tr>
									<td><?= $i?></td>
									<td><?= $rowtrans['fb_field_label']?></td>
									<td><?php echo isset($add_extra_information['field_name']) ? $add_extra_information['field_name'] : ''; ?></td>
									<td><a class="btn btn-default btn-sm" href="fb_field_master.php?del=<?= $rowtrans['id']?>" title="Delete" onclick="return confirm('Are you sure you want to delete this?');"><i class="fa fa-trash"></i></a></td>
								</tr>
								<?php
							   $i++;
							}
						?>
                        </tbody>
                      </table>
                    </div>
                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
		
      </div>
      
	<?php include_once("footer.php");
}

 ?>