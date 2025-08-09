<div id="add_venderpage" class="container">
  <div class="editVndrCstm"> 
    <!--Search Vendor-->
    <div class="col-md-100 small_row_release">
    
      
      <div class="row">
        <h3 class="title">Vendor Details</h3>
        <div class="col-md-100 marbottom">
          
            <div class="top-margin clearfix col-md-25 col-sm-50 col-xs-50">
              <label class="col-md-100 full_label">Vendor Name:</label>
              <div class=" col-md-100"><?php echo $vendorDetails[0]['Name'] ?>
                <div class="error" id="name_error" style="display:none"></div>
              </div>
            </div>
            <div class="top-margin clearfix col-md-25 col-sm-50 col-xs-50">
              <label class="col-md-100 full_label">Nick Name: </label>
              <div class=" col-md-100"><?php echo $vendorDetails[0]['NickName'] ?></div>
            </div>
            <div class="top-margin clearfix col-md-25 col-sm-50 col-xs-50">
              <label class="col-md-100 full_label">Email: </label>
              <div class=" col-md-100">
                <?php  if($vendorDetails[0]['EmailAddress']!=""){ echo $vendorDetails[0]['EmailAddress'];}else { echo 'N/A';} ?>
              </div>
            </div>
            <div class="top-margin clearfix col-md-25 col-sm-50 col-xs-50">
              <label class="col-md-100 full_label">Category: </label>
              <div class=" col-md-100">
                <?php foreach($vendorRole as $role) {
$selectedRole = '';
if(($this->input->post('vendor_role_id') && $this->input->post('vendor_role_id')==$role['ID']) || $vendorDetails[0]['VendorRoleID']==$role['ID']) {								
	echo $role['Name'];
}
 } ?>
              </div>
            </div>
            <div class="top-margin clearfix col-md-25 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">Address:</label>
              <div class=" col-md-100"><?php echo $vendorDetails[0]['AddressLine1'] ?><br>
                <?php if($vendorDetails[0]['AddressLine2']!="" ) {echo $vendorDetails[0]['AddressLine2']."<br>";} ?>
                <?php echo $vendorDetails[0]['City']."," ?> <?php echo $vendorDetails[0]['State']."," ?> <?php echo $vendorDetails[0]['Zip'] ?></div>
            </div>
            <div class="top-margin clearfix col-md-25 col-sm-50 col-xs-100">
              <label class="col-md-100 full_label">&nbsp;Phone Numbers:</label>
              <div class=" col-md-100">
                <?php
if(!empty($vendorPhoneDetails[0]['phoneID'])){
	 foreach($vendorPhoneDetails as $phone_num){
		echo '('.$phone_num['AreaCode'].")-".$phone_num['Number'];
	 } 
}
?>
              </div>
            </div>
        </div>
        <div class="clear rowsep"></div>
        <div class="row">
          <div class="col-lg-100 text-center">
            <button class="btn redbtn backScreen" type="button">Back</button>
            <?php  if(check_privileges('edit-vendor')==true){ ?>
            <a href="<?php echo site_url('edit-vendor/'.$vendorDetails[0]['VendorID']);?>" class="btn greenbtn">Edit</a>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
