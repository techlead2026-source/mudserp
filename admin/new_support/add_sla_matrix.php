
<?php
include_once('chklogin.php'); 




/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		
		
		
		

if (isset($_POST['submit'])) {
	
	  // echo '<pre>';
    // print_r($_POST);
    // echo '</pre>';
    // exit;

    $company_id = isset($_SESSION['company_id'])
        ? (int)$_SESSION['company_id']
        : 0;

    $sla_title_id = isset($_POST['sla_title_id'])
        ? (int)$_POST['sla_title_id']
        : 0;

  $priority = isset($_POST['priority'])
    ? (int)$_POST['priority']
    : 0;

    $example = isset($_POST['example'])
        ? trim($_POST['example'])
        : '';

    $response_minutes = isset($_POST['response_minutes'])
        ? (int)$_POST['response_minutes']
        : 0;

    $action_minutes = isset($_POST['action_minutes'])
        ? (int)$_POST['action_minutes']
        : 0;

    $resolution_minutes = isset($_POST['resolution_minutes'])
        ? (int)$_POST['resolution_minutes']
        : 0;

    $escalation_minutes = isset($_POST['escalation_minutes'])
        ? (int)$_POST['escalation_minutes']
        : 0;

    $status = isset($_POST['status'])
        ? trim($_POST['status'])
        : 'Active';


    // ------------------------------------------
    // Basic validation
    // ------------------------------------------

    if ($company_id <= 0) {

        echo "<script>
                alert('Invalid company.');
                window.location.href='sla_matrix.php?p=1';
              </script>";
        exit;
    }

    if ($sla_title_id <= 0) {

        echo "<script>
                alert('Please select SLA Title.');
                window.history.back();
              </script>";
        exit;
    }





    if ($example == '') {

        echo "<script>
                alert('Please enter an example.');
                window.history.back();
              </script>";
        exit;
    }

    if ($response_minutes <= 0) {

        echo "<script>
                alert('Response time must be greater than zero.');
                window.history.back();
              </script>";
        exit;
    }

    if ($action_minutes <= 0) {

        echo "<script>
                alert('Action time must be greater than zero.');
                window.history.back();
              </script>";
        exit;
    }

    if ($resolution_minutes <= 0) {

        echo "<script>
                alert('Resolution time must be greater than zero.');
                window.history.back();
              </script>";
        exit;
    }

    if ($escalation_minutes < 0) {
        $escalation_minutes = 0;
    }

    if ($status != 'Active' && $status != 'Inactive') {
        $status = 'Active';
    }


    // ------------------------------------------
    // Check SLA title belongs to current company
    // ------------------------------------------

    $check_title = mysqli_prepare(
        $db,
        "SELECT id
         FROM tbl_sla_title
         WHERE id = ?
           AND company_id = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $check_title,
        "ii",
        $sla_title_id,
        $company_id
    );

    mysqli_stmt_execute($check_title);
    mysqli_stmt_store_result($check_title);

    if (mysqli_stmt_num_rows($check_title) == 0) {

        mysqli_stmt_close($check_title);

        echo "<script>
                alert('Selected SLA Title is invalid.');
                window.location.href='sla_matrix.php?p=1';
              </script>";
        exit;
    }

    mysqli_stmt_close($check_title);


    // ------------------------------------------
    // Prevent same priority under same SLA title
    // ------------------------------------------

    $check_duplicate = mysqli_prepare(
        $db,
        "SELECT id
         FROM tbl_sla_matrix
         WHERE sla_title_id = ?
           AND priority = ?
           AND company_id = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $check_duplicate,
        "iii",
        $sla_title_id,
        $priority,
        $company_id
    );

    mysqli_stmt_execute($check_duplicate);
    mysqli_stmt_store_result($check_duplicate);

    if (mysqli_stmt_num_rows($check_duplicate) > 0) {

        mysqli_stmt_close($check_duplicate);

        echo "<script>
                alert('This priority already exists under the selected SLA Title.');
                window.history.back();
              </script>";
        exit;
    }

    mysqli_stmt_close($check_duplicate);


    // ------------------------------------------
    // Insert SLA matrix
    // ------------------------------------------
//echo "string"; die;
    $insert = mysqli_prepare(
        $db,
        "INSERT INTO tbl_sla_matrix
        (
            sla_title_id,
            priority,
            example,
            response_minutes,
            action_minutes,
            resolution_minutes,
            escalation_minutes,
            status,
            company_id,
            created_at
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())"
    );

    if (!$insert) {

        echo "<script>
                alert('Database error: " .
                addslashes(mysqli_error($db)) .
                "');
                window.history.back();
              </script>";
        exit;
    }

    mysqli_stmt_bind_param(
        $insert,
        "iisiiiisi",
        $sla_title_id,
        $priority,
        $example,
        $response_minutes,
        $action_minutes,
        $resolution_minutes,
        $escalation_minutes,
        $status,
        $company_id
    );

    if (mysqli_stmt_execute($insert)) {

        mysqli_stmt_close($insert);

        echo "<script>
                alert('SLA Matrix created successfully.');
                window.location.href='sla_matrix.php?p=1';
              </script>";
        exit;

    } else {

        $error = mysqli_stmt_error($insert);
        mysqli_stmt_close($insert);

        echo "<script>
                alert('Unable to create SLA Matrix: " .
                addslashes($error) .
                "');
                window.history.back();
              </script>";
        exit;
    }
}
		
  ?>

<style>
			.fa.fa-microphone{
					font-size: 27px;
					float: inline-end;
					bottom: 30px;
					right: 20px;
					position: relative;
					cursor: pointer;
					margin-bottom: -50px;
			}
			@media screen and (max-width:1024px){
				.ticket-formm{
					padding:0;
					margin-top:10px;
				}
			}
		</style>
		
		<style>
 .cross-buttonnn{
	 display:none;
 }
 @media only screen and (max-width:768px){
 .cross-buttonnn{
	 display:inline-block;
 
    color: #fb6c6c;
    font-size: 15px;
	margin-top:0px;
   
	float:right;
 }
 .cross-buttonnn:hover{
	 color:red;
 }
 }
 </style>
<section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12 ticket-formm">
                  <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Add New SLA Matrix</h4>
                      </div>
					  <div style="float:right">
                      <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
                    </div>
                    </div>
                  <div class="box-body">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                
      <form role="form"
      method="post"
      action="add_sla_matrix.php?p=1"
      enctype="multipart/form-data">

    <div class="row">

        <!-- SLA Title -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="sla_title_id">
                    SLA Title <span style="color:red;">*</span>
                </label>

                <select name="sla_title_id"
                        id="sla_title_id"
                        class="form-control select2"
                        required>

                    <option value="">Select SLA Title</option>

                    <?php
                    $company_id = (int)$_SESSION['company_id'];

                    $qry_sla_title = "
                        SELECT id, title
                        FROM tbl_sla_title
                        WHERE company_id = '$company_id'
                        ORDER BY title ASC
                    ";

                    $res_sla_title = mysqli_query($db, $qry_sla_title)
                        or die(mysqli_error($db));

                    while ($row_sla_title = mysqli_fetch_assoc($res_sla_title)) {
                    ?>
                        <option value="<?php echo (int)$row_sla_title['id']; ?>">
                            <?php
                            echo htmlspecialchars(
                                $row_sla_title['title'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </div>
        </div>

        <!-- Priority -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="priority">
                    Priority <span style="color:red;">*</span>
                </label>

                <select name="priority"
                        id="priority"
                        class="form-control"
                        required>

                    <option value="">Select Priority</option>
                     <?php
            echo display_priority(
                $_SESSION['company_id']
            );
            ?>
                </select>
            </div>
        </div>

        <!-- Example -->
        <div class="col-md-12">
            <div class="form-group">
                <label for="example">
                    Example <span style="color:red;">*</span>
                </label>

                <textarea name="example"
                          id="example"
                          class="form-control"
                          rows="3"
                          maxlength="500"
                          placeholder="Example: Major feature not working"
                          required></textarea>
            </div>
        </div>

        <!-- Response Time -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="response_minutes">
                    Response Time <span style="color:red;">*</span>
                </label>

                <div class="input-group">
                    <input type="number"
                           name="response_minutes"
                           id="response_minutes"
                           class="form-control"
                           min="1"
                           step="1"
                           placeholder="Example: 30"
                           required>

                    <span class="input-group-addon">Minutes</span>
                </div>

                <small class="help-block">
                    Example: 30 minutes = 30
                </small>
            </div>
        </div>

        <!-- Action Time -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="action_minutes">
                    Action Time <span style="color:red;">*</span>
                </label>

                <div class="input-group">
                    <input type="number"
                           name="action_minutes"
                           id="action_minutes"
                           class="form-control"
                           min="1"
                           step="1"
                           placeholder="Example: 180"
                           required>

                    <span class="input-group-addon">Minutes</span>
                </div>

                <small class="help-block">
                    Example: 3 hours = 180 minutes
                </small>
            </div>
        </div>

        <!-- Resolution Time -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="resolution_minutes">
                    Resolution Time <span style="color:red;">*</span>
                </label>

                <div class="input-group">
                    <input type="number"
                           name="resolution_minutes"
                           id="resolution_minutes"
                           class="form-control"
                           min="1"
                           step="1"
                           placeholder="Example: 480"
                           required>

                    <span class="input-group-addon">Minutes</span>
                </div>

                <small class="help-block">
                    Example: 8 hours = 480 minutes
                </small>
            </div>
        </div>

        <!-- Escalation Time -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="escalation_minutes">
                    Escalation Time (If Any)
                </label>

                <div class="input-group">
                    <input type="number"
                           name="escalation_minutes"
                           id="escalation_minutes"
                           class="form-control"
                           min="0"
                           step="1"
                           placeholder="Example: 60">

                    <span class="input-group-addon">Minutes</span>
                </div>

                <small class="help-block">
                    Optional: 1 hour = 60 minutes
                </small>
            </div>
        </div>

        <!-- Status -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="status">
                    Status <span style="color:red;">*</span>
                </label>

                <select name="status"
                        id="status"
                        class="form-control"
                        required>

                    <option value="Active" selected>Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>

        <!-- Buttons -->
        <div class="col-md-12">
            <div class="form-actions right" style="text-align:right;">

                <button type="submit"
                        name="submit"
                        class="btn btn-primary no-border-radius">
                    Create
                </button>

                <button type="reset"
                        class="btn default no-border-radius">
                    Reset
                </button>

            </div>
        </div>

    </div>
</form>
			
			
			
                <!--END SAMPLE TABLE PORTLET-->
             
          </div>
                </div>
          </div>
        </section>  
      </div>
<!-- End : Your page Content -->
 
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <script>
function selectTemplate(temp_id) {
    if (temp_id !== "") {
        $.ajax({
            url: 'get_tempdata.php',
            type: 'GET',
            data: { temp_id: temp_id },
            success: function(response) {
                $('#summernote').summernote('code', response); 
            }
        });
    }
}

</script>

  <!-- <script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
 <script>
  CKEDITOR.replace('description', {
    
      extraPlugins: 'colorbutton',
      colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16, FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF, 008080,0000FF,000080,FF00FF,800080',
      colorButton_enableAutomatic: true 
    });  </script>-->
 