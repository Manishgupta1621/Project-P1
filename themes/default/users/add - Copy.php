<?php //pr($_POST);?>

<div id="add_venderpage" class="heavy_space_small_device">
  <div class="container">
    <div class="col-md-48 col-sm-48 col-xs-100 top-margin">
      <h3 class="subtitle">Invite user to your company</h3>
      <div class="white_sec">
        <form class="small_row_release">
          <div class="row">
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">First Name: <span class="text-danger">*</span></label>
              <div>
                <div class="slider_txtfield"><input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php echo @$_POST['first_name'] ?>"></div>
                <?php echo form_error('first_name','<p class="error">','</p>');?></div>
            </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100"><div class="slider_content_row_2">
              <label class="full_label">Last Name: <span class="text-danger">*</span></label>
              <div>
               <div class="slider_txtfield"> <input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php echo @$_POST['last_name'] ?>"></div>
                <?php echo form_error('last_name','<p class="error">','</p>');?></div>
            </div></div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100"><div class="slider_content_row_2">
              <label class="full_label">Email Address: <span class="text-danger">*</span></label>
              <div>
               <div class="slider_txtfield"> <input type="text" name="useremail" id="useremail" maxlength = "100" class="form-control" value="<?php echo @$_POST['useremail'] ?>"></div>
                <?php echo form_error('useremail','<p class="error">','</p>');?>
                <p  id="user_email_error" class="error"></p>
              </div></div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100"><div class="slider_content_row_2">
              <label class="full_label">Company Role: <span class="text-danger">*</span></label>
              <div class="full_btn_grps">
              <div class="slider_txtfield">  <select class="form-control" name="company_role[]" id="company_role">
                  <?php foreach($CompanyRoleList as $cmrole) {
                              $selectedCat = '';
                              if($this->input->post('company_role') && $this->input->post('company_role')==$cmrole['ID']) {	
								$selectedCat = 'selected="selected"';
                              }
                              ?>
                  <option value="<?php echo $cmrole['ID'];?>" <?php echo $selectedCat;?>><?php echo $cmrole['Label'];?></option>
                  <?php } ?>
                </select></div>
                <p id="company_role_error_message" class="error"></p>
              </div></div>
            </div>
            <div class="top-margin clearfix col-md-100 col-sm-100 col-xs-100"><div class="slider_content_row_2">
              <label class="full_label">Location: <span class="text-danger">*</span></label>
              <div>
               <div class="slider_txtfield"> <select class="form-control" name="company">
                  <?php foreach($companyList as $list) {
                              $selectedCompany = '';
                              if($this->input->post('company') && $this->input->post('company')==$list['ID']) {
                              $selectedCompany = 'selected="selected"';
                              }
                              ?>
                  <option value="<?php echo $list['ID'];?>" <?php echo $selectedCompany;?>><?php echo $list['Name'];?></option>
                  <?php } ?>
                </select></div>
              </div></div>
            </div>
            
            
            <div class="clear"></div>
            <div class="col-md-100 top-margin text-right">
              <input type="submit" value="Cancel" class="btn redbtn" />
              <input type="submit" value="Save" class="btn greenbtn" />
            </div>
          </div>
        </form>
        
        <div class="clear"></div>
      </div>
    </div>
    <div class="col-md-48 col-md-offset-2 col-sm-48 col-sm-offset-2 col-xs-100 col-xs-offset-0 top-margin">
      <h3 class="subtitle">Invite Contacts to Job Capper</h3>
      <div class="white_sec">
        <form class="small_row_release">
          <div class="row">
          <div class="col-md-100"><p class="regular_font text-left">You can add multiple email ID by using "comma" after email ID</p></div>
            <div class="col-md-100 top-margin">
              <label class="full_label">Email IDs: <span class="text-danger"></span></label>
              <div>
                <textarea id="hero-demo"></textarea>
              </div>
            </div>
            <div class="clear"></div>
            <div class="col-md-100 top-margin text-right">
              <input type="submit" value="Cancel" class="btn redbtn" />
              <input type="submit" value="Save" class="btn greenbtn" />
            </div>
          </div>
        </form>
        <div class="clear"></div>
      </div>
    </div>
  </div>
</div>
