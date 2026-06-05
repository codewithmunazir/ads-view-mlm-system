<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	public function __construct()
	{
	  parent::__construct();
	
		$this->load->library('form_validation');
	    $this->load->model('Home_model');
	$this->load->model('User_model');
$this->load->helper('commonn_helper');
$this->load->library('email');

	  date_default_timezone_set('Asia/Kolkata');
	}
	
	public function index()
	{
		$data['title']="Home";
		$this->load->view('home/index', $data);
	}
	public function about()
	{
		$data['title']="About-us";
		$this->load->view('home/about', $data);
	}public function service_detials()
	{
		$data['title']="service_detials";
		$this->load->view('home/service-details', $data);
	}public function contact()
	{
		$data['title']="contact-us";
		$this->load->view('home/contact', $data);
	}public function services()
	{
		$data['title']="services";
		$this->load->view('home/services', $data);
	}public function gallery()
	{
		$data['title']="Home";
		$this->load->view('home/gallery', $data);
	}public function blog_details()
	{
		$data['title']="blog-details";
		$this->load->view('home/blog-details', $data);
	}

	public function sign_in()
	{
		$data=array();
		$data['title']="sign-in ";
		if($_POST)
		{
		   
		$this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
        $this->form_validation->set_rules('user_id', 'User Id', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if($this->form_validation->run())
         {
            $user_id=$this->input->post('user_id');
            $pass=$this->input->post('password');
        		$login_id=$this->Home_model->isLogin($user_id,$pass);
			   //print_r($login_id);
      	  		if($login_id) 
		        {		
		        		$userdetails=getUserDetailsByspon_Id($login_id);
				$is_activeUser=$userdetails->isactive;
					$my_userid=$userdetails->user_id;
		   //     	$is_activeUser=1;
					$is_validv=1;
					if($is_activeUser==1 && $is_validv==1)
					{
				//	echo "dashboard";
		         	$this->session->set_userdata('user_id', $my_userid);
		           	return redirect('dashboard');
		          	}
		          	else{
		          		$this->session->set_flashdata('msg','Your Id is block / unverified');
							$this->session->set_flashdata('msg_class','text-danger');  
							return redirect('signin');
		          	}
		     	}
		     	else{
					$this->session->set_flashdata('msg','User Id password not valid');
					$this->session->set_flashdata('msg_class','text-danger');  
					return redirect('signin');
				}
          
		}else{
		$this->load->view('users/login', $data);
		}
	}
	else{
		$this->load->view('users/login', $data);}
}
	public function directLogin($param1, $param2)
    {
	    $decoded_string = urldecode($param2);
         $login_id=$this->Home_model->isLogin($param1,$decoded_string);
         if($login_id) 
         {
             $this->session->set_userdata('user_id',$login_id);
             return redirect('dashboard');

          }
	}
public function sign_up($row)
	{
	$data= array();
		$data['title']="sign-up ";
if($row==="fresh")
	{
		$refrral="";
		$name="";
		$msgclass="";
		$chk="";
	}
	else{
		$refrral=$row;
		$dteailsUser=getsposerd($refrral);
		if(!empty($dteailsUser))
		{
			$name=$dteailsUser->fullname;
			$msgclass="text-success";
			$chk='style="display:none;"';
		}
		else{
			$name="User Not Exist";
			$msgclass="text-danger";
			$chk='style="display:none;"';
		}

	}
	$data['refral']=$refrral;
	$data['name']=$name;
	$data['msclass']=$msgclass;
	$data['chkk']=$chk;
	if($_POST)
	{	
		
        
		$this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
       
        $this->form_validation->set_rules('sponsed_id', 'sponsed Id', 'trim|required|callback_check_valid_sponserd');
        //$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('fullname', 'Full', 'trim|required');
         //$this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|min_length[10]|max_length[15]');
        //$this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|min_length[10]|max_length[15]|is_unique[reg_table.mobile]');
        $this->form_validation->set_rules('mobile', 'Mobile', 'trim|required|exact_length[10]|is_unique[reg_table.mobile]');
		//$this->form_validation->set_rules('password', 'Password', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|max_length[15]|regex_match[/^[a-zA-Z0-9@!#$%&]+$/]');
		$this->form_validation->set_message('regex_match', 'The {field} can only contain letters, numbers, and the following special characters: @,!, #, $, %, &.');
	
        $this->form_validation->set_rules('txn_password', 'Transaction', 'trim|required|differs[password]');
       // $this->form_validation->set_rules('countryName', 'Country', 'trim|required|callback_check_countryname');
       // Manually check if countryName is undefined or empty 
		if($this->form_validation->run())
		{
			//$countryCode=$this->input->post('countryCode');
			//$mobile=$this->input->post('mobile');
			//$fullPhoneNumber = $countryCode . $mobile;
			$user_id_n="VMK".mt_rand(100000,999999);
			$insertDataw= array(
				'user_id'=>$user_id_n,
				'sponserd_id'=>$this->input->post('sponsed_id'),
				'email'=>$this->input->post('email'),
				'mobile'=>$this->input->post('mobile'),
				'fullname'=>$this->input->post('fullname'),
				'password'=>$this->input->post('password'),
				'register_date'=>date('Y-m-d H:i:s'),
				'txn_password'=>$this->input->post('txn_password')
			);
			
			$result=$this->Home_model->register_user($insertDataw);
			$result_last_id=$result['last_id'];
			if($result_last_id)
			{
			    $data['id']=$result_last_id;
			    $user=getUserDetailsById($result_last_id);
    			if ($user)
    			{
        // start mail
											         $eemail = $user->email;
													// 	   // Load your email configuration
											        $this->load->config('email');

											        // // Set email details
											         $to_email = $eemail;   //'devbackend333@gmail.com';  // Recipient's email address
											         $subject = 'Congratulations! Your New Account & Credentials';
											        	$message = $this->get_congratulatory_message($result_last_id);  // Your message
											        // // Set the email parameters
											         $this->email->from('support@vanjioads.in', 'Vanjio Marketing');  // Sender's email address
											         $this->email->to($to_email);  // Recipient's email
											         $this->email->subject($subject);  // Email subject
											         $this->email->message($message);  // Email message body

											        // // Send the email
											         if ($this->email->send()) {
											            //echo 'Email sent successfully to ' . $to_email;
											             $data['mail_succ']=$to_email;
											         } else {
											        //   //  echo 'Failed to send email.';
											        //     // You can also debug the email sending error by printing the error:
											             $data['mail_err']=$this->email->print_debugger();
											         }
			        // end mail 
			      //  echo "regiter successfully";
				$this->load->view('users/notification',$data);
				}
				else{
					echo "Register user detilsa mismatch";
				} 
			}
			else{
			    //
			 
			  $this->load->library('form_validation');
			  $this->session->set_flashdata('msg_invalid','<strong> User are not register</strong>  Successfully.
<button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>');
							$this->session->set_flashdata('msg_class','alert alert-danger alert-dismissible fade show');  

			 
							$data['refral']=$this->input->post('sponsed_id');
							$this->load->view('users/register',$data);

			
			    //
			}
		    
		   
		}else{
			$data['refral']=$this->input->post('sponsed_id');

			$this->load->view('users/register',$data);
		}



	}else{
		$this->load->view('users/register',$data);
	}
		
	}
	public function pasword_details()
 	{
	
		$spoid=$this->input->post('id');
		$data=getsposerd($spoid);
		if(!empty($data)){
			echo json_encode($data);
	  		} 
	  		else{
				echo 0;		
	  		}
 	}
	//
	public function forget_password()
	{
		$data=array();
		$data['title']=" Forget-Password ";
		if($_POST)
		{	
			$this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
	       	$this->form_validation->set_rules('sponsed_id', 'User Id', 'trim|required|callback_check_valid_userid');
	        if($this->form_validation->run())
			{
				
				$user_id=$this->input->post('sponsed_id');
				$validuser=getUserDetailsByspon_Id($user_id);
				if(!empty($validuser))
				{      
			        $p_email = $validuser->email;
			        $passwor_details=$validuser->password;
			        $tnx_pass=$validuser->txn_password;
						   // Load your email configuration
			        $this->load->config('email');

			        // Set email details
			        $to_email = $p_email;   //'devbackend333@gmail.com';  // Recipient's email address
			        $subject = 'Password Reset Request for Your Account';
			       	$message = $this->get_password_message($passwor_details, $tnx_pass);  // Your message
			        // Set the email parameters
			        $this->email->from('support@vanjioads.in', 'Vanjiods Team');  // Sender's email address
			        $this->email->to($to_email);  // Recipient's email
			        $this->email->subject($subject);  // Email subject
			        $this->email->message($message);  // Email message body

			        // Send the email
			        if ($this->email->send()) {?>
			        	 			<script> alert("Your password Password has been sent your email.");
        					 		window.location="https://vanjioads.in/";
        							// location.reload();
      					 		</script>
      					 	<?php
			         		//   echo 'Email sent successfully to ' . $to_email;
			           		 //$data['mail_succ']=$to_email;
			        	} else {
			        	?>
			        	 <script> alert("Please Enter valid Details.|| mail id is not fatch right now . ");
       							window.location="https://vanjioads.in/";
              					//location.reload();
          					</script>
			        		<?php 
			            	//echo 'Failed to send email.';
			            	// You can also debug the email sending error by printing the error:
			            	//$data['mail_err']=$this->email->print_debugger();
			        	}
					//
		
					//
				}

			}
			else{
				// valdation 
				$this->load->view('users/forgetpassword', $data);
			}

		}
		else
		{
			$this->load->view('users/forgetpassword', $data);
		}
	}
	//estrt
	private function get_password_message($passwor_details, $tnx_pass)
	{


$messagess = "
    <html>
    <body>
        <p>Dear <b>User</b>,</p>
        <p>We received a request for your account's password details. Below is your old password:</p>
        <p><strong>Password: </strong> {$passwor_details}</p>
        <p><strong>Transaction Password: </strong> {$passwor_details}</p>
        <p>If you did not request this or believe this email was sent by mistake, please contact our support team immediately.</p>
        <p>Thank you for choosing us!</p>
        <p>Best regards,</p>
        <p>https://vanjioads.in/ Team</p>
        <p>Email: support@vanjioads.in</p>
    </body>
    </html>
";
 return $messagess;

	}
private function get_congratulatory_message($result_last_id) {
	$user=getUserDetailsById($result_last_id);
    if ($user)
    {
        $user1 = $user->user_id;
        $email = $user->email;
        $password = $user->password;
        $tx_password =$user->txn_password;
        $name = $user->fullname;
        $mobile=$user->mobile;
        $Doj=$user->register_date;
    }
        $message = "
            <html>
            <body>
                <p>Dear <b>User</b>,</p>
                <p>Congratulations! Your account has been successfully created.</p>
                <p>Below are your login credentials:</p>
                <p><strong>User ID: </strong> {$user1}</p>
                 <p><strong>User Name: </strong> {$name}</p>
                <p><strong>Password: </strong> {$password}</p>
                <p><strong>Transaction Password: </strong> {$tx_password}</p>
                 <p><strong>Mobile: </strong> {$mobile}</p>
                  <p><strong>DOJ: </strong> {$Doj}</p>
                <p>Please keep these details safe and do not share your password with anyone.</p>
                <p>If you have any questions or need assistance, feel free to contact our support team.</p>
                <p>Thank you for choosing us!</p>
                <p>Best regards,</p>
                <p>vanjioads.in Team</p>
                <p>Email: support@vanjioads.in</p>
            </body>
            </html>
        ";
        return $message;
    }

	// email end 

	public function user_logout()
	{  
	$this->session->unset_userdata('user_id');
	return redirect('signin');
	}
	public function getspornserd()
	{
		$spoid=$this->input->post('id');
		$data=getsposerd($spoid);
		if(!empty($data)){
			$sponserdname=$data->fullname;
			echo $sponserdname;
		  }
		  
		  else{
			echo 0;
		  }
		
	}

	public function create_silver()
	{
		$all_distit_top=$this->Home_model->getdist();
		foreach($all_distit_top as $userrtopup)	
		{
			$spe_user=$userrtopup['registeruser_id'];
			$user_ddtails=getUserDetailsByspon_Id($spe_user);
				$get_royall=$user_ddtails->royalty;	
				//if($get_royall==0 && $get_royall!=1  && $get_royall!=2  && $get_royall!=3 && $get_royall!=4 && $get_royall!=5 )
				if ($get_royall == 0 && !in_array($get_royall, [1, 2, 3, 4, 5]))
				{
					$topup_date=$this->Home_model->get_topup_dates_by_user_id($spe_user);
					$current_date=date('Y-m-d H:i:s');
						$gap_time=30;
		  					// Convert topup_date and current date to DateTime objects
           				$topup_date_time = new DateTime($topup_date);
            		    $current_date_time = new DateTime($current_date);
                          // Calculate the difference between current date and topup date
                        $interval = $current_date_time->diff($topup_date_time);
                        //         // Check if the difference is less than or equal to 30 days
                        $count_dirctt=$this->Home_model->count_direct_user($spe_user);
                        if ($interval->days <= $gap_time && $count_dirctt >=10) {
                        	$uodate=1;
                        	$usriifd=$spe_user;
                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);

                        }
             
				}
		}
	}
	
	public function create_gold()
	{
	    $royaltyoop=1;
		$all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
		foreach($all_distit_top as $userrtopup)	
		{
			$spe_user=$userrtopup['user_id'];
			$royalty_value=$userrtopup['royalty'];
 		    	 $directuu=$this->Home_model->fetch_active_direct_user($spe_user);
	    	 	if(!empty($directuu))
 				 {
 				 					$silccount = 0;  // Initialize the count

 				 				// Loop through each direct child
 				 				foreach ($directuu as $direct_user) {
 								    // Get the user_id of each direct user
 								    $mydirect_child = $direct_user['user_id'];
 										// Call the function to check if any children of $mydirect_child match the given royalty value
								    //$result = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
 								    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
										    if ($myleg_val == 1) {
										        // If the direct user has the royalty value, count it as 1
										        $result = 1;
										    } else {
										        // If not, check their children with royalty (using count_royalty_children)
										        $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
										        
										        if ($total_user_count_have > 0) {
										            // If there are children with the royalty value, count it as 1
										            $result = 1;
										        } else {
										            // If no children with the royalty value, count it as 0
										            $result = 0;
										        }
										    }
 								    // Add the result (1 or 0) to $cccount
 								    $silccount += $result;
 								}
 							// 		$direct_user_royla=$this->Home_model->count_dirct_also_inroyal($spe_user, $royaltyoop);
 							// 	// At this point, $cccount will have the total number of children matching the royalty condition
 							// 	 $final_silroyal=$silccount+$direct_user_royla;

								  if($silccount>=2){
 								  	$uodate=2;
 		                         	$usriifd=$spe_user;
 		                        	//echo 'user_id= '.$usriifd;
 		                        $this->Home_model->update_royaltyrank($uodate, $usriifd);
 								  }
 				 	}else{
 				 		continue;
 				 	} 		    	
 		    }
	}
	public function create_dimond()
	{

	     $royaltyoop=2;
		$all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
		foreach($all_distit_top as $userrtopup)	
		{
			$spe_user=$userrtopup['user_id'];
			$royalty_value=$userrtopup['royalty'];
		   // if($get_royall==2) 
			 
						$directuu=$this->Home_model->fetch_active_direct_user($spe_user);
						//print_r($trt);
						if(!empty($directuu))
						{
									$gcccount = 0;  // Initialize the count

								// Loop through each direct child
								foreach ($directuu as $direct_user) {
								    // Get the user_id of each direct user
								    $mydirect_child = $direct_user['user_id'];

								    // Call the function to check if any children of $mydirect_child match the given royalty value
								    // $result = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
								    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
										    if ($myleg_val == 1) {
										        // If the direct user has the royalty value, count it as 1
										        $result = 1;
										    } else {
										        // If not, check their children with royalty (using count_royalty_children)
										        $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
										        
										        if ($total_user_count_have > 0) {
										            // If there are children with the royalty value, count it as 1
										            $result = 1;
										        } else {
										            // If no children with the royalty value, count it as 0
										            $result = 0;
										        }
										    }

								    // Add the result (1 or 0) to $cccount
								    $gcccount += $result;
								}
								//echo 'user_id'.$spe_user.' count value='.$gcccount;
								// 	$direct_user_royla2=$this->Home_model->count_dirct_also_inroyal($spe_user, $royaltyoop);
								// // At this point, $cccount will have the total number of children matching the royalty condition
								//  $final_groyal=$gcccount+$direct_user_royla2;
								 if($gcccount>=2){
								 	$uodate=3;
		                        	$usriifd=$spe_user;
		                        
		                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);
								 }
						}else{
							continue;
						}
					
			}
	}
	public function create_crown()
	{
	   $royaltyoop=3;
		$all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
		foreach($all_distit_top as $userrtopup)	
		{
			$spe_user=$userrtopup['user_id'];
			$royalty_value=$userrtopup['royalty'];
						$directuu=$this->Home_model->fetch_active_direct_user($spe_user);
						//print_r($trt);
						if(!empty($directuu))
						{
									$diaccount = 0;  // Initialize the count

								// Loop through each direct child
								foreach ($directuu as $direct_user) {
								    // Get the user_id of each direct user
								    $mydirect_child = $direct_user['user_id'];

								    // Call the function to check if any children of $mydirect_child match the given royalty value
								    //$result = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
										    if ($myleg_val == 1) {
										        // If the direct user has the royalty value, count it as 1
										        $result = 1;
										    } else {
										        // If not, check their children with royalty (using count_royalty_children)
										        $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
										        
										        if ($total_user_count_have > 0) {
										            // If there are children with the royalty value, count it as 1
										            $result = 1;
										        } else {
										            // If no children with the royalty value, count it as 0
										            $result = 0;
										        }
										    }
								    // Add the result (1 or 0) to $cccount
								    $diaccount += $result;
								}
								// 	$direct_user_royla3=$this->Home_model->count_dirct_also_inroyal($spe_user, $royaltyoop);
								// // At this point, $cccount will have the total number of children matching the royalty condition
								//  $final_diaroyal=$diaccount+$direct_user_royla3;
								 if($diaccount>=2){
								 	$uodate=4;
		                        	$usriifd=$spe_user;
		                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);
								 }
						}
						else{
							continue;
						}
					//echo "Gold Associate";
				
			}
	}
	public function create_paradise()
	{
	    $royaltyoop=4;
		$all_distit_top=$this->Home_model->getdist_royal($royaltyoop);
		foreach($all_distit_top as $userrtopup)	
		{
			$spe_user=$userrtopup['user_id'];
			$royalty_value=$userrtopup['royalty'];
						$directuu=$this->Home_model->fetch_active_direct_user($spe_user);
						//print_r($trt);
						if(!empty($directuu))
						{
									$paraaccount = 0;  // Initialize the count

								// Loop through each direct child
								foreach ($directuu as $direct_user) {
								    // Get the user_id of each direct user
								    $mydirect_child = $direct_user['user_id'];

								    // Call the function to check if any children of $mydirect_child match the given royalty value
								    //$result = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
                                    $myleg_val = $this->Home_model->count_dirct_userr_inroyal($mydirect_child, $royalty_value);
    
										    if ($myleg_val == 1) {
										        // If the direct user has the royalty value, count it as 1
										        $result = 1;
										    } else {
										        // If not, check their children with royalty (using count_royalty_children)
										        $total_user_count_have = $this->Home_model->count_royalty_children($mydirect_child, $royalty_value);
										        
										        if ($total_user_count_have > 0) {
										            // If there are children with the royalty value, count it as 1
										            $result = 1;
										        } else {
										            // If no children with the royalty value, count it as 0
										            $result = 0;
										        }
										    }
								    // Add the result (1 or 0) to $cccount
								    $paraaccount += $result;
								}
								// 	$direct_user_royla4=$this->Home_model->count_dirct_also_inroyal($spe_user, $royaltyoop);
								// // At this point, $cccount will have the total number of children matching the royalty condition
								//  $final_paaroyal=$paraaccount+$direct_user_royla4;
								 if($paraaccount>=2){
								 	$uodate=5;
		                        	$usriifd=$spe_user;
		                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);
								 }
						}else{
							continue;
						}
					//echo "Gold Associate";
			
			}
	}
