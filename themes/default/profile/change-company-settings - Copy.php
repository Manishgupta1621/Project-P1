<?php include('companyJs.php'); ?>

<script>

function deleteItem(id) {

	var currentCompany='<?php echo $this->session->userdata('CompanyID');?>';

	if(currentCompany==id){

		alert('Primary company can not delete');

		return false;

	}

   	if (confirm("Are you sure you want to delete Location?")) {

			 $.ajax({    

						type: "POST",

          				url:  "<?php echo site_url('profile/company_delete');?>",

          				data: {locationid:id},

          				success: function(data){ 

								window.location.href = '<?php echo site_url("profile?pagename=locationsettings")?>';

          				}

          		}); 

		

   	}

		return false;

   }

</script>


<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>

<script type="text/javascript">

   $(function(){

   //$("#demo2").maskMoney();

   $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});

   $(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});

   $("#phone_number").mask("(999)-999-9999");

   $("#company_phone_number").mask("(999)-999-9999");

  

   });

</script>
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
<style type="text/css">
  .tooltip{
    min-width: 90px;
  }
</style>


<div id="add_venderpage" class="small_row_releae no-margin">

<?php

            

                                echo validation_errors('<p class="error">');

                                echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';

								

                           ?>

<p class="success" id="company_settings_success_msg"></p>

