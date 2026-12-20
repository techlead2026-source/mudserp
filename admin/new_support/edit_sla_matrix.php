
<?php
include_once('chklogin.php'); 




/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		
		
		
		





if (isset($_POST['update_sla_matrix'])) {

    $company_id = isset($_SESSION['company_id'])
        ? (int)$_SESSION['company_id']
        : 0;

    $matrix_id = isset($_POST['matrix_id'])
        ? (int)$_POST['matrix_id']
        : 0;

    $p = isset($_GET['p'])
        ? (int)$_GET['p']
        : 1;

    if ($p < 1) {
        $p = 1;
    }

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


    // Basic validation
    if ($company_id <= 0) {

        echo "<script>
                alert('Invalid company.');
                window.location.href='sla_matrix.php?p=1';
              </script>";
        exit;
    }

    if ($matrix_id <= 0) {

        echo "<script>
                alert('Invalid SLA Matrix ID.');
                window.location.href='sla_matrix.php?p=" . $p . "';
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


    // Verify record belongs to current company
    $check_record = mysqli_prepare(
        $db,
        "SELECT id
         FROM tbl_sla_matrix
         WHERE id = ?
           AND company_id = ?
         LIMIT 1"
    );

    if (!$check_record) {

        echo "<script>
                alert('Database error: " .
                addslashes(mysqli_error($db)) .
                "');
                window.history.back();
              </script>";
        exit;
    }

    mysqli_stmt_bind_param(
        $check_record,
        "ii",
        $matrix_id,
        $company_id
    );

    mysqli_stmt_execute($check_record);
    mysqli_stmt_store_result($check_record);

    if (mysqli_stmt_num_rows($check_record) == 0) {

        mysqli_stmt_close($check_record);

        echo "<script>
                alert('SLA Matrix record not found.');
                window.location.href='sla_matrix.php?p=" . $p . "';
              </script>";
        exit;
    }

    mysqli_stmt_close($check_record);


    // Update only editable fields
    $update = mysqli_prepare(
        $db,
        "UPDATE tbl_sla_matrix
         SET example = ?,
             response_minutes = ?,
             action_minutes = ?,
             resolution_minutes = ?,
             escalation_minutes = ?,
             status = ?
         WHERE id = ?
           AND company_id = ?
         LIMIT 1"
    );

    if (!$update) {

        echo "<script>
                alert('Database error: " .
                addslashes(mysqli_error($db)) .
                "');
                window.history.back();
              </script>";
        exit;
    }

    mysqli_stmt_bind_param(
        $update,
        "siiiisii",
        $example,
        $response_minutes,
        $action_minutes,
        $resolution_minutes,
        $escalation_minutes,
        $status,
        $matrix_id,
        $company_id
    );

    if (mysqli_stmt_execute($update)) {

        mysqli_stmt_close($update);

        echo "<script>
                alert('SLA Matrix updated successfully.');
                window.location.href='sla_matrix.php?p=" . $p . "';
              </script>";
        exit;

    } else {

        $error = mysqli_stmt_error($update);
        mysqli_stmt_close($update);

        echo "<script>
                alert('Unable to update SLA Matrix: " .
                addslashes($error) .
                "');
                window.history.back();
              </script>";
        exit;
    }
}


$matrix_id = $_GET['id'];

$qry_fetch = "select * from tbl_sla_matrix where id='$matrix_id' AND company_id='".$_SESSION['company_id']."'";
$rs_fetch = mysqli_query($db,$qry_fetch);
$row_fetch = mysqli_fetch_assoc($rs_fetch);
		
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
                       <h4 class="box-title">Edit SLA Matrix</h4>
                      </div>
					  <div style="float:right">
                      <a class="btn btn-danger close-buttonnn" href="#" onclick="closeref()"><?= BACK_BUTTON?></a>
                    </div>
                    </div>
                  <div class="box-body">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                
<form role="form"
      method="post"
      action="edit_sla_matrix.php?id=<?php echo $matrix_id; ?>&p=<?php echo $p; ?>">

    <input type="hidden"
           name="matrix_id"
           value="<?php echo $matrix_id; ?>">

    <input type="hidden"
           name="sla_title_id"
           value="<?php echo (int)$row_fetch['sla_title_id']; ?>">

    <div class="row">

        <!-- SLA Title -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="sla_title_display">
                    SLA Title
                </label>

                <select id="sla_title_display"
                        class="form-control select2"
                        disabled>

                    <?php
                    $qry_sla_title = "
                        SELECT id, title
                        FROM tbl_sla_title
                        WHERE company_id = '$company_id'
                        ORDER BY title ASC
                    ";

                    $res_sla_title = mysqli_query($db, $qry_sla_title)
                        or die(mysqli_error($db));

                    while ($row_sla_title = mysqli_fetch_assoc($res_sla_title)) {

                        $selected = (
                            (int)$row_sla_title['id'] ==
                            (int)$row_fetch['sla_title_id']
                        ) ? 'selected' : '';
                    ?>
                        <option
                            value="<?php echo (int)$row_sla_title['id']; ?>"
                            <?php echo $selected; ?>
                        >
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

                <small class="help-block">
                    SLA Title cannot be changed.
                </small>
            </div>
        </div>

        <!-- Priority -->
<!-- Priority -->
<div class="col-md-6">
    <div class="form-group">
        <label for="priority_display">
            Priority
        </label>

        <select id="priority_display"
                class="form-control select2"
                disabled>

            <option value="">Select Priority</option>

            <?php
            echo display_priority(
                $company_id,
                $row_fetch['priority']
            );
            ?>
        </select>

        <small class="help-block">
            Priority cannot be changed.
        </small>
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
                          required><?php
                    echo htmlspecialchars(
                        $row_fetch['example'],
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?></textarea>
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
                           value="<?php echo (int)$row_fetch['response_minutes']; ?>"
                           required>

                    <span class="input-group-addon">Minutes</span>
                </div>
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
                           value="<?php echo (int)$row_fetch['action_minutes']; ?>"
                           required>

                    <span class="input-group-addon">Minutes</span>
                </div>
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
                           value="<?php echo (int)$row_fetch['resolution_minutes']; ?>"
                           required>

                    <span class="input-group-addon">Minutes</span>
                </div>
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
                           value="<?php echo (int)$row_fetch['escalation_minutes']; ?>">

                    <span class="input-group-addon">Minutes</span>
                </div>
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

                    <option value="Active"
                        <?php echo ($row_fetch['status'] == 'Active') ? 'selected' : ''; ?>>
                        Active
                    </option>

                    <option value="Inactive"
                        <?php echo ($row_fetch['status'] == 'Inactive') ? 'selected' : ''; ?>>
                        Inactive
                    </option>
                </select>
            </div>
        </div>

        <!-- Buttons -->
        <div class="col-md-12">
            <div class="form-actions right" style="text-align:right;">

                <button type="submit"
                        name="update_sla_matrix"
                        value="1"
                        class="btn btn-primary no-border-radius">
                    Update
                </button>

                <a href="sla_matrix.php?p=<?php echo $p; ?>"
                   class="btn default no-border-radius">
                    Cancel
                </a>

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
 