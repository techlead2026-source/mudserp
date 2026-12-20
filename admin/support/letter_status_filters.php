<?php

function letterStatusFilters($input)
{
    $keys = array('tkt_id', 'userid', 'service', 'assign_to',
        'stage1', 'stage2', 'stage3', 'stage4', 'stage5', 'stage6', 'stage7');
    $filters = array();
    foreach ($keys as $key) {
        if (isset($input[$key]) && is_string($input[$key]) && $input[$key] !== '') {
            $filters[$key] = $input[$key];
        }
    }
    return $filters;
}

function letterStatusTicketConditions($conn, $filters)
{
    $sql = '';
    if (isset($filters['tkt_id'])) {
        $prefix = strtr($filters['tkt_id'], array('!' => '!!', '%' => '!%', '_' => '!_'));
        $pattern = mysqli_real_escape_string($conn, $prefix . '%');
        $sql .= " AND (t.sub_ticket LIKE '$pattern' ESCAPE '!' OR t.tkt_id LIKE '$pattern' ESCAPE '!')";
    }
    foreach (array('assign_to', 'service') as $field) {
        if (isset($filters[$field])) {
            $value = mysqli_real_escape_string($conn, $filters[$field]);
            $sql .= " AND t.$field = '$value'";
        }
    }
    return $sql;
}

function letterStatusStageIds($conn, $companyId, $filters)
{
    $companyId = (int)$companyId;
    $sql = "SELECT MAX(s.id) AS id
            FROM stage_master_status AS s
            WHERE s.company_id = $companyId
              AND s.cust_email <> ''";
    if (isset($filters['userid'])) {
        $email = mysqli_real_escape_string($conn, $filters['userid']);
        $sql .= " AND s.cust_email = '$email'";
    }
    for ($stage = 1; $stage <= 7; $stage++) {
        $field = 'stage' . $stage;
        if (isset($filters[$field])) {
            $value = mysqli_real_escape_string($conn, $filters[$field]);
            $sql .= " AND s.$field = '$value'";
        }
    }
    $ticketConditions = letterStatusTicketConditions($conn, $filters);
    return $sql . " AND EXISTS (
        SELECT 1 FROM support_tktdetails AS t
        WHERE t.company_id = s.company_id
          AND t.tkt_id = s.cust_id
          AND t.cust_id = s.cust_email
          $ticketConditions
    ) GROUP BY s.cust_id";
}

function letterStatusTicketOrder()
{
    return 't.sub_ticket, t.script_id, t.assign_to, t.service, t.date,
            t.name_of_script, t.no_of_shares, t.add_by, t.broker_name, t.drive_link';
}