// 	public function create_gold()
// 	{
// 	    $all_distit_top=$this->Home_model->getdist();
// 		foreach($all_distit_top as $userrtopup)	
// 		{
// 			$spe_user=$userrtopup['registeruser_id'];
// 			$user_ddtails=getUserDetailsByspon_Id($spe_user);
// 			$get_royall=$user_ddtails->royalty;
// 		  if (($get_royall == 0 || $get_royall == 1) && !in_array($get_royall, [2, 3, 4, 5]))
// 		  //  if($get_royall==1) 
// 		    {
// 						$royalty_value=1;
// 						$directuu=$this->Home_model->fetch_active_direct_user($spe_user);
// 						//print_r($trt);
// 						if(!empty($directuu))
// 						{
// 									$silccount = 0;  // Initialize the count

// 								// Loop through each direct child
// 								foreach ($directuu as $direct_user) {
// 								    // Get the user_id of each direct user
// 								    $mydirect_child = $direct_user['user_id'];

// 								    // Call the function to check if any children of $mydirect_child match the given royalty value
// 								    $result = $this->count_royalty_children($mydirect_child, $royalty_value);

// 								    // Add the result (1 or 0) to $cccount
// 								    $silccount += $result;
// 								}

// 								// At this point, $cccount will have the total number of children matching the royalty condition
// 								 $final_silroyal=$silccount;
// 								 if($final_silroyal>=2){
// 								 	$uodate=2;
// 		                        	$usriifd=$spe_user;
// 		                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);
// 								 }
// 						}
// 					//echo "Gold Associate";
// 				}
// 			}
// 	}
// 	public function create_dimond()
// 	{
// 	    $all_distit_top=$this->Home_model->getdist();
// 		foreach($all_distit_top as $userrtopup)	
// 		{
// 			$spe_user=$userrtopup['registeruser_id'];
// 			$user_ddtails=getUserDetailsByspon_Id($spe_user);
// 			$get_royall=$user_ddtails->royalty;
// 		   // if($get_royall==2) 
// 			 if (($get_royall == 0 || $get_royall == 1 || $get_royall == 2 ) && !in_array($get_royall, [3, 4, 5])){
// 						$royalty_value=2;
// 						$directuu=$this->Home_model->fetch_active_direct_user($spe_user);
// 						//print_r($trt);
// 						if(!empty($directuu))
// 						{
// 									$gcccount = 0;  // Initialize the count

