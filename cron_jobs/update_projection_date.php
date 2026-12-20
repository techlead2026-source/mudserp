<?php

include_once('../config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$company_id = 527;

$qry_update = "
    UPDATE revenue_due_master AS r

    INNER JOIN revenue_projection_master AS p
        ON p.company_id = r.company_id
       AND TRIM(p.master_status) = TRIM(r.master_status)

    SET
        r.date = DATE_ADD(
            DATE(r.master_status_last_updated),
            INTERVAL IFNULL(p.month_from_creation, 0) MONTH
        )

    WHERE r.company_id = '$company_id'
      AND TRIM(IFNULL(r.master_status, '')) <> ''
      AND r.master_status_last_updated IS NOT NULL
      AND r.master_status_last_updated <> '0000-00-00'
      AND r.master_status_last_updated <> '0000-00-00 00:00:00'
	  
";

mysqli_query($conn, $qry_update)
    or die(mysqli_error($conn));

echo "Revenue Due Date Updated: " . mysqli_affected_rows($conn);

?>