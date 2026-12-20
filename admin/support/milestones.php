<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
    {

      visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Milestone Master Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

        $menu_active="milestones";
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
        //---------------------------------------------------------------//
        /*-------------*/   include_once("head.php");       /*----------*/
        /*-------------*/   include_once("header.php");     /*----------*/
        /*-------------*/   include_once("sidebar1.php");    /*----------*/
        //==============================================================//

    ?>

<!----------------------- Start : Your page Content ----------------------->

<section class="content-header col-md-12">
<div class="row">
    <div class="col-md-12 text-right" style="margin-bottom:10px;">
        <button onclick="toggleAddPanel()" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add New Milestone</button>

    </div>
</div>
</section>

<section id="addMilestonePanel" style="display:none;">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="box box-primary">
                <div class="box-header">
                    <h4 class="box-title">Add Milestone</h4>
                </div>

                <div class="box-body">
                    <div class="form-group col-md-6">
					<label for="new_milestone_name" >Milestone Name</label>
                        <input type="text" id="new_milestone_name"
                               class="form-control"
                               placeholder="Milestone Name">
                    </div>
					 <div class="form-group col-md-6">
					<label for="new_service" >Prduct/Service</label> <br>
                         <select name="service" id="new_service" class="form-control ">
							<option value="">-- Select Service --</option>
							<?php
								$qryservice = "select sno, service from services where company_id='".$_SESSION['company_id']."' order by service ASC";
								$rsservice = mysqli_query($conn, $qryservice) or die(mysqli_error($conn));
								while ($rowservice = mysqli_fetch_array($rsservice))
								{
									?>
									<option value="<?=$rowservice['service'];?>"><?=$rowservice['service'];?></option>
									<?php
								}
							?>
						</select>
                    </div>

                    <button onclick="addMilestone()" class="btn btn-primary">
                        Save
                    </button>

                    <div id="add_milestone_msg" style="margin-top:10px;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="cus-list">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Manage Milestones </h4>
                                </div>
                            </div>
                            <div class="box-body">
                            <div class="table-scrollable">
                                <table class="table table-bordered table-hover" id="milestone_table">
                                    <thead>
                                        <tr>
                                            <th width="8%">S.No</th>
                                            <th>Milestone Name</th>
                                            <th>Product/Service</th>
                                            <th width="10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="milestone_tbody">
                                        <?php
                                            $qrymilestone = "select * from milestones where company_id='".$_SESSION['company_id']."' order by id ASC";
                                            $rsmilestone = mysqli_query($conn, $qrymilestone) or die (mysqli_error($conn));
                                            $i=1;
                                            while ($row = mysqli_fetch_array($rsmilestone))
                                            {
                                                ?>
                                                <tr id="milestone_row_<?=$row['id'];?>">
                                                    <td class="sno_cell"><?=$i;?></td>
                                                    <td>
                                                        <span class="milestone_name_text" id="milestone_text_<?=$row['id'];?>"><?=$row['milestone_name'];?></span>
                                                        <input type="text" class="form-control milestone_name_input" id="milestone_input_<?=$row['id'];?>" value="<?=$row['milestone_name'];?>" style="display:none;">
                                                    </td>
													 <td>
                                                        <span class="service_text" id="service_text_<?=$row['id'];?>"><?=$row['service'];?></span>
                                                        <input type="text" class="form-control service_input" id="service_<?=$row['id'];?>" value="<?=$row['service'];?>" style="display:none;">
                                                    </td>
                                                    <td class="text-center">
                                                       <!-- <i class="fa fa-pencil edit_icon" title="Edit" style="cursor:pointer; margin-right:10px;" onclick="editMilestone(<?=$row['id'];?>)" id="edit_icon_<?=$row['id'];?>"></i>
                                                        <i class="fa fa-check save_icon" title="Save" style="cursor:pointer; color:green; margin-right:10px; display:none;" onclick="saveMilestone(<?=$row['id'];?>)" id="save_icon_<?=$row['id'];?>"></i>
                                                        <i class="fa fa-trash" title="Delete" style="cursor:pointer; color:red;" onclick="deleteMilestone(<?=$row['id'];?>)"></i>-->
                                                    </td>
                                                </tr>
                                                <?php
                                                $i++;
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

<?php
}
     ?>

<script type="text/javascript">

function toggleAddPanel(){
    $("#addMilestonePanel").slideToggle("slow");
}

function addMilestone(){
    var name = $("#new_milestone_name").val().trim();
    var service = $('#new_service').find(':selected').val();
	console.log(service);
	
    if(name==""){
        $("#add_milestone_msg").html('<span style="color:red;">Please enter milestone name</span>');
        return;
    } 
	
	if(service == ""){
        $("#add_milestone_msg").html('<span style="color:red;">Please Select Product/service name</span>');
        return;
    } 
	
	
    $.ajax({
        url: "save_milestone.php",
        type: "POST",
        data: { milestone_name: name,service:service },
        dataType: "json",
        success: function(res){
            if(res.status=="success"){
				alert('Milstone Added Successfully');
				window.location.reload();
                
            } else {
                $("#add_milestone_msg").html('<span style="color:red;">'+res.message+'</span>');
            }
        }
    });
}

function editMilestone(id){
    $("#milestone_text_"+id).hide();
    $("#milestone_input_"+id).show();
    $("#edit_icon_"+id).hide();
    $("#save_icon_"+id).show();
}

function saveMilestone(id){
    var newName = $("#milestone_input_"+id).val().trim();
    if(newName==""){
        alert("Milestone name can't be empty");
        return;
    }
    $.ajax({
        url: "edit_milestone.php",
        type: "POST",
        data: { id: id, milestone_name: newName },
        dataType: "json",
        success: function(res){
            if(res.status=="success"){
                $("#milestone_text_"+id).text(newName);
                $("#milestone_text_"+id).show();
                $("#milestone_input_"+id).hide();
                $("#edit_icon_"+id).show();
                $("#save_icon_"+id).hide();
            } else {
                alert(res.message);
            }
        }
    });
}

function deleteMilestone(id){
    if(!confirm("Are you sure you want to delete this milestone?")){
        return;
    }
    $.ajax({
        url: "edit_milestone.php",
        type: "POST",
        data: { id: id, action: "delete" },
        dataType: "json",
        success: function(res){
            if(res.status=="success"){
                $("#milestone_row_"+id).remove();
                renumberRows();
            } else {
                alert(res.message);
            }
        }
    });
}

function renumberRows(){
    $("#milestone_tbody tr").each(function(index){
        $(this).find(".sno_cell").text(index+1);
    });
}

</script>