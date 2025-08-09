<?php include('peopleJS.php');?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>
<script type="text/javascript">
$(function(){ 

	$('#firstname').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('people/autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   peoplefirstname: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.FirstName + ' '+item.LastName  ,
						value: item.FirstName ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		/*$('.job_client').val(ui.item.data.Name);
		$('.client').val(ui.item.data.ClientID);	*/
		//$('.client_first_name').val(ui.item.data.FirstName);
		if(event.keyCode == 13) {
			$("#lastname").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#lastname").focus();	
	}
  });
  
  $('#lastname').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('people/autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   peoplelastname: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.LastName + ' '+item.FirstName  ,
						value: item.LastName ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		/*$('.job_client').val(ui.item.data.Name);
		$('.client').val(ui.item.data.ClientID);	*/
		//$('.client_first_name').val(ui.item.data.FirstName);
		if(event.keyCode == 13) {
			$("#lastname").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#lastname").focus();	
	}
  });
  
    $('#emailaddress').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('people/autocomplete');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   people_email: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.EmailAddress  ,
						value: item.EmailAddress ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#emailaddress").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#emailaddress").focus();	
	}
  });
  
  $('#address1').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_address1: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.AddressLine1  ,
						value: item.AddressLine1 ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#address1").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#address1").focus();	
	}
  });
  
  $('#address2').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_address2: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.AddressLine2  ,
						value: item.AddressLine2 ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#address2").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#address2").focus();	
	}
  });
  
  /* $('#city').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_city: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.City  ,
						value: item.City ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#city").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#city").focus();	
	}
  }); */
  
  $('#phone_number').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_phone_number');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   phonenumber: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.PhoneNumber  ,
						value: item.PhoneNumber ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#phone_number").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#phone_number").focus();	
	}
  });
  

  
 
  
   });
