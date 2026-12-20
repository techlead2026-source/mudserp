<?php

function stage5ReportFilters($request)
{ 
    $fields = array(
        'tkt_id', 'userid', 'stage1', 'stage2', 'stage3', 'stage4',
        'stage5', 'stage6', 'stage7', 'log_start_date', 'log_end_date'
    );
    $filters = array();

    foreach ($fields as $field) {
        if (isset($request[$field]) && is_string($request[$field]) && $request[$field] !== '') {
            $filters[$field] = $request[$field];
        }
    }

    return $filters;
}

function stage5ReportDate($value)
{
    foreach (array('d-m-Y', 'Y-m-d') as $format) {
        $date = DateTime::createFromFormat('!' . $format, $value);
        if ($date && $date->format($format) === $value) {
            return $date->format('Y-m-d');
        }
    }

    return false;
}

function stage5ReportFrom($conn, $companyId, $filters)
{
    $companyId = (int) $companyId;
    $sql = " FROM stage_master_status
        INNER JOIN support_tktdetails
            ON support_tktdetails.tkt_id = stage_master_status.cust_id
           AND support_tktdetails.cust_id = stage_master_status.cust_email
           AND support_tktdetails.company_id = stage_master_status.company_id
        WHERE stage_master_status.company_id = $companyId
          AND stage_master_status.cust_email != ''";

    if (isset($filters['tkt_id'])) {
        $ticket = mysqli_real_escape_string($conn, $filters['tkt_id']);
        $sql .= " AND (support_tktdetails.sub_ticket LIKE '$ticket%'
                      OR support_tktdetails.tkt_id LIKE '$ticket%')";
    }

    if (isset($filters['userid'])) {
        $email = mysqli_real_escape_string($conn, $filters['userid']);
        $sql .= " AND stage_master_status.cust_email = '$email'";
    }

    for ($stage = 1; $stage <= 7; $stage++) {
        $field = 'stage' . $stage;
        if (isset($filters[$field])) {
            $status = mysqli_real_escape_string($conn, $filters[$field]);
            $sql .= " AND stage_master_status.$field = '$status'";
        }
    }

    if (isset($filters['log_start_date'])) {
        $from = stage5ReportDate($filters['log_start_date']);
        $to = isset($filters['log_end_date'])
            ? stage5ReportDate($filters['log_end_date'])
            : date('Y-m-d');

        if ($from === false || $to === false || $from > $to) {
            $sql .= ' AND 1 = 0';
        } else {
            $sql .= " AND EXISTS (
                SELECT 1
                FROM stage_status_log
                WHERE stage_status_log.ticket_id = stage_master_status.cust_id
                  AND stage_status_log.stage_number = '5'
                  AND stage_status_log.cruent_updated >= '$from'
                  AND stage_status_log.cruent_updated < DATE_ADD('$to', INTERVAL 1 DAY)
            )";
        }
    }

    return $sql . ' GROUP BY stage_master_status.cust_id';
}