<form name="LocationSettingForm" id="LocationSettingForm" action="" method="post"  enctype="multipart/form-data" class="top-margin small_row_release">

  <input type="hidden" name="companyID" value="<?php echo $CompanyData->ID;?>" class="">

  <div class="row">

    <div class="col-md-100 small_row_release">

      <div class="row">

        <div class="col-md-49 col-sm-49 col-xs-100 small_row_release">
             <div class="outerHolderCompany no-margin"><div class="slider_content_row_2">
              <div><label class="control-label col-md-100" style="padding-top: 14px;">Select Location</label>
              <a class="btn greenbtn pull-right" href="<?php echo site_url('company/company_add');?>"><i aria-hidden="true" class="fa fa-plus"></i>&nbsp; Add Location</a></div>
              <div class="clear"></div>
                 <div class="slider_txtfield"> <select class="form-control col-md-100 contryWidth" id="company_location" name="company_location" onchange="change_company_settings(this.value)">
                    <option value="">Select  Location</option>
                    <?php if(isset($companyLocation) && is_array($companyLocation) && count($companyLocation)) { 
              foreach($companyLocation as $record) {
              $selectedCompanyLocation = '';
              if($this->session->userdata('CompanyID')==$record['CompanyID']){
                $selectedCompanyLocation = 'selected="selected"';
              }
              
              ?>
                    <option value="<?php echo $record['CompanyID'];?>" <?php echo $selectedCompanyLocation;?>><?php echo $record['CompanyName'];?></option>
                    <?php } }?>
                  </select></div>
                </div></div>
          <div class="clear"></div>
          <h3 class="title_new margin-top-20">Location Details
          <a  class="ico-btn pull-right" data-toggle="tooltip" title="Delete Location" id="delcompany_<?php echo $j ?>" href="javascript:void(0)"  onclick="return deleteItem('<?php echo $CompanyData->ID ?>');" ><i class="fa fa-remove"></i></a>
          </h3>

          <?php 

					 if(check_privileges('edit-company-name')==true){ ?>

          <div class="row">

            <div class="form-group col-md-100">

              <div class="slider_content_row_2">

                <label class="control-label">Location Name: <span class="required">*</span></label>

                <div class="slider_txtfield">

                  <input type="text" class="form-control" value="<?php echo $CompanyData->Name;?>" name="company_name" id="company_name">

                </div>

              </div>

            </div>

            <?php }else{ ?>

            <div class="form-group col-md-100">

              <label class="control-label">Location Name: </label>

              <?php echo $CompanyData->Name;?> </div>

            <?php } ?>

            <?php  if(check_privileges('edit-company-phone-number')==true){ ?>
            <div class="clear"></div>
            <div class="col-md-100">
            <div class="panel-custom">
              <div class="panel-hd"> Phone Numbers </div>
              <div class="panel-content">


                  <div id="company_phone_number_list"> 

                    <?php

                                 if(!empty($CompanyPhoneNumbers)){

                                 $i=1;

                                 $countnum='';

                                  foreach($CompanyPhoneNumbers as $phone_num){

                                 ?>

                    <div id="company_phone_<?php echo $phone_num['PhoneNumberID'] ?>" class="clas_colrmd col-md-100 PhoneNumberOuter mb_null">

                      <div class="text-left col-md-33 PhoneNumber"> <span class="t-border">(<?php echo $phone_num['AreaCode'] ?>)</span> - <span class="t-border"><?php echo $phone_num['Number'] ?></span> </div>

                      <div class="text-left col-md-33 PhoneNumber"><span class="t-border"><?php echo $phone_num['PhoneType'] ?></span></div>

                      <?php  if(check_privileges('edit-company-phone-number')==true){ ?>

                      <div class="col-md-34 PhoneNumber text-right"><a  href="javascript:void(0)" onclick="editCompanyPhone(<?php echo $phone_num['PhoneNumberID'] ?> )" class="fa fa-edit table_ico yellow_ico"></a> <a id="delphone_<?php echo $i ?>"  href="javascript:void(0)" onclick="deleteCompanyPhone(<?php echo $phone_num['PhoneNumberID'] ?> )"  class="fa fa-close table_ico red_ico"></a></div>

                      <?php } ?>

                    </div>

                    <?php 

                                 $countnum = $i; 

                                 $i++; } $countnum = $countnum+1; }

                                 // echo '<pre>';print_r($countnum);die;

                                 ?>


                </div>
              <div class="add-item row">
                <div class="col-md-33">
                  <div class="slider_content_row_2">
                    <label class="control-label">Add New Phone:</label>
                    <div class="slider_txtfield">
                      <input type="text" id="company_phone_number" name="phone_number" maxlength="15" class="form-control">
                    </div>
                  </div>
                </div>
                <div class="col-md-33">
                  <div class="slider_content_row_2">
                    <label class="control-label">Type:</label>
                    <div class="slider_txtfield">
                      <select name="phone_type" id="company_phone_type" class="form-control">
                        <?php foreach($PhoneTypes as $type) { ?>
                        <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
                        <?php } ?>
                      </select>
                      <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>" />
                    </div>
                  </div>
                </div>
                <div class="col-md-33">
                  <div class="slider_content_row_2">
                      <div class="col-xs-100">
                          <label class="control-label">&nbsp;</label>
                      </div>
                      <div class="slider_txtfield text-left">
                          <input type="hidden" name="company_phoneID" id="company_phoneID">
                          <input type="button" id="submit_company_phone" class="btn btn-action greenbtn" value="Save Phone"  >
                          <input type="button" id="company_cancel_phone" class="btn btn-action redbtn" value="Clear" >
                      </div>
                  </div>
                </div>

            </div>
            </div>
            </div>

            <?php }else{ ?>

            <div class="greybg">

              <div class="top-margin clearfix">

                <label class="col-md-30">Phone Numbers:</label>

                <div class="col-md-70">

                  <div id="msg">

                    <?php

                           if(!empty($CompanyPhoneNumbers)){

                           $i=1;

                           $countnum='';

                            foreach($CompanyPhoneNumbers as $phone_num){

                           ?>

                    <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100">

                      <div class=" col-md-30 ">

                        <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">

                        (<?php echo $phone_num['AreaCode'] ?>)-

                        <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">

                        <?php echo $phone_num['Number'] ?> </div>

                      <div class="col-md-40">

                        <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">

                        <?php echo $phone_num['PhoneType'] ?></div>

                    </div>

                    <?php 

                           $countnum = $i; 

                           $i++; } $countnum = $countnum+1; }

                           // echo '<pre>';print_r($countnum);die;

                           ?>

                  </div>

                </div>

              </div>

            </div>

            <?php } ?>

            

            <!--end phone number-->

            <!--start address-->
            <div class="clear"></div>
            <div class="panel-custom margin-top-10">
              <div class="panel-hd">Address</div>
               <div class="panel-content"> 
              <div class="addresses">

                <div class="padding-0">

                  <?php  if(check_privileges('edit-company-address')==true){ ?>

                  <div id="company_address_list">

                    <?php

                                 if(!empty($CompanyAddresses)){

                                 $j=1;

                                 $countnumadd='';

                                     foreach($CompanyAddresses as $comp_add){

                                 //echo '<pre>';print_r($comp_add);?>

                    <div id="company_address_<?php echo $comp_add['AddressID'] ?>" class="address-outer">

                      <span><?php echo $comp_add['AddressLine1'] ?></span>

                      <span><?php echo $comp_add['City'] ?></span><br />

                      <span><?php echo $comp_add['State'] ?></span>

                      <span><?php echo $comp_add['Zip'] ?></span>

                      <span class="type"><?php echo $comp_add['AddressType'] ?></span>

                      <div class="actions">
                        <a class="edit_link" id="edit_<?php echo $j ?>" href="javascript:void(0)" onclick="editCompanyAddress(<?php echo $comp_add['AddressID'] ?>)" >Edit</a>&nbsp;|&nbsp;
                        <a class="" id="deladdress_<?php echo $j ?>"  href="javascript:void(0)" onclick="deleteCompanyAddress(<?php echo $comp_add['AddressID'] ?>)">Delete</a>
                      </div>
                      <div class="clear"></div>

                    </div>

                    <?php 

                                 $countnumadd = $j; 

                                 

                                 $j++; } $countnumadd = $countnumadd+1; } 

                                 

                                 // echo '<pre>';print_r($countnum);die;

                                 

                                 ?>

                  </div>

                </div>
                </div>
              
              <div class="add-item row">
              <div class="col-md-50 col-sm-50 col-xs-100">

                <div class="slider_content_row_2">

                  <label class="control-label">Add New Address:</label>

                  <div class="slider_txtfield">

                    <input type="text" class="form-control" name="address_line1" id="company_address_line1" onkeyup="changeC('address_line1')" >

                  </div>

                </div>

              </div>

              <div class="col-md-50 col-sm-50 col-xs-100">

                <div class="slider_content_row_2">

                  <label class="control-label">City:</label>

                  <div class="slider_txtfield">

                    <input type="text" class="form-control" name="company_city" id="company_city" onkeyup="changeC('city')">

                  </div>

                </div>

              </div>

              <div class="col-md-50 col-sm-50 col-xs-100">

                <div class="slider_content_row_2">

                  <label class="control-label">State:</label>

                  <?php //print_r($States) ?>

                  <div class="slider_txtfield">

                    <select name="company_state" id="company_state" class="form-control">

                      <?php foreach($States as $state) { ?>

                      <option value="<?php echo $state['state_code'];?>"><?php echo $state['state_code'];?></option>

                      <?php } ?>

                    </select>

                  </div>

                </div>

              </div>

              <div class="col-md-50 col-sm-50 col-xs-100">

                <div class="slider_content_row_2">

                  <label class="control-label">Zip:</label>

                  <div class="slider_txtfield">

                    <input type="text" class="form-control" name="company_zip" id="company_zip" maxlength="12"  onkeyup="changeC('zip')">

                  </div>

                </div>

              </div>

              <div class="col-md-50 col-sm-50 col-xs-100">

                <div class="slider_content_row_2">

                  <label class="control-label">Type:</label>

                  <div class="slider_txtfield">

                    <select name="company_address_type" id="company_address_type" class="form-control">

                      <?php foreach($AddressTypes as $type) { ?>

                      <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>

                      <?php } ?>

                    </select>

                  </div>

                </div>

              </div>

              <input type="hidden" id="countnumadd" name="countnumadd" value="<?php echo isset($countnumadd)?$countnumadd:1; ?>">

              <div class="col-md-50 col-sm-50 col-xs-100 text-left">

                <div class="slider_content_row_2">

                  <div class="col-md-100">

                    <label class="control-label">&nbsp;</label>

                  </div>

                  <input type="hidden" name="company_addressID" id="company_addressID">

                  <input type="button" id="company_address_submit" class="btn btn-action greenbtn" value="Save Address" >

                  <input type="button" id="company_cancel_address" class="btn btn-action redbtn" value="Clear" >

                </div>

              </div>
              </div>

              <div class="clear"></div>

              </div>

              <?php }else{ ?>

              <div id="address_msg">

                <?php

                           if(!empty($CompanyAddresses)){

                           $j=1;

                           $countnumadd='';

                               foreach($CompanyAddresses as $comp_add){

                           //echo '<pre>';print_r($comp_add);?>

                <div id="add_<?php echo $j ?>" class="clas_colrmd col-md-100">

                  <input type="hidden" id="address_id<?php echo $j ?>" name="address_id[<?php echo $j ?>]" value="<?php echo $comp_add['AddressID'] ?>">

                  <div class="col-md-20">

                    <input type="hidden" id="addressline1<?php echo $j ?>" name="addressline1[<?php echo $j ?>]" value="<?php echo $comp_add['AddressLine1'] ?>">

                    <?php echo $comp_add['AddressLine1'] ?></div>

                  <div class="col-md-20">

                    <input type="hidden" id="cities<?php echo $j ?>" name="cities[<?php echo $j ?>]" value="<?php echo $comp_add['City'] ?>">

                    <?php echo $comp_add['City'] ?></div>

                  <div class="col-md-5">

                    <input type="hidden" id="states<?php echo $j ?>" name="states[<?php echo $j ?>]" value="<?php echo $comp_add['State'] ?>">

                    <?php echo $comp_add['State'] ?></div>

                  <div class="col-md-50">

                    <div class="col-md-20 ">

                      <input type="hidden" id="zipcode<?php echo $j ?>" name="zipcode[<?php echo $j ?>]" value="<?php echo $comp_add['Zip'] ?>">

                      <?php echo $comp_add['Zip'] ?></div>

                    <div class="col-md-40">

                      <input type="hidden" id="addresstype<?php echo $j ?>" name="addresstype[<?php echo $j ?>]" value="<?php echo $comp_add['AddressType'] ?>">

                      <?php echo $comp_add['AddressType'] ?></div>

                  </div>

                </div>

                <?php 

                           $countnumadd = $j; 

                           $j++; } $countnumadd = $countnumadd+1; } 

                           // echo '<pre>';print_r($countnum);die;

                           ?>

              </div>

              <?php } ?>

            </div>
            
          </div>
        </div>
        <div class="clear"></div>
              <div class="greybg">

                <div class="form-group">

                <div class="slider_content_row_2">

                  <label class="control-label">Job Starting Number:</label>

                  <div class="slider_txtfield"><input type="text" id="job_starting_number" name="job_starting_number" class="form-control number_only" value="<?php echo $CompanyData->StartingJobNumber;?>" >
                  </div>

                  </div>

                </div>

              </div>
        </div>
        <!--end first col--> 

        <!--second col-->

        <div class="col-md-49 col-md-offset-2 col-sm-49 col-sm-offset-2 col-xs-100 col-xs-offset-0 small_row_release">

          <?php  if(check_privileges('edit-company-payment-settings')==true){ ?>

          <div class="greybg small_row_release">
            <!-- upload logo start -->
            <div class="panel-custom upload-logo-section">
              <div class="panel-hd">
                Upload Location Logo
              </div>
              <div class="panel-content">
                <div class="row">
                  <div class="col-sm-49">
                        <?php if($CompanyData->Logo!="" && $CompanyData->Logo!=NULL && file_exists(SITE_DOCUMENT_ROOT."assets/Locations/".$CompanyData->ID."/".$CompanyData->Logo)){

                          $companyLogoPath = base_url().'assets/Locations/'.$CompanyData->ID."/".$CompanyData->Logo;

                        }else {
                          $companyLogoPath =  base_url().'assets/default-logo.jpg';

                        } ?>
                        <img id="location_image_upload_preview" src="<?php echo $companyLogoPath;?>" style="width:300px;height:110px;" /> 
                  </div>
                  <div class="col-sm-offset-2 col-sm-49">
                    <div class="upload"><input type="file" id="location_logo" name="location_logo" class="form-control" ></div>
                  </div>
                </div>
              </div>
            </div><!-- panel end-->
            <!-- upload logo end -->
            <h3 class="title_new">Commission Default</h3>
            <div class="grid">
              <div class="grid-row">
                  <div class="grid-col right_section_spacing">
                      <label class="main-lbl">Commission Percentage : <span class="text-danger">*</span></label>
                      <div class="row">
                          <div class="col-xs-49">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>On Profit: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control perMask" name="CommissionOnProfit" value="<?php  if($PaymentSettingData->CommissionOnProfit){echo $PaymentSettingData->CommissionOnProfit;} else { echo '0.00';}?> %" id="CommissionOnProfit">
                                  </div>
                              </div>
                          </div>
                          <div class="col-xs-49 col-xs-offset-2">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>On Gross: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control perMask" name="CommissionOnGross" value="<?php  if($PaymentSettingData->CommissionOnGross){ echo $PaymentSettingData->CommissionOnGross;} else { echo '0.00';}?> %"> 
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="grid-col">
                      <label class="main-lbl">Flat Commission : <span class="text-danger">*</span></label>
                      <div class="row">
                          <div class="col-xs-100">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>On Profit & Gross: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control curMask" name="FlatCommOnGross" value="$<?php if($PaymentSettingData->FlatCommOnGross){echo $PaymentSettingData->FlatCommOnGross;} else { echo '0.00';}?>" id="FlatCommOnGross">
                                  </div>
                              </div>
                          </div>
                          <!--
                          <div class="col-xs-49 col-xs-offset-2">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control curMask" name="FlatCommOnGross" value="$<?php // if($PaymentSettingData->FlatCommOnGross){echo $PaymentSettingData->FlatCommOnGross;} else { echo '0.00';}?>" id="FlatCommOnGross"> </div>
                              </div>
                          </div>
                          -->
                      </div>
                  </div>
              </div>
              <div class="grid-row">
                  <div class="grid-col">
                      <label class="main-lbl">Company Overhead: <span class="text-danger">*</span></label>
                      <div class="row">
                          <div class="col-xs-49">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control perMask" name="OverheadCosts" id="OverheadCosts" value="<?php  if($PaymentSettingData->OverheadCosts){  echo $PaymentSettingData->OverheadCosts;} else { echo '0.00';}?> %"> </div>
                              </div>
                          </div>
                          <div class="col-xs-49 col-xs-offset-2">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control curMask" name="FlatOverheadCosts" value="$<?php  if($PaymentSettingData->FlatOverheadCosts){echo $PaymentSettingData->FlatOverheadCosts;} else { echo '0.00';}?>" id="FlatOverheadCosts"> </div>
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="grid-col">
                      <label class="main-lbl">Draw on Client Payments : <span class="text-danger">*</span></label>
                      <div class="row">
                          <div class="col-xs-49">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control perMask" name="DrawOnClientPayments" id="DrawOnClientPayments" value="<?php if($PaymentSettingData->DrawOnClientPayments){ echo $PaymentSettingData->DrawOnClientPayments;} else { echo '0.00';}?> %"> </div>
                              </div>
                          </div>
                          <div class="col-xs-49 col-xs-offset-2">
                              <div class="slider_content_row_2">
                                  <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                                  <div class="slider_txtfield">
                                      <input type="text" class="form-control curMask" name="FlatDrawOnClientPayments" value="$<?php  if($PaymentSettingData->FlatDrawOnClientPayments){echo $PaymentSettingData->FlatDrawOnClientPayments;} else { echo '0.00';}?>" id="FlatDrawOnClientPayments"> </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="grid-row">
                  <div class="grid-col">
                      <label class="main-lbl">Draw on Contract Amount : <span class="text-danger">*</span></label>
                      <div class="row">
                      <div class="col-xs-49">
                          <div class="slider_content_row_2">
                              <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield">
                                  <input type="text" class="form-control perMask" name="DrawOnContractAmount" id="DrawOnContractAmount" value="<?php if($PaymentSettingData->DrawOnContractAmount){ echo $PaymentSettingData->DrawOnContractAmount;} else { echo '0.00';}?> %"> </div>
                          </div>
                      </div>
                      <div class="col-xs-49 col-xs-offset-2">
                          <div class="slider_content_row_2">
                              <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield">
                                  <input type="text" class="form-control curMask" name="FlatDrawOnContractAmount" value="$<?php  if($PaymentSettingData->FlatDrawOnContractAmount){echo $PaymentSettingData->FlatDrawOnContractAmount;} else { echo '0.00';}?>" id="FlatDrawOnContractAmount"> </div>
                          </div>
                      </div>
                  </div>
                  </div>
              </div>
          </div>             

          </div>

          <?php }elseif(check_privileges('view-company-payment-settings')==true){ ?>

          <div class="greybg">

            <h3 class="title">Finance Details</h3>

            <div>

              <div class="form-group col-md-50 margin-top-10">

                <label class="control-label">Commission on Profit :</label>

                <?php echo $PaymentSettingData->CommissionOnProfit;?> % </div>

              <div class="form-group col-md-50 margin-top-10">

                <label class="control-label">Commission on Gross :</label>

                <?php echo $PaymentSettingData->CommissionOnGross;?> % </div>

              <div class="form-group col-md-50">

                <label class="control-label">Overhead Cost :</label>

                <?php echo $PaymentSettingData->OverheadCosts;?> % </div>

              <div class="form-group col-md-50">

                <label class="control-label">Draw on Client Payments : </label>

                <?php echo $PaymentSettingData->DrawOnClientPayments;?> % </div>

              <div class="form-group col-md-50">

                <label class="control-label">Draw on Contract Amount :</label>

                <?php echo $PaymentSettingData->DrawOnContractAmount;?> % </div>

            </div>

          </div>

          <?php } ?>

          

          <!--end second col-->

          <?php  if(check_privileges('edit-company-preset')==true){ ?>

          <!--start Company Preset-->

          <div class="greybg">
            <div class="panel-custom margin-top-10">
              <div class="panel-hd">Company Prefix</div>
              <div class="panel-content">
                <div id="preset_msg">
                  <?php
                    if(!empty($CompanyPreset)){
                  $i=1;
                  $countnumpreset='';
                   foreach($CompanyPreset as $preset){
                  ?>
                  <div id="preset_<?php echo $preset['ID'] ?>" class="clas_colrmd col-md-100 PhoneNumberOuter mb_null">
                      <div class="text-left col-md-50 PhoneNumber"><span class="t-border"><?php echo $preset['Preset'] ?></span></div>
                      <div class="text-right col-md-30 PhoneNumber">
                          <a class="fa fa-edit table_ico yellow_ico" href="javascript:void(0)" onclick="editPreset(<?php echo $preset['ID'] ?>)"></a>
                          <a class="fa fa-close table_ico red_ico" id="delphone_<?php echo $i ?>" href="javascript:void(0)" onclick="deletePreset(<?php echo $preset['ID'] ?>)"></a>
                       
                    </div>
					
					<div class="text-right col-md-20 PhoneNumber">
                        <span class="rating">
						<input type="radio" value="<?php echo $preset['ID'] ?>" class="rating-input" id="rating-input-1-5" name="rating-input-1">
						<label id="preset_star_<?php echo $preset['ID'] ?>" for="rating-input-1-5" class="rating-star <?php if($preset['ID']==$UserData->CompanyPresetID){echo 'rating-star-selected';}?>" onclick="select_default_preset_comp('<?php echo $preset['ID'] ?>')"></label>
						</span>
                    </div>

                    <div class="clear"></div>
                    <input type="hidden" id="countnumpreset" name="countnumpreset" value="<?php echo isset($countnumpreset)?$countnumpreset:1; ?>">
                  </div>
                  <?php 
                   $countnumpreset = $i; 
                   $i++; } $countnumpreset = $countnumpreset+1;
                    }
                    // echo '<pre>';print_r($countnum);die;
                    ?> 
                </div>
                <div class="clear"></div>
                <div class="add-item row">
                  <div class="col-md-50">
                    <div class="slider_content_row_2">
                      <label class="control-label">Add Prefix:</label>
                      <div class="slider_txtfield"> <input type="text" id="preset_name" name="preset_name" class="form-control"></div>
                    </div>
                  </div>
                  <div class="col-md-50 text-left">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">&nbsp;</label>
                      <div class="slider_txtfield col-md-100"> 
                        <input type="hidden" name="presetID" id="presetID">
                        <input type="button" id="company_submit_preset" class="btn btn-action greenbtn" value="Save Preset" >
                        <input type="button" id="cancel_preset" class="btn btn-action redbtn" value="Clear" >
                      </div>
                    </div>
                  </div>
                </div>
              </div><!-- panel-content end -->
            </div><!-- panel end -->

          </div>
          <!--end Company Preset-->

          <?php } elseif(check_privileges('view-company-preset')==true){ ?>

          <div class="greybg">

            <div class="top-margin clearfix">

              <label class="col-md-50">Company Preset:</label>

              <div class="col-md-50">

                <div id="preset_msg">

                  <?php

                                 if(!empty($CompanyPreset)){                                

                                  foreach($CompanyPreset as $preset){  ?>

                  <div id="preset_<?php echo $i ?>" class="clas_colrmd col-md-100">

                    <div class="col-md-40">

                      <input type="hidden" id="preset<?php echo $i ?>" name="preset[<?php echo $i ?>]" value="<?php echo $preset['Preset'] ?>">

                      <span class="t-border"><?php echo $preset['Preset'] ?></span></div>

                  </div>

                  <?php } 

								 }

                                 ?>

                </div>

              </div>

            </div>

          </div>

          <?php } ?>

        </div>

        <div class="clear"></div>

        

      </div>
      <hr class="normal" />


                <div class="clear"></div>
                <div class="margin-top-10">
          
               <h2 class="title title_red text-right"><span>Location</span></h2>

              <div class="table-responsive cstmDashboardTable">

                <div>

                  <p class="succeess" id='friend_request_succeess_msg'></p>

                </div>

                <table class="table table-striped custab mobiletable">

                  <thead>

                    <tr>

                      <th>Name</th>

                      <th>Date</th>

                      <th>Action</th>	
						<th>Default</th>
                    </tr>

                  </thead>

                  <tbody id='freind_request_list'>
					 <?php
			
            if(!empty($companyLocation)){
            foreach($companyLocation as $CompanyRecords){
                                 //echo '<pre>';print_r($person_add);?>
         <tr>
           
            <td class="col-md-40 PhoneNumber"> <?php echo $CompanyRecords['CompanyName'] ?></td>
			 <td class="col-md-40 PhoneNumber"> <?php echo mdate($this->config->item('dateFormatString'),strtotime($CompanyRecords['CreatedAt']));?> </td>
			<td class="col-md-20 AddressListButtons PhoneNumber">
			<a class="open-EditLocation fa fa-edit table_ico yellow_ico"  href="javascript:void(0)"  id="edit_<?php echo $j ?>"  data-id="<?php echo $CompanyRecords['CompanyID'] ?>" data-lname="<?php echo $CompanyRecords['CompanyName'] ?>" data-toggle="modal" data-target="#myModal_EditCompany" ></a> 
			<a  class="fa fa-close table_ico red_ico" id="delcompany_<?php echo $j ?>" href="javascript:void(0)"  onclick="return deleteItem('<?php echo $CompanyRecords['CompanyID'] ?>');" ></a>
			&nbsp; &nbsp; 
			
			</td>
			<td>
			<?php
			//pr($UserData);
			?>
			<span class="rating">
				<input type="radio" value="<?php echo $CompanyRecords['CompanyID'] ?>" class="rating-input" id="rating-input-1-5" name="rating-input-1">
				<label id="location_star_<?php echo $CompanyRecords['CompanyID'] ?>" for="rating-input-1-5" class="rating-star <?php if($CompanyRecords['CompanyID']==$UserData->DefaultLocation){echo 'rating-star-selected';}?>" onclick="select_default_company('<?php echo $CompanyRecords['CompanyID'] ?>')"></label>
			</span>

          </td>
		  </tr>
          <?php     } }     ?>
                  </tbody>

                </table>

              </div>

            </div>

    </div>

  </div>

  <!--end row-->

  

  <div class="clearfix rowsep">&nbsp;</div>

  <?php if( check_privileges('edit-company-preset')==true || check_privileges('edit-company-name')==true || check_privileges('edit-company-address')==true || check_privileges('edit-company-payment-settings')==true || check_privileges('edit-company-phone-number')==true){ ?>

  <div class="row">

    <div class="col-lg-100 text-center">

      <input type="hidden" name="PaymentSettingId" value="<?php echo $PaymentSettingData->ID;?>" >

      <input type="hidden" name="company_id" id="company_id" value="<?php echo $CompanyData->ID;?>">

      <button class="btn smallbtn greenbtn btn-action" type="button" id="saveCompanySettings">Save</button>

    </div>

  </div>

  <?php } ?>