$(function(){
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
$("#phone_number").mask("(999)-999-9999");
//$("#people_type1").prop("disabled", true);
});
function checkAdjuster(){
if($("#adjuster").is(':checked')){
$("#insurance_company").val('Insurance Company 1');
$("#InsuranceCompany").show();
} else {
$("#insurance_company").val('');
$("#InsuranceCompany").hide();
}
}
</script>
<?php		
$adjusterChecked ='';
if(isset($PeopleDetails[0]['insuranceadjusterID']) && $PeopleDetails[0]['insuranceadjusterID']!="")  {
$adjusterChecked = 'checked="checked"';
?>
<script type="text/javascript">
$(function(){
$("#InsuranceCompany").show();
});
</script>
<?php } ?>
<?php	$installerChecked ='';	if(isset($PeopleDetails[0]['CompanyRoleID']) && $PeopleDetails[0]['CompanyRoleID']=="3")  {		?>
<script type="text/javascript"> $(function(){		$("#Installer").show(); });</script>
<?php } ?>
<div id="add_venderpage">
  <div class="container"> 
    <!--Add People-->
    <div class="col-md-100">
      <hr>
      <form name="editPeople" id="editPeople" method="post" action="<?php echo site_url('edit-people/'.$PeopleDetails[0]['PersonID']) ?>">
        <div class="row">
          <h3 class="title"> <?php echo $title; ?></h3>
          <p class="error help-hd">"* Be carful not to enter in the same People twice.  Use the dropdown list to avoid duplicates."</p>
          <div class="form-container"> 
            
            <!--first col-->
            <div class="col-md-50">
              <input type="hidden" name="addressID" value="<?php echo $PeopleDetails[0]['addressID'] ?>">
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">First Name: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <input type="text" name="firstname" id="firstname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['FirstName'] ?>">
                  </div>
                  <?php echo form_error('firstname','<p class="error">','</p>');?></div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Last Name: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <input type="text" name="lastname" id ="lastname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['LastName'] ?>">
                  </div>
                  <?php echo form_error('lastname','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Email Address: </label>
                  <div class="slider_txtfield">
                    <input type="text" name="emailaddress" id ="emailaddress" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['EmailAddress'] ?>">
                  </div>
                  <?php echo form_error('emailaddress','<p class="error">','</p>');?> </div>
              </div>
              <?php	$people_type = $PeopleDetails[0]['CompanyRoleID']; ?>
              <div class="col-md-100 small_row_release">
                <div class="row">
                  <div class="form-group col-md-50">
                    <div class="slider_content_row_2">
                      <label class="control-label">Address Line 1:</label>
                      <div class="slider_txtfield">
                        <input type="text" maxlength = "100" name="address1" id="address1" class="form-control" value="<?php echo $PeopleDetails[0]['AddressLine1'] ?>">
                      </div>
                      <?php echo form_error('address1','<p class="error">','</p>');?> </div>
                  </div>
                  <div class="form-group col-md-49">
                    <div class="slider_content_row_2">
                      <label class="control-label">Address Line 2:</label>
                      <div class="slider_txtfield">
                        <input type="text" maxlength = "100" name="address2" id="address2" class="form-control" value= "<?php echo $PeopleDetails[0]['AddressLine2'] ?>">
                      </div>
                      <?php echo form_error('address2','<p class="error">','</p>');?> </div>
                  </div>
                </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">City:</label>
                  <div class="slider_txtfield">
                    <input type="text" name="city" id="city" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['City'] ?>">
                  </div>
                  <?php echo form_error('city','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">State:</label>
                  <div class="slider_txtfield">
                    <select class="form-control" name="state">
                      <?php foreach($States as $state) { ?>
                      <!--<option>Texas</option>-->
                      <option value="<?php echo $state['state_code'];?>"<?php if($state['state_code'] == $PeopleDetails[0]['State']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Zip:</label>
                  <div class="slider_txtfield">
                    <input type="text" class="form-control" name="zipcode" id="zipcode" maxlength = "5" value="<?php echo $PeopleDetails[0]['Zip'] ?>"  >
                  </div>
                  <?php echo form_error('zipcode','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33 cstmSelctgroup">
                <div class="slider_content_row_2">
                  <label class="control-label">Type:<span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <select class="form-control" name="people_type[]" id="people_type" onchange="show_commission(this.value);" multiple>
                      <?php 
foreach($CompanyRole as $companyRole) {
	if($companyRole['ID']!=COMPANY_ROLE_OWNER) {
$selectedPeopleType = '';
foreach($get_person_role as $AssignPersonRole){	
	if($companyRole['ID']==$AssignPersonRole['CompanyRoleID']){
		$selectedPeopleType = 'selected="selected"';
	}
}
echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Label'].'</option>';
}
}			
?>
                    </select>
                  </div>
                  <?php echo form_error('people_type','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33" id="InsuranceCompany" style="display:none;">
                <div class="slider_content_row_2">
                  <label class="control-label">Insurance Company: </label>
                  <div class="slider_txtfield">
                    <select id="insurance_company" name="insurance_company" class="form-control">
                      <?php 
foreach($InsuranceCompanies as $company){
$selectedCompany = '';
if(isset($PeopleDetails[0]['InsuranceCompanyID']) &&$PeopleDetails[0]['InsuranceCompanyID'] && $PeopleDetails[0]['InsuranceCompanyID'] == $company['ID']) 
{
	$selectedCompany = 'selected="selected"';
}
echo '<option value="'.$company["ID"].'" '.$selectedCompany.' >'.$company["Name"].'</option>';				
} ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group col-md-33" id="Installer" style='display:none'>
                <label class="control-label"><b>Installer:</b> </label>
                <div class="col-md-100 text-left">
                  <input type='radio' class='radio-margin' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='yes') echo 'checked'; ?> value='yes'>
                  Yes
                  <input type='radio' class='radio-margin' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='no') echo 'checked'; ?> value='No'>
                  No </div>
              </div>
            </div>
            <!--end first col--> 
            <!--second col-->
            <div class="col-md-50"> 
              
              <!--Start Phone-->
              <div class="clearfix">
                <div class="greybg">
                  
                  <div id="err_ph" style="display:none;">Please enter Phone number</div>
                  <div class="form-group col-md-33">
                    <div class="slider_content_row_2">
                      <label class="control-label">Phone:</label>
                      <div class="slider_txtfield">
                        <input type="text" id="phone_number" name="phone_number" class="form-control">
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-md-33">
                    <div class="slider_content_row_2">
                      <label class="control-label">Type:</label>
                      <div class="slider_txtfield">
                        <select name="phone_type" id="phone_type" class="form-control">
                          <?php foreach($PhoneTypes as $type) { ?>
                          <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">
                    </div>
                  </div>
                  <div class="form-group col-md-33 call-btns">
                    <input type="hidden" name="phoneID" id="phoneID">
                    <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save" onclick="temp_save()" >
                    <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Cancel" >
                  </div>
                </div>
                <div id="msg">
                    
                    <?php
if(!empty($PeoplePhoneData[0]['phoneID'])){
$i=1;
$countnum=''; 
foreach($PeoplePhoneData as $phone_num){
?>
                    <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100 PhoneNumberOuter text-left clearfix">
                      <input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">
                      <div class=" col-md-50 PhoneNumber  ">
                        <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">
                        <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">
                        (<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?> </div>
                      <div class="col-md-30 PhoneNumber ">
                        <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">
                        <?php echo $phone_num['PhoneType'] ?> </div>
                      <div class=" col-md-20 PhoneNumber "> <a class="fa fa-edit table_ico yellow_ico" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)"></a> <a id="delphone_<?php echo $i ?>" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)"></a> </div>
                      <div class="clear"></div>
                    </div>
                    <?php
$countnum = $i;
$i++; } $countnum = $countnum+1; 
} ?>
                  </div>
              </div>
              <!--End Phone-->
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Social Security Number: </label>
                  <div class="slider_txtfield">
                    <input type="text" name="social_security_num" id="social_security_num" class="form-control" value="<?php echo $PeopleDetails[0]['SocialSecurityNumber'] ?>">
                  </div>
                  <?php echo form_error('social_security_num','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Driver’s License Number: </label>
                  <div class="slider_txtfield">
                    <input type="text" name="driver_license_num" id="driver_license_num" maxlength = "20" class="form-control" value="<?php echo $PeopleDetails[0]['DriverLicenseNumber'] ?>">
                  </div>
                  <?php echo form_error('driver_license_num','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-100">
                <div class="slider_content_row_2">
                  <label class="control-label">Note:</label>
                  <div class="slider_txtfield">
                    <textarea class="form-control resizeNone" name="note"><?php echo $PeopleDetails[0]['Note'] ?></textarea>
                  </div>
                </div>
              </div>
              
            </div>
            <!--end second col--> 
            <div class="row" id="commission_div">
                <?php 
  if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
    if(isset($get_person_role['0']) && $get_person_role['0']['CompanyRoleID']==1 ){
?>
                <div class="col-md-100 zsecondsection margin-top-40">
                  <h3 class="title">Company Details</h3>
                  <div class="assignRoleMain clearfix">
                    <div class="assignMrgnTop">
                      <?php 
    //pr($SelectedPersonRole);
    if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
    foreach($get_person_role as $person_role){
      
      if($person_role['CompanyRoleID']!="") {
        $person_role_key = $person_role['CompanyRoleID'];
        if($person_role_key==1){
    ?>
                      <h3><?php echo $person_role['CompanyRoleLabel'];?></h3>
					  
					  <div class="row">
					  <div class="col-md-47">
                        <label class="labelCommsion fleft">Commission on Profit </label>
                        <div class="dataCommsion fleft">
                          <div class="slider_content_row_2 plus_sign2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span><input type="text" name="CommissionOnProfit[<?php echo $person_role_key;?>]" value="<?php if($person_role['CommissionOnProfit']!=""){ echo $person_role['CommissionOnProfit'];} else { echo $PeoplePaymentSettingData->CommissionOnProfit; } ?> %"  class="form-control perMask" /></span> <span  class="Addvals"><?php echo $PeoplePaymentSettingData->CommissionOnProfit;?>% </span>
                              </div>
                            </div>
                          <div class="col-md-100" style="display:none">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCell"><input type="text" name="FlatCommOnProfit[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatCommOnProfit']!=""){ echo $person_role['FlatCommOnProfit'];} else { echo $PeoplePaymentSettingData->FlatCommOnProfit; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">$<?php echo $PeoplePaymentSettingData->FlatCommOnProfit;?></span>
                              </div>
                            </div>
                          </div>
                        </div>
						</div>
                      <div class="col-md-6"></div>
					  <div class="col-md-47">
						<label class="labelCommsion fleft"> Commission on Gross </label>
                        <div class="dataCommsion fleft">
                        <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span><input type="text" name="CommissionOnGross[<?php echo $person_role_key;?>]"value="<?php if($person_role['CommissionOnGross']!=""){ echo $person_role['CommissionOnGross'];} else { echo $PeoplePaymentSettingData->CommissionOnGross; } ?> %"  class="form-control  perMask" /></span> <span  class="Addvals"><?php echo $PeoplePaymentSettingData->CommissionOnGross;?>%</span>
                              </div>
                            </div>
						 </div>
						
						</div>
						
                      </div>
					  <div class="row">
                        <div class="col-md-100">
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2 flate_sep">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCell"><input type="text" name="FlatCommOnGross[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatCommOnGross']!=""){ echo $person_role['FlatCommOnGross'];} else { echo $PeoplePaymentSettingData->FlatCommOnGross; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">$<?php echo $PeoplePaymentSettingData->FlatCommOnGross;?></span>
                              </div>
                              <p class="flate_txt">Flat amount added to base Comm.</p>
                            </div>
                          </div>
                        </div>
					   </div>
					  <div class="row">
					   <div class="col-md-47">
                        <label class="labelCommsion fleft"> Draw on Client Payments </label>
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2 plus_sign2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span><input type="text" name="DrawOnClientPayments[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnClientPayments']!=""){ echo $person_role['DrawOnClientPayments'];} else { echo $PeoplePaymentSettingData->DrawOnClientPayments; } ?> %"  class="form-control perMask"></span> <span  class="Addvals"><?php echo $PeoplePaymentSettingData->DrawOnClientPayments;?>%</span>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-50" style="display:none">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCell"><input type="text" name="FlatDrawOnClientPayments[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatDrawOnClientPayments']!=""){ echo $person_role['FlatDrawOnClientPayments'];} else { echo $PeoplePaymentSettingData->FlatDrawOnClientPayments; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">$<?php echo $PeoplePaymentSettingData->FlatDrawOnClientPayments;?></span>
                              </div>
                            </div>
                          </div>
					  </div>
                       <div class="col-md-6"></div>
					   <div class="col-md-47">
						<label class="labelCommsion fleft"> Draw on Contract Amount </label>
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span><input type="text" name="DrawOnContractAmount[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnContractAmount']!=""){ echo $person_role['DrawOnContractAmount'];} else { echo $PeoplePaymentSettingData->DrawOnContractAmount; } ?> %"  class="form-control perMask"></span> <span  class="Addvals"><?php echo $PeoplePaymentSettingData->DrawOnContractAmount;?>%</span>
                              </div>
                            </div>
                          </div>
					   </div>
					  </div>
					  <div class="row">
                      <div class="col-md-100">
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2 flate_sep">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCell"><input type="text" name="FlatDrawOnContractAmount[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatDrawOnContractAmount']!=""){ echo $person_role['FlatDrawOnContractAmount'];} else { echo $PeoplePaymentSettingData->FlatDrawOnContractAmount; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">$<?php echo $PeoplePaymentSettingData->FlatDrawOnContractAmount;?></span>
                              </div>
                              <p class="flate_txt">Flat amount added to base Draw.</p>
                            </div>
                          </div>
                        </div>
					  </div>
					  <div class="row">
                        <label class="labelCommsion fleft"> Company Overhead </label>
                        <div class="dataCommsion fleft">
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCell"><input type="text" name="OverheadCosts[<?php echo $person_role_key;?>]"value="<?php if($person_role['OverheadCosts']!=""){ echo $person_role['OverheadCosts'];} else { echo $PeoplePaymentSettingData->OverheadCosts; } ?> %"  class="form-control perMask"></span> <span  class="Addvals"><?php echo $PeoplePaymentSettingData->OverheadCosts;?>%</span>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <input type="hidden" name="ManagementFee[<?php echo $person_role_key;?>]" value="0.00" class="perMask">
                                <span  class="inputCommCell"><input type="text" name="FlatOverheadCosts[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatOverheadCosts']!=""){ echo $person_role['FlatOverheadCosts'];} else { echo $PeoplePaymentSettingData->FlatOverheadCosts; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">$<?php echo $PeoplePaymentSettingData->FlatOverheadCosts;?></span>
                              </div>
                              <p class="flate_txt">Flat amount added to base Overhead.</p>
                            </div>
                          </div>
                        </div>
					  </div>
					  
					  
                      <?php } } } } ?>
                    </div>
                  </div>
                </div>
                <?php } } ?>
              </div>
          </div>
        </div>
        <hr>
        <div class="clearfix rowsep">&nbsp;</div>
        <div class="row">
          <div class="col-lg-100 text-center">
            <button class="btn smallbtn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save</button>
            <button class="btn smallbtn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>people-management'">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</div>
<div class="container text-center"> </div>
</div>
<input type="hidden" name="person_role_delete" id="person_role_delete">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script> 
<script type="text/javascript">
   $(document).ready(function() {
	  // changesetting();
	   function changesetting(){
		   if( $('#people_type :selected').length > 0){
			//build an array of selected values
			var selectedPersonRole = [];
			$('#people_type :selected').each(function(i, selected) {
				selectedPersonRole[$(selected).val()] = $(selected).text();
			});
			jQuery(document).ajaxStart(function () {
			//show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {
			//hide ajax indicator
				ajaxindicatorstop();
			});
			//Loader End
			//post data to handler script. note the JSON.stringify call
			$.ajax({
				url: '<?php echo site_url('people/person_role_edit');?>',
				data: {'PersonRole':selectedPersonRole,'PersonID':'<?php echo $PeopleDetails[0]['PersonID'];?>'},
				type: 'POST',
				success: function(data) {
					$("#commission_div").html(data);
				}
			});
		}else {
			
			var nonselected = [];
				nonselected[0] = "0";
			$.ajax({
				url: '<?php echo site_url('people/person_role_edit');?>',
				data: {'PersonRole':nonselected,'PersonID':'<?php echo $PeopleDetails[0]['PersonID'];?>'},
				type: 'POST',
				success: function(data) {
					$("#commission_div").html(data);
				}
			});
		}
	   }
    $('#people_type').multiselect({
		buttonText: function(options) {
    
		if (options.length == 0) {
          return 'None selected ';
        }
        else if (options.length > 1) {
          return options.length + ' selected ';
        }
        else {
          var selected = '';
          options.each(function() {
            selected += $(this).text() + ', ';
          });
          return selected.substr(0, selected.length -2) + ' ';
        }
      },
		onChange: function(element, checked) {
		  changesetting();
      }
    });
$('#people_type').trigger('change');
  });

</script>