// 								// Loop through each direct child
// 								foreach ($directuu as $direct_user) {
// 								    // Get the user_id of each direct user
// 								    $mydirect_child = $direct_user['user_id'];

// 								    // Call the function to check if any children of $mydirect_child match the given royalty value
// 								    $result = $this->count_royalty_children($mydirect_child, $royalty_value);

// 								    // Add the result (1 or 0) to $cccount
// 								    $gcccount += $result;
// 								}

// 								// At this point, $cccount will have the total number of children matching the royalty condition
// 								 $final_groyal=$gcccount;
// 								 if($final_groyal>=2){
// 								 	$uodate=3;
// 		                        	$usriifd=$spe_user;
// 		                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);
// 								 }
// 						}
// 					//echo "Gold Associate";
// 				}
// 			}
// 	}
// 	public function create_crown()
// 	{
// 	    $all_distit_top=$this->Home_model->getdist();
// 		foreach($all_distit_top as $userrtopup)	
// 		{
// 			$spe_user=$userrtopup['registeruser_id'];
// 			$user_ddtails=getUserDetailsByspon_Id($spe_user);
// 			$get_royall=$user_ddtails->royalty;
// 		    if($get_royall==3) {
// 						$royalty_value=3;
// 						$directuu=$this->Home_model->fetch_active_direct_user($spe_user);
// 						//print_r($trt);
// 						if(!empty($directuu))
// 						{
// 									$diaccount = 0;  // Initialize the count