</form>



<!--Search Vendor END/-->



<div class="container text-center"> </div>

<script>











	

	$('#saveCompanySettings').click(function(e){

	ajaxindicatorstart('loading data.. please wait..');

		if($('#company_name').val() == ''){

			 $('#company_name').css('border-color','red');

			 return false;

		}

		e.preventDefault();

		$.ajax({

		type: "POST",

		url:  "<?php echo site_url('profile/save_company_settings/');?>",

		data: {company_name : $('#company_name').val(),CommissionOnProfit : $('#CommissionOnProfit').val(),CommissionOnGross : $('#CommissionOnGross').val(),ManagementFee : $('#ManagementFee').val(),OverheadCosts : $('#OverheadCosts').val(),DrawOnClientPayments : $('#DrawOnClientPayments').val(),DrawOnContractAmount : $('#DrawOnContractAmount').val(),company_id : $('#company_id').val(),PaymentSettingId:$("#PaymentSettingId").val(),job_starting_number:$("#job_starting_number").val(),FlatCommOnProfit : $('#FlatCommOnProfit').val(),FlatCommOnGross : $('#FlatCommOnGross').val(),FlatManagementFee : $('#FlatManagementFee').val(),FlatOverheadCosts : $('#FlatOverheadCosts').val(),FlatDrawOnClientPayments : $('#FlatDrawOnClientPayments').val(),FlatDrawOnContractAmount : $('#FlatDrawOnContractAmount').val()},

		async: false,

		

		success: function(response){
			ajaxindicatorstop();
			if(response!="error"){

				$("#company_settings_success_msg").removeClass('error');

				$("#company_settings_success_msg").addClass('succeess');

				$("#company_settings_success_msg").html('Company Settings Updated Successfully');

			}else {

				$("#company_settings_success_msg").removeClass('succeess');

				$("#company_settings_success_msg").addClass('error');

				$("#company_settings_success_msg").html('Please check input details of company settings');

			

			}

			if($('#company_settings_success_msg.error')) {

					setTimeout("$('#company_settings_success_msg.error').slideUp();", 4000);

			}

			if($('#company_settings_success_msg.succeess')) {

				setTimeout("$('#company_settings_success_msg.succeess').slideUp();", 4000);

			}

					   

		}

		});

}); 



function readURL(input) {

        if (input.files && input.files[0]) {

            var reader = new FileReader();



            reader.onload = function (e) {

                $('#location_image_upload_preview').attr('src', e.target.result);

            }



            reader.readAsDataURL(input.files[0]);

        }

    }



    $("#location_logo").change(function () {



		/*var formData = $("#LocationSettingForm").serialize();



		$.ajax({

			url: '<?php echo site_url('profile/upload_location_logo');?>',

			type: 'POST',

			data: formData,

			success: function (data) {

				alert(data);

			},

			

		});*/

		data = new FormData($("#LocationSettingForm")[0]);

		$.ajax({



			'url' : "<?php echo site_url('profile/upload_location_logo');?>",

			'type' : 'post',

			'data'	: data,

			processData: false,

			contentType: false,

			beforeSend: function(XHR){



			}



		});

        readURL(this);

    });

	

$(".number_only").keypress(function (e) {

     //if the letter is not digit then display error and don't type anything

		if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {      

               return false;

		}

   });

</script>