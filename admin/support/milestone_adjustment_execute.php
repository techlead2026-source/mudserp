<?php
include_once('chklogin.php');

if ($val == 1) {
	// ini_set('display_errors', '1');
	// ini_set('display_startup_errors', '1');
	// error_reporting(E_ALL); 
    $company    = $_SESSION['company'];
    $company_id = $_SESSION['company_id'];
	$settlement_at = date('Y-m-d H:i:s');

    if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {

        $id = (int)$_GET['id'];

        mysqli_query($conn, "START TRANSACTION");

        try {

            $query4 = "SELECT * FROM milestone_adjustment
                       WHERE id = '$id'
                       AND company = '$company' AND execution = 0 FOR UPDATE ";

            $result4 = mysqli_query($conn, $query4);

            if (!$result4) {
                throw new Exception(mysqli_error($conn));
            }

            if (mysqli_num_rows($result4) == 0) {
                throw new Exception("Milestone adjustment not found.");
            }

            $milestone_adjustment = mysqli_fetch_assoc($result4);
			if ($milestone_adjustment['execution'] == 1) {
				throw new Exception("Milestone adjustment already executed.");
			}

            //=========================== milestone adjustment START ========================//

            $from_script_id      = $milestone_adjustment['script_id'];
            $milestone_stage     = $milestone_adjustment['milestone_stage'];

            $to_script_id        = $milestone_adjustment['to_script_id'];
            $to_milestone_stage  = $milestone_adjustment['to_milestone_stage'];

            $customer_id         = $milestone_adjustment['customer_id'];
            $customer_name       = $milestone_adjustment['customer_name'];

            $settlement_amount   = $milestone_adjustment['settlement_amount'];
			
            $from_proforma_pre   = $milestone_adjustment['from_proforma_pre'];
            $to_proforma_pre   	 = $milestone_adjustment['to_proforma_pre'];
			
			

            // Check source milestone exists
            // $query1 = "SELECT *
                       // FROM stage_milestone
                       // WHERE agreement_id = '$from_script_id'
                       // AND milestone_stage = '$milestone_stage'
                       // AND company_id = '$company_id'";
					   
		    // Check source milestone
			$query1 = "SELECT *
					   FROM stage_milestone
					   WHERE agreement_id = '$from_script_id'
					   AND company_id = '$company_id'";

			$result1 = mysqli_query($conn, $query1);

			if (!$result1) {
				throw new Exception(mysqli_error($conn));
			}

			$source_milestone_exists = mysqli_num_rows($result1) > 0;

			// Source milestone mandatory only for other milestone stages
			if (
				!$source_milestone_exists &&
				$milestone_stage != 'Final Payment' &&
				$milestone_stage != 'Fresh Payment'
			) {
				throw new Exception("Source milestone not found.");
			}


			// Check destination milestone
			$query2 = "SELECT *
					   FROM stage_milestone
					   WHERE agreement_id = '$to_script_id'
					   AND milestone_stage = '$to_milestone_stage'
					   AND company_id = '$company_id'";

			$result2 = mysqli_query($conn, $query2);

			if (!$result2) {
				throw new Exception(mysqli_error($conn));
			}

			if (mysqli_num_rows($result2) > 0) {

				$stage_milestone_exist = mysqli_fetch_assoc($result2);

				$amount = (int)$stage_milestone_exist['milestone_amount']
						+ (int)$settlement_amount;

				$query3 = "UPDATE stage_milestone
						   SET milestone_amount = '$amount',
							   script_settlement = '$from_script_id',
							   settlement_at = '$settlement_at',
							   settlement_amount = '$settlement_amount'
						   WHERE id = '".$stage_milestone_exist['id']."'
						   AND company_id = '$company_id'";

				if (!mysqli_query($conn, $query3)) {
					throw new Exception(mysqli_error($conn));
				}

			} else {

				$query5 = "INSERT INTO stage_milestone
							(
								milestone_stage,
								milestone_amount,
								cust_id,
								customer_id,
								agreement_id,
								company_id,
								script_settlement,
								settlement_amount,
								settlement_at
							)
							VALUES
							(
								'$to_milestone_stage',
								'$settlement_amount',
								'$customer_id',
								'$customer_name',
								'$to_script_id',
								'$company_id',
								'$from_script_id',
								'$settlement_amount',
								'$settlement_at'
							)";

				if (!mysqli_query($conn, $query5)) {
					throw new Exception(mysqli_error($conn));
				}
			}

            //=========================== milestone adjustment END ========================//
			
			
			//============================Sales pre end================================//
			
			//===============update execution done ===========================//
			
			$updateExecution = "UPDATE milestone_adjustment
                    SET execution = '1'
                    WHERE id = '$id'
                    AND company = '$company'";

			if (!mysqli_query($conn, $updateExecution)) {
				throw new Exception(mysqli_error($conn));
			}

			//===============update execution done ===========================//
			
            mysqli_query($conn, "COMMIT");
			echo '<script>
				alert("Milestone adjustment processed successfully.");
				history.back();
				</script>';
			exit;

        }
		catch (Exception $e) {
            mysqli_query($conn, "ROLLBACK");
			$error_message = addslashes($e->getMessage());

			echo '<script>
				alert("Error: ' . $error_message . '");
				history.back();
			</script>';
			exit;
        }
    }
}
?>