// 								// Loop through each direct child
// 								foreach ($directuu as $direct_user) {
// 								    // Get the user_id of each direct user
// 								    $mydirect_child = $direct_user['user_id'];

// 								    // Call the function to check if any children of $mydirect_child match the given royalty value
// 								    $result = $this->count_royalty_children($mydirect_child, $royalty_value);

// 								    // Add the result (1 or 0) to $cccount
// 								    $diaccount += $result;
// 								}

// 								// At this point, $cccount will have the total number of children matching the royalty condition
// 								 $final_diaroyal=$diaccount;
// 								 if($final_diaroyal>=2){
// 								 	$uodate=4;
// 		                        	$usriifd=$spe_user;
// 		                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);
// 								 }
// 						}
// 					//echo "Gold Associate";
// 				}
// 			}
// 	}
// 	public function create_paradise()
// 	{
// 	    $all_distit_top=$this->Home_model->getdist();
// 		foreach($all_distit_top as $userrtopup)	
// 		{
// 			$spe_user=$userrtopup['registeruser_id'];
// 			$user_ddtails=getUserDetailsByspon_Id($spe_user);
// 			$get_royall=$user_ddtails->royalty;
// 		    if($get_royall==4) {
// 							$royalty_value=4;
// 						$directuu=$this->Home_model->fetch_active_direct_user($spe_user);
// 						//print_r($trt);
// 						if(!empty($directuu))
// 						{
// 									$paraaccount = 0;  // Initialize the count

