<?php include('uheader.php');?>
          <!-- ========== App Menu End ========== -->

          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

<!-- Start Container Fluid -->
<div class="container-xxl">
                <div class="row">
                  <div class="col-lg-6 col-sm-12 grid-margin stretch-card m-auto">
                    <div class="row">
                            <div class="col-xl-12 col-sm-12"> <span class="text-primary"><span id="nameincome"></span> </span>
                            </div>
                           
                            <div class="col-xl-12 col-sm-12 mb-1">
                              <div class="card">
                                <div class="card-body px-4">
                                  <h4 class="fs-18 font-w600 mb-5 text-nowrap">Balance</h4>
                                  
                                        <div class="d-flex align-items-end justify-content-between">
                                    <!--<span><small class="text-primary">76</small> left from target</span>-->
                                                 <h4 class="mb-0 fs-32 font-w800" >₹ <span id="balancemy"></span> <?php  echo get_user_balance($userDetai->user_id);?></h4>
                                        </div>
                                </div>
                              </div>
                            </div>
                    </div>
            </div>
          </div>
          <div class="row mt-2">
            <div class="col-lg-6 col-sm-12 grid-margin stretch-card m-auto">
                <div class="card">
                  <div class="crad-header mt-2 m-auto">
                      <?php if($msg=$this->session->flashdata('msg_invalidw')) {
                      $msg_class=$this->session->flashdata('msg_class');?>
                      <div class="input-group mb-3 alert <?php echo $msg_class;?>">
                      <?= $msg; ?>
                      </div>
                      <?php } if($smsg=$this->session->flashdata('msg_successw')) {
                      $smsg_class=$this->session->flashdata('msg_class');?>
                      <div class="input-group mb-3 alert <?php echo $smsg_class;?>">
                      <?= $smsg; ?>
                      </div>
                      <?php } ?>
                  </div>
                  <div class="card-body">
                    <form class="forms-sample" action="<?php echo base_url();?>withdrawal-request"  method="POST">
       

        
                          <div class="form-group mb-3" >
                                    <label class="mb-1" for="wtype"><strong>Fund Transfer To</strong></label>
                                    <?php echo form_error('widthrawal_type'); ?>
                                    <select class="default-select  form-control wide" name="widthrawal_type" id="wtype" onchange="widtype()">
                                                                    <option value="">--Select--</option>
                                                                    <option value="Widthrawal">withdrawal</option>
                                                                    <option value="Activation">Self Activation</option>
                                                                </select>
                                    </div>
                                   
                                    <div class="form-group mb-3">
                                       <label class="mb-1" for="amount"><strong>Select Amount</strong></label> 
                                        <?php echo form_error('mywidrowamt'); ?>
                                       <input type="number" name="mywidrowamt" class="form-control" id="amount" placeholder="₹50 & Its multiple.">
                                        
                                    </div>
                                    <div class="form-group mb-3">
                                        <label class="mb-1" for="withdrawmtnxpass"><strong>Transaction Password</strong></label>
                                        <?php echo form_error('mtnxpass'); ?>
                                       
                                         <div class="input-group">
                                               <?php echo form_input(['class'=>'form-control','type'=>'password','id'=>'withdrawmtnxpass', 'name'=>'mtnxpass','placeholder'=>'Enter transaction Password']);?> 
                                                <span class="input-group-text" onclick="togglePassword('withdrawmtnxpass', this)"  style="cursor: pointer;">
                                                    <i class="bi bi-eye"></i>
                                                </span>
                                               
                                            </div>
                                    </div>
                                </div>
                                <div class="crad-footer mb-3 p-2">
                                    <input type="submit" value="Request" class="btn btn-primary">
                                </div>
                      </form>

    
    </div>


</div>
<!-- End Container Fluid -->

       <?php include('ufooter.php');?>