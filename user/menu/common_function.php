<?php
function department_list($db,$company_id){
    $qrycat="select * from department_list where company_id='".$company_id."'";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $data ="<option value=''>---Department List ---</option>";
    $df='';
    while($row_cat = mysql_fetch_assoc($rscat))
    {  
        $df =  json_decode($row_cat['name']); 
    }
    if($df){
        foreach($df as $re)
        {
            $data .="<option value='$re'>$re</option>";
        }
    }
    return $data; 
}
function licenses_list($db,$company){
    $check = mysql_query("SELECT * FROM user_license_info WHERE status='Unused' and company='".$_SESSION['company']."' and expired_date>=now() ")or die(mysql_error());
    $data ="<option value=''>---License List ---</option>";
    while($row_cat = mysql_fetch_assoc($check))
    {
         $lic_key =$row_cat['lic_key'];
         $data .="<option value='$lic_key'>$lic_key</option>";
    }
    return $data;  
}
function theme_set($db,$company_id){
    $data="skin-blue";
     $ar="SELECT theme_set FROM user WHERE level='admin' and company_id='".$company_id."'";
    $check = mysql_query($ar)or die(mysql_error());
    while($row_cat = mysql_fetch_assoc($check))
    {
         $data ="sidebar-collapse ".$row_cat['theme_set'];
    }
    return $data;  
}
function copy_right($company_id){
     $data="Copyright © 2016-".date('Y');
    return $data;  
}
//echo "RRERO";

?>
<script src=" <?php echo "//".$_SERVER['HTTP_HOST']."/js"; ?>/adminlte.min.js"></script>
<script>
    $(function () {
         $('[data-toggle="control-sidebar"]').controlSidebar()
    $('[data-toggle="offcanvas"]').pushMenu()
    var $pushMenu = $('[data-toggle="offcanvas"]').data('lte.pushmenu')
//    var $controlSidebar = $('[data-toggle="control-sidebar"]').data('lte.controlsidebar')
//    var $layout = $('body').data('lte.layout')
    $(window).on('load', function() {
        // Reinitialize variables on load
//         $('[data-toggle="tooltip"]').tooltip(); 
        $pushMenu = $('[data-toggle="offcanvas"]').data('lte.pushmenu')
        $controlSidebar = $('[data-toggle="control-sidebar"]').data('lte.controlsidebar')
        $layout = $('body').data('lte.layout')
    })
    $pushMenu.expandOnHover();
    if (!$('body').hasClass('sidebar-collapse'))
        $('[data-layout="sidebar-collapse"]').click()
    });
 
       
      </script>    
 