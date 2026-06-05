<?php
defined('BASEPATH') or exit('No direct script access allowed');
function getUserDetailsById($getU_id){
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('reg_table');     
        $CI->db->where('id',$getU_id);      
        $query=$CI->db->get();      
        return  $query->row();    
    }
    function getUserDetailsByspon_Id($spo_id){
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('user_id',$spo_id);      
    $query=$CI->db->get();      
    return  $query->row();    
}
    function getsposerd($spoid)
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('reg_table');     
    $CI->db->where('user_id',$spoid);      
    $query=$CI->db->get();      
    return  $query->row();  
}
function is_bankAccount($user_id)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_profile');        
        $CI->db->where('registeruser_id',$user_id);     
        $query=$CI->db->get();      
        return  $query->row();
       
    }
    //withdrawal Request Cancel
    function  rejects_credit_non_working($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_nonworking');        
        $CI->db->where('registeruser_id',$userid);  
         $CI->db->where('wstatus', 'withdrawal Request Cancel');      
        $query=$CI->db->get();   
        $credi_nwk=$query->row()->total_credit;

          if($credi_nwk !="")
        {
            return $credi_nwk;
        }   
        else{
            return 0;   
        }

    }
    function is_nominee($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_nominee');        
        $CI->db->where('user_id', $userid);     
        $query=$CI->db->get();      
        return  $query->row();
    }
    function  gettopopsum($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(topup_amt) AS total_topup');  
        $CI->db->from('ax_tbl_topup');     
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $total_total_topop=$query->row()->total_topup;
        if(!empty($total_total_topop))
        {
            $ttl_topup=$total_total_topop;
        }else
        {
             $ttl_topup=0.00;
        }
       
        return $ttl_topup;

    }
    function  getfunds($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_wallet_fund');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $debitt=$query->row()->total_debit;
        $creditt=$query->row()->total_credit;
        $fund=$creditt-$debitt;
        return $fund;

    }
    function withdrawal_sum_all($iduser)
{
        $CI =& get_instance();      
        $CI->load->database(); 
        $CI->db->select('SUM(request_amt) AS Mywithdral');    
        $CI->db->from('ax_tbl_request');       
        $CI->db->where('registeruser_id',$iduser);
        $CI->db->where('request_status','1');                
        $query=$CI->db->get();      
        //return  
        $mywidth=$query->row()->Mywithdral;
       
        if($mywidth !="")
        {
            return $mywidth;
        }   
        else{
            return "0.00";   
        }   
        
}
    function top_Date_get($user_id)
    { 
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_topup');
        $CI->db->where('registeruser_id', $user_id);
        $CI->db->order_by('id', 'ASC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();
    }
    function get_admi()
{
    $CI =& get_instance();      
    $CI->load->database();      
    $CI->db->select('*');       
    $CI->db->from('ax_tbl_admin_log');         
    $query=$CI->db->get();      
    return  $query->row(); 
}
function Last_top_Details_po_up($top_upId)
    { 
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_topup');
        $CI->db->where('id', $top_upId);
        //$CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();
    }
      function  getfunds_non_working($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_nonworking');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $debit_nwk=$query->row()->total_debit;
        $credi_nwk=$query->row()->total_credit;
        $non_wfund=$credi_nwk-$debit_nwk;
        $non_wfundh = number_format($non_wfund, 2);
        return $non_wfundh;

    }
        function  getfunds_debit_non_working($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(debit) AS total_debit');  
        $CI->db->from('ax_tbl_nonworking');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();      
        //return  
        $debit_nwk=$query->row()->total_debit;
        if($debit_nwk !="")
        {
            return $debit_nwk;
        }   
        else{
            return "0.00";   
        }

    }
    function  getfunds_credit_non_working($userid)
    {
        $CI =& get_instance();      
        $CI->load->database();
        $CI->db->select('SUM(credit) AS total_credit');  
        $CI->db->from('ax_tbl_nonworking');        
        $CI->db->where('registeruser_id',$userid);      
        $query=$CI->db->get();   
        $credi_nwk=$query->row()->total_credit;

          if($credi_nwk !="")
        {
            return $credi_nwk;
        }   
        else{
            return "0.00";   
        }

    }
    function get_my_last_widthrawl_d($user_id)
    {
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('ax_tbl_request');
        $CI->db->where('registeruser_id', $user_id);
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row(); 
    }
    function get_royalty_percent_by_rank($rank_id) {
    // Get the CI instance to access the database
    $CI =& get_instance();
    
    // Load the database if not already loaded
    $CI->load->database();
    
    // Query the ax_tbl_royalti_percent table to get the percentage value for the given rank
    $CI->db->select('perce_nt'); // Selecting the percentage value
    $CI->db->from('ax_tbl_royalti_percent'); // From the ax_tbl_royalti_percent table
    $CI->db->where('id', $rank_id); // Matching the rank with the parameter
    
    // Execute the query
    $query = $CI->db->get();
    
    // Check if a row is found
    if ($query->num_rows() > 0) {
        // Return the percentage value
        return $query->row()->perce_nt;
    } else {
        // If no match found, return null
        return null;
    }

}
function Lastest_nesw()
    { 
        $CI =& get_instance();
        $CI->load->database();
        $CI->db->select('*');
        $CI->db->from('latset_news');
        $CI->db->order_by('id', 'DESC');
        $CI->db->limit(1);    
        $query=$CI->db->get();      
        return  $query->row();
    }

    function check_user_video_exists($user_id) {
    // Get the CI instance to use the database
    $CI =& get_instance();
    date_default_timezone_set('Asia/Kolkata');
     $today = date('Y-m-d');
    // Check if the pair exists in the video table
    $CI->db->where('user_id', $user_id);
    //$CI->db->where('video_id', $video_id);
    $CI->db->where('DATE(created_at)', $today);
    $query = $CI->db->get('video_watch_times');  // Assuming the table is named 'video'

    // Return true if the row exists, else false
    return $query->num_rows() > 0;
}

function fetch_rank_by_id($id)
{
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to get the rank value based on the id
    $CI->db->select('Rank');  // Assuming 'rank' is the column name you want to fetch
    $CI->db->where('id', $id);
    $query = $CI->db->get('rank_tbllll');

    // Check if a row is found
    if ($query->num_rows() > 0) {
        // Return the rank value
        $row = $query->row();
        return $row->Rank;
    } else {
        // Return null or a default value if no record is found
        return null;  // You can replace this with any default value (e.g., 'No rank found')
    }
}
function count_rows_by_wallet_status($registeruser_id)
{
    $wstatus='ads';
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to count rows based on wstatus and registeruser_id
    $CI->db->where('wstatus', $wstatus);
    $CI->db->where('registeruser_id', $registeruser_id);
    $query = $CI->db->get('ax_tbl_nonworking');

    // Return the number of rows found, or 0 if no rows are found
    return $query->num_rows() > 0 ? $query->num_rows() : 0;
}
function count_rows_by_status($registeruser_id)
{
    // Get the instance of the CI class
    $CI =& get_instance();

    // Load the database library
    $CI->load->database();

    // Query to count rows based on wstatus and registeruser_id
    $CI->db->where('user_id', $registeruser_id);
    $query = $CI->db->get('video_watch_times');

    // Return the number of rows found, or 0 if no rows are found
    return $query->num_rows() > 0 ? $query->num_rows() : 0;
}
function get_user_balance($userid)
{
    // Get the CodeIgniter instance
    $CI =& get_instance();

    // Perform the query to sum the debit and credit amounts
    $CI->db->select('SUM(debit) AS total_debit, SUM(credit) AS total_credit');
    $CI->db->from('ax_tbl_nonworking');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Fetch the result
        $result = $query->row();

        // Calculate the balance: total_credit - total_debit
        $balance = (float)$result->total_credit - (float)$result->total_debit;

        // Return the balance, formatted to 2 decimal places
        return number_format($balance, 2, '.', '');
    } else {
        // If no rows found, return 0 balance formatted to 2 decimal places
        return number_format(0, 2, '.', '');
    }
}
function get_topup_date($userid)
{
    // Get the CI instance
    $CI =& get_instance();

    // Perform the query to get the topupdate for the given user ID
    $CI->db->select('topupdate');
    $CI->db->from('ax_tbl_topup');
    $CI->db->where('registeruser_id', $userid);
    
    // Execute the query and fetch the result
    $query = $CI->db->get();

    // Check if the query has returned any rows
    if ($query->num_rows() > 0) {
        // Return the topupdate value
        return $query->row()->topupdate;
    } else {
        // If no rows are found, return NULL
        return NULL;
    }
    
}
function getpackdetals($packval)
    {
        $CI =& get_instance();      
        $CI->load->database();      
        $CI->db->select('*');       
        $CI->db->from('ax_tbl_pack');       
        $CI->db->where('packamount1',$packval);     
        $query=$CI->db->get();      
        return  $query->row();   
    }
