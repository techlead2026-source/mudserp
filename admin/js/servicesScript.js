//------------------------ validation thru getjson -------------------------
var url = 'getAjax_services.php';  // universal usr being called for ADD/UPDATE/DELETE
function formValidJson(){

	

	
	  formName = "form#serviceRes"; 
	  category = "select#category"; 
	  new_category = "input#n_cat";
	  service = "input#service";
	  sac = "input#sac";
	  gst = "input#gst";


          remark = "textarea#remark";
	 
			//---Capturing Form Data ---------------------
			rem_cataegory   = $(category).val(); // --- customer id 
			rem_new_catagory  = $(new_category).val();
			
			//rem_new_uom  = $('#n_uom').val();
			//rem_uom  = $('#uom').val();
			rem_new_uom  = "NA";
			rem_uom  = "NA1";
			
			rem_service = $(service).val();
			rem_remark   = $(remark).val();
			rem_sac  = $(sac).val();
			rem_gst  = $(gst).val();


			console.log(rem_gst);
			console.log("okkkk");

			//alert(rem_cataegory);
			if(rem_cataegory == "" && rem_new_catagory =="" )
			{
				$('#span_category').show().html("Required !");		
				$error = true;
			}
			else{
				$('#span_category').html("");						
				$error = false;
				$('#span_category').hide();	$error1 = false;
			}
			
			if(rem_new_catagory == ""){
				$('#span_new_catagory').show().html("Required !");  
				$error = true;
			}
			else{
				$('#span_new_catagory').html("");					
				$error = false;
				$('#span_new_catagory').hide();	
			}
			if(rem_service == ""){
				$('#span_service').show().html("Required !"); 		
				$error = true;
			}
			else{
				$('#span_service').html("");				 		
				$error = false;
				$('#span_service').hide();	
			}
			if(rem_sac == ""){
				$('#span_sac').show().html("Required !"); 	
                $error = true;
			}
			else{
				$('#span_sac').html("");	
                $error = false;
				$('#span_sac').hide();	
			}
			if(rem_remark == ""){
				$('#span_remark').show().html("Required !");		$error = true;
			}
			else{
				$('#span_remark').html("");							
				$error = false;
				$('#span_remark').hide();	
			}

			if(rem_gst == ""){
				$('#span_gst').show().html("Required !");		$error = true;
			}
			else{
				$('#span_gst').html("");							
				$error = false;
				$('#span_gst').hide();	
			}
			
			
			if(rem_uom == "" && rem_new_uom =="" )
			{
				$('#span_uom').show().html("Required !");		
				$error = true;
			}
			else{
				$('#span_uom').html("");						
				$error = false;
				$('#span_uom').hide();	
				$error1 = false;
			}
			
			
			if($error == false )
			{
				
				//alert("Now You can make query !");
				$.ajax({
				   type: "POST",
				   url: url,
				   async: false,
				   data: {datafor:'validCusForm',gst:rem_gst, category : rem_cataegory, new_category:rem_new_catagory, service: rem_service, sac: rem_sac,  remark: rem_remark, uom:rem_uom,new_uom: rem_new_uom},                     
				   dataType: "json",
				   success: function(mdata)
				    {       
						    
						//alert(mdata.length);
						// form Name validation---------------------
						//alert(mdata);
						if(mdata[0] == 1){		
							$('#span_new_category').show().html("Already exists !");	
							$('#span_service').html("");	
							$('#span_service').hide();							
						}
						
						if(mdata[0] == 5){		
							$('#n_uom').show().html("Already exists !");	
							$('#span_service').html("");	
							$('#span_service').hide();							
						}
						
						
						if(mdata[0] == 2){
							$('#span_service').show().html("Already exist !");		
							$('#span_new_catagory').html("");	
							$('#span_new_catagory').hide();
						}
						
						// form Email validated result---------------------
			
						if(mdata[0] == 3 ) {
							$('reset').click(); 
							alert("Service successfully added.")
							//$('reset').click(); 
							$(formName).submit(); 
							
						}
						if( mdata[0] == 4) {
							$('reset').click(); 
							alert("Service successfully added.")
							//$('reset').click(); 
							$(formName).submit(); 
							
						}
						
						
						
				    }
				}); 
			}

			
	

}
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//----here idzzz : cusRes;cmpny_name;cmpny_userid;cmpny_contact;cmpny_email;cmpny_address;
function validateReg()
    {   
	  //------------------- All idz ---------------  
	  formName = "form#cusRes"; name = "input#cmpny_name";userid = "input#cmpny_userid";
	  contact = "input#cmpny_name";email = "input#cmpny_email";address = "input#cmpny_address";
	  //--------------------------------------
			//---Capturing Edited Data ---------------------
			rem_name    = $(name).val(); // --- customer id 
			  rem_userid   = $(userid).val();
				rem_contact = $(contact).val();
			   rem_email   = $(email).val();
		    rem_address    = $(address).val();
		 //-------End ----------------------------
		alert(rem_name);
		 //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------

			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'cusAdd',name : rem_name,userid:rem_userid, contact: rem_contact, email: rem_email,address :  rem_address, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					//row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 

		 //----------------End -------------------------------
	}

