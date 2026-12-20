<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

include_once('../config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$company_id = 527;
$batch_size = 100;

/*
|--------------------------------------------------------------------------
| 1. Load all stage mappings for this company once
|--------------------------------------------------------------------------
*/

$mapping_by_stage = array();

$qry_mappings = "
    SELECT
        stage_number,
        stage_name,
        master_stage_status_name
    FROM master_stage_mapping
    WHERE company_id = '$company_id'
      AND stage_number BETWEEN 1 AND 7
";

$rs_mappings = mysqli_query($conn, $qry_mappings)
    or die(mysqli_error($conn));

while ($mapping = mysqli_fetch_assoc($rs_mappings))
{
    $stage_number = (int)$mapping['stage_number'];
    $stage_name = trim($mapping['stage_name']);
    $mapped_status = trim($mapping['master_stage_status_name']);

    if ($stage_name == '' || $mapped_status == '')
    {
        continue;
    }

    if (!isset($mapping_by_stage[$stage_number][$stage_name]))
    {
        $mapping_by_stage[$stage_number][$stage_name] = $mapped_status;
    }
}

/*
|--------------------------------------------------------------------------
| 2. Fetch revenue due tickets and stages
|--------------------------------------------------------------------------
*/

$qry_tickets = "
    SELECT
        r.tkt_id,
        r.master_status AS current_master_status,
        s.stage1,
        s.stage2,
        s.stage3,
        s.stage4,
        s.stage5,
        s.stage6,
        s.stage7
    FROM revenue_due_master AS r

    INNER JOIN stage_master_status AS s
        ON s.cust_id = r.tkt_id
       AND s.company_id = r.company_id

    WHERE r.company_id = '$company_id'
";

$rs_tickets = mysqli_query($conn, $qry_tickets)
    or die(mysqli_error($conn));

$pending_updates = array();

$checked = 0;
$changed = 0;
$no_mapping = 0;

/*
|--------------------------------------------------------------------------
| 3. Calculate master status and prepare updates
|--------------------------------------------------------------------------
*/

while ($ticket = mysqli_fetch_assoc($rs_tickets))
{
    $checked++;
    $new_status = '';

    for ($i = 7; $i >= 1; $i--)
    {
        $stage_value = trim($ticket['stage' . $i]);

        if ($stage_value == '' || strtoupper($stage_value) == 'NA')
        {
            continue;
        }

        if (isset($mapping_by_stage[$i][$stage_value]))
        {
            $new_status = $mapping_by_stage[$i][$stage_value];
            break;
        }
    }

    if ($new_status == '')
    {
        $no_mapping++;
        continue;
    }

    if ((string)$ticket['current_master_status'] === (string)$new_status)
    {
        continue;
    }

    $tkt_id = (int)$ticket['tkt_id'];
    $pending_updates[$tkt_id] = $new_status;

    if (php8_count($pending_updates) >= $batch_size)
    {
        update_master_status_batch(
            $conn,
            $company_id,
            $pending_updates,
            $changed
        );

        $pending_updates = array();
    }
}

/*
|--------------------------------------------------------------------------
| 4. Update final batch
|--------------------------------------------------------------------------
*/

if (!empty($pending_updates))
{
    update_master_status_batch(
        $conn,
        $company_id,
        $pending_updates,
        $changed
    );
}

echo "Tickets checked: " . $checked . "<br>";
echo "Master Status changed: " . $changed . "<br>";
echo "No mapping found: " . $no_mapping . "<br>";

/*
|--------------------------------------------------------------------------
| Batch update function
|--------------------------------------------------------------------------
*/

function update_master_status_batch(
    $conn,
    $company_id,
    $updates,
    &$changed
)
{
    if (empty($updates))
    {
        return;
    }

    $cases = array();
    $ticket_ids = array();

    foreach ($updates as $tkt_id => $new_status)
    {
        $tkt_id = (int)$tkt_id;

        $status_sql = mysqli_real_escape_string(
            $conn,
            $new_status
        );

        $cases[] = "WHEN $tkt_id THEN '$status_sql'";
        $ticket_ids[] = $tkt_id;
    }

    $case_sql = implode("\n", $cases);
    $ids_sql = implode(',', $ticket_ids);

    $new_status_sql = "
        CASE r.tkt_id
            $case_sql
            ELSE r.master_status
        END
    ";

    $qry_update = "
        UPDATE revenue_due_master AS r
        SET
            r.master_status_last_updated = NOW(),
            r.master_status = $new_status_sql
        WHERE r.company_id = '$company_id'
          AND r.tkt_id IN ($ids_sql)
          AND NOT (
              r.master_status <=> $new_status_sql
          )
    ";

    mysqli_query($conn, $qry_update)
        or die(mysqli_error($conn));

    $changed += mysqli_affected_rows($conn);
}

?>