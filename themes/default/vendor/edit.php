<?php include('vendorJS.php');?>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>

<style>
	.form-group{
		margin-top: 17px;
	}
</style>

<script type="text/javascript">

$(function(){        

$("#phone_number").mask("(999)-999-9999");        

});

$(function(){ 

$('#name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('vendor/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   vendorname: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

						label: item.Name  ,

						value: item.Name ,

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

			$("#first_name").val('');	

		}

		

		//var item = ui.item.data.NickName( "item.autocomplete" );

		$("#name").focus();	

	}	

  });

  

  $('#nickname').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('vendor/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   vendornickname: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.NickName  ,

						value: item.NickName ,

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

			$("#last_name").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#last_name").focus();	

	}

  });

  

    $('#emailaddress').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('vendor/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   vendor_email_address: request.term,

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

				 $('#phone_number_error').hide();  //added to hide error message.(05-04-2024)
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



</script>

<div id="add_venderpage" class="container">

  <div class="editVndrCstm"> 

    <!--Search Vendor-->

    <div class="col-md-100 col-md-offset-0  col-sm-offset-2">

      <hr>

      <?php

echo validation_errors('<p class="error">');

echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';

?>

      <form name="form1" method="post" action="<?php echo base_url();?>vendor/edit/<?php echo $vendorDetails[0]['VendorID'] ?>" class="small_row_release vendorAddUserForm">

        <input type="hidden" id="VendorID" name="VendorID" value="<?php echo $vendorDetails[0]['VendorID'] ?>">

        <input type="hidden" name="addressID" value="<?php echo $vendorDetails[0]['addressID'] ?>">

        <!--<input type="hidden" name="phoneID" value="<?php echo $vendorDetails[0]['phoneID'] ?>">-->

        <div class="row_00">

          <h3 class="title">Edit Vendor</h3>

          <!--first col-->

          <p class="error help-hd">"* Be carful not to enter in the same Vendor twice.  Use the dropdown list to avoid duplicates."</p>

          <div class="form-container">

            <div class="col-md-50 col-xs-100">

              <div class="form-group col-md-33 col-xs-50">

              <div class="slider_content_row_2">

                <label>Vendor Name: <span class="required">*</span></label>

                <div class="slider_txtfield"><input type="text" name="name" id="name" class="form-control" value="<?php echo $vendorDetails[0]['Name'] ?>"></div>

                <div class="error" id="name_error" style="display:none"></div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                <label>Nick Name: <span class="required">*</span></label>

                <div class="slider_txtfield"><input type="text" name="nickname" id="nickname" class="form-control" value="<?php echo $vendorDetails[0]['NickName'] ?>"></div>

              </div></div>

              <div class="form-group col-md-33 col-xs-100"><div class="slider_content_row_2">

                <label>Email: </label>

               <div class="slider_txtfield"> <input type="text" name="emailaddress" id="emailaddress" class="form-control" value="<?php echo $vendorDetails[0]['EmailAddress'] ?>"></div>

              </div></div>

              <?php /*<div class="top-margin clearfix">

<label class="col-md-23">Category: <span class="text-danger">*</span></label>

<div class=" col-md-40">

<select class="form-control" name="vendor_role_id">

<?php foreach($vendorRole as $role) {

$selectedRole = '';

if(($this->input->post('vendor_role_id') && $this->input->post('vendor_role_id')==$role['ID']) || $vendorDetails[0]['VendorRoleID']==$role['ID']) {								

	$selectedRole = 'selected="selected"';

}

?>

<option value="<?php echo $role['ID'];?>" <?php echo $selectedRole;?>><?php echo $role['Name'];?></option>



<?php } ?>



</select>

</div>

</div>*/?>

              <input type="hidden" name="vendor_role_id" value="1">

              <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                <label>Address Line 1:</label>

                <div class="slider_txtfield"><input type="text" name="address1" id="address1" class="form-control" value="<?php echo $vendorDetails[0]['AddressLine1'] ?>"></div>

              </div></div>

              <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                <label>Address Line 2:</label>

                <div class="slider_txtfield"><input type="text" name="address2"  id="address2"  class="form-control" value= "<?php echo $vendorDetails[0]['AddressLine2'] ?>"></div>

              </div></div>

              <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                <label>City:</label>

                <div class="slider_txtfield"><input type="text" name="city"  id="city" class="form-control" value="<?php echo $vendorDetails[0]['City'] ?>"></div>

              </div></div>

              <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                <label>State:</label>

               <div class="slider_txtfield"> <select class="form-control" name="state">

                  <?php foreach($States as $state) { ?>

                  <option value="<?php echo $state['state_code'];?>"<?php if($state['state_code'] == $vendorDetails[0]['State'] ){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>

                  <?php } ?>

                </select></div>

              </div></div>

              <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                <label>Zip:</label>

                <div class="slider_txtfield"><input type="text" maxlength = "5" class="form-control" id="zipcode" value="<?php echo $vendorDetails[0]['Zip'] ?>" name="zipcode"></div>

              </div></div>

            </div>

            <!--end-first-col-->

            <div class="col-md-50 col-xs-100"> 

              <!--second col-->

              

              <div class="greybg">

                <div class="clearfix">

                  <input type= "hidden" name="isdeleted" value="" id='is_deleted'>

                  



                    <div class="form-group col-md-25 col-xs-50"><div class="slider_content_row_2">

                      <label>Phone:</label>

                      <div class="slider_txtfield"><input type="text" id="phone_number" name="phone_number"  class="form-control"></div>
                      <small id="phone_number_error" style="color: #b51900; display: none;"></small>

                    </div></div>

                    <div class="form-group col-md-25 col-xs-50"><div class="slider_content_row_2">

                      <label>Contact:</label>

                    <div class="slider_txtfield">  <input type="text" id="vender_name" name="vender_name" maxlength ="15"  class="form-control" value="n/a"></div>

                    </div></div>

                    <div class="form-group col-md-25 col-xs-50"><div class="slider_content_row_2">

                      <label>Type:</label>

                     <div class="slider_txtfield"> <select name="phone_type" id="phone_type" class="form-control">

                        <?php foreach($PhoneTypes as $type) { ?>

                        <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>

                        <?php } ?>

                      </select></div>

                      <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">

                    </div></div>

                    <div class="form-group col-md-25 call-btns">

                      <label>&nbsp;</label>

                      <input type="hidden" name="phoneID" id="phoneID">

                      <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save Phone" onclick="temp_save()" >

                      <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Cancel" >

                    </div>

             

                </div>

              </div>
              <div id="msg">

                    <?php

//echo '<pre>';print_r($vendorPhoneDetails);

if(!empty($vendorPhoneDetails[0]['phoneID'])){

$i=1;

$countnum='';

 foreach($vendorPhoneDetails as $phone_num){

/* // echo '<pre>';print_r($phone_num); */

?>

                    <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100 PhoneNumberOuter ">

                      <input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">

                      <div class=" col-md-25 PhoneNumber text-left">

                        <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">

                        (<?php echo $phone_num['AreaCode'] ?>)-

                        <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">

                        <?php echo $phone_num['Number'] ?></div>

                      <div class=" col-md-25 PhoneNumber">

                        <input type="hidden" id="vendername<?php echo $i ?>" name="vendername[<?php echo $i ?>]" value="<?php echo $phone_num['Name'] ?>">

                        <?php echo $phone_num['Name'] ?> </div>

                      <div class="col-md-25 PhoneNumber">

                        <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">

                        <?php echo $phone_num['PhoneType'] ?></div>

                      <div class=" col-md-25 PhoneNumber text-right"><a class="fa fa-edit table_ico yellow_ico" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)"></a> <a id="delphone_<?php echo $i ?>" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)"></a></div>

                    </div>

                    <?php 

$countnum = $i; 

$i++; } $countnum = $countnum+1; } 

// echo '<pre>';print_r($countnum);die;

?>

                  </div>
              <!--end phone numbers-->

              <div class="form-group col-md-100"><div class="slider_content_row_2">

                <label>Note:</label>

                <div class="slider_txtfield"><textarea class="form-control" name="note"><?php echo $vendorDetails[0]['Note'] ?></textarea></div>

              </div></div>

            </div>

            <!--End second col--> 

          </div>

         <!-- <div class="clear rowsep"></div>-->

          <div class="row">

            <div class="col-lg-100 text-center col-xs-100 editBtmBtn">

              <button class="btn btn-action smallbtn greenbtn" type="submit"  onclick="return checkvalid();">Save Vendor</button>

              <button class="btn btn-action smallbtn redbtn" type="button" >Cancel</button>

            </div>

          </div>

        </div>

        <hr>

      </form>

    </div>

    

    <!--Search Vendor END/--> 

  </div>

  <div class="container text-center"> </div>

</div>

<script>
// /*
	// @Developer: Ahan
	// @Method: from edit.php
	// @Params: queryString
	// @Creation Date: 10/23/2018
	// @Description: maintain previous filters.
// */
// $('document').ready(function(){ 
	// $('.smallbtn.redbtn.btn-action.backScreen').click(function(e) {

		// e.stopPropagation();
			
		// var queryString = $.cookie("queryString");
			
		// if(queryString != ''){
			// $.removeCookie("queryString");
			// window.location.href = queryString;
		// }

		// return false;

	// });
// });
</script>

