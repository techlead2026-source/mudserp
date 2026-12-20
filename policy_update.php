<?php 
ini_set('display_errors','0');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');
define('MUDS_POLICY_ENTRY',true);
require_once __DIR__.'/policy_workflow.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    header('Content-Type: application/json; charset=utf-8');
    $state='invalid';
    if (isset($_POST['token']) && isset($_SERVER['HTTP_X_POLICY_APPROVAL']) && $_SERVER['HTTP_X_POLICY_APPROVAL']==='1') {
        ob_start();
        try {
            require_once __DIR__.'/config.php';
            if (!isset($conn) || !$conn) throw new PolicyProblem('Database unavailable.');
            $state=pwApprove($_POST['token']);
        } catch (Exception $e) { error_log('Policy approval: '.$e->getMessage()); $state='error'; }
        ob_end_clean();
    }
    echo json_encode(array('state'=>$state));
    exit;
}
$nonce=bin2hex(pwRandom(16));
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; script-src 'nonce-$nonce'; connect-src 'self'; base-uri 'none'; frame-ancestors 'none'");
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Revised payment terms | Muds</title>
<style>body{margin:0;display:grid;min-height:100vh;place-items:center;background:#f1f5f8;color:#15354e;font:16px/1.6 Arial,sans-serif}main{max-width:510px;padding:36px;margin:18px;background:white;border-radius:12px;border-top:5px solid #14766d;box-shadow:0 10px 30px #17324912}small{color:#14766d;font-weight:bold;letter-spacing:1px}h1{font-size:26px;line-height:1.25}footer{border-top:1px solid #dde6eb;padding-top:16px;font-size:14px}</style></head>
<body><main><small>MUDS MANAGEMENT PRIVATE LIMITED</small>
<h1 id="title">Revised payment terms</h1><p id="message" aria-live="polite">Please open the approval link from your email in a browser with JavaScript enabled.</p>
<footer>Questions? Email customercare@muds.co.in</footer></main>
<script nonce="<?=$nonce?>">
(function(){
 var token=location.hash.slice(1);
 if(!/^[A-Za-z0-9_-]{43,4096}$/.test(token)) return;
 function show(title,text){document.getElementById('title').textContent=title;document.getElementById('message').textContent=text;}
 function submit(){
   if(document.visibilityState==='hidden'||document.prerendering) return;
   document.removeEventListener('visibilitychange',submit);
   document.removeEventListener('prerenderingchange',submit);
   show('Revised payment terms','Recording your approval…');
   fetch(location.pathname,{method:'POST',credentials:'omit',headers:{'Content-Type':'application/x-www-form-urlencoded','X-Policy-Approval':'1'},body:'token='+encodeURIComponent(token)})
   .then(function(r){return r.json();}).then(function(r){
     if(r.state==='approved') show('Thank you for your approval.','Your approval of the revised payment terms has been recorded.');
     else if(r.state==='already') show('Approval already recorded','No further action is required.');
     else if(r.state==='invalid') show('Invalid approval link','Please use the original link in your email.');
     else throw new Error();
   }).catch(function(){show('Unable to confirm your approval','Please reopen the original email link or contact us for assistance.');});
 }
 document.addEventListener('visibilitychange',submit);
 document.addEventListener('prerenderingchange',submit);
 submit();
})();
</script></body></html>