// 								// Loop through each direct child
// 								foreach ($directuu as $direct_user) {
// 								    // Get the user_id of each direct user
// 								    $mydirect_child = $direct_user['user_id'];

// 								    // Call the function to check if any children of $mydirect_child match the given royalty value
// 								    $result = $this->count_royalty_children($mydirect_child, $royalty_value);

// 								    // Add the result (1 or 0) to $cccount
// 								    $paraaccount += $result;
// 								}

// 								// At this point, $cccount will have the total number of children matching the royalty condition
// 								 $final_paaroyal=$paraaccount;
// 								 if($final_paaroyal>=2){
// 								 	$uodate=5;
// 		                        	$usriifd=$spe_user;
// 		                        	$this->Home_model->update_royaltyrank($uodate, $usriifd);
// 								 }
// 						}
// 					//echo "Gold Associate";
// 				}
// 			}
// 	}
	private function drop_royal_rval($sumoftoup)
	{
		
		$silveruser=$this->Home_model->count_silver_ends();
		if($silveruser>=1)
		{
			$slvr_id=1;
			$silpercent=get_royalty_percent_by_rank($slvr_id);
			$get_siltenamt = $silpercent / 100 * $sumoftoup;

			  $silver_amt = $get_siltenamt / $silveruser;
		}
				
		$golduser=$this->Home_model->count_gold_ends();
		if($golduser>=1)
		{
			$gold_id=2;
			$goldpercent=get_royalty_percent_by_rank($gold_id);
			$get_goldenamt = $goldpercent / 100 * $sumoftoup;

			  $gold_amt = $get_goldenamt / $golduser;
		}
		$diamonduser=$this->Home_model->count_diamond_ends();
		if($diamonduser>=1)
		{
			$diamond_id=2;
			$diamodpercent=get_royalty_percent_by_rank($diamond_id);
			$get_diamondenamt = $diamodpercent / 100 * $sumoftoup;

			  $diamond_amt = $get_diamondenamt / $diamonduser;
		}
		$crownuser=$this->Home_model->count_crown_ends();
		if($crownuser>=1)
		{
			$crown_id=2;
			$crowpercent=get_royalty_percent_by_rank($crown_id);
			$get_crowdenamt = $crowpercent / 100 * $sumoftoup;

			  $crown_amt = $get_crowdenamt / $crownuser;
		}


		$paradiseuser=$this->Home_model->count_paradise_ends();

		if($paradiseuser>=1)
		{
			$paradise_id=2;
			$paradisepercent=get_royalty_percent_by_rank($paradise_id);
			$get_paradiseenamt = $paradisepercent / 100 * $sumoftoup;

			  $paradise_amt = $get_paradiseenamt / $paradiseuser;
		}
		$get_user_royalt=$this->Home_model->fetch_all_user();
		foreach ($get_user_royalt as $valuu) {
			$user_iddd=$valuu['user_id'];
			$myTopsm=$this->Home_model->get_mytop_sum($user_iddd);
			$Xll3=$myTopsm*3;
			$my_all_incc=$this->Home_model->get_myall_income_sum($user_iddd);
			if($Xll3 > $my_all_incc)
			{
				$rr_val=$valuu['royalty'];
				if($rr_val==1)
				{

					$insert_silver_amt = array(
						'registeruser_id'=>$user_iddd, 
						'credit'=>$silver_amt, 
						'wdate'=>date('Y-m-d H:i:s'),
						'wstatus'=>'Royalty Income',
						'remark'=>'Silver Rank'
					);
				$this->Home_model->insert_royalty($insert_silver_amt);		
				}elseif ($rr_val==2) {
					
					$insert_gold_amt = array(
						'registeruser_id'=>$user_iddd, 
						'credit'=>$gold_amt, 
						'wdate'=>date('Y-m-d H:i:s'),
						'wstatus'=>'Royalty Income',
						'remark'=>'Gold Associate'
					);
					$this->Home_model->insert_royalty($insert_gold_amt);
				}
				elseif ($rr_val==3) {
					
					$insert_diamond_amt = array(
						'registeruser_id'=>$user_iddd, 
						'credit'=>$diamond_amt, 
						'wdate'=>date('Y-m-d H:i:s'),
						'wstatus'=>'Royalty Income',
						'remark'=>'Diamond Associate'
					);
				$this->Home_model->insert_royalty($insert_diamond_amt);
				}
					elseif ($rr_val==4) {
						$rectt=get_royalty_percent_by_rank($rr_val);
						$insert_crown_amt = array(
							'registeruser_id'=>$user_iddd, 
							'credit'=>$crown_amt, 
							'wdate'=>date('Y-m-d H:i:s'),
							'wstatus'=>'Royalty Income',
							'remark'=>'Crown Associate'
						);
						$this->Home_model->insert_royalty($insert_crown_amt);
					
					}
					elseif ($rr_val==5) {
						$rectt=get_royalty_percent_by_rank($rr_val);
						$insert_President_amt = array(
							'registeruser_id'=>$user_iddd, 
							'credit'=>$paradise_amt, 
							'wdate'=>date('Y-m-d H:i:s'),
							'wstatus'=>'Royalty Income',
							'remark'=>'President Associate'
						);
						$this->Home_model->insert_royalty($insert_President_amt);
						//print_r($insert_President_amt);
					}
		}else{
			continue;
		}
		}
	}
	public function generate_royal_income()
	{
		$stauus_roi=$this->Home_model->check_Roi_stop();
		if($stauus_roi->status==1)	
		{
				$today_date=date('Y-m-d H:i:s');
				
				// $sumoftoup=$this->Home_model->get_sum_of_topup_amt_today($today_date);
				$sumoftoup=$this->Home_model->get_today_topup_sum();
			
				if($sumoftoup>0)
					{      
							// $ranknames='Silver Associate';
							// $silver=get_royalty_percent_by_rank($ranknames);
								$get_ten_perc=10;
								$get_tenamt = $get_ten_perc / 100 * $sumoftoup;
						$insert_my_royaldetaills=array('today_top'=>$sumoftoup,
							'divided_amt'=>$get_tenamt,
							'create_at'=>date('Y-m-d H:i:s')
						);
								$isst=$this->Home_model->insert_divide_r($insert_my_royaldetaills);
							//print_r($isst);
								if($isst)
								{
								$this->drop_royal_rval($sumoftoup);

								}
						
						
					}
		 }
	}
	public function create_reward()
	{
		$geuser=$this->Home_model->geuser();
		foreach ($geuser as  $activ_top) {
			$node_id=$activ_top['user_id'];
			$count_sponserd=$this->Home_model->count_ddirect_user($node_id);
			 if ($count_sponserd < 2) {
        continue; // Skip to the next iteration if the condition is false
    	}
			//$this->create_reward_innncome($node_id);
				//echo $user_id;
		}
		
	}
	public function fastest_reward()
	{
		$get_auser=$this->Home_model->get_users_first_topupdate_within_45_days();
		//print_r($get_auser);
		 foreach ($get_auser as  $firstactive_top) {
			$node_id=$firstactive_top->registeruser_id;
			$for_reward_fast=$this->Home_model->getIs_fastest_reward($node_id);
	 		$count_userfdir=$this->Home_model->count_ddirect_user($node_id);
	 		if($count_userfdir>=1 && $for_reward_fast<3)
				{
				$level1=1;
		        $level2=2;
		        $level3=3;
								$get_leve_custom_user1=$this->Home_model->showUserTree($node_id, $level1);
								if(!empty($get_leve_custom_user1))
									{
										$totalTopupSumL1 = 0;
											   foreach ($get_leve_custom_user1 as $user1) {
														// Assuming each user is represented by a userId field (adjust as necessary)
															$usr_id1 = $user1;
															// Get the total top-up for this user (ensure get_total_topup() is a valid function)
															$Tbusiness1 =$this->Home_model->get_mytop_sum($usr_id1);
																// Add this user's top-up to the total sum
															$totalTopupSumL1 += $Tbusiness1;
														}
		
													// Return or display the total sum of top-ups
											$mytBusness_val_levl1=$totalTopupSumL1;
										//
									}
									else
									{
										$mytBusness_val_levl1=0;
									}
									$level_1_all_top_up=$mytBusness_val_levl1;
									//
									$get_leve_custom_user2=$this->Home_model->showUserTree($node_id, $level2);
								if(!empty($get_leve_custom_user2))
									{
										$totalTopupSumL2 = 0;
											   foreach ($get_leve_custom_user2 as $user2) {
														// Assuming each user is represented by a userId field (adjust as necessary)
															$usr_id2 = $user2;
															// Get the total top-up for this user (ensure get_total_topup() is a valid function)
															$Tbusiness2 =$this->Home_model->get_mytop_sum($usr_id2);
																// Add this user's top-up to the total sum
															$totalTopupSumL2 += $Tbusiness2;
														}
		
													// Return or display the total sum of top-ups
											$mytBusness_val_levl2=$totalTopupSumL2;
										//
									}
									else
									{
										$mytBusness_val_levl2=0;
									}
									$level_2_all_top_up=$mytBusness_val_levl2;
									$get_leve_custom_user3=$this->Home_model->showUserTree($node_id, $level3);
								if(!empty($get_leve_custom_user3))
									{
										$totalTopupSumL3 = 0;
											   foreach ($get_leve_custom_user3 as $user3) {
														// Assuming each user is represented by a userId field (adjust as necessary)
															$usr_id3 = $user3;
															// Get the total top-up for this user (ensure get_total_topup() is a valid function)
															$Tbusiness3 =$this->Home_model->get_mytop_sum($usr_id3);
																// Add this user's top-up to the total sum
															$totalTopupSumL3 += $Tbusiness3;
														}
		
													// Return or display the total sum of top-ups
											$mytBusness_val_levl3=$totalTopupSumL3;
										//
									}
									else
									{
										$mytBusness_val_levl3=0;
									}
									$level_3_all_top_up=$mytBusness_val_levl3;
										$l1_percent=20;
										$l2_percent=30;
										$l3_percent=50;
									//	$value_team_b = array(500000, 1500000, 5000000);
										$fastest_teambusi = array(500000, 2000000, 7000000);
										$sallery_amt = array(10000, 25000, 50000);
										$sallery_tag = array('Star Club', 'Green Club', 'Elight Club');
										$price=$fastest_teambusi[$for_reward_fast];
										$sal_amt=$sallery_amt[$for_reward_fast];
										$tag_sal=$sallery_tag[$for_reward_fast];
										$requ_Lecvel_1amt= $l1_percent / 100 * $price;
										$requ_Lecvel_2amt= $l2_percent / 100 * $price;
										$requ_Lecvel_3amt= $l3_percent / 100 * $price;	
					if($requ_Lecvel_1amt<=$level_1_all_top_up && $requ_Lecvel_2amt<= $level_2_all_top_up && $requ_Lecvel_3amt<=$level_3_all_top_up)	
					{
						$get_alll_amt=$level_1_all_top_up+$level_1_all_top_up+$level_1_all_top_up;
						$insert_fastest_record=array(
							'registeruser_id'=>$node_id, 
							'credit'=>$sal_amt,
							'wdate'=>date('Y-m-d H:i:s'),
							'wstatus'=>'FASTEST 45 DAYS REWARDS', 
							'remark'=>'percent L1- 20%, L2- 30%, L3- 50%',
							'get_amt_level1'=>$level_1_all_top_up, 
							'get_amt_level2'=>$level_2_all_top_up, 
							'get_amt_level3'=>$level_3_all_top_up,
							'required_amt_level1'=>$requ_Lecvel_1amt, 
							'required_amt_level2'=>$requ_Lecvel_2amt, 
							'required_amt_level3'=>$requ_Lecvel_3amt, 
							'get_all'=>$get_alll_amt, 
							'required_all_amt'=>$price, 
							'tag'=>$tag_sal
						);
						$this->Home_model->inser_fastest_reward($insert_fastest_record);
						//print_r($insert_fastest_record);
					}					 
				// print_r($node_id);
				// 	echo "------------".$count_userfdir."    -   isvaluereward count ".$for_reward_fast."nadr print_reward business".$price."  sal amount-->".$sal_amt." tag-->".$tag_sal." get first ".$level_1_all_top_up."
				// 	 required first ".$requ_Lecvel_1amt." get second ".$level_2_all_top_up." required second ".$requ_Lecvel_2amt." get thirt fourth".$level_3_all_top_up." requered requird ".$requ_Lecvel_3amt."<br>";	
				}else{
					continue;
				}
		 	}
	}
