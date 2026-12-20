<?php
die;   
include_once "../config.php";
    
/* Last Processed ID */
$res = mysqli_query($conn, "SELECT last_id FROM ivr_cron_log WHERE id='1'");
$row = mysqli_fetch_assoc($res);
$last_id = (int)$row['last_id'];

/* Latest ID Available */
$resMax = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM tbl_tata_ivr");
$rowMax = mysqli_fetch_assoc($resMax);
$max_id = (int)$rowMax['max_id'];

/* Agar naya data hi nahi hai to exit */
if($max_id <= $last_id){
    exit("No New Records");
}

/* Process only new records */
$sql = "
INSERT INTO ivr_last_call (contact_no, last_call_date, company_id)

SELECT
    contact_no,
    MAX(test_date) AS last_call_date,
    527

FROM
(
    SELECT
        RIGHT(TRIM(test),10) AS contact_no,
        test_date
    FROM tbl_tata_ivr
    WHERE id > '$last_id'
      AND test IS NOT NULL
      AND test <> ''

    UNION ALL

    SELECT
        RIGHT(TRIM(exective_no),10) AS contact_no,
        test_date
    FROM tbl_tata_ivr
    WHERE id > '$last_id'
      AND exective_no IS NOT NULL
      AND exective_no <> ''

) x

GROUP BY contact_no

ON DUPLICATE KEY UPDATE
last_call_date = GREATEST(last_call_date, VALUES(last_call_date));
";

mysqli_query($conn, $sql) or die(mysqli_error($conn));

/* Update Last Processed ID */
mysqli_query($conn, "UPDATE ivr_cron_log SET last_id='$max_id' WHERE id='1'");

echo "Done";
?>