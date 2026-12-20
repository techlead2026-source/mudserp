<?php


function loadContractData($conn)
{
    static $contractData = null;

    // Already loaded
    if ($contractData !== null) {
        return $contractData;
    }

    $contractData = array();

    $qry = "SELECT distributor,
                   sub_contract,
                   receivable_amt
            FROM contract
            WHERE company = '" . mysqli_real_escape_string($conn, $_SESSION['company']) . "'
            ORDER BY sno DESC";

    $res = mysqli_query($conn, $qry);

    while ($row = mysqli_fetch_assoc($res)) {

        $distributor  = trim($row['distributor']);
        $sub_contract = trim($row['sub_contract']);

        if (!isset($contractData[$distributor])) {
            $contractData[$distributor] = array();
        }

        // DESC order means latest record comes first
        $contractData[$distributor][] = array(
            'sub_contract'   => $sub_contract,
            'receivable_amt' => (float)$row['receivable_amt']
        );
    }

    return $contractData;
}

//==================================//

function loadCustomerData($conn)
{
    static $customerData = null;

    // Already loaded
    if ($customerData !== null) {
        return $customerData;
    }

    $customerData = array();

    $qry = "SELECT email, name, contact
            FROM customer
            WHERE company = '" . mysqli_real_escape_string($conn, $_SESSION['company']) . "'";

    $res = mysqli_query($conn, $qry);

    while ($row = mysqli_fetch_assoc($res)) {

        $customerData[$row['email']] = array(
            'email'   => $row['email'],
            'name'    => $row['name'],
            'contact' => $row['contact']
        );
    }

    return $customerData;
}

//=======================================//

function loadUserData($conn)
{
    static $userData = null;

    // Already loaded
    if ($userData !== null) {
        return $userData;
    }

    $userData = array(
        'userid'  => array(),
        'creator' => array()
    );

    $qry = "SELECT userid, name, sno
            FROM user
            WHERE company = '" . mysqli_real_escape_string($conn, $_SESSION['company']) . "'";

    $res = mysqli_query($conn, $qry);

    while ($row = mysqli_fetch_assoc($res)) {

        // User ID => Name
        $userData['userid'][$row['userid']] = $row['name'];

        // Sno => Name
        $userData['creator'][$row['sno']] = $row['name'];
    }

    return $userData;
}