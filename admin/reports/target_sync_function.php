<?php 
include_once('chklogin.php');

function sync_target_to_ns9($source_target_id)
{
    global $conn;

    $source_target_id = (int)$source_target_id;

    if ($source_target_id <= 0)
    {
        return false;
    }

    $qry = "
        SELECT
            sno,
            emp_id,
            month,
            Year,
            target_amt,
            fixed_target_amt,
            variable_target_amt,
            target_per,
            target_cr,
            l_trg_report,
            l_trg_convert,
            s_conv_ratio,
            target_type,
            emp_type,
            lead
        FROM emp_target
        WHERE sno = '".$source_target_id."'
        LIMIT 1
    ";

    $rs = mysqli_query($conn, $qry);

    if (!$rs || mysqli_num_rows($rs) == 0)
    {
        return false;
    }

    $row = mysqli_fetch_assoc($rs);


    $payload = array(
        'source_target_id'    => (int)$row['sno'],
        'source_user_id'      => (int)$row['emp_id'],
        'month'               => $row['month'],
        'year'                => $row['Year'],
        'target_amt'          => $row['target_amt'],
        'fixed_target_amt'    => $row['fixed_target_amt'],
        'variable_target_amt' => $row['variable_target_amt'],
        'target_per'          => $row['target_per'],
        'target_cr'           => $row['target_cr'],
        'l_trg_report'        => $row['l_trg_report'],
        'l_trg_convert'       => $row['l_trg_convert'],
        's_conv_ratio'        => $row['s_conv_ratio'],
        'target_type'         => $row['target_type'],
        'emp_type'            => $row['emp_type'],
        'lead'                => $row['lead']
    );


    /*
    |--------------------------------------------------------------------------
    | NS9 TARGET SYNC API
    |--------------------------------------------------------------------------
    */

    $api_url = 'https://v1app.borgerp.com/api/ns3api/target_sync.php';

    $api_key = 's3_ns9_2026_8Kx4pQ9mV2rT7wL5nH3cY6aF1zD0sJDevanshnirmal';


    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $api_url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        json_encode($payload)
    );

    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Accept: application/json',
        'X-API-KEY: '.$api_key
    ));

    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);


    $response = curl_exec($ch);


    if ($response === false)
    {
        curl_close($ch);

        return false;
    }


    $http_code = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);


    if ($http_code != 200)
    {
        return false;
    }


    $result = json_decode($response, true);


    if (
        !is_array($result) ||
        !isset($result['status']) ||
        $result['status'] !== true
    )
    {
        return false;
    }


    return true;
}



function delete_target_from_ns9($source_target_id)
{
    $source_target_id = (int)$source_target_id;

    if ($source_target_id <= 0)
    {
        return false;
    }


    $payload = array(
        'action'           => 'delete',
        'source_target_id' => $source_target_id
    );


    /*
    |--------------------------------------------------------------------------
    | NS9 TARGET SYNC API
    |--------------------------------------------------------------------------
    */

  $api_url = 'https://v1app.borgerp.com/api/ns3api/target_sync.php';

      $api_key = 's3_ns9_2026_8Kx4pQ9mV2rT7wL5nH3cY6aF1zD0sJDevanshnirmal';


    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $api_url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        json_encode($payload)
    );

    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Accept: application/json',
        'X-API-KEY: '.$api_key
    ));

    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);


    $response = curl_exec($ch);


    if ($response === false)
    {
        curl_close($ch);

        return false;
    }


    $http_code = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);


    if ($http_code != 200)
    {
        return false;
    }


    $result = json_decode($response, true);


    if (
        !is_array($result) ||
        !isset($result['status']) ||
        $result['status'] !== true
    )
    {
        return false;
    }


    return true;
}

?>