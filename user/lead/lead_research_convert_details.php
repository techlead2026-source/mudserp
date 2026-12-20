<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val == 1) {
	
	function getUserIP() {
		if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
			return $_SERVER['HTTP_CLIENT_IP'];
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			return $_SERVER['HTTP_X_FORWARDED_FOR'];  // If behind proxy
		} else {
			return $_SERVER['REMOTE_ADDR'];
		}
	}

	$ip = getUserIP();


    visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Research Convert Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    $menu_active = "list_ticket";

    // Include layout files
    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");
?>
<!-- Page Content Starts -->

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Manage Lead Details</h1>
		<ul class="nav navbar-nav navbar-right">
			<?php if($_SESSION['research'] == 'yes'){?>
			<li class="cus-btn"><a href="#" onclick="openMiniWindow(); return false;"><i class="fa fa-plus"></i></a></li>
			<?php }?>
			<li>
				<a class="dow-btn" href="download_lead_details_research.php?id=<?php echo $_GET['id']?>" >
					<i class="fa fa-download"></i>
				</a>
			</li>
		</ul>
       <!--- <p class="text-right">
            <a href="download_lead_details_research.php?id=<?php echo $_GET['id'] ?>" class="text-right">
                <button type="submit" class="dow-btn" value="Export Customer Details">
                    <i class="fa fa-download"></i>
                </button>
            </a>
        </p>-->
    </section>

    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <span id="filter_add"></span>
                </div>
            </div>
        </div>
    </section>

    <br>

    <section class="cus-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="box box-primary">
                        <div class="box-header">
                            <div class="caption pull-left">
                                <h4 class="box-title">Manage Lead Details <?= $ip?></h4>
                            </div>

                            <div class="caption pull-right">
                                <?php
                                $idd = trim($_GET['id'], '"');
                                sleep(2);

                                $curl = curl_init();
                                curl_setopt_array($curl, array(
                                    CURLOPT_URL => "http://rosapp.mudserp.co.in/user/research/reserch_convert_lead_data.php?id=" . $idd . "&company_id=527&ip_add=".$ip."",
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_ENCODING => '',
                                    CURLOPT_MAXREDIRS => 10,
                                    CURLOPT_TIMEOUT => 0,
                                    CURLOPT_FOLLOWLOCATION => true,
                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                    CURLOPT_CUSTOMREQUEST => 'GET',
                                    CURLOPT_HTTPHEADER => array(
                                        'Cookie: PHPSESSID=qcpnlp4t77bgp00p53v5o5rs1e'
                                    ),
                                ));

                                $response = curl_exec($curl);
                                curl_close($curl);
                                $response = json_decode($response, true);

                                $i = 1;
                                $valuation_result = 0;

                                foreach ($response as $row) {
                                    $row = json_decode($row, true);
                                    $qrytransv21 = "SELECT * FROM script_master_bouns_year WHERE script_namee='" . $row['company_name'] . "'";
                                    $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
                                    $row11 = mysql_fetch_assoc($rstransv21);
                                    $valuation_result += $row['no_of_shares'] * $row11['last_pricee'];
                                }

                                echo "<b>( Total Deal Size: " . $valuation_result . " )</b>";
                                ?>
                            </div>
                        </div>

                        <!-- DataTables CSS & JS -->
                        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
                        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

                        <div class="box-body">
                            <div class="table-scrollable">
                                <table id="example1" class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th width="1">Sno</th>
                                            <th>Company Name</th>
                                            <th>Investor First Name</th>
											<th>Second Share holder name</th>
											<th>Third Share holder name</th>
                                            <th>Father/Husband First Name</th>
                                            <th>Address</th>
                                            <th>Country</th>
                                            <th>State</th>
                                            <th>District</th>
                                            <th>Pin Code</th>
                                            <th>Folio Number</th>
                                            <th>DP Id-Client Id-Account Number</th>
                                            <th>Number of shares</th>
                                            <th>Live Share price</th>
                                            <th>Valuation</th>
                                            <th>Select IEPF</th>
                                            <th>Date of Transfer to IEPF</th>
                                            <th width="1">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        foreach ($response as $row) {
                                            $row = json_decode($row, true);
                                            $user_id = $_SESSION['user_id'];

                                            if ($_SESSION['research'] == 'yes' && $_SESSION['company_p'] == "yes") {
                                                $company_name = $row['company_name'];
                                            } else {
                                                $company_name = md5($row['company_name']);
                                            }

                                            if ($user_id == "MMPL" || $user_id == 'demo') {
                                                $company_name = $row['company_name'];
                                            }
											
											if($_SESSION['lead_company_encript'] == 'yes'){
												$company_name = $row['company_name'];
											}

                                            $qry_user = "SELECT lead_follio_encript FROM user WHERE userid = '" . $_SESSION['user_id'] . "' AND company_id = '" . $_SESSION['company_id'] . "'";
                                            $rs_user = mysql_query($qry_user, $db) or die(mysql_error($db));
                                            $user = mysql_fetch_assoc($rs_user);

                                            $follio_no = ($user['lead_follio_encript'] == 'yes') ? $row['follio_no'] : md5($row['follio_no']);

                                            $qrytransv21 = "SELECT * FROM script_master_bouns_year WHERE script_namee='" . $row['company_name'] . "'";
                                            $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
                                            $row11 = mysql_fetch_assoc($rstransv21);
                                            $valuation_result = $row['no_of_shares'] * $row11['last_pricee'];
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><input readonly name="company_name<?php echo $i; ?>" value="<?php echo $company_name; ?>"></td>
                                                <td><input readonly name="invester_first_name<?php echo $i; ?>" value="<?php echo $row['invester_first_name']; ?>"></td>
												<td><input readonly type="" name="first_shareholder_name<?php echo $i; ?>" value="<?php echo $row['first_shareholder_name'] ?>" ></td>
												<td><input readonly type="" name="second_shareholder_name<?php echo $i; ?>" value="<?php echo $row['second_shareholder_name'] ?>" ></td>
												
                                                <td><input readonly name="fh_first_name<?php echo $i; ?>" value="<?php echo $row['fh_first_name']; ?>"></td>
                                                <td><input readonly name="address<?php echo $i; ?>" value="<?php echo $row['address']; ?>"></td>
                                                <td><input readonly name="country<?php echo $i; ?>" value="<?php echo $row['country']; ?>"></td>
                                                <td><input readonly name="state<?php echo $i; ?>" value="<?php echo $row['state']; ?>"></td>
                                                <td><input readonly name="district<?php echo $i; ?>" value="<?php echo $row['district']; ?>"></td>
                                                <td><input readonly name="pin_code<?php echo $i; ?>" value="<?php echo $row['pin_code']; ?>"></td>
                                                <td><input readonly name="follio_no<?php echo $i; ?>" value="<?php echo $follio_no; ?>"></td>
                                                <td><input readonly name="account_no<?php echo $i; ?>" value="<?php echo $row['account_no']; ?>"></td>
                                                <td><input readonly name="no_of_shares<?php echo $i; ?>" value="<?php echo $row['no_of_shares']; ?>"></td>
                                                <td><input readonly name="live_share_price<?php echo $i; ?>" value="<?php echo $row11['last_pricee']; ?>"></td>
                                                <td><input readonly value="<?php echo $valuation_result; ?>"></td>
                                                <td><input readonly value="<?php echo $row['ief_type']; ?>"></td>
                                                <td><input readonly value="<?php echo $row['date_of_transfer_ief']; ?>"></td>
                                                <td>
                                                    <a href="http://rosapp.mudserp.co.in/user/research/delete_convert_data.php?id=<?php echo $_GET['id']; ?>&del=<?php echo $row['sno']; ?>">
                                                        <button class="btn btn-warning">Delete</button>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                            $i++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div> <!-- /.table-scrollable -->
                        </div> <!-- /.box-body -->
                    </div> <!-- /.box -->
                </div>
            </div>
        </div>
    </section>
</div> <!-- /.content-wrapper -->

<?php include_once("footer.php"); ?>

<script type="text/javascript">
$(function() {
    $(".delbutton").click(function() {
        var element = $(this);
        var del_id = element.attr("id");
        var info = 'id=' + del_id;

        if (confirm("Are you sure you want to delete this Record?")) {
            $.ajax({
                type: "GET",
                url: "support_ticket_delete.php",
                data: info,
                success: function() {
                    location.reload();
                }
            });

            $(element).closest('tr').remove();
        }
        return false;
    });
});
</script>

   
<script>
function openMiniWindow() {
    window.open(
        "https://rosapp.mudserp.co.in/admin/research/add_script.php?p=1&user_id=<?=$_SESSION['user_id']?>&lead_id=<?= $_GET['id']?>",   // URL to open
        "popupWindow",    // window name
        "width=1200,height=600,scrollbars=yes,resizable=yes"
    );
}
</script>

<?php } ?>
