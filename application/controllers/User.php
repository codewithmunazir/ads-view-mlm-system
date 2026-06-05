<?php
defined('BASEPATH') OR exit('No direct script access allowed');
       

class User extends CI_Controller {
    public function __construct()
      {
      
        parent::__construct();
        $this->load->helper('commonn_helper');
          $this->load->library('form_validation');
        $this->load->model('Home_model');
       $this->load->model('User_model');
       $this->load->library('upload');
       $this->load->library('email');
        $this->load->database();
        $this->load->library('session');
        date_default_timezone_set('Asia/Kolkata');
  $this->load->library('pagination');
  if( ! $this->session->userdata('user_id') )
        return redirect('signin');
      
      
      }

public function get_vall($pack_user_id)
{
    $get_last_top_Id_details=$this->User_model->get_last_roi_pack_details($pack_user_id);
    print_r($get_last_top_Id_details);
    echo $get_last_top_Id_details['id'];
    echo "<br>".$get_last_top_Id_details['pack_amt'];
}
      public function index()
      {
        $data=array();
        $data['title']="Dashbord";
        $data['tag']="Dashboard";
        //////////////////////////////////////////////////////////////

    
     $parent_id=$this->session->userdata('user_id');;
     $node_id=$this->session->userdata('user_id');;
   
     
       
      $active_count = 0;
      $inactive_count = 0;

      // Get the root team member (the parent or starting member)
      $team_member = $this->User_model->get_team_member($parent_id);

      
      if ($team_member) {
          // Skip the root member and only count subordinates
          $this->User_model->count_team_members($parent_id, $active_count, $inactive_count);

          // Output the counts (can also be passed to a view)
          $active=$active_count;
          $inactive=$inactive_count;
      } 
//
      $data['team_member']=$this->User_model->count_team_member_s($node_id);
      $data['active_no']=$active;
      $data['inactive_no']=$inactive;
     $data['direct_user']=$this->User_model->count_myteam_member($node_id);
       $data['my_total_income']=0;
 $data['mybusiness']=0;
       $data['userId']=$node_id;
     // $data['team_member']=$this->User_model->count_team_member_s($node_id);
      // $data['active_no']=$active;
       //$data['inactive_no']=$inactive;
       $data['fastest_income_u']=$this->User_model->get_fastestncom($node_id);
       $data['ads_inco']=$this->User_model->get_adsncom($node_id);
       $data['level_inco']=$this->User_model->get_leveincom($node_id);
       $data['royal']=$this->User_model->get_royalincom($node_id);
       $data['riwards']=$this->User_model->get_rewardss($node_id);
       $data['lift_inco']=0;
$data['get_3x_income']=$this->User_model->get_all_income_sum($node_id);
$data['left_team']=0;
$data['right_team']=0;
$data['left_business']=0;
$data['right_business']=0;
$data['binary_bonus']=0;
$data['ttl_income']=getfunds_non_working($node_id);
$data['ttl_activation_amt']=getfunds($node_id);
$data['topup_sum']=gettopopsum($node_id);
$data['ttl_withdra']=withdrawal_sum_all($node_id);
       $data['sstatement']=$this->User_model->get_wallet_data($node_id);
        /////////////////////////////////////////////////////////////////////
   
        $this->load->view('users/index', $data);
      }
      public function profile()
        {
          $data=array();
          $data['tag']="My Profile";
          $data['title']="profile";
          $this->load->view('users/profile',$data);
        }
        public function nominee_detisl()
        {
          $data = array();
          $data['title']="Nominee Detials";
          $data['tag']="Nominee Detials";
          $node_id=$this->session->userdata('user_id');
          $data['nominee_dss']=$this->User_model->get_nomminee($node_id);
          if($_POST)
          {
            $check_userexist=$this->User_model->get_nomminee($node_id);
            if(empty($check_userexist))
            {
            
              $insert_nominn=array('user_id' =>$node_id, 
              'nominee_name' =>$this->input->post('nominee_name'), 
              'nominee_relation' =>$this->input->post('nominee_relation'), 
              'nominee_dob' =>$this->input->post('nominee_dob'), 
              'gender' =>$this->input->post('gender'),
              'create_at' =>date('Y-m-d H:i:s') 
            );
              // print_r($insert_nominn);
              $rrrtt=$this->User_model->insert_nomineed($insert_nominn);
              if(rtt)
              {
                $this->session->set_flashdata('msg_success','<strong>Profile  </strong>Nominee Updated Successfully <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button>');
            $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
            redirect('nominee'); 
              }
            }

          }else{
            $this->load->view('users/form_nomni',$data);
          }
        }
       public function change_pwd()
      {
        $data = array();
        $data['title']="Change Password";
        $data['tag']="Change Password";
        if($_POST)
        {
          $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
          $this->form_validation->set_rules('password', 'Password', 'trim|required|callback_check_password');
          $this->form_validation->set_rules('new_password', 'New Password', 'required|min_length[8]|max_length[15]|regex_match[/^[a-zA-Z0-9@!#$%&]+$/]');
          $this->form_validation->set_rules('repeat_npassword', 'Repeat Password', 'trim|required|matches[new_password]');          
          if($this->form_validation->run())
          {
            $id=$this->session->userdata('user_id');
            $updatePass=$this->input->post('new_password');
            $result=$this->User_model->update_paawaorduser($updatePass, $id);
           if($result)
           {
            $this->session->set_flashdata('msg_success','<strong>Profile  </strong>Password Updated Successfully <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button>');
            $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
            redirect('change-password'); 
           }else{
            $this->session->set_flashdata('msg_invalid','<strong>Profile  </strong>Try Again <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button> ');
            $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
            redirect('change-password'); 
           }
  
          }
          else
          {
            
            $this->load->view('users/change_password',$data);
          }
        }
        else{
          $this->load->view('users/change_password',$data);
        }
        
      }
      //
      public function change_Txnpwd()
      {
        $data = array();
        $data['title']="Change Transaction Password";
        $data['tag']="Transaction Password";
        if($_POST)
        {
          $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
          $this->form_validation->set_rules('tnxpassword', 'Password', 'trim|required|callback_check_txnpassword');
          $this->form_validation->set_rules('tnxnew_password', 'New Password', 'trim|required');
          $this->form_validation->set_rules('repeat_tnxpassword', 'Repeat Password', 'trim|required|matches[tnxnew_password]');          
          if($this->form_validation->run())
          {
            
            $id=$this->session->userdata('user_id');
            $updatetnxpass=$this->input->post('tnxnew_password');
            $result=$this->User_model->update_txnpaawaorduser($updatetnxpass, $id);
           if($result)
           {
            $this->session->set_flashdata('msg_success','<strong>Profile  </strong>Transaction Password Updated Successfully <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button>');
            $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
            redirect('change-txn-password'); 
           }else{
            $this->session->set_flashdata('msg_invalid','<strong>Profile  </strong>Try Again <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button> ');
            $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
            redirect('change-txn-password'); 
           }
          }
          else{
            // validation error
            $this->load->view('users/change_Txnpassword',$data);
          }
          //Array ( [tnxpassword] => [tnxnew_password] => [repeat_tnxpassword] => )
        }else{
        $this->load->view('users/change_Txnpassword',$data);
        }
      }
      //
       public function update_usdt()
      {
        $data=array();
        $data['title']="USDT";
        $data['tag']="update usdt";
        if($_POST)
        {
          $user_id=$this->session->userdata('user_id');
   //   $getuser=getUserDetailsByspon_Id($getU_id);
   
        $is_Bank_account=is_bankAccount($user_id);
     if (empty($is_Bank_account)){
      
        $insert_usddt= array(
        'registeruser_id'=>$user_id,
        'p_date'=>date('Y-m-d H:i:s'),
        'usdt_add'=>$this->input->post('usdt_add')
      );
        $resultinsert=$upd_insert_usdt=$this->User_model->insert_usddt($insert_usddt);
        if($resultinsert)
        {
          $this->session->set_flashdata('msg_success_usdt','<strong>USDT Details </strong>inserted  Successfully');
          $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
         redirect('update-usdt');
        }
     }
     else 
     {
      $usdt_is=$is_Bank_account->usdt_add;
      $id=$is_Bank_account->id;
      if(empty($usdt_is))
      {
        $update_usddt= array('usdt_add' => $this->input->post('usdt_add') );
        $update_us=$this->User_model->update_usd_t($update_usddt ,$id);
        if($update_us)
        {
            $this->session->set_flashdata('msg_success_usdt','<strong>Bank Details </strong>updated  Successfully');
          $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
        redirect('update-usdt');
        }
      }
      else{
        $this->session->set_flashdata('msg_invalid_usdt','<strong>You are not </strong>Update your USDT details  again ! plsaese Contact Admin  ');
        $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');
       redirect('update-usdt');
      }
     }
         }else{
          $this->load->view('users/usdt_profile',$data);
        }
      

      }
       
