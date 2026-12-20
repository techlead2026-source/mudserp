<!DOCTYPE html>
<html>

<head>

</head>

<body>

  <?php

  $q = $_REQUEST['q'];

  include_once('chklogin.php');
  if ($val == 1) {
    $qrypro = "select * from products WHERE category = '" . mysql_real_escape_string($q) . "' and company='" . mysql_real_escape_string($_SESSION['company']) . "'";
    $rspro = mysql_query($qrypro, $db) or die(mysql_error($db));
    $pro = '<option value="">Select Product/Service</option>';
    while ($rowpro = mysql_fetch_assoc($rspro)) {
      $pro .= '<option value="' . htmlentities($rowpro['product']) . '">' . $rowpro['product'] . '</option>';
    }

    $qryser = "select * from services WHERE category = '" . mysql_real_escape_string($q) . "' and company='" . mysql_real_escape_string($_SESSION['company']) . "'";
    $rsser = mysql_query($qryser, $db) or die(mysql_error($db));

    while ($rowser = mysql_fetch_assoc($rsser)) {
      $pro .= '<option value="' . htmlentities($rowser['service']) . '">' . $rowser['service'] . '</option>';
    }

    echo $pro;

    mysql_close($db);
  }

  ?>
</body>

</html>