//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++	
//+++++++++++++++++++++++++++++++++++ Editable FUNCTION ++++++++++++++++++++++++++++++++++++++++++++++++++	
	
	rem_name    = "";   rem_userid   = "";rem_contact =""; rem_email   = "";  rem_address    = "";
 
var rem_value = "";
//------------ function "editable()" starts here -------------------- cust_id // userid // mobile //email
 function editable(rowid,btnName) {
  colid = rowid;
  rowid = "row"+ rowid ;  //----- proper row id
  row = $("#"+rowid);
  cancelBtn = "#cancel"+ colid ;  //----- cancel button name
  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
  
    proper_colname1  =  "td#ser_id"+colid ;  //----- service id --
    proper_colname2  =  "td#service"+colid ;  // service name --
    proper_colname3  =  "input#"+"category"+colid ;  // service category --
    proper_colname4  =  "input#"+"remark"+colid ;	 // service remark --
    proper_colname5  =  "input#"+"sac"+colid ;	 // service sac --
    	
     //**************** saving Data in to variables *****************
	
    rem_serviceid = row.children(proper_colname1).text();   //---- service id 
    rem_service   = row.children(proper_colname2).text();   //---- service name
    rem_category = $(proper_colname3).val();				//---- service category to be edited
    rem_remark = $(proper_colname4).val();   				//---- service remark to be edited
    rem_sac= $(proper_colname5).val();   				//---- service remark to be edited
	
    var btnavlue = $( "#"+btnName).val();
    if(btnavlue == "Edit") //-------------- Checking Edit Button exists
    {
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      $("#"+btnName).attr('value','Save');
      $("#"+btnName).html('<i class="fa fa-save"></i>');
      row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px").css("border","1px solid rgb(0,0,0,0.15)").css("outline","grey dashed thin");
      row.find(deleteBtn).hide();
      row.find(cancelBtn).show();
    }
    else				  
    {
		//-------------- IF SAVE BUTTON IS CLICKED ... again capturing the last edited value
		//------- UPDATING DATA AFTER CLICK ON SAVE BUTTON----------userid // password /mobile //email
		    serviceid = row.children(proper_colname1).text();   //---- service id 
			service   = row.children(proper_colname2).text();   //---- service name
			category = $(proper_colname3).val();				//---- service category to be edited
			remark = $(proper_colname4).val(); 					//---- service remark to be edited
			sac = $(proper_colname5).val(); 					//---- service sac to be edited
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowupdate',serid : serviceid, service : service , category: category, sac:sac, remark: remark, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				alert(data);
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   });  
		//-------------------------------------------------------
	  //--------IF CANCEL BUTTON BEING CLICKED	
      var row = $("#"+rowid);
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px").css("outline","");
      row.find(cancelBtn).hide();
	  row.find(deleteBtn).show();
      //$(proper_colname4).val("===============");
    }

}

//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	  //--------IF CANCEL BUTTON BEING CLICKED	
function rowCancel(rowid,btnName)
    {   //-------------- for cancel Button
      colid = rowid;
      rowid = "row"+ rowid ;
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px").css("outline","");
      row.find(cancelBtn).hide();
      row.find(deleteBtn).show();
      $(proper_colname3).val(rem_category); //------- AFTER PRESSING CANCEL : EXISTED CATEGORY
      $(proper_colname4).val(rem_remark); //------ AFTER PRESSING CANCEL  : EXISTED REMARK
    }
	//------------ function "delbtn()" starts here --------------------userid // password /mobile //email
function delbtn(rowid,btnName)
    {   //-------------- for cancel Button
		colid = rowid;
		rowid = "row"+ rowid ;  //----- proper row id
		row = $("#"+rowid);
		//cancelBtn = "#cancel"+ colid ;  //----- cancel button name
		deleteBtn = "#delbtn"+ colid ;  //----- delete button name

		proper_colname1  =  "td#ser_id"+colid ;  //----- service id --
		proper_colname2  =  "td#service"+colid ;  // service name --
		proper_colname3  =  "input#"+"category"+colid ;  // service category --
		proper_colname4  =  "input#"+"remark"+colid ;	 // service remark --
		  
	    var yesnoRes = confirm("are you sure to delete");
	    if(yesnoRes)
	    {
		  
			 //**************** saving Data in to variables *****************
			
			rem_serviceid = row.children(proper_colname1).text();   //---- service id 
			rem_service   = row.children(proper_colname2).text();   //---- service name
			rem_category = $(proper_colname3).val();				//---- service category to be edited
			rem_remark = $(proper_colname4).val();   				//---- service remark to be edited
		    //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: url,
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowdelete',serid : rem_serviceid, service : rem_service , category: rem_category, remark: rem_remark, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 
			
		 //----------------End -------------------------------
	    }


    }