      //
      public function update_bankDetails()
{
    $data = array();
    $data['title'] = "Update bank details ";
    $data['tag'] = "Bank";
    if ($_POST) {          
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('bank_name', 'Bank-Name', 'trim|required');
        $this->form_validation->set_rules('acc_holder_name', 'Account-Holder', 'trim|required');
        $this->form_validation->set_rules('acc_no', 'Account-No', 'trim|required');
        $this->form_validation->set_rules('confirm_acc_no', 'Confirm-Account', 'trim|required|matches[acc_no]');
        $this->form_validation->set_rules('ifsc', 'IFSC', 'trim|required');
        //$this->form_validation->set_rules('pan_file', 'First Image', 'callback_file_check_1');
        //$this->form_validation->set_rules('bank_file', 'Second Image', 'callback_file_check_2');
        $this->form_validation->set_rules('upi', 'UPI', 'trim|required|is_unique[ax_tbl_profile.upi]');
        $this->form_validation->set_rules('pan_no', 'Pan Card No', 'trim|required|is_unique[ax_tbl_profile.pan_no]');
        if ($this->form_validation->run()) {
            // Array to store uploaded file names
            $upload_data = [];
    
            // Configure file upload for Pan Card
            $config['upload_path'] = './uploads_kyc/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 1024; // Max file size in KB
            $this->upload->initialize($config);
    
            // Upload Pan File
            if ($_FILES['pan_file']['name'] != '') {
                if ($this->upload->do_upload('pan_file')) {
                    $upload_data['pan_file'] = $this->upload->data('file_name');
                } else {
                    $upload_data['pan_file'] = ''; // Handle error if file is not uploaded
                    $this->session->set_flashdata('msg_invalid', '<strong>Pan file upload failed</strong>');
                    $this->session->set_flashdata('msg_class', 'alert alert-danger alert-dismissible fade show');
                    redirect('update-bank');
                    return;
                }
            }
    
            // Configure file upload for Bank Passbook
            $config['upload_path'] = './uploads_bank/';
            $this->upload->initialize($config);
    
            // Upload Bank File
            if ($_FILES['bank_file']['name'] != '') {
                if ($this->upload->do_upload('bank_file')) {
                    $upload_data['bank_file'] = $this->upload->data('file_name');
                } else {
                    $upload_data['bank_file'] = ''; // Handle error if file is not uploaded
                    $this->session->set_flashdata('msg_invalid', '<strong>Bank file upload failed</strong>');
                    $this->session->set_flashdata('msg_class', 'alert alert-danger alert-dismissible fade show');
                    redirect('update-bank');
                    return;
                }
            }
    
            // Process form data and save to the database
            $user_id = $this->session->userdata('user_id');
            $is_Bank_account = is_bankAccount($user_id);
    
            if (empty($is_Bank_account)) {
                $insertbankdata = [
                    'registeruser_id' => $user_id,
                    'p_date' => date('Y-m-d H:i:s'),
                    'bank_name' => $this->input->post('bank_name'),
                    'acc_holder_name' => $this->input->post('acc_holder_name'), 
                    'acc_no' => $this->input->post('acc_no'), 
                    'ifsc' => $this->input->post('ifsc'),
                    'upi' => $this->input->post('upi'),
                    'pan_no' => $this->input->post('pan_no'),
                    'pan_file' => $upload_data['pan_file'],
                    'bank_file' => $upload_data['bank_file']
                ];
    
                // Insert data into the database
                $insertResult = $this->User_model->insert_bank_account($insertbankdata);
    
                if ($insertResult) {
                    $this->session->set_flashdata('msg_success', '<strong>KYC & Bank Details</strong> updated successfully');
                    $this->session->set_flashdata('msg_class', 'alert alert-success alert-dismissible fade show');
                    redirect('update-bank');
                } else {
                    $this->session->set_flashdata('msg_invalid', '<strong>KYC & Bank Details</strong> not added - Try Again');
                    $this->session->set_flashdata('msg_class', 'alert alert-danger alert-dismissible fade show');
                    redirect('update-bank');
                }
    
            } else {
                $this->session->set_flashdata('msg_invalid', '<strong>Your KYC Bank Details</strong> are pending. Please contact your admin.');
                $this->session->set_flashdata('msg_class', 'alert alert-warning alert-dismissible fade show');
                redirect('update-bank');
            }
    
        } else {
            // Validation failed, reload the form with validation errors
            $data['validation_errors'] = validation_errors();
            $this->load->view('users/bank_profile', $data);
        }
    } else {
        // not POST request
        $this->load->view('users/bank_profile', $data);
    }
}
      //

