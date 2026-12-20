<?php
include_once('chklogin.php');

header('Content-Type: application/json');

$response = array(
	'status' => 'error',
	'message' => 'Invalid request.'
);

if ($val == 1)
{
	if (
		isset($_POST['longLivedToken']) && trim($_POST['longLivedToken']) != '' &&
		isset($_POST['page_id']) && trim($_POST['page_id']) != ''
	)
	{
		$page_id = mysql_real_escape_string(trim($_POST['page_id']));
		$company_id = mysql_real_escape_string($_SESSION['company_id']);

		$long_lived_token = mysql_real_escape_string(trim($_POST['longLivedToken']));

		$page_access_token = $long_lived_token;
		if (isset($_POST['pageAccessToken']) && trim($_POST['pageAccessToken']) != '')
		{
			$page_access_token = mysql_real_escape_string(trim($_POST['pageAccessToken']));
		}

		$debug_url = "https://graph.facebook.com/debug_token"
			. "?input_token=".$page_access_token
			. "&access_token=".$app_id."|".$app_secret;

		$debug_response = file_get_contents($debug_url);
		$debug_data = json_decode($debug_response, true);

		if (
			isset($debug_data['data']['expires_at']) &&
			$debug_data['data']['expires_at'] > 0
		)
		{
			$token_expire_date = date('Y-m-d H:i:s', $debug_data['data']['expires_at']);
		}
		else
		{
			$token_expire_date = date('Y-m-d H:i:s', time() + (3600 * 24 * 60));
		}

		$qry_exist = "
			SELECT sno
			FROM facebook_account_details
			WHERE TRIM(page_id) = '".$page_id."'
			  AND company_id = '".$company_id."'
			LIMIT 1
		";

		$rs_exist = mysql_query($qry_exist);

		if ($rs_exist && mysql_num_rows($rs_exist) > 0)
		{
			$row_exist = mysql_fetch_assoc($rs_exist);
			$sno = $row_exist['sno'];

			$qry_update = "
				UPDATE facebook_account_details
				SET
					page_acces_token = '".$page_access_token."',
					long_access_token = '".$long_lived_token."',
					token_genrate_date = '".$token_expire_date."'
				WHERE sno = '".$sno."'
				  AND company_id = '".$company_id."'
			";

			$rs_update = mysql_query($qry_update);

			if ($rs_update)
			{
				$response['status'] = 'success';
				$response['message'] = 'Facebook token saved successfully.';
			}
			else
			{
				$response['message'] = 'Token update failed: '.mysql_error();
			}
		}
		else
		{
			$response['message'] = 'Facebook account row not found for this Page ID and Company.';
		}
	}
	else
	{
		$response['message'] = 'Token or Page ID missing.';
	}
}
else
{
	$response['message'] = 'Login session expired.';
}

echo json_encode($response);
?>