<!--<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">-->
<!--<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>-->
<!--<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>-->
<!------ Include the above in your HEAD tag ---------->
 <!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited Update Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		 
	 				  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->
      <!-- Content Wrapper. Contains page content -->
     
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Team Structure</li>
          </ol>
        </section>
          
<!--           <div class="container" style="margin-top:30px;">
    <div class="row">
        <div class="col-md-4">
            <ul id="tree1w">
                
                <li><a href="#">TECH</a>

                    <ul>
                        <li>Company Maintenance</li>
                        <li>Employees
                            <ul>
                                <li>Reports
                                    <ul>
                                        <li>Report1</li>
                                        <li>Report2</li>
                                        <li>Report3</li>
                                    </ul>
                                </li>
                                <li>Employee Maint.</li>
                            </ul>
                        </li>
                        <li>Human Resources</li>
                    </ul>
                </li>
                 
            </ul>
        </div>
         
    </div>
</div>-->
        <section class="content-header">
          <h1>Team Structure</h1>
        </section>
        <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-user"></i>
                  Team Structure
                </div>
              </div>
              <div class="portlet-body form">
                  <!--=====================-->
                  <?php
                  $qry_level4="select name,userid,emp_post,designation from user where userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_level4=mysql_query($qry_level4) or die(mysql_error($db));
                 echo "<ul id='tree1'>";
                while($row_level4=mysql_fetch_array($rs_level4))
                    {
//                    echo "Level :- 1";
                        echo '<li>'.$row_level4['name'].' (Level-4) - '.$row_level4['designation'].'';
                         $qry_level3="select name,emp_post from user where manager='".$row_level4['name']."' and company_id='".$_SESSION['company_id']."'   ORDER BY `name` ASC";
                        $rs_level3=mysql_query($qry_level3) or die(mysql_error($db));
                        $check3 = mysql_num_rows($rs_level3);
                        if($check3>0){
                            echo "<ul>";
                                while($row_level3=mysql_fetch_array($rs_level3))
                                {
//                                    echo "Level :- 2";
                                      echo '<li>'.$row_level3['name'].' (Level-3) - '.$row_level3['emp_post'].'';
                                      
                                      $qry_level3_1="select name,emp_post from user where manager='".$row_level3['name']."' and company_id='".$_SESSION['company_id']."'   ORDER BY `name` ASC";
                                        $rs_level3_1=mysql_query($qry_level3_1) or die(mysql_error($db));
                                        $check3_1 = mysql_num_rows($rs_level3_1);
                                        if($check3_1>0){
                                            echo "<ul>";
                                                while($row_level3_1=mysql_fetch_array($rs_level3_1))
                                                {
//                                                    echo "Level :- 3";
                                                      echo '<li>'.$row_level3_1['name'].' (Level-2)  - '.$row_level3_1['emp_post'].'';
                                                       $qry_level3_1_2="select name,emp_post from user where manager='".$row_level3_1['name']."' and company_id='".$_SESSION['company_id']."'   ORDER BY `name` ASC";
                                                        $rs_level3_1_2=mysql_query($qry_level3_1_2) or die(mysql_error($db));
                                                        $check3_1_3 = mysql_num_rows($rs_level3_1_2);
                                                        if($check3_1_3>0){
                                                            echo "<ul>";
                                                                while($row_level3_1_3=mysql_fetch_array($rs_level3_1_2))
                                                                {
//                                                                    echo "Level :- 4";
                                                                      echo '<li>'.$row_level3_1_3['name'].' (Level-1) - '.$row_level3_1_3['emp_post'].'</li>';


                                                                }
                                                            echo "</ul>";
                                                        }
                                                        echo "</li>";
                                                      
                                                }
                                            echo "</ul>";
                                        }
                                        echo "</li>";
                                }
                            echo "</ul>";
                        }
                      echo "</li>";
                    }
                  echo "</ul>";
                  ?>
                 
              </div>
            </div>
          </div>
          
        </div>
      </div>
      </div>
      
      <?php 
      
     
?>
<!----------------------- End : Your page Content ----------------------->


 <?php include_once("footer.php"); ?>
 
 <?php
}

	 ?>
<style>
    .tree, .tree ul {
    margin:0;
    padding:0;
    list-style:none
}
.tree ul {
    margin-left:1em;
    position:relative
}
.tree ul ul {
    margin-left:.5em
}
.tree ul:before {
    content:"";
    display:block;
    width:0;
    position:absolute;
    top:0;
    bottom:0;
    left:0;
    border-left:1px solid
}
.tree li {
    margin:0;
    padding:0 1em;
    line-height:2em;
    color:#369;
    font-weight:700;
    position:relative;    font-size: 20px;
}
.tree ul li:before {
    content:"";
    display:block;
    width:10px;
    height:0;
    border-top:1px solid;
    margin-top:-1px;
    position:absolute;
    top:1em;
    left:0
}
.tree ul li:last-child:before {
    background:#fff;
    height:auto;
    top:1em;
    bottom:0
}
.indicator {
    margin-right:5px;
}
.tree li a {
    text-decoration: none;
    color:#369;
}
.tree li button, .tree li button:active, .tree li button:focus {
    text-decoration: none;
    color:#369;
    border:none;
    background:transparent;
    margin:0px 0px 0px 0px;
    padding:0px 0px 0px 0px;
    outline: 0;
}
    </style>
    <script>
    
    $.fn.extend({
    treed: function (o) {
      
      var openedClass = 'glyphicon-minus-sign';
      var closedClass = 'glyphicon-plus-sign';
      
      if (typeof o != 'undefined'){
        if (typeof o.openedClass != 'undefined'){
        openedClass = o.openedClass;
        }
        if (typeof o.closedClass != 'undefined'){
        closedClass = o.closedClass;
        }
      };
      
        //initialize each of the top levels
        var tree = $(this);
        tree.addClass("tree");
        tree.find('li').has("ul").each(function () {
            var branch = $(this); //li with children ul
            branch.prepend("<i class='indicator glyphicon " + closedClass + "'></i>");
            branch.addClass('branch');
            branch.on('click', function (e) {
                if (this == e.target) {
                    var icon = $(this).children('i:first');
                    icon.toggleClass(openedClass + " " + closedClass);
                    $(this).children().children().toggle();
                }
            })
            branch.children().children().toggle();
        });
        //fire event from the dynamically added icon
      tree.find('.branch .indicator').each(function(){
        $(this).on('click', function () {
            $(this).closest('li').click();
        });
      });
        //fire event to open branch if the li contains an anchor instead of text
        tree.find('.branch>a').each(function () {
            $(this).on('click', function (e) {
                $(this).closest('li').click();
                e.preventDefault();
            });
        });
        //fire event to open branch if the li contains a button instead of text
        tree.find('.branch>button').each(function () {
            $(this).on('click', function (e) {
                $(this).closest('li').click();
                e.preventDefault();
            });
        });
    }
});

//Initialization of treeviews

$('#tree1').treed();

$('#tree2').treed({openedClass:'glyphicon-folder-open', closedClass:'glyphicon-folder-close'});

$('#tree3').treed({openedClass:'glyphicon-chevron-right', closedClass:'glyphicon-chevron-down'});

    </script>