       //team
       // direct Team 
       public function getdirect()
    {
      $data=array();
      $data['title']="Direct Team";
      $data['tag']="Direct";
      $myreff=$this->session->userdata('user_id');
      $data['myreffuser']=$this->User_model->getreffUser($myreff);     
      $this->load->view('users/myreferral_list',$data);
    }
    //topup-history
      public function mytop_history()
      {
      $data=array();
        $data['title']="Top-up-history";
        $data['tag']="Top-up - History";
      $myuserid=$this->session->userdata('user_id');
      $data['topup_history']= $this->User_model->gettophistory($myuserid);
      $this->load->view('users/top_up_history', $data);
  }
    //topup 
     function mytopup()
      {
        $data=array();
        $data['title']="Top-up";
        $data['tag']="Top-up ";
        $data['getpack']=$this->User_model->getpack();
        //$data['getpack']=999;
         if($_POST)
         {
          date_default_timezone_set('Asia/Kolkata');
          $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
          $this->form_validation->set_rules('sponsed_id', 'UserId', 'trim|required|callback_check_is_top_upthisId');
          $this->form_validation->set_rules('roipackselect', 'Select', 'trim|required|callback_check_amount_top_u');
          $this->form_validation->set_rules('tnxpass', 'Transaction', 'trim|required|callback_check_txnpassword');
          if($this->form_validation->run())
          {   
                  $targe_ttopupid=$this->input->post('sponsed_id');
                    $packval=$this->input->post('roipackselect');
                    $packdetals=getpackdetals($packval);
                    $valid_dayoftopup=$packdetals->packroidays;
                    $price=$packdetals->packamount1;
                    $add_amount=$packdetals->packroi;
                  $my_id=$this->session->userdata('user_id');                
                  $topup= array(
                        'registeruser_id'=>$targe_ttopupid,                           
                        'topup_amt'=> $packval, 
                        'topupdate'=>date('Y-m-d H:i:s'), 
                        'pack_type'=>$packdetals->packnm,
                        'roi_income'=>$add_amount, 
                        'pack_id'=>$packdetals->id, 
                        //'isactive'=>, 
                        'days_'=>$packdetals->packroidays,
                          //'total_days'=>"", 
                        'topup_by'=>$my_id
                          );
                    $result=$this->User_model->topup($topup);
                    $resultidtop=$result['last_id'];
                    if($resultidtop)
                    {
                      $top_upId=$result['last_id'];
                    }                       
                    $resultmsg=$result['msg'];
                      if($resultmsg)
                        {
                          $tranferactive=  array(
                                'registeruser_id'=>$my_id,
                                'debit'=>$packval, 
                                'to_Id'=>$this->input->post('sponsed_id'),
                                'wdate'=>date('Y-m-d H:i:s '),
                                'wstatus'=>"Top-Up to".$targe_ttopupid, 
                                'show_for'=>$my_id
                                );
                            $resulty= $this->User_model->transferfund_activewallf1($tranferactive);
                               if($resulty){
                                $initialroi=array(
                                  'registeruser_id'=>$this->input->post('sponsed_id'),
                                   'credit'=>$add_amount,
                                  'wdate'=>date('Y-m-d H:i:s '), 
                                  'wstatus'=>$my_id, 
                                  'top_id'=>$top_upId,
                                  'days'=>$valid_dayoftopup, 
                                  'pack_amt'=>$price, 
                          
                                  );                                                 
                                  $insert_img_value=$this->User_model->initialroi($initialroi);
                                  if($insert_img_value){
                                  $category_id=$targe_ttopupid;  
                                   $parents_fetch = $this->User_model->get_parents_with_depth($category_id);
                                      if (!empty($parents_fetch)) {
                                         //   $level_per=array(0,10,5,4,3,2,1,0.5,0.5,0.5,0.5,0.5,0.5,0.5,0.5,0.5);
                                          // $level_per=array(0,10,5,4,3,2,1,1); 
                                             $count=1;
                                              foreach ($parents_fetch as $parent) {
                                                 $depthh=$parent['depth'];
                                                   if($count<=$depthh && $count <= 30 )
                                                   {
                                                      // $perc=$level_per[$depthh];
                                                       echo $count++;
                                              //         // team bussiness
                                                       $get_teambus=getUserDetailsByspon_Id($parent['user_id']);
                                                       $team=$get_teambus->teambusiness;
                                                       $updteambuns=$packval+$team;
                                                       $forusrsid=$parent['user_id'];
                                                        $this->User_model->update_teambusiness($updteambuns, $forusrsid);  
                                              //         //level income create
                                                      
                                                     
                                                   }else{
                                                    continue;
                                                   }
                                              }
                                          }
                                      $data['top_up_id']=$top_upId;
                                    $this->topup_msg_done($top_upId);
                              $this->load->view('users/myTop_uppop', $data);    
                               } else{
                                $this->session->set_flashdata('msg_invalid','Your topup_ dumy not inserted');
                                               $this->session->set_flashdata('msg_class','alert-danger');
                                               redirect('top-up');
                             }                                  
                         }      else{
                                       $this->session->set_flashdata('msg_invalid','Topup done but transfer not update activation account! ');
                                    $this->session->set_flashdata('msg_class','alert-danger');
                                    redirect('top-up');
                                }
                        }else{
                              $this->session->set_flashdata('msg_invalid','Sorry ! Top-up not confirm  try agian ');
                              $this->session->set_flashdata('msg_class','alert-danger');
                              redirect('top-up');
                        }
                  
                  
          }
          else{
              // validation 
              $this->load->view('users/top_up_page', $data);
            }

      }else
         {
          $this->load->view('users/top_up_page', $data);
         }
       
      } 
public function topup_msg_done($topup_id)
  {
    $topup_id=$topup_id;
     // $message = $this->get_topup_msgg_message($topup_id); 
     // print_r($message);

 $getdtails=Last_top_Details_po_up($topup_id);
  $user1= $getdtails->registeruser_id;
    $usrdetailstts=getUserDetailsByspon_Id($user1);
  $email=$usrdetailstts->email;
  //  $eemail='codewithmunazir@gmail.com';
               // Load your email configuration
              $this->load->config('email');

              // Set email details
              $to_email = $email;   //'devbackend333@gmail.com';  // Recipient's email address
              $subject = 'New Activation  for Your Account';
              $message = $this->get_topup_msgg_message($topup_id);  // Your message
              // Set the email parameters
              $this->email->from('support@vanjioads.in', 'Vanjiods Team');  // Sender's email address
              $this->email->to($to_email);  // Recipient's email
              $this->email->subject($subject);  // Email subject
              $this->email->message($message);  // Email message body
              // Send the email
              if ($this->email->send()) {
                  return true;
                } else {
                return true;
                }
          
    
          //
        }