public function insert_fatest_monthly_income()
{
	$user_fatest=$this->Home_model->get_fastest_user();
	if(!empty($user_fatest))
	{
		foreach($user_fatest as $insert_val_fast_user)
		{
			$user_id=$insert_val_fast_user['registeruser_id'];
			$amt=$insert_val_fast_user['credit'];
			$remark=$insert_val_fast_user['tag'];
			//insert_val_fast_user['registeruser_id'];
			$count_get_income=$this->Home_model->get_recive_fastest_income($user_id);
			if($count_get_income<12)
			{
				$insert_monthely_aslry=array(

						'registeruser_id'=>$user_id, 
						'credit'=>$amt,
						'wdate'=>date('Y-m-d H:i:s'), 
						'wstatus'=>"FASTEST REWARDS", 
						'remark'=>$remark
						);
						  $this->Home_model->insert_rewards_incm($insert_monthely_aslry);
				
			}
		}
	}
}
		//public function create_life_time_reward()
	public function create_reward_innncome()
	{
		$geuser=$this->Home_model->get_all_active_topup_user();
		foreach ($geuser as  $activ_top) {
			$node_id=$activ_top['user_id'];
			$for_reward=$this->Home_model->getIs_getreward_pack($node_id);
	 		 $count_userdir=$this->Home_model->count_ddirect_user($node_id);
	 		 if($count_userdir>=2 && $for_reward<11)
	 		 {
				// 			$value_team = array(50000, 150000, 500000, 1000000, 3000000, 10000000, 40000000, 100000000, 500000000, 2000000000, 5000000000);
				$reward_teambusi = array(50000, 200000, 700000, 1700000, 4700000, 14700000, 54700000, 154700000, 654700000, 2654700000, 7654700000);
    			$reward_amt = array(1000, 4000, 10000, 40000, 80000, 200000, 1000000, 2500000, 10000000, 40000000, 100000000);
				$reward_tag = array('₹1000', 'Dinner set / ₹4000', 'Android Mobile / ₹10000', 'International Trip 4N/5D', 'Activa / ₹80000', 'Bullet Bike / ₹200000', 'Volkswagen Virtus / ₹1000000', 'Mercedes car / ₹2500000', 'Volvo / ₹1 Cr', 'Luxury Villa / ₹4 Cr', '3 Country trip with Family & 1% CTO  every Month');
				$sponsBussiness=$this->Home_model->get_direct_children($node_id);
// 							//echo "user_id ->".$node_id." reward Gain ->".$for_reward."<br>";
							$count = 0;
							$total_sum = 0;
							foreach($sponsBussiness as $sbuness) {
							// Print the first value
							if ($count == 0) {
								$ff_id=$sbuness->user_id;
								$mybusness_val_a=$this->Home_model->get_mytop_sum($ff_id);
								$strong=$sbuness->teambusiness;
								$strong_a=$strong+$mybusness_val_a;
							}
							// For all other values, add to the sum
							else {
								$tfouf_id=$sbuness->user_id;
								$mybusness_val_d=$this->Home_model->get_mytop_sum($tfouf_id);
								$total_sum += $sbuness->teambusiness+$mybusness_val_d;
							}		
							$count++;
							}
							if ($total_sum > 0) {
							$total_smum=$total_sum;
							}
							$firsleg=50;
                            $otherleg=50;
                            $pack_reward=$reward_teambusi[$for_reward];
                            $amt_reward=$reward_amt[$for_reward];
                            $tag_reward=$reward_tag[$for_reward];
					        // //$getamount= $percent / 100 * $price;
					        $req_fstrong=$firsleg /100 * $reward_teambusi[$for_reward];
					        $req_fou_strong=$otherleg /100 * $reward_teambusi[$for_reward];
							if($strong_a >= $req_fstrong  && $total_smum >= $req_fou_strong)
							{
							 $insert_rewartbl = array(
									'registeruser_id'=>$node_id,
									'credit'=>$amt_reward,
									'wdate'=>date('Y-m-d H:i:s'), 
									'wstatus'=>"Reward Income", 
									'remark'=>$tag_reward,
									'first_leg'=>$strong_a, 
									'sec_leg'=>$total_smum,
									'all_leg'=>$count_userdir,
									'reuire_first_leg'=>$req_fstrong,
									'require_sec_leg'=>$req_fou_strong,
									'require_user'=>$pack_reward
									);
								//	print_r($insert_rewartbl);
									$rsltt=$this->Home_model->insert_rewardd($insert_rewartbl);
									if($rsltt)
									{
										$insert_innonwok = array(
									'registeruser_id'=>$node_id, 
									'credit'=>$amt_reward,
									'wdate'=>date('Y-m-d H:i:s'), 
									'wstatus'=>"Reward Income", 
									'remark'=>$tag_reward
									);
									//print_r($insert_innonwok);
										$this->Home_model->insert_rewards_incm($insert_innonwok);
									}
							 }
 
				//print_r($node_id);
				//		echo "------------".$count_userdir."    -   isvaluereward count ".$for_reward." enadr print_reward business".$pack_reward."  amount-->".$amt_reward." tag-->".$tag_reward." get first ".$strong_a." required first ".$req_fstrong." total fourth".$total_smum." requered Fouth".$req_fou_strong."<br>";
		}else{
			continue; // Skip to the next iteration if the condition is false
    	 }
		}
	}
	
	private function ccreate_reward_innncome($node_id)
	{
		//$node_id='demouser';
		 $team_members = $this->Home_model->get_team_members_count($node_id);
    // Initialize variables to store individual team sizes and total team size
    $a = 0; // Variable to store the first user's team size
    $b = 0; // Variable to store the sum of all other team sizes

    // Check if there are team members returned
    if (!empty($team_members)) {
        $first = true; // Flag to identify the first user

        foreach ($team_members as $member) {
            if ($first) {
                // Store the first user's team size in $a
                $a = $member['team_size'];
                $first = false; // After the first user, this flag will be set to false
            } else {
                // Sum the team sizes of all other users in $b
                $b += $member['team_size'];
            }
        }
    }    
// 		echo "first".$a;
   // echo "other".$b;
   $total_member=$a+$b;
   // echo $total_member;
   //
   $reward_member=array(200,700,1700,6700,21700,66700,166700);
   $reward_amt=array(1000,4000,10000,25000,200000,600000,2000000);
   $get_rewardNo=$this->Home_model->getIs_getreward_pack($node_id);
   if($get_rewardNo<=6)
   {
   	$requ_reward_member=$reward_member[$get_rewardNo];
   	$requ_reward_amnt= $reward_amt[$get_rewardNo];
   	if ($total_member>=$requ_reward_member){
   			$Uperc=50;
  			$leg_fifty_val= $Uperc / 100 * $requ_reward_member;
  			if ($a>=$leg_fifty_val && $b>=$leg_fifty_val) {
  				$insert_rewartbl = array(
  				'registeruser_id'=>$node_id,
  				'credit'=>$requ_reward_amnt,
  				'wdate'=>date('Y-m-d H:i:s'), 
  				'wstatus'=>"Reward Income", 
  				'remark'=>"Reward Income",
  				'first_leg'=>$a, 
  				'sec_leg'=>$b,
  				'all_leg'=>$total_member,
  				'reuire_first_leg'=>$leg_fifty_val,
  				'require_sec_leg'=>$leg_fifty_val,
  				'require_user'=>$requ_reward_member
  				);
  				$rsltt=$this->Home_model->insert_rewardd($insert_rewartbl);
  				if($rsltt)
  				{
  					$insert_innonwok = array(
 		   		'registeruser_id'=>$node_id, 
 		   		'credit'=>$requ_reward_amnt,
 		   		'wdate'=>date('Y-m-d H:i:s'), 
 		   		'wstatus'=>"Reward Income", 
 		   		'remark'=>"Reward Income"
 		   		);
  					$this->Home_model->insert_rewards_incm($insert_innonwok);
  				}
  				
 		   		
		   	}
   	}
   }

	}
	
public function check_valid_sponserd($id)
{
	$is_avialabel=getUserDetailsByspon_Id($id);
	if(!empty($is_avialabel))
	{
		return TRUE;
	}
 else
    {
       $this->form_validation->set_message('check_valid_sponserd', 'Invalid Refferral Id');
            return FALSE;
    }
}
public function check_valid_userid($id)
{
	$is_validuser=getUserDetailsByspon_Id($id);
	if(!empty($is_validuser))
	{
		return TRUE;
	}
 else
    {
       $this->form_validation->set_message('check_valid_userid', 'Invalid User Id');
            return FALSE;
    }
}
	
}