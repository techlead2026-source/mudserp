<!DOCTYPE html>
<?php
include_once "chklogin.php";
if ($val == 1) {

	// print_r($_SESSION);
	// print_r($_POST);
	// die;
	// $get_sno_decode = base64_decode($_GET['customer_id']);

	$get_sno_decode = $_GET["customer_id"];
	visited(
		$_SERVER["REMOTE_ADDR"],
		"Visited:Support Manager/SLA Page",
		$_SERVER["REQUEST_URI"],
		$_SERVER["HTTP_REFERER"]
	);

	if (isset($_POST["submit"])) {
		$qrytransv =
			"select * from support_sla where user_id = '" .
			$get_sno_decode .
			"' and company_id='" .
			$_SESSION["company_id"] .
			"'";
		($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
		$rowtransv = mysql_num_rows($rstransv);
		if ($rowtransv > 0) {
			$qryupdate =
				"update support_sla set sla='" .
				$_POST["editor1"] .
				"' where company_id='" .
				$_SESSION["company_id"] .
				"' and user_id ='" .
				$_POST["customer_id"] .
				"' ";
			($result = mysql_query($qryupdate, $db)) or die(mysql_error($db));
		} else {
			$qryupdate =
				"insert into support_sla (approve_by,sla,company_id,user_id) values('" .
				$_SESSION["user"] .
				"','" .
				$_POST["editor1"] .
				"','" .
				$_SESSION["company_id"] .
				"','" .
				$_POST["customer_id"] .
				"')";
			($result = mysql_query($qryupdate, $db)) or die(mysql_error($db));
		}
		// print_r($_POST);
		// echo $qryupdate;
		//  die;
		if (isset($result)) {
			visited(
				$_SERVER["REMOTE_ADDR"],
				"Visited:Support Manager/SLA/SLA Saved",
				$_SERVER["REQUEST_URI"],
				$_SERVER["HTTP_REFERER"]
			);
			print '<script>alert ("SLA saved successfully");</script>';
		} else {
			print '<script>alert ("There is some error, please try again");</script>';
		}
	}
	$qrytransv =
		"select * from support_sla where company_id='" .
		$_SESSION["company_id"] .
		"' and user_id = '" .
		$get_sno_decode .
		"'";
	($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
	$rowtransv1 = mysql_fetch_array($rstransv);

	$status_approved = $rowtransv1["approve"];

	// print_r($_POST);

	// die;
	// $menu_active="

	$variable = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15];
	foreach ($variable as $key => $value) {
		$ticket_id = "ticket_id" . $value;
		$ticket_id = $_POST[$ticket_id];

		$check = "check" . $value;
		$check = $_POST[$check];

		$latter = "latter" . $value;
		$latter = $_POST[$latter];

		if (!empty($ticket_id) and $check == "on") {

			# code...

			$qrytransv =
				"select * from letter_stage2 where ticket_id='" .
				$ticket_id .
				"' ";
			($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
			$rowtransv1 = mysql_fetch_array($rstransv);
			
			$qry_ticket =
                "select tkt_id,sub_ticket from support_tktdetails where tkt_id='" .
                $ticket_id .
                "' ";
            ($rs_ticket = mysql_query($qry_ticket, $db)) or
                die(mysql_error($db));
            $row_ticket = mysql_fetch_assoc($rs_ticket);

            if ($row_ticket["sub_ticket"]) {
                if ($row_ticket["sub_ticket"] == " A") {
                    $tkt_id = $row_ticket["tkt_id"] . $row_ticket["sub_ticket"];
                } else {
                    $tkt_id = $row_ticket["sub_ticket"];
                }
            } else {
                $tkt_id = $row_ticket["tkt_id"];
            }

			// print_r($rowtransv1);
			// die;

			$ticket_id = $rowtransv1["ticket_id"];
			$st_holder_name = $rowtransv1["1st_holder_name"];
			$caring_of_1stholder = $rowtransv1["caring_of_1stholder"];
			$age_1st = $rowtransv1["age_1st"];
			$adress_1st = $rowtransv1["adress_1st"];
			$pan_1st = $rowtransv1["pan_1st"];
			$nd_holder_name = $rowtransv1["2nd_holder_name"];
			$caring_of_2stholder = $rowtransv1["caring_of_2stholder"];
			$age_2nd = $rowtransv1["age_2nd"];
			$adress_2nd = $rowtransv1["adress_2nd"];
			$pan_2nd = $rowtransv1["pan_2nd"];
			$rd_holder_name = $rowtransv1["3rd_holder_name"];
			$caring_of_3stholder = $rowtransv1["caring_of_3stholder"];
			$aadhar = $rowtransv1["aadhar"];
			$mobile_no = $rowtransv1["mobile_no"];
			$email_id = $rowtransv1["email_id"];
			$new_cml = $rowtransv1["new_cml"];
			$account_no = $rowtransv1["account_no"];
			$ifsc = $rowtransv1["ifsc"];
			$bank_address = $rowtransv1["bank_address"];
			$branch = $rowtransv1["branch"];
			$bank_name = $rowtransv1["bank_name"];
			$rta_mail = $rowtransv1["rta_mail"];
			$rta_phone = $rowtransv1["rta_phone"];
			$rta_adrees = $rowtransv1["rta_adrees"];
			$rta_name = $rowtransv1["rta_name"];
			$folio_old_cml = $rowtransv1["folio_old_cml"];
			$number_of_shares = $rowtransv1["number_of_shares"];
			$register_office_address = $rowtransv1["register_office_address"];
			$company_name = $rowtransv1["company_name"];
			$st_decesaed_name = $rowtransv1["1st_decesaed_name"];
			$nd_decesaed_name = $rowtransv1["2nd_decesaed_name"];
			$new_cml = $rowtransv1["new_cml"];
			$adress_3rd = $rocvfwtransv1["adress_3rd"];
			$CERTIFICATE_no1 = $rowtransv1["CERTIFICATE_no1"];
			$CERTIFICATE_no2 = $rowtransv1["CERTIFICATE_no2"];
			$CERTIFICATE_no3 = $rowtransv1["CERTIFICATE_no3"];
			$CERTIFICATE_no4 = $rowtransv1["CERTIFICATE_no4"];
			$CERTIFICATE_no5 = $rowtransv1["CERTIFICATE_no5"];
			$DISTINCTIVE_NO_FROM1 = $rowtransv1["DISTINCTIVE_NO_FROM1"];
			$DISTINCTIVE_NO_FROM2 = $rowtransv1["DISTINCTIVE_NO_FROM2"];
			$DISTINCTIVE_NO_FROM3 = $rowtransv1["DISTINCTIVE_NO_FROM3"];
			$DISTINCTIVE_NO_FROM4 = $rowtransv1["DISTINCTIVE_NO_FROM4"];
			$DISTINCTIVE_NO_FROM5 = $rowtransv1["DISTINCTIVE_NO_FROM5"];
			$DISTINCTIVE_no_to1 = $rowtransv1["DISTINCTIVE_no_to1"];
			$DISTINCTIVE_no_to2 = $rowtransv1["DISTINCTIVE_no_to2"];
			$DISTINCTIVE_no_to3 = $rowtransv1["DISTINCTIVE_no_to3"];
			$DISTINCTIVE_no_to4 = $rowtransv1["DISTINCTIVE_no_to4"];
			$DISTINCTIVE_no_to5 = $rowtransv1["DISTINCTIVE_no_to5"];
			$SHARES_COVERED_UNDER_CERTIFICATE_no1 =
				$rowtransv1["SHARES_COVERED_UNDER_CERTIFICATE_no1"];
			$SHARES_COVERED_UNDER_CERTIFICATE_no2 =
				$rowtransv1["SHARES_COVERED_UNDER_CERTIFICATE_no2"];
			$SHARES_COVERED_UNDER_CERTIFICATE_no3 =
				$rowtransv1["SHARES_COVERED_UNDER_CERTIFICATE_no3"];
			$SHARES_COVERED_UNDER_CERTIFICATE_no4 =
				$rowtransv1["SHARES_COVERED_UNDER_CERTIFICATE_no4"];
			$SHARES_COVERED_UNDER_CERTIFICATE_no5 =
				$rowtransv1["SHARES_COVERED_UNDER_CERTIFICATE_no5"];
			$RTA_REFERENCE_DATE = $rowtransv1["RTA_REFERENCE_DATE"];
			$ST_LEGAL_HEIR = $rowtransv1["1ST_LEGAL_HEIR"];
			$nd_LEGAL_HEIR = $rowtransv1["2nd_LEGAL_HEIR"];
			$rd_LEGAL_HEIR = $rowtransv1["3rd_LEGAL_HEIR"];
			$th_LEGAL_HEIR = $rowtransv1["4th_LEGAL_HEIR"];
			$age_of_1st_legal_hair = $rowtransv1["age_of_1st_legal_hair"];
			$age_of_2nd_legal_hair = $rowtransv1["age_of_2nd_legal_hair"];
			$age_of_3rd_legal_hair = $rowtransv1["age_of_3rd_legal_hair"];
			$age_of_4th_legal_hair = $rowtransv1["age_of_4th_legal_hair"];
			$relation_with_deceased_of_heir_1 =
				$rowtransv1["relation_with_deceased_of_heir_1"];
			$relation_with_deceased_of_heir_2 =
				$rowtransv1["relation_with_deceased_of_heir_2"];
			$relation_with_deceased_of_heir_3 =
				$rowtransv1["relation_with_deceased_of_heir_3"];
			$relation_with_deceased_of_heir_4 =
				$rowtransv1["relation_with_deceased_of_heir_4"];
			$address_of_legal_heir1 = $rowtransv1["address_of_legal_heir1"];
			$address_of_legal_heir2 = $rowtransv1["address_of_legal_heir2"];
			$address_of_legal_heir3 = $rowtransv1["address_of_legal_heir3"];
			$address_of_legal_heir4 = $rowtransv1["address_of_legal_heir4"];
			$st_date_of_death = date("d-m-Y", $rowtransv1["1st_date_of_death"]);
			$nd_date_of_death = $rowtransv1["2nd_date_of_death"];
			$st_place_of_death = $rowtransv1["1st_place_of_death"];
			$nd_place_of_death = $rowtransv1["2nd_place_of_death"];
			$UNPAID_DIVIDEND = $rowtransv1["UNPAID_DIVIDEND"];
			$IEPF_DIVIDEND = $rowtransv1["IEPF_DIVIDEND"];
			$FINANCIAL_YEARS_FOR_IEPF = $rowtransv1["FINANCIAL_YEARS_FOR_IEPF"];
			$created_by = $rowtransv1["created_by"];
			$pan_3rd = $rowtransv1["pan_3rd"];
			$no_of_shares_transfer_to_iepf =
				$rowtransv1["no_of_shares_transfer_to_iepf"];
			$no_of_shares_lost = $rowtransv1["no_of_shares_lost"];
			$age_3rd = $rowtransv1["age_3rd"];
			
			$isrn = $rowtransv1["new_cml"];
            $face_value = $rowtransv1["old_address"];
            $share_in_words = $rowtransv1["old_name"];
            $client_id = $rowtransv1["adhar_card_name"];

			// print_r($SHARES_COVERED_UNDER_CERTIFICATE_no5);

			// die;

			// die;
			?>




 <?php
 $qrytransv =
 	"select * from template_stage2 where company_id='" .
 	$_SESSION["company_id"] .
 	"' and type ='" .
 	$latter .
 	"' ";
 ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
 $rowtransv1 = mysql_fetch_array($rstransv);

			// print_r($rowtransv1);

			// die;
			?>


                                      <?php
                                      // print_r($CERTIFICATE_no1);

                                      // die;

                                      $cruent_date = date("d-m-Y");
                                      $vars = [
                                      	'{$type_of_case}' => "",
                                      	'{$cruent_date}' => $cruent_date,
                                      	'{$caring_of_1stholder}' => $caring_of_1stholder,
                                      	'{$adress_1st}' => $adress_1st,
                                      	'{$pan_1st}' => $pan_1st,
                                      	'{$pan}' => $pan,
                                      	'{$2nd_holder_name}' => $nd_holder_name,
                                      	'{$caring_of_2stholder}' => $caring_of_2stholder,
                                      	'{$age_1st}' => $age_1st,
                                      	'{$age_2nd}' => $age_2nd,
                                      	'{$age_3rd}' => $age_3rd,
                                      	'{$adress_2nd}' => $adress_2nd,
                                      	'{$adress_3rd}' => $adress_3rd,
                                      	'{$pan_2nd}' => $pan_2nd,
                                      	'{$1st_holder_name}' => $st_holder_name,
                                      	'{$3rd_holder_name}' => $rd_holder_name,
                                      	'{$caring_of_3stholder}' => $caring_of_3stholder,
                                      	'{$aadhar}' => $aadhar,
                                      	'{$mobile_no}' => $mobile_no,
                                      	'{$email_id}' => $email_id,
                                      	'{$company_name}' => $company_name,
                                      	'{$register_office_address}' => $register_office_address,
                                      	'{$number_of_shares}' => $number_of_shares,
                                      	'{$folio_old_cml}' => $folio_old_cml,
                                      	'{$rta_name}' => $rta_name,
                                      	'{$rta_adrees}' => $rta_adrees,
                                      	'{$rta_phone}' => $rta_phone,
                                      	'{$rta_mail}' => $rta_mail,
                                      	'{$bank_name}' => $bank_name,
                                      	'{$branch}' => $branch,
                                      	'{$bank_address}' => $bank_address,
                                      	'{$ifsc}' => $ifsc,
                                      	'{$account_no}' => $account_no,
                                      	'{$ticket_id}' => $tkt_id,
                                      	'{$1st_decesaed_name}' => $st_decesaed_name,
                                      	'{$2nd_decesaed_name}' => $nd_decesaed_name,
                                      	 '{$isrn}' => $isrn,
     '{$face_value}' => $face_value,
     '{$share_in_words}' => $share_in_words,
     '{$client_id}' => $client_id,
                                      	'{$adress_3rd}' => $adress_3rd,
                                      	'{$pan_3rd}' => $pan_3rd,
                                      	// '{$no_of_shares_transfer_to_iepf}',
                                      	'{$no_of_lost_shares}' => $no_of_shares_lost,
                                      	'{$CERTIFICATE_no1}' => $CERTIFICATE_no1,
                                      	'{$CERTIFICATE_no2}' => $CERTIFICATE_no2,
                                      	'{$CERTIFICATE_no3}' => $CERTIFICATE_no3,
                                      	'{$CERTIFICATE_no4}' => $CERTIFICATE_no4,
                                      	'{$CERTIFICATE_no5}' => $CERTIFICATE_no5,
                                      	'{$DISTINCTIVE_NO_FROM1}' => $DISTINCTIVE_NO_FROM1,
                                      	'{$DISTINCTIVE_NO_FROM2}' => $DISTINCTIVE_NO_FROM2,
                                      	'{$DISTINCTIVE_NO_FROM3}' => $DISTINCTIVE_NO_FROM3,
                                      	'{$DISTINCTIVE_NO_FROM4}' => $DISTINCTIVE_NO_FROM4,
                                      	'{$DISTINCTIVE_NO_FROM5}' => $DISTINCTIVE_NO_FROM5,
                                      	'{$DISTINCTIVE_no_to1}' => $DISTINCTIVE_no_to1,
                                      	'{$DISTINCTIVE_no_to2}' => $DISTINCTIVE_no_to2,
                                      	'{$DISTINCTIVE_no_to3}' => $DISTINCTIVE_no_to3,
                                      	'{$DISTINCTIVE_no_to4}' => $DISTINCTIVE_no_to4,
                                      	'{$DISTINCTIVE_no_to5}' => $DISTINCTIVE_no_to5,
                                      	'{$SHARES_COVERED_UNDER_CERTIFICATE_no1}' => $SHARES_COVERED_UNDER_CERTIFICATE_no1,
                                      	'{$SHARES_COVERED_UNDER_CERTIFICATE_no2}' => $SHARES_COVERED_UNDER_CERTIFICATE_no2,
                                      	'{$SHARES_COVERED_UNDER_CERTIFICATE_no3}' => $SHARES_COVERED_UNDER_CERTIFICATE_no3,
                                      	'{$SHARES_COVERED_UNDER_CERTIFICATE_no4}' => $SHARES_COVERED_UNDER_CERTIFICATE_no4,
                                      	'{$SHARES_COVERED_UNDER_CERTIFICATE_no5}' => $SHARES_COVERED_UNDER_CERTIFICATE_no5,
                                      	'{$RTA_REFERENCE_DATE}' => $RTA_REFERENCE_DATE,
                                      	'{$1ST_LEGAL_HEIR}' => $ST_LEGAL_HEIR,
                                      	'{$2nd_LEGAL_HEIR}' => $nd_LEGAL_HEIR,
                                      	'{$3rd_LEGAL_HEIR}' => $rd_LEGAL_HEIR,
                                      	'{$4th_LEGAL_HEIR}' => $th_LEGAL_HEIR,
                                      	'{$age_of_1st_legal_hair}' => $age_of_1st_legal_hair,
                                      	'{$age_of_2nd_legal_hair}' => $age_of_2nd_legal_hair,
                                      	'{$age_of_3rd_legal_hair}' => $age_of_3rd_legal_hair,
                                      	'{$age_of_4th_legal_hair}' => $age_of_4th_legal_hair,
                                      	'{$relation_with_deceased_of_heir_1}' => $relation_with_deceased_of_heir_1,
                                      	'{$relation_with_deceased_of_heir_2}' => $relation_with_deceased_of_heir_2,
                                      	'{$relation_with_deceased_of_heir_3}' => $relation_with_deceased_of_heir_3,
                                      	'{$relation_with_deceased_of_heir_4}' => $relation_with_deceased_of_heir_4,
                                      	'{$address_of_legal_heir1}' => $address_of_legal_heir1,
                                      	'{$address_of_legal_heir2}' => $address_of_legal_heir2,
                                      	'{$address_of_legal_heir3}' => $address_of_legal_heir3,
                                      	'{$address_of_legal_heir4}' => $address_of_legal_heir4,
                                      	'{$1st_date_of_death}' => $st_date_of_death,
                                      	'{$2nd_date_of_death}' => $nd_date_of_death,
                                      	'{$1st_place_of_death}' => $st_place_of_death,
                                      	'{$2nd_place_of_death}' => $nd_place_of_death,
                                      	'{$UNPAID_DIVIDEND}' => $UNPAID_DIVIDEND,
                                      	'{$IEPF_DIVIDEND}' => $IEPF_DIVIDEND,
                                      	'{$FINANCIAL_YEARS_FOR_IEPF}' => $FINANCIAL_YEARS_FOR_IEPF,
                                      	'{$no_of_shares_transfer_to_iepf}' => $no_of_shares_transfer_to_iepf,
                                      	'{$no_of_shares_lost}' => $no_of_shares_lost,
                                      ];
                                      $s = strtr($rowtransv1["text"], $vars);

                                      $qryupdate =
                                      	"insert into template_stage2(status,text,company_id,ticket_id,stage,download_type) values('" .
                                      	$_SESSION["user"] .
                                      	"','" .
                                      	$s .
                                      	"','" .
                                      	$_SESSION["company_id"] .
                                      	"','" .
                                      	$ticket_id .
                                      	"','3','" .
                                      	$latter .
                                      	"')";
                                      ($result = mysql_query(
                                      	$qryupdate,
                                      	$db
                                      )) or die(mysql_error($db));

                                      // print_r($qryupdate);
                                      //   die;

		}
	}
	// die;

	print '<script>alert ("Letter Generate successfully ");window.location="letter_master_stage3.php?p=1";</script>';
	?>

                           
<!-- End : Your page Content -->
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<?php include_once "footer.php"; ?>


<?php
}
?>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

  <script>


	$(document).ready(function(){
		var save = $("#save").hide();
		var save = $("#reset").hide();
	});

	function change(){

		alert("Not editable , Agreement already Approved !! ");

		// var approved = $("#approved").hide();
		// var save = $("#save").show();
		// var reset = $("#reset").show();

	}
  </script>