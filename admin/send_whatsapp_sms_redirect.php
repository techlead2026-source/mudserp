<!DOCTYPE html>
<?php

require_once('config.php');
ignore_user_abort(true);
set_time_limit(0);

$ch = curl_init();
// set URL and other appropriate options
curl_setopt($ch, CURLOPT_URL, "https://mudserp.co.in/admin/whatsapp_bulk_data_send.php");
curl_setopt($ch, CURLOPT_HEADER, 0);
// grab URL and pass it to the browser
curl_exec($ch);
// close cURL resource, and free up system resources
curl_close($ch);


$turl = "https://mudserp.co.in/admin/whatsapp_bulk_data_send.php";

$mailss='wget '.$turl.' > /dev/null &';
exec( $mailss );

echo "
  <script type='text/javascript'>
    alert('SMS Sent !!!');
  </script>
";

//header("Location: send_whatsapp_sms.php");

?>