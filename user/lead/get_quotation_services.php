<?php

include_once('chklogin.php');

header('Content-Type: application/json');


$response = array(
    'status' => false,
    'data'   => array()
);


if ($val == 1)
{

    $category_id = isset($_POST['category_id'])
        ? mysql_real_escape_string($_POST['category_id'])
        : '';


    $company_id = mysql_real_escape_string(
        $_SESSION['company_id']
    );


    if ($category_id != '')
    {

        $qry = "
            SELECT
                id,
                service_name,
                description,
                fee,setup_fee
            FROM quotation_service_master
            WHERE category_id = '".$category_id."'
            AND company_id = '".$company_id."'
            AND status = 'Active'
            ORDER BY
                sort_order ASC,
                service_name ASC
        ";


        $rs = mysql_query($qry, $db)
            or die(mysql_error($db));


        while ($row = mysql_fetch_assoc($rs))
        {

            $response['data'][] = array(

                'id' => $row['id'],

                'service_name' => $row['service_name'],

                'description' => $row['description'],

                'fee' => $row['fee']+$row['setup_fee']

            );

        }


        $response['status'] = true;

    }

}


echo json_encode($response);

?>