<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
include_once "../config.php";

$check_date = date('Y-m-d');

/*****************************************
GET DATA
******************************************/
$qry = "
SELECT 
    p.sno,
    p.contact AS pre_contact,
    DATE(p.add_date) AS pre_date,

    l.sno AS lead_sno,
    l.add_date AS lead_full_date

FROM lead_info_pre p

LEFT JOIN lead_info l
    ON RIGHT(REPLACE(TRIM(p.contact),' ',''),10)
     = RIGHT(REPLACE(TRIM(l.contact),' ',''),10)

WHERE DATE(p.add_date) = '$check_date'
";

$rs = mysqli_query($conn, $qry);

$matched_ids = [];
$unmatched_ids = [];

while($row = mysqli_fetch_assoc($rs))
{
    $sno = $row['sno'];

    $contact_exists = !empty($row['lead_sno']);

    $today_match = false;
    if($contact_exists)
    {
        $today_match = (date('Y-m-d', strtotime($row['lead_full_date'])) == $check_date);
    }

    /*****************************************
    MATCHED
    ******************************************/
    if($contact_exists && $today_match)
    {
        $status = "Matched";
        $reason = "Contact + Date Matched";
        $matched_ids[] = $sno;
    }
    else
    {
        $status = "Unmatched";

        if(!$contact_exists)
        {
            $reason = "New Lead (Not Found In System)";
        }
        else
        {
            if($today_match)
            {
                $reason = "Already Matched";
            }
            else
            {
                // 🔥 IMPORTANT FIX HERE
                $old_date = date('Y-m-d', strtotime($row['lead_full_date']));
                $reason = "Lead Already Exists In System (Last Entry Date: $old_date)";
            }
        }

        $unmatched_ids[] = $sno;
    }

    /*****************************************
    UPDATE
    ******************************************/
    $reason_safe = mysqli_real_escape_string($conn, $reason);

    mysqli_query($conn,"
        UPDATE lead_info_pre
        SET matched_status='$status',
            unmatched_reason='$reason_safe'
        WHERE sno='$sno'
    ");
}

/*****************************************
OUTPUT
******************************************/
echo "<h2>Matched: ".php8_count($matched_ids)."</h2>";
echo implode(', ', $matched_ids);

echo "<hr>";

echo "<h2>Unmatched: ".php8_count($unmatched_ids)."</h2>";
echo implode(', ', $unmatched_ids);

echo "<hr>";

echo "<b>Done Successfully</b>";
?>