  public function get_topup_msgg_message($topup_id)
  {

 $getdtails=Last_top_Details_po_up($topup_id);
  $datetime = $getdtails->topupdate;
  $user1= $getdtails->registeruser_id;
  $topup_amt=$getdtails->topup_amt;
  $usrdetailstts=getUserDetailsByspon_Id($user1);
  $name=$usrdetailstts->fullname;
 $message = "
    <html>
    <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; padding: 20px;'>
        <table role='presentation' width='100%' cellpadding='0' cellspacing='0' style='background-color: #ffffff; border-radius: 8px; max-width: 600px; margin: 0 auto; padding: 20px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);'>
            <tr>
                <td align='center'>
                    <img src='https://vanjioads.in/User_assets/assets/images/logo-dark.png' alt='Vanjio Marketing Logo' style='width: 150px; height: auto; margin-bottom: 20px;'>
                </td>
            </tr>
            <tr>
                <td>
                    <p style='font-size: 18px; color: #333;'>Hey <b>{$name}</b>!</p>
                    <p style='font-size: 16px; line-height: 1.6; color: #28a745;'>🎉🎉 Congratulations! Your account is now officially ACTIVATED with Vanjio Marketing! 🚀</p>
                    
                    <p style='font-size: 16px; color: #333;'>You are now ready to kickstart your journey with us and unlock amazing opportunities to grow your business. Here's a quick recap of your account details:</p>
                    
                    <ul style='font-size: 16px; color: #333;'>
                        <li><strong>User ID:</strong> {$user1}</li>
                        <li><strong>User Name:</strong> {$name}</li>
                        <li><strong>Amount Activated:</strong> ₹{$topup_amt}</li>
                        <li><strong>Activation Date:</strong> {$datetime}</li>
                    </ul>

                    <p style='font-size: 16px; color: #333;'>Get ready to explore the amazing features and take your business to the next level with Vanjio Marketing. We’re here to support you every step of the way! 💪</p>
                    
                    <p style='font-size: 16px; color: #333;'>If you need any help or have questions, our awesome support team is just a click away. Feel free to reach out to us at <a href='mailto:support@vanjioads.in' style='color: #1a73e8;'>support@vanjioads.in</a>.</p>
                    
                    <p style='font-size: 16px; color: #333;'>Once again, welcome aboard! 🎉 We can’t wait to see all the great things you’ll achieve with us. Let's make it happen! 🚀</p>
                </td>
            </tr>
            <tr>
                <td style='text-align: center; padding-top: 20px;'>
                    <p style='font-size: 14px; color: #777;'>With excitement,</p>
                    <p style='font-size: 14px; color: #777;'>The Vanjioads.in Team</p>
                    <p style='font-size: 14px; color: #777;'>Need assistance? Reach out to us at: <a href='mailto:support@vanjioads.in' style='color: #1a73e8;'>support@vanjioads.in</a></p>
                </td>
            </tr>
        </table>
    </body>
    </html>
";

return $message;


        
          
  }
    public function fundsTransfer_usrs()
   {
    $data=array();
    $data['title']="Fund Transfer User";
    $data['tag']="Fund transfer";
    if($_POST)
    {
      
      //Array ( [userid] => 124578 [amount] => 100 [tnxpass] => 124545 
      $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('sponsed_id', 'UserId', 'trim|required|callback_check_user_valid');
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required|callback_check_amount');
        $this->form_validation->set_rules('tnxpass', 'Transaction', 'trim|required|callback_check_txnpassword');
        if($this->form_validation->run())
          {
            $geturid=$this->session->userdata('user_id');            
              $usrId=$this->input->post('sponsed_id');
              date_default_timezone_set('Asia/Kolkata');
              $cuurntdate=date('Y-m-d h:i:s');
              $tranferactive=array(
                'registeruser_id'=>$geturid,
                'debit'=>$this->input->post('amount'),
                'to_Id'=>$usrId, 
                'wdate'=>$cuurntdate, 
                'wstatus'=>"Tranfer to ".$usrId,
                'show_for'=>$geturid
              );
                        $getfirst=$this->User_model->transferfund_activewallf1($tranferactive);
                          if($getfirst)
                          {
                            $recieve_ctive=array(
                              'registeruser_id'=>$usrId,
                              'credit'=>$this->input->post('amount'),
                              'to_Id'=>$geturid,
                              'wdate'=>$cuurntdate, 
                              'wstatus'=>"Recieve From ".$geturid,
                              'show_for'=>$usrId
                            );
                            $getfirst=$this->User_model->transferfund_activewallf_s2($recieve_ctive);
                            if($getfirst)
                            {
                              //return redirect('fund_transfer_active');
                              $this->session->set_flashdata('msg_success','funds transfer successfully');
                         $this->session->set_flashdata('msg_class','alert-success');  
                         redirect('fund_transfer_active');
                            }
                          }
           
            
          }
          else{
              // valdation required field
            $this->load->view('users/active_fund_transfer', $data);
          }

    }
    else{
      $this->load->view('users/active_fund_transfer', $data);

    }
   }
    //
    // funds request 
    public function my_fund_request()
   {
     $data=array();
    $data['title']="Fund Funds Request";
    $data['tag']="Fund Request";
    if($_POST)
        {

          date_default_timezone_set('Asia/Kolkata');
          $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
         // $this->form_validation->set_rules('diposiramt', 'Diposite', 'trim|required|');
          $this->form_validation->set_rules('Utr_no', 'Hash Id', 'trim|required|is_unique[ax_tbl_fund_request.hash_id]');
          //$this->form_validation->set_rules('file', 'File', 'callback_file_check');
          $this->form_validation->set_rules('diposiramt', 'Amount', 'required|numeric|greater_than[0]',
            array(
                'required' => 'The %s field is required.',
                'numeric' => 'The %s field must be a valid number.',
                'greater_than' => 'The %s field must be greater than 0.'
            )
        );
       
          //$this->form_validation->set_rules('usdt_add', 'UsDT', 'trim|required');
          if($this->form_validation->run()){

            $myruser_id=$this->session->userdata('user_id');
            $upload_data = [];
            // Configure file upload for Pan Card
            $config['upload_path'] = './uploads_users/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 1024; // Max file size in KB
            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                $upload_data['file'] = $this->upload->data('file_name');
            } else {
                $upload_data['file'] = ''; // Handle error if file is not uploaded
            }

             
            // $config['upload_path']="./uploads_users/";
            // $config['allowed_types']='gif|jpg|png|jpeg|pdf';
            // $this->load->library('upload',$config);
            // $this->load->library('upload',$config);
            // if($this->upload->do_upload("file")){
            // $filenamee = $this->upload->data();
              $request_fnd = array(
                
                'registeruser_id'=>$myruser_id, 
                'request_amt'=> $this->input->post('diposiramt'),
                'hash_id'=> $this->input->post('Utr_no'),      
                'request_date'=>date('Y-m-d H:i:s'),
                'request_status'=>2,
                'fund_type'=>"INR",
                'Utr'=> $this->input->post('Utr_no'),
                'inr_amt'=>$this->input->post('diposiramt'),
                'reciept'=> $upload_data['file']
              );
          
          
                $getfirst=$this->User_model->request_inr_funds($request_fnd);
                if($getfirst)
                {
                  $this->session->set_flashdata('msg_success','<strong>Fund Request Submitted </strong>&nbsp; Successfully');
                  $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');
                  redirect('funds-request');
                  //$this->load->view('users/fund_request_inr',$data);
                }
                else{
                  $this->session->set_flashdata('msg_invalid','<strong>Request is not complete</strong>Try Again ');
                  $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');
                 // $this->load->view('users/fund_request_inr',$data);
                 redirect('funds-request');

                }
       
      // }else{
      //   $reerror= $this->upload->display_errors();
      //   $this->session->set_flashdata('msg_invalid','<strong>'.$reerror.'</strong><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span> </button> ');
      //   $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');
      //  // $this->load->view('users/fund_request_inr',$data);
      //  redirect('funds-request');
      // }
            //if end
          }
          else{
            //validation
            $this->load->view('users/usdt_request', $data);
          }
        }else
        {
            $this->load->view('users/usdt_request', $data);      
        }
    
   }
   //
   public function fundrequest_history()
      {
        $data=array();
        $data['title']="Fund - Request - History";
        $data['tag']="Funds- Request - History";
        $userid=$this->session->userdata('user_id');
        $data['fundrequest_his']=$this->User_model->getfundrequest_history($userid);
        $this->load->view('users/fund_request_history', $data);
      
      }
    //
      //
    public function transfer_receive_fund()
    {
      $data=array();
      $data['title']="Active wallet history";
      $data['tag']="Activation Wallet History";
      $myuserId=$this->session->userdata('user_id');
      $data['fundTran_recieve']=$this->User_model->getTransferHistory($myuserId);
      
      $this->load->view('users/fund_trans_recive_details', $data);
    }
      //
     public function getlevel()
    {
      $user_id=$this->session->userdata('user_id');
      $alldata=array();    
      $alldata['title']="leve Team";
      $alldata['tag']="Level Team";  
      $alldata['userId']=$user_id;
      $alldata['data']=$this->User_model->getdata_level();
      //print_r($alldata);
       $this->load->view('users/level_team',$alldata);

    }
//all statement
    public function all_statement()
      {
               $data=array();
       $data['tag']="All Transaction";
       $data['title']="statament";
      
         $node_id=$this->session->userdata('user_id');
          $data['sstatement']=$this->User_model->get_wallet_data($node_id);
          $this->load->view('users/all_statement',$data);
      }
      // mail
       public function supportInbox()
      { 
        $data=array();
        $data['tag']="Inbox";
        $data['title']="Inbox";
        $my_userid=$this->session->userdata('user_id');
        $data['inbox_box']=$this->User_model->get_inboxboxmail($my_userid);
        $this->load->view('users/inbox', $data);
      }
    
      public function supportOutbox()
      {
        $data=array();
        $data['tag']="Outbox";
        $data['title']="Outbox";
        $my_userid=$this->session->userdata('user_id');
        $data['outbox']=$this->User_model->get_outboxmail($my_userid);
        $this->load->view('users/outbox', $data);
      }
      public function mail_page($row)
      {
        $mycht_id=$row;
        $datar=array();
        $datar['tag']="Mail";
        $datar['title']="mail show"; 
        $datar['mymail']=$this->User_model->mymail($mycht_id);
        $this->load->view('users/mail_show', $datar);
      }
      public function hide_mail($row)
      {
        $mycht_id=$row;
        $update=$this->User_model->hide_mymail($mycht_id);
        if($update)
        {
          redirect('support-outbox');
        }else {
          redirect('support-outbox');
        }
      }
      public function supportEmail()
      {
        $data=array();
        $data['tag']="Compose";
        $data['title']="Compose mail";
        if($_POST)
        {
          $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
          $this->form_validation->set_rules('subject', 'Subject', 'trim|required');
          $this->form_validation->set_rules('message', 'Message', 'trim|required');
          if($this->form_validation->run()){
            
     
     $nodet_id=$this->session->userdata('user_id');
            $cht_key=bin2hex((random_bytes(5)));
     $nodet_id=$this->session->userdata('user_id');
            $emailcompose=array( 'registeruser_id'=>$nodet_id,'subject'=>$this->input->post('subject'), 'description'=>$this->input->post('message'), 'mail_to'=>$this->input->post('emailto'),'create_date'=>date('Y-m-d H:i:s'), 'chat_key'=>$cht_key);
           $result=$this->User_model->compose_email($emailcompose);
           if($result){
            $this->session->set_flashdata('msg_successemail','<strong>Request done !</strong> Successfully');
            $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');  
          redirect('support-email');
           }
           else{
            $this->session->set_flashdata('msg_invalidemail','<strong>sorry !</strong> requets arise but wallet balance no deduct.');
            $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
            redirect('support-email');
           }   
          }
        else{
          //validatio
          $this->load->view('users/write_email', $data);  
        }
         
        }else{
          $this->load->view('users/write_email', $data);  
        }
        
      }
      //withdrawal-history
      public function get_reejct_width()
      {
        $data= array();
  $data['title']="My Reject History";
    $data['tag']="Refund Withdrawal History ";
  $user_id=$this->session->userdata('user_id');
  $data['refund_withdrawal_history']=$this->User_model->get_reejct_widthrw($user_id);

  $this->load->view('users/refund_mywithdrawl_history',$data);
        

      }

       public function my_withdrawl_history()
{

  
  $data= array();
  $data['title']="My Withdrawal History";
    $data['tag']="Withdrawal History ";
  $user_id=$this->session->userdata('user_id');
  $data['withdrawal_history']=$this->User_model->getwithdrawal_history($user_id);

  $this->load->view('users/mywithdrawl_history',$data);
 
}
//start
 public function withdrawal_request()
  {  
      $data=array();
      $data['title']="Withdrawal";
      $data['tag']="Withdrawal Request ";
      $user_id=$this->session->userdata('user_id');
      $is_Bank_account=is_bankAccount($user_id);
      $data['bank_details']=$is_Bank_account;
      if($_POST)
      {
        $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        //$this->form_validation->set_rules('select_wallete_val', 'Select Wallete', 'required|callback_check_all_wallete_val');
        $this->form_validation->set_rules('mywidrowamt', 'Amount', 'required|callback_check_widtamt');
        $this->form_validation->set_rules('mtnxpass', 'Transaction', 'trim|required|callback_check_txnpassword');
        $this->form_validation->set_rules('widthrawal_type', 'Currency', 'required|callback_check_valid_wtype');
        if($this->form_validation->run())
        {
          $userid=$this->session->userdata('user_id');
          $getuserd=getUserDetailsByspon_Id($userid);

          $iam_active=$getuserd->isactive;
          $i_am_verify=$getuserd->isverify;
          if($iam_active==1)
          {
            if($i_am_verify==1)
            {
              $request_amttt= $this->input->post('mywidrowamt');
            $request_type= $this->input->post('widthrawal_type');
            $type_widht='Non-Working-wallete';
            $table='ax_tbl_nonworking';
            $main_amount=get_user_balance($userid);
            
              $request_amt = number_format($request_amttt, 2, '.', '');

            // $main_amount=getfunds_non_working($userid);
            //      if(!empty($man_amount))
            //     {
            //       $valueWithoutCommas = str_replace(',', '', $man_amount);
            //       $main_amount = (float) $valueWithoutCommas;
            //     }else{
            //       $main_amount=0;
            //     }
             //if(!empty($main_amount) && $main_amount>0 && $main_amount>=$request_amt)
            if($main_amount>=$request_amt)
            {
                              
                if($request_type ==="Widthrawal")
              {
                $res_is_stop=$this->User_model->check_widdrawl_stop();
                  if($res_is_stop->status==1)
                  {
                    $currentHour = date('H');
                    $startHour = 10;
                    $endHour = 16;
                    $live_date=date('Y-m-d H:i:s');
                    $day_name = date('l', strtotime($live_date));
       //if($currentHour >= $startHour && $currentHour < $endHour && ($day_name != "Saturday" || $day_name != "Sunday")) 
                    if($currentHour >= $startHour && $currentHour < $endHour && $day_name != "Sunday" ) 
                    {
                      $detils_my_lastwithd=get_my_last_widthrawl_d($userid);
                      if(!empty($detils_my_lastwithd))
                      {
                          $stuss=$detils_my_lastwithd->request_status;
                          $req_datae=$detils_my_lastwithd->request_date;
                          $lastdate =  date('d', strtotime($req_datae));
                          $livedate =  date('d', strtotime(date('Y-m-d H:i:s')));
                          if($stuss==0)
                          {
                            $gapday= 5;
                          }
                          else{
                              $gapday= abs($lastdate - $livedate);
                            }
                      }
                      else{
                          $stuss=3;
                          $gapday=5;   
                        }
                      if($gapday  > 0 && $stuss!=2)
                      {

                          //
                          $wamount_t=$this->input->post('mywidrowamt');  
                        $cureenc="INR";
                        $walletamount_t=$main_amount;
                        $tablenam_e=$table;
                        if( $cureenc=="INR")
                        { 
                          $percent=5;
                          $deduct_amount = $percent / 100 * $wamount_t;
                          $deduct = number_format($deduct_amount, 2);
                          $in_inr=$wamount_t;
                          $deduct_inr= $deduct;
                          $deduct_dolor="";         
                        }
                        else
                        {
                          $deduct="";
                          $in_inr="";
                          $deduct_inr="";
                          $deduct_dolor="";
            
                        }
                        $mycuren_type="INR";
                            $walletamount_t=$main_amount;
                            $wamount_t=$this->input->post('mywidrowamt');
                            $tablenam_e=$table;
                           
                            $withdra_request= array(
                                    'registeruser_id'=>$userid, 
                                    'request_amt'=>$request_amt, 
                                    'hash_id'=>$table,
                                    'request_date'=>date('Y-m-d H:i:s'), 
                                    'isactive'=>TRUE, 
                                    'request_status'=>2,
                                    'eth_add'=>"INR",
                                    'wallet_namew'=>"Non-Working",
                                    'decuct_amt'=> $deduct,
                                    'inr_amtt'=>$in_inr,
                                    'inr_deduct_amout'=>$deduct_inr,
                                    'Doular_deduct_amont'=>$deduct_dolor
                                    );
                          //
                                $result=$this->User_model->request_withdraw($withdra_request);
                                  $request_Id=$result['last_id'];
                                  $request_msg=$result['msg'];
                                  if($request_msg)
                                  {
                                      $debitfrommain=array(
                                        'registeruser_id'=>$userid, 
                                        'debit'=>$request_amt, 
                                        'wdate'=>date('Y-m-d H:i:s'), 
                                        'wstatus'=>"withdrawal Request",  
                                        'withdra_method'=>$mycuren_type
                                      );
                                      $restt=$this->User_model->debitidiffwalleyte($debitfrommain ,$table);
                                      if($restt){
                                                $this->session->set_flashdata('msg_successw','<strong>Request done !</strong> Successfully');
                                                $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');  
                                              redirect('withdrawal');
                                              }
                                              else{
                                                $this->session->set_flashdata('msg_invalidw','<strong>sorry !</strong> requets arise but wallet balnce no deduct.');
                                                $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                                                redirect('withdrawal');
                                              }   
                                  }
                                  else{
                                    $this->session->set_flashdata('msg_invalidw','<strong>sorry !</strong>request not perform');
                                  $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                                  redirect('withdrawal');
                                  }
                      }else{
                            $this->session->set_flashdata('msg_invalidw','<strong>You Have Already Completed Your 1 Withdrawal Today. Please Try Again Tomorrow.</strong>. ');
                            $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                            redirect('withdrawal');
                      }
                    }else{
                        $this->session->set_flashdata('msg_invalidw','<strong>Withdrawal, Monday to Friday 10AM to 4PM</strong>.');
                        $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                        redirect('withdrawal');
                      }
                  }
                  else{
                      $this->session->set_flashdata('msg_invalidw','<strong>Services temparary under the process Please Try Again</strong>. ');
                      $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                      redirect('withdrawal');
                  }
              }
               elseif ($request_type ==="Activation") 
              {
                  
                      $tranferactive=array(
                      'registeruser_id'=>$userid,
                      'debit'=>$request_amt,
                      'wdate'=>date('Y-m-d h:i:s'), 
                      'wstatus'=>"Self Transfer  ",
                      'remark'=>$type_widht
                    );
                    $getfirst=$this->User_model->debitidiffwalleyte($tranferactive ,$table);
                    if($getfirst)
                    {
                              $creaditinactiv=array(
                                'registeruser_id'=>$userid,
                                'credit'=>$request_amt,
                                'to_Id'=>$userid,
                                'wdate'=>date('Y-m-d h:i:s'), 
                                'wstatus'=>"Recieve From ".$type_widht,
                                'show_for'=>$userid
                              );
                              $getfirsyt=$this->User_model->creditinactive($creaditinactiv);
                              if($getfirsyt)
                              {
                                 $this->session->set_flashdata('msg_successr','<strong>success!</strong> Your Self transfer successfully.
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>');
                                                              $this->session->set_flashdata('msg_class','alert alert-success alert-dismissible fade show');  
                                                              redirect('withdrawal');
                              }else{
                                // echo "debit but not creatit";
                                $this->session->set_flashdata('msg_invalidr','<strong>sorry !</strong>debit but not creatit.
                              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>');
                                                            $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                                                            redirect('withdrawal');
                              }
                    }else{
                       $this->session->set_flashdata('msg_invalidr','<strong>sorry !</strong>Transfer not perforn please try again ! .
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>');
                                                              $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                                                              redirect('withdrawal');

                    }
                    
              }else{
               $this->session->set_flashdata('msg_invalidw','<strong> sorry !you have try to Wrong function </strong>.  please try again');
                $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                redirect('withdrawal');
              }
            }
            else{
             $this->session->set_flashdata('msg_invalidw','<strong>Your Wallete Amount low </strong>.  please try again');
                $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                redirect('withdrawal');
            }

            }else{

                $this->session->set_flashdata('msg_invalidw','<strong>Your KYC  is pending </strong>.  please try again');
                $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                redirect('withdrawal');
            }
            
          }
          else{
               $this->session->set_flashdata('msg_invalidw','<strong>Your account allready is blocked </strong>.  please try again');
                $this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  
                redirect('withdrawal');
          }
        }
        else{
            $this->load->view('users/widthdrawl_request',$data);
        }
        
      }
      else{
          $this->load->view('users/widthdrawl_request',$data);
      }
  }
//end
  //
  //

public function withdrawal()
{

  $data=array();
  $data['title']="Withdrawal";
  $data['tag']="Withdrawal Request ";
        $user_id=$this->session->userdata('user_id');
        $is_Bank_account=is_bankAccount($user_id);
        $data['bank_details']=$is_Bank_account;

        if (!empty($is_Bank_account)){
        
          $result=$this->User_model->checkbankaccount($user_id);
          if($result)
          {           
            $this->load->view('users/widthdrawl_request',$data);
          }
          else{
            $data['msg']="Your Bank Account is not activate plaese contact your Admin";
            $this->load->view('User/freeze-bank_account_status',$data); 
          }

        }
        else{
          // update bank account 
         // $this->load->view('users/bank_profile');
         redirect('update-bank');
        }
  
  }
//
  public function myvideos()
{
$data=array();
//$data['video']=$this->User_model->get_video_link();
    //$data['videos'] = $this->User_model->get_all_videos();
        //$this->load->view('user/dashboard', ['videos' => $videos]);
   $data['tag']="Watch-video";
       $data['title']="video gallery";
       $last_video = $this->User_model->get_last_video();
       $data['video_id'] = $last_video['video_id'];
       $this->load->view('users/video_gallery',$data);
  //$route['']="User/myvideos";
}

//savev
// public function check_vedeo()
// {
//   $user_id = 'VMK555210';
// $todya= date('Y-m-d H:i:s');
//    $recheck= $this->User_model->check_video_watch_time_exists($user_id, $todya);
//    print_r($recheck);
// }
public function save_watch_time() {
            date_default_timezone_set('Asia/Kolkata');
        // Get POST data
        $user_id = $this->session->userdata('user_id');
        $video_id = $this->input->post('video_id');
        $watch_time =30;
        $watch_idd="watch".mt_rand(100000,999999);
        // Log the received data for debugging
        log_message('debug', 'Received data: user_id=' . $user_id . ', video_id=' . $video_id . ', watch_time=' . $watch_time);
        // Validate the data (optional)
        if (!$user_id || !$video_id || !$watch_time) {
            log_message('error', 'Missing required parameters: user_id=' . $user_id . ', video_id=' . $video_id . ', watch_time=' . $watch_time);
            echo json_encode(['status' => 'error', 'message' => 'Missing required parameters']);
            return;
        }

        // Prepare the data for insertion
        $data = [
            'user_id' => $user_id,
            'video_id' => $video_id,
            'watch_time' => $watch_time,
            'watch_id'=>$watch_idd,
            'created_at' => date('Y-m-d H:i:s')
        ];

     $counttti=$this->User_model->count_adds_get($user_id);
  $today = date('Y-m-d'); // Get today's date in 'Y-m-d' format

        // Call the method in the model to check if the video exists
        $video_exists = $this->User_model->check_user_video_exists($user_id, $today);
     if($counttti<3000 && $video_exists<1)
     {
      $resUtsucess = $this->User_model->save_watch_time($data, $user_id, $video_id,$watch_idd);
        // if($resUtsucess)
        // {
        //  // $this->User_model->insert_amoun_watch_adds($user_id, $watch_idd, $video_id);     
        //   $this->level_income_on_video_add($user_id, $video_id, $watch_idd);
                                 
        // }
         $result=true;
      }else{
            $result=true;
      }
        
        // $result=true;
        // Attempt to save the data to the database
        //$result = $this->User_model->save_watch_time($data);

        // Check if the data was saved successfully
        if ($result) {
            log_message('debug', 'Watch time saved successfully: user_id=' . $user_id . ', video_id=' . $video_id . ', watch_time=' . $watch_time);
            echo json_encode(['status' => 'success', 'message' => 'Watch time saved successfully']);
        } else {
            log_message('error', 'Failed to save watch time: user_id=' . $user_id . ', video_id=' . $video_id . ', watch_time=' . $watch_time);
            echo json_encode(['status' => 'error', 'message' => 'Failed to save watch time Or your Limit exeeds 300']);
        }
    }
public function tyuy($user_id, $video_id, $watch_idd,$amt)
{
    
   $this->User_model->level_income_on_video_add($user_id, $video_id, $watch_idd,$amt);
  
}
   
//
      public function myincome()
   {
        $data=array();
    $data['title']="My Income";
    $data['tag']="My Income";
     $userr_idd=$this->session->userdata('user_id');
       
    $data['non_work_income']=$this->User_model->get_non_working_income($userr_idd);
    $this->load->view('users/myincome',$data);
   }
   //
   public function royalty_income()
   {

           $data=array();
        $data['tag']="Royalty Income";
        $data['title']="Royalty Income";
         $user_id=$this->session->userdata('user_id');
        $data['royal_income']=$this->User_model->get_royal_income($user_id);
       // print_r($data);
       $this->load->view('users/royalti', $data);
   }
   public function reward_income()
   {

           $data=array();
        $data['tag']="rewards Income";
        $data['title']="rewards Income";
       $user_id=$this->session->userdata('user_id');
        $data['rewayrd_income']=$this->User_model->get_reward_income($user_id);
       // print_r($data);
       $this->load->view('users/rewadsincome', $data);
   }
   
   //
   //
   //

    //
    public function show_add_income()
    {
     
           $data=array();
        $data['tag']="Adds Income";
        $data['title']="Adds Income";
       $user_id=$this->session->userdata('user_id');
        $data['adds_income']=$this->User_model->get_add_income($user_id);
       // print_r($data);
       $this->load->view('users/adds_income', $data);
    }
     public function fastest_month_income()
    {
     
           $data=array();
        $data['tag']="Fastest Income";
        $data['title']="Fastest   Income";
       $user_id=$this->session->userdata('user_id');
        $data['fastest_inmcome']=$this->User_model->get_fastest_month_income($user_id);
       // print_r($data);
       $this->load->view('users/fastest_income', $data);
    }
    
    public function show_adds_level_income()
    {
        $data=array();
        $data['tag']="Adds leve Income";
        $data['title']="Adds level Income";
        $user_id=$this->session->userdata('user_id');
        $data['level_addncome']=$this->User_model->get_add_level_income($user_id);
        $this->load->view('users/level_income', $data);
    }
    // password match 
        public function check_password($pass)
    {
      $getU_id=$this->session->userdata('user_id');
      $getuser=getUserDetailsByspon_Id($getU_id);
      $mypass=$getuser->password;
      if($mypass === $pass)
      {
        return TRUE;
      }
      else{
        $this->form_validation->set_message('check_password','The Current Password Not Valid');
        return FALSE;
      }
    }
    // trnx password 
     public function check_txnpassword($txnp)
    {
      $getU_id=$this->session->userdata('user_id');
      $getuser=getUserDetailsByspon_Id($getU_id);
      $mytxn=$getuser->txn_password;
      if($txnp === $mytxn)
      {
        return TRUE;
      }
      else{
        $this->form_validation->set_message('check_txnpassword','The Transaction Password Not Match');
        return FALSE;
      }
    }
    // file checjk
     public function file_check($str){
        $allowed_mime_type_arr = array('application/pdf','image/gif','image/jpeg','image/pjpeg','image/png','image/x-png');
        $mime = get_mime_by_extension($_FILES['file']['name']);
        if(isset($_FILES['file']['name']) && $_FILES['file']['name']!=""){
            if(in_array($mime, $allowed_mime_type_arr)){
                return true;
            }else{
                $this->form_validation->set_message('file_check', 'Please select only pdf/gif/jpg/png file.');
                return false;
            }
        }else{
            $this->form_validation->set_message('file_check', 'Please choose a file to upload.');
            return false;
        }
    } 
    //
      public function file_check_1($str){
        $allowed_mime_type_arr = array('application/pdf','image/gif','image/jpeg','image/pjpeg','image/png','image/x-png');
        $mime = get_mime_by_extension($_FILES['pan_file']['name']);
        if(isset($_FILES['pan_file']['name']) && $_FILES['pan_file']['name']!=""){
            if(in_array($mime, $allowed_mime_type_arr)){
                return true;
            }else{
                $this->form_validation->set_message('file_check_1', 'Please select only pdf/gif/jpg/png file.');
                return false;
            }
        }else{
            $this->form_validation->set_message('file_check_1', 'Please choose a file to upload.');
            return false;
        }
    }
    //
     public function file_check_2($str){
        $allowed_mime_type_arr = array('application/pdf','image/gif','image/jpeg','image/pjpeg','image/png','image/x-png');
        $mime = get_mime_by_extension($_FILES['pan_file']['name']);
        if(isset($_FILES['bank_file']['name']) && $_FILES['bank_file']['name']!=""){
            if(in_array($mime, $allowed_mime_type_arr)){
                return true;
            }else{
                $this->form_validation->set_message('file_check_2', 'Please select only pdf/gif/jpg/png file.');
                return false;
            }
        }else{
            $this->form_validation->set_message('file_check_2', 'Please choose a file to upload.');
            return false;
        }
    }
    //
    //check valid user 
     public function check_user_valid($usId_d)
  {
      $userdetails=getUserDetailsByspon_Id($usId_d);
      if(!empty($userdetails))
      {
         
            return TRUE;
          
      }
      else{
        $this->form_validation->set_message('check_user_valid', 'User Id is Wrong');
        
            return FALSE;

      }
      
  }

    // check_amount
    public function check_amount($number) {
  
          $user_id=$this->session->userdata('user_id');
          $mainactive_amount=getfunds($user_id);
          // $getlast_topval=Last_top_Date_get($userr_idd);

          if ( $number <= $mainactive_amount && ctype_digit($number) && (int)$number > 0 && $number % 50 === 0 ) {
            return TRUE;
            } else {
                $this->form_validation->set_message('check_amount', 'Min withdrawal ₹50 & Its multiple.');
                return FALSE;  
          }
  }//
 // topupcheck
     public function check_is_top_upthisId($usId_d)
  {
      $userdetails=getUserDetailsByspon_Id($usId_d);
      if(!empty($userdetails))
      {
          $is_activeUser=$userdetails->isactive;
          if($is_activeUser==1)
          {
            return TRUE;
          } 
      else{
               $this->form_validation->set_message('check_is_top_upthisId', 'You Allready Account Blocked your admin');
                return FALSE;
          } 
      }
      else{
        $this->form_validation->set_message('check_is_top_upthisId', 'User Id is Wrong');
        
            return FALSE;

      }
      
  }
  //
  public function check_amount_top_u($number) {
    
    $userr_idd=$this->session->userdata('user_id');
          $mainactive_amount=getfunds($userr_idd);
    $is_not_yes_packk=getpackdetals($number);
    if(!empty($is_not_yes_packk))
    {
      if( $number <= $mainactive_amount)
      {
        return TRUE;
      }else{
        $this->form_validation->set_message('check_amount_top_u', 'your balance is insufficient .');
        return FALSE; 
      }
    }else{
      $this->form_validation->set_message('check_amount_top_u', 'Please select valid plan.');
                return FALSE;  
    }
  }
  //
   public function check_widtamt($amtt)
   {
     if( ctype_digit($amtt) && (int)$amtt > 0 && $amtt % 50 === 0)
     {
       return TRUE;
     }else
     {
       $this->form_validation->set_message('check_widtamt', 'Enter  Min withdrawal ₹50 & Its multiple.');
             return FALSE;
     }
   }
    public function check_valid_wtype($curee)
   {
 
      if($curee ==="Widthrawal" ||  $curee ==="Activation")
     {
 return TRUE;
     }else
     {
        $this->form_validation->set_message('check_valid_wtype', 'The Plaese select valid option');
             return FALSE;
     }
   }

}
