<div id="add_venderpage">
  <div class="table-responsive">
    <h2 class="thin">User Management - <?php echo $title; ?></h2>
    <div class="col-md-100 col-md-offset-0 col-sm-8 col-sm-offset-2">
      <div class="panel panel-default">
        <div class="panel-body">
          <form name="addvendor" id="addvendor" method="post" action="<?php echo site_url('administration/add-user');?>">
            <div class="row">
              <div class="col-md-100">
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Username: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="text" name="username" id="username" maxlength = "100" class="form-control" value="<?php echo @$_POST['username'] ?>">
                    <?php echo form_error('username','<p class="error">','</p>');?></div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Email Address: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="text" name="useremail" id="useremail" maxlength = "100" class="form-control" value="<?php echo @$_POST['useremail'] ?>">
                    <?php echo form_error('useremail','<p class="error">','</p>');?></div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Password: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <input type="password" name="password" id="password" maxlength = "100" class="form-control" >
                    <?php echo form_error('password','<p class="error">','</p>');?></div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Location: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <select class="form-control" name="company">
                      <?php foreach($companyList as $list) {


                                    $selectedCompany = '';


									if($this->input->post('company') && $this->input->post('company')==$list['ID']) {
										$selectedCompany = 'selected="selected"';

									}

									?>
                      <option value="<?php echo $list['ID'];?>" <?php echo $selectedCompany;?>><?php echo $list['Name'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">Category Type: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <select class="form-control" name="category_id">
                      <?php foreach($categories as $category) {                                    $selectedCat = '';									if($this->input->post('category_id') && $this->input->post('category_id')==$category['ID']) {											$selectedCat = 'selected="selected"';									}									?>
                      <option value="<?php echo $category['ID'];?>" <?php echo $selectedCat;?>><?php echo $category['Name'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20 col-md-offset-10">User Type: <span class="text-danger">*</span></label>
                  <div class=" col-md-40">
                    <select class="form-control" name="user_role_id">
                      <?php foreach($user_role as $role) {
                                    $selectedRole = '';

									if($this->input->post('user_role_id') && $this->input->post('user_role_id')==$role['ID']) {	
										$selectedRole = 'selected="selected"';

									}

									?>
                      <option value="<?php echo $role['ID'];?>" <?php echo $selectedRole;?>><?php echo $role['Name'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
				
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-lg-78 text-center col-sm-offset-3">
                <button class="btn btn-action" type="submit" onclick="return checkvalid();">Save</button>
                <button class="btn btn-action" type="button" onclick="window.location.href='<?php echo base_url();?>administration/user-management'">Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="container text-center"> </div>
</div>
