<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class Home_model extends CI_Model
{
    public function __construct()
    {
      parent::__construct();
      date_default_timezone_set('Asia/Kolkata');
    }
     function isLogin($user_id,$pass)
            {
                $query=$this->db->where(['user_id'=>$user_id, 'password'=>$pass]);
                $query = $this->db->get('reg_table');
                $datat=$query->row();
                if(!empty($datat))
                {
                 return   $datat->user_id;
                }
                else{
                    return 0;
                }
                //echo $this->db->last_query();
//exit();
                //return $query->result_array();sssss
            //return $query->row()->id;
            }
    public function register_user($insertDataw) 
    {
        if($insertDataw)
        {

        $this->db->insert('reg_table',$insertDataw);

        $last_id=$this->db->insert_id();

        return array('last_id'=> $last_id,'msg'=>'1');

        }
        else{

            return  array('last_id'=>'0','msg'=>'0');                    
        }      
    }
         public function check_Roi_stop()
    {
        $service_name="ROI";
        $this->db->select('status');        
        $this->db->from('ax_tbl_servicess');        
        $this->db->where('services_name',$service_name);        
        $query=$this->db->get();        
        return  $query->row(); 
    }  


             public function get_genra_dumyroi()
        {
              $query=$this->db->get('video_adds_gen_user');
                return $query->result_array(); 
        }
         public function count_dirct_also_inroyal($spe_user, $royaltyoop)
        {
             $istopup=1;
        $this->db->where('sponserd_id', $spe_user);
         $this->db->where('istopup', $istopup);
         $this->db->where('royalty', $royaltyoop);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
        }
        public function getdist_royal($royal_val)
        {
            $istopup=1;
        
         $this->db->where('istopup', $istopup);
         $this->db->where('royalty', $royal_val);
        $query = $this->db->get('reg_table');
        return $query->result_array();
        }
          public function getdist()
        {               
            
                 $this->db->distinct();
    $this->db->select('registeruser_id');
    $query = $this->db->get('ax_tbl_topup');

    // Return the result as an array of register_ids
    return $query->result_array();
        } 
         public function count_direct_user($user_id)
    {
        $istopup=1;
        $this->db->where('sponserd_id', $user_id);
         $this->db->where('istopup', $istopup);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
    }
    public function count_ddirect_user($user_id)
    {
        $this->db->where('sponserd_id', $user_id);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
    }
    public function count_dirctt_usr()
    {
        $isone=1;
        $this->db->where('sponserd_id', $user_id);
        $this->db->where('isactive', $isone);
        $this->db->where('istopup', $isone);
        $query = $this->db->get('reg_table');
        return $query->num_rows();
    }
    public function get_all_active_topup_user()
    {
        $isone=1;
         $this->db->select('user_id');
        $this->db->from('reg_table');
       // $this->db->where('sponserd_id', $user_id);
        $this->db->where('isactive', $isone);
        $this->db->where('istopup', $isone);
        
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }
    }
      public function get_topup_dates_by_user_id($user_id) {
        
       
                $query=$this->db->where('registeruser_id', $user_id);
                $query=$this->db->order_by('id', 'ASC');  // Optional: to get rows in ascending order of date
                $query=$this->db->limit(1);
                $query = $this->db->get('ax_tbl_topup');
                 $dateregis=  $query->row();
                  if(!empty($dateregis))
                    {
                   return  $dateregis->topupdate;
                    }else{
                        return false;
                    }
        }
        public function get_today_topup_sum() 
{
    // Get today's date in 'Y-m-d' format (e.g., 2024-12-11)
    $today_date = date('Y-m-d');
    
    // Perform the sum query for today's date
    $this->db->select_sum('topup_amt');  // Sum the 'topup_amt' column
    $this->db->from('ax_tbl_topup');
    
    // Match only the date part of 'topupdate' with today's date
    $this->db->where('DATE(topupdate)', $today_date);

    // Execute the query
    $query = $this->db->get();

    // Check if there are any results
    if ($query->num_rows() > 0) {
        // Return the sum value
        return $query->row()->topup_amt;
    } else {
        // If no records found, return 0
        return 0;
    }
}

        public function get_sum_of_topup_amt_today($today_date) {
            $this->db->select_sum('topup_amt');  // Select the sum of topup_amt
            $this->db->from('ax_tbl_topup');  // From ax_tbl_topup table
            $this->db->where('DATE(topupdate)', $today_date);  // Condition where topup_date matches the provided date
            $query = $this->db->get();
            
            // Fetch the sum
            $sum_topup_amt = $query->row()->topup_amt;

            // Return the sum of topup_amt or 0 if null
            return $sum_topup_amt ? $sum_topup_amt : 0;
        }
        //
         public function find_silver_associates($user_id) {
        // Initialize the result array to store silver associates data
        $result = array();

        // Recursive function to find silver associates in the tree
        $this->find_silver_associates_recursive($user_id, $result);

        // Return the result array containing all users with their silver_associate values
        return $result;
    }

    // Recursive function to traverse the tree and find all silver associates
    private function find_silver_associates_recursive($user_id, &$result) {
        // Get the users who are children of the current user_id
        $this->db->select('user_id, sponserd_id, silver_associate');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $user_id);  // Find children of the current user
        $query = $this->db->get();

        // Loop through each child user and check if silver_associate = 1
        foreach ($query->result() as $row) {
            // Add the user to the result with their silver_associate value
            $result[] = array(
                'user_id' => $row->user_id,
                'sponserd_id' => $row->sponserd_id,
                'silver_associate' => $row->silver_associate
            );

            // Recursively check for further children
            $this->find_silver_associates_recursive($row->user_id, $result);
        }
    }
    //
//
public function count_dirct_userr_inroyal($spe_user, $royaltyoop)
        {
             
                $this->db->where('user_id', $spe_user);
                $this->db->where('royalty', $royaltyoop);

                // Execute the query
                $query = $this->db->get('reg_table');
                
                // Check if any rows are returned, return 1 if found, else return 0
                if ($query->num_rows() > 0) {
                    return 1;  // Record found
                } else {
                    return 0;  // No record found
                }
        }
    public function count_royalty_children($user_id, $royalty_value) {
        // Initialize the count of royalty children
        $royalty_count = 0;

        // Call the recursive function to start counting from the given user_id
        $this->count_children_with_royalty($user_id,$royalty_value, $royalty_count);

        return $royalty_count;
    }

    // Recursive function to count children with royalty = 1
    private function count_children_with_royalty($sponsor_id, $royalty_value, &$royalty_count) {
        // Query to get all children where the sponsor is the current user
        $this->db->select('user_id, royalty');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $sponsor_id); // Get direct children of the sponsor
        $query = $this->db->get();

        // If there are any children
        if ($query->num_rows() > 0) {
            // Loop through all children
            foreach ($query->result() as $child) {
                // If the child's royalty is 1, increment the count
                if ($child->royalty == $royalty_value) {
                    $royalty_count++;
                }
                // Recursively count the children of this child
                $this->count_children_with_royalty($child->user_id, $royalty_value,$royalty_count);
            }
        }
    }
//
    public function iam_royal($user_id, $royalty_value)
    {
          
        $this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    // Method to get the user and their direct children as well as count the silver_associates
    public function get_user_and_silver_associates_count($user_id) {
        // Find all silver associates in the user's tree
        $silver_associates = $this->find_silver_associates($user_id);

        // Count the number of silver associates
        $silver_associates_count = 0;
        foreach ($silver_associates as $associate) {
            if ($associate['silver_associate'] == 1) {
                $silver_associates_count++;
            }
        }

        // Fetch the user's details
        $this->db->select('user_id, sponserd_id, silver_associate');
        $this->db->from('reg_table');
        $this->db->where('user_id', $user_id);
        $query = $this->db->get();
        $user_details = $query->row();

        // Return the user's details, silver associates count, and all silver associates data
        return array(
            'user_details' => $user_details,
            'silver_associates_count' => $silver_associates_count,
            'silver_associates' => $silver_associates
        );
    }
        //
    public function update_royaltyrank($data, $id)
    {
        $appointment_id = $id;
        $appointment = array('royalty' => $data,);    
        $this->db->where('user_id', $appointment_id);
        $query=$this->db->update('reg_table', $appointment);
        if($query){
            return 1;
        }
        else{
            return 0;
        }
    }
    public function fetch_active_direct_user($useriid)
    {
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('sponserd_id', $useriid);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }
    //
    public function insert_rewards_incm($insert_innonwok)
    {
          if($insert_innonwok)
             {
                 $this->db->insert('ax_tbl_nonworking',$insert_innonwok);
              
                 return true;
                 
             }else{
                 return false;
             }
        //hs;insert_rewardd($insert_rewartbl);
    }
    public function insert_rewardd($insert_rewartbl)
    {
        if($insert_rewartbl)
             {
                 $this->db->insert('reward_wallet',$insert_rewartbl);
              
                 return true;
                 
             }else{
                 return false;
             }
    }
    //
    public function getIs_getreward_pack($node_id)
    {
         $this->db->where('registeruser_id', $node_id);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reward_wallet');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }

public function getIs_fastest_reward($node_id)
{
    $this->db->where('registeruser_id', $node_id);       
    // Count the rows that match the above conditions in the video_watch_times table
    $query = $this->db->get('fastest_incomee_wallet');
    
    // Return the number of rows that match the conditions
    return $query->num_rows();
}

     public function count_silver_ends()
    {
          $royalty_value=1;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }

    public function count_gold_ends()
    {
          $royalty_value=2;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function count_diamond_ends()
    {
          $royalty_value=3;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function count_crown_ends()
    {
          $royalty_value=4;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
    public function count_paradise_ends()
    {
          $royalty_value=5;
        //$this->db->where('user_id', $user_id); 
         $this->db->where('royalty', $royalty_value);       
        // Count the rows that match the above conditions in the video_watch_times table
        $query = $this->db->get('reg_table');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }
     public function fetch_royal_sil_user()
    {
        $royalty_value=1;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }
    public function fetch_royal_gold_user()
    {
        $royalty_value=1;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }public function fetch_royal_diamon_user()
    {
        $royalty_value=3;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }public function fetch_royal_crown_user()
    {
        $royalty_value=4;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }public function fetch_royal_paradise_user()
    {
        $royalty_value=5;
        $this->db->select('user_id');
        $this->db->from('reg_table');
        $this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }

    }
    public function get_active_user()
    {
        $istopup=1;
        //$isactive=1;
        $this->db->select('user_id');
        $this->db->from('reg_table');
      //  $this->db->where('royalty', $royalty_value);
        //$this->db->where('royalty', $royalty_value);
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // No results, return empty array
            return [];
        }
    }
    public function fetch_all_user() 
{
    // Select user_id and royalty columns
    $this->db->select('user_id, royalty'); 
    
    // From the reg_table
    $this->db->from('reg_table');
    
    // Fetch rows where royalty is between 1 and 5
    $this->db->where('royalty >=', 1);
    $this->db->where('royalty <=', 5);

    // Run the query
    $query = $this->db->get();

    // Check if there are any results
    if ($query->num_rows() > 0) {
        // Return the result as an array
        return $query->result_array();
    } else {
        // No results, return empty array
        return [];
    }
}
     public function insert_divide_r($insert_my_royaldetaills)
    {
                  if($insert_my_royaldetaills)
             {
                 $this->db->insert('daily_royal',$insert_my_royaldetaills);
              
                 return true;
                 
             }else{
                 return false;
             }
    }
 // public function insert_divide_r($insert_my_royaldetaills)
 // {
 //     return($this->db->insert('daily_royal',$insert_my_royaldetaills));

 // }
 public function insert_royalty($data_ryaltis)
    {
        
           return ($this->db->insert('ax_tbl_nonworking', $data_ryaltis));
           
         
    }

 public function geuser()
            {
                // $stts=1;
                // $this->db->where('isactive', $stts);
                // $this->db->where('istopup', $stts);  
                // $query=$this->db->get('reg_table');
                // return $query->result_array(); 
                 $stts = 1;

        // Query the database
        $this->db->select('user_id');  // Select only the user_id column
        $this->db->from('reg_table');  // From the reg_table
        $this->db->where('isactive', $stts);  // Where isactive = 1
        $this->db->where('istopup', $stts);  // Where istopup = 1

        // Execute the query
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            return $query->result_array();  // Return the result as an array
        } else {
            return [];  // Return empty array if no results found
        }
            }
public function get_team_members_count($user_id)
    {
        // Select the user_id, their direct sponsor's team size (count)
        $this->db->select('r1.user_id, r1.sponserd_id, COUNT(r2.user_id) as team_size');
        $this->db->from('reg_table r1');
        
        // Join the reg_table with itself to get team members (r2 is the team member)
        $this->db->join('reg_table r2', 'r1.user_id = r2.sponserd_id', 'left');
        
        // Conditions to fetch direct users of the given user
        $this->db->where('r1.sponserd_id', $user_id); // Get direct users of the given user
        $this->db->where('r1.istopup', 1); // Ensure direct user has istopup = 1
        $this->db->where('r1.isactive', 1); // Ensure direct user has isactive = 1
        $this->db->where('r2.istopup', 1); // Ensure team members have istopup = 1
        $this->db->where('r2.isactive', 1); // Ensure team members have isactive = 1
        
        // Group by each direct user's user_id
        $this->db->group_by('r1.user_id');
        
        // Order the result by team size in descending order
        $this->db->order_by('team_size', 'DESC');
        
        // Execute the query
        $query = $this->db->get();

        // Check if there are any results
        if ($query->num_rows() > 0) {
            // Return the result as an array
            return $query->result_array();
        } else {
            // If no results, return an empty array
            return [];
        }
    }
    public function get_mytop_sum($user_id){
       
        $this->db->select_sum('topup_amt');  // Select the sum of 'amt' column
        $this->db->from('ax_tbl_topup');
        $query=$this->db->where('registeruser_id', $user_id);
        $query = $this->db->get();

        $result = $query->row();  // Fetch the result as a single row

        // Check if the result exists, and return the sum or 0
        $amt_sum = ($result && isset($result->topup_amt)) ? $result->topup_amt : 0;

        return $amt_sum;  // Output the sum or 0

    }
    public function get_myall_income_sum($user_id)
    {
        // Select the sum of 'credit' column from 'ax_tbl_nonworking' table
        $this->db->select_sum('credit');  
        $this->db->from('ax_tbl_nonworking');
        
        // Add condition to filter by 'registeruser_id' and exclude 'Reward Income' in 'wstatus'
        $this->db->where('registeruser_id', $user_id);
        $this->db->where('wstatus!=', 'Reward Income');  
         $this->db->where('wstatus!=', 'FASTEST REWARDS'); 
          $this->db->where('wstatus!=', 'withdrawal Request Cancel'); 
    
        // Execute the query
        $query = $this->db->get();
    
        // Fetch the result as a single row
        $result = $query->row();  
    
        // Check if the result exists, and return the sum or 0 if no result
        $amt_sum = ($result && isset($result->credit)) ? $result->credit : 0;
    
        // Return the sum or 0
        return $amt_sum;
    }
         public function get_direct_children($node_id) {
            $this->db->select('user_id, teambusiness');
            $this->db->from('reg_table');
            $this->db->where('sponserd_id', $node_id);
            $this->db->order_by('teambusiness', 'DESC'); // Order by money in descending order
            $query = $this->db->get();
            return $query->result(); // Return the result as an array of objects
        }
        public function get_users_first_topupdate_within_45_days() {
            // Get the current date and time
            $today = date('Y-m-d H:i:s');
            
            // Query to fetch users with first topupdate under 45 days of the current datetime
            $this->db->select('registeruser_id, topup_amt, topupdate');
            $this->db->from('ax_tbl_topup');
            
            // Ensure the topupdate is the first topupdate by using the MIN function or sorting and limiting
            $this->db->group_by('registeruser_id');
            $this->db->having('MIN(topupdate) >=', date('Y-m-d H:i:s', strtotime('-45 days', strtotime($today))));
    
            // Execute the query
            $query = $this->db->get();
            
            // Check if we have results and return them
            if ($query->num_rows() > 0) {
                return $query->result(); // Return the result if data is found
            } else {
                return null; // Return null if no results found
            }
        }//

        public function getdata_level()
        {
            $query= $this->db->select('*');
          $query= $this->db->from('reg_table');
           //$query  = $this->db->where('id',$id);
          $query = $this->db->get();
           return $query->result_array(); 
        }
      //
        public function showUserTree($userId, $lleve)
    {
      
        
        // Fetch data from the model
        $data = $this->getdata_level();
    
        // Process data into a tree structure
        $items = [];
        foreach ($data as $row) {
            $items[$row['user_id']] = $row;
            $items[$row['user_id']]['children'] = [];
        }
    
        // Build the tree starting from the given userId
        $tree = $this->buildSubTree($items, $userId);
    
        // Initialize arrays to store the levels
        $level1 = [];
        $level2 = [];
        $level3 = [];
        $level_other = [];
    
        // Process the tree and store the results in arrays
        $this->processTree($tree, 1, $level1, $level2, $level3, $level_other);
    
        // Print the arrays for each level
        if($lleve==1)
        {
            return $level1;
        }elseif($lleve==2)
        {
            return $level2;
        }elseif ($lleve==3) {
                return $level3;
        }
        else{
            return array();
        }
        // echo "Level 1 Users: ";
        // print_r();
        
        // echo "<br> Level 2 Users: ";
        // print_r($level2);
        
        // echo "<br>  Level 3 Users: ";
        // print_r($level3);
        
        // echo "<br>  Other Users: ";
        // print_r($level_other);
    }
    
    // Function to recursively build the tree structure starting from a given user_id
    private function buildSubTree(&$items, $parentId)
    {
        $branch = [];
        foreach ($items as &$item) {
            // Check if this item is a child of the parentId (sponserd_id = parentId)
            if ($item['sponserd_id'] == $parentId) {
                // Add children recursively
                $children = $this->buildSubTree($items, $item['user_id']);
                if ($children) {
                    $item['children'] = $children;
                }
                // Add this item to the branch (tree)
                $branch[] = $item;
            }
        }
        return $branch;
    }
    
    // Function to process the tree and store results in arrays
    private function processTree($tree, $level, &$level1, &$level2, &$level3, &$level_other)
    {
        foreach ($tree as $node) {
            // Check the level and store the node accordingly
            if ($level == 1) {
                $level1[] = $node['user_id'];
            } elseif ($level == 2) {
                $level2[] = $node['user_id'];
            } elseif ($level == 3) {
                $level3[] = $node['user_id'];
            } else {
                $level_other[] = $node['user_id'];
            }
    
            // Recursively process the children if they exist
            if (!empty($node['children'])) {
                $this->processTree($node['children'], $level + 1, $level1, $level2, $level3, $level_other);
            }
        }
    }
    public function inser_fastest_reward($insert_fastest_record)
    {
        if($insert_fastest_record)
        {
            $this->db->insert('fastest_incomee_wallet',$insert_fastest_record);
         
            return true;
            
        }else{
            return false;
        }
    }
    public function get_fastest_user()
    {
      
            $query= $this->db->select('*');
          $query= $this->db->from('fastest_incomee_wallet');
           //$query  = $this->db->where('id',$id);
          $query = $this->db->get();
           return $query->result_array(); 
        
    }
    public function get_recive_fastest_income($user_id)
    {

      $this->db->where('registeruser_id', $user_id); 
      $this->db->where('wstatus', 'FASTEST REWARDS');   // Filter rows by user_id
    // Count the rows that match the above conditions in the video_watch_times table
    $query = $this->db->get('ax_tbl_nonworking');
        
        // Return the number of rows that match the conditions
        return $query->num_rows();
    }

    //     public function count_video_watch_times($user_id, $video_id)
    // {
    //     // Add conditions for status, user_id, and video_id
    //            // Filter rows where status is 'adds'
    //     $this->db->where('registeruser_id', $user_id); 
    //      $this->db->where('wstatus', 'adds');   // Filter rows by user_id
    //     $this->db->where('video_id', $video_id);  // Filter rows by video_id

    //     // Count the rows that match the above conditions in the video_watch_times table
    //     $query = $this->db->get('ax_tbl_nonworking');
        
    //     // Return the number of rows that match the conditions
    //     return $query->num_rows();
    // }

    
    // public function insert_refferal_wallet($reff_level_income)
    // {
    //         if(!empty($reff_level_income))
    //     {

    //     $this->db->insert('ax_tbl_refrl_wallete',$reff_level_income);
    //   //  $this->db->insert('ax_reffral_table',$reffarl_bonus);

      
    //     return True;
    //     }
    //     else{
    //         echo "bad";
    //     }   
    // }
    // public function get_parents_with_depth($category_id) {
    //     $parents = [];
    //     $depth = 0;

    //     while ($category_id) {
    //         $query = $this->db->select('*')
    //                           ->where('user_id', $category_id)
    //                           ->get('reg_table');

    //         if ($query->num_rows() == 0) {
    //             break; // Break if category not found
    //         }

    //         $category = $query->row();
    //         $parents[] = [
    //             'id' => $category->id,
    //             'user_id'=>$category->user_id,
    //             'name' => $category->fullname,
    //             'depth' => $depth,
    //         ];

    //         $category_id = $category->sponserd_id;
    //         $depth++;
           
    //     }

    //     return $parents;
    // }
   
    //         public function update_isvalid($update_isvalid ,$id)
    //         {
    //             $this->db->where('id', $id);
    //             return ($this->db->update('reg_table',$update_isvalid));
    //         }
    //         public function get_last_otp($user)
    //         {
    //             $this->db->select('*');       
    //             $this->db->from('tbl_ax_email_varification');     
    //             $this->db->where('registeruser_id',$user);   
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row();  
    //         }
    //         public  function isAdminLogin($adm_Id,$pass)
    //         {
            
    //          $query=$this->db->where(['admin_name'=>$adm_Id, 'password'=>$pass]);
    //          $query = $this->db->get('ax_tbl_admin_log');
    //          $datadmin=$query->row();
    //             if(!empty($datadmin))
    //             {
    //              return   $datadmin->adminid;
    //             }
    //             else{
    //                 return 0;
    //             }
    //              //return $query->row()->adminid;
    //         }
    //         public function gettopUp()
    //         {
    //             $query=$this->db->get('ax_tbl_topup');
    //             return $query->result_array(); 

    //         }
    //         public function geuser()
    //         {
    //             $query=$this->db->get('reg_table');
    //             return $query->result_array(); 
    //         }
    //         public function getdisttop($user)
    //         {
    //             $this->db->select('*');       
    //             $this->db->from('ax_tbl_topup');     
    //             $this->db->where('registeruser_id',$user);   
    //             $this->db->order_by('id', 'ASC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row();  
             
    //         }
    //         public function getdetis_last_top($myspon)
    //         {
    //             $this->db->select('*');       
    //             $this->db->from('ax_tbl_topup');     
    //             $this->db->where('registeruser_id',$myspon);   
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row(); 
    //         }
    //         public function  getdirectusertop($sponserd_id)
    //         {
               
    //           $this->db->where('registeruser_id', $sponserd_id);
    //           $this->db->order_by('id', 'ASC');
    //           $query=$this->db->get('ax_tbl_topup'); 
    //           return $query->result_array();
                
    //         }
    //         public function getreffUser($user)
    //          {
    //             $query  = $this->db->where('sponserd_id',$user); 
    //             $query = $this->db->get('reg_table');
    //             return $query->result_array(); 
    //          }
    //          public function gettopUps($myspon, $topid)
    //          {   
    //             $this->db->select('*');       
    //             $this->db->from('ax_tbl_topup');
    //             $this->db->where('id >', $topid);  // Condition: id should be greater than top id       
    //             $this->db->where('registeruser_id',$myspon);     
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1); 
    //             $query=$this->db->get();      
    //             return  $query->row();
    
    //          }
    //         public function getdist()
    //     {               
    //             $this->db->distinct(); // Add DISTINCT to the query
    //             $this->db->select('registeruser_id'); // Specify the columns which have commo value 
    //             $this->db->from('ax_tbl_topup'); // Specify the table
    //             $query = $this->db->order_by('id', 'ASC');
    //             //$this->db->where('top_id', $top_id); // Add any conditions if needed

    //             $query = $this->db->get(); // Execute the query

    //             $result = $query->result_array();
    //             return $result;
    //     }
    //        
            
    //         function istbooster($top_upby)
    //         {
                
    //             $this->db->where('booster_amt !=', '0.00');
    //             $this->db->where('registeruser_id', $top_upby);
    //             $this->db->from('booster_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //         public function insert_delete($inserttaskamount)
    //         {
    //             $update_action=$inserttaskamount['registeruser_id'];
    //           // echo $update_action;
    //             	$this->db->where('registeruser_id',$update_action);
    //                 $this->db->where('task_amt !=', '0.00');
		  //          $dele=$this->db->delete('task_wallet');
    //                 if($dele)
    //                 {
    //                     if($inserttaskamount)
    //                     {
    //                         $this->db->insert('task_wallet',$inserttaskamount);
    //                         $last_id=$this->db->insert_id();
    //                         return array('last_id'=> $last_id,'msg'=>'1');
                            
    //                     }else{
    //                         return array('last_id'=>0,'msg'=>'0');
    //                     }

    //                 }
                
    //         }
    //         public function delete_les_five($takuser_r)
    //         {
    //                 $this->db->where('registeruser_id',$takuser_r);
    //                 $this->db->where('task_amt !=', '0.00');
    //                  $dele=$this->db->delete('task_wallet');
    //                 return $dele;
    //         }
    //         public function inserttask($inserttaskincome)
    //         {
    //               if($inserttaskincome)
    //          {
    //              $this->db->insert('task_wallet',$inserttaskincome);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          }
    //         }
    //         public function insertedactivation($insert_in_activation)
    //         {
    //             if($insert_in_activation)
    //          {
    //              $this->db->insert('ax_tbl_wallet_fund',$insert_in_activation);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          } 
    //         }
    //         function istaskinmm($top_upby)
    //         {
                
    //             $this->db->where('task_amt !=', '0.00');
    //             $this->db->where('user_topup_task', $top_upby);
    //             $this->db->from('task_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //         public function getdisttaskincome($curretdae)
    //         {               
    //                 $this->db->distinct(); // Add DISTINCT to the query
    //                 $this->db->select('registeruser_id'); // Specify the columns which have commo value 
    //                 $this->db->from('task_wallet'); // Specify the table
    //                 $this->db->where('task_amt !=', '0.00');
    //               //  $this->db->where('wdate', $curretdae); // Add any conditions if needed
    //                 $this->db->order_by('id', 'ASC');
    //                 $query = $this->db->get(); // Execute the query
    
    //                 $result = $query->result_array();
    //                 return $result;
    //         }
    //         //
    //           public function getdisttaskincome_me()
    //         {
    //             $this->db->distinct(); // Add DISTINCT to the query
    //             $this->db->select('registeruser_id'); // Specify the columns which have commo value 
    //             $this->db->from('task_wallet'); // Specify the table
    //             $this->db->where('task_amt !=', '0.00');
    //             $this->db->where('DATE(wdate)', 'CURDATE()', FALSE); // Prevent escaping CURDATE() function
    //             $this->db->order_by('id', 'ASC');
    //             $query = $this->db->get(); // Execute the query

    //             $result = $query->result_array();
    //             return $result;
    //         }
    //           public function cout_today($takuser_r)
    //         {
                
    //             $this->db->where('registeruser_id',$takuser_r);
    //             $this->db->where('task_amt !=', '0.00');
    //             $this->db->where('DATE(wdate)', 'CURDATE()', FALSE);
    //             $this->db->from('task_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //          public function get_today_data_by_user($takuser_r) {
    //           // echo $takuser_r;
    //              $this->db->select_sum('task_amt');       
    //              $this->db->from('task_wallet');        
    //              $this->db->where('registeruser_id',$takuser_r);
    //              $this->db->where('task_amt !=', '0.00');
    //              $this->db->where('DATE(wdate)', 'CURDATE()', FALSE); // Prevent escaping CURDATE() function
    //           $query = $this->db->get();
    //             return $query->row();

    //         }
    //         //
    //         public function get_d_irect_toady($takuser_r, $curretdae)
    //         {
    //             $this->db->where('registeruser_id',$takuser_r);
    //             $this->db->where('task_amt !=', '0.00');
    //             $query = $this->db->get('task_wallet');
    //             return $query->result_array(); 
    //         }
    //         public function toatl_direct_toady($takuser_r, $curretdae)
    //         {
    //             $this->db->where('registeruser_id',$takuser_r);
    //             $this->db->where('task_amt !=', '0.00');
    //           //  $this->db->where('wdate', $curretdae);
    //             $this->db->from('task_wallet'); 
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //         }
    //         public function sumtodaytask($takuser_r)
    //         {  
    //     $this->db->select_sum('task_amt');       
    //     $this->db->from('task_wallet');        
    //     $this->db->where('registeruser_id',$takuser_r);
    //     $this->db->where('task_amt !=', '0.00');
    //     $this->db->order_by('id', 'ASC');
    //     $this->db->limit(5);           
    //     $query=$this->db->get();      
    //      $getdb=  $query->row()->task_amt; 
    //   return  $getdb;
    //         }
    //         public function getbooster_details()
    //         {
    //             $query  = $this->db->where('booster_amt !=', '0.00'); 
    //             $query = $this->db->get('booster_wallet');
    //             return $query->result_array(); 
    //         }
    //         public function getdetails_booter($user_boostis)
    //         {
                
    //             $this->db->select('*');       
    //             $this->db->from('booster_wallet');     
    //             $this->db->where('registeruser_id',$user_boostis);   
    //             $this->db->order_by('id', 'DESC');
    //             $this->db->limit(1);     
    //             $query=$this->db->get();      
    //             return  $query->row();  
    //         }
    //         public function insermyroitbooster($isertbooster_icomeroi)
    //         {
    //           // print_r($isertbooster_icomeroi);
    //             if($isertbooster_icomeroi)
    //          {
    //              $this->db->insert('booster_wallet',$isertbooster_icomeroi);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          }
    //         }
    //         public function insertbooster($insertboosterincome)
    //         {
    //             if($insertboosterincome)
    //          {
    //              $this->db->insert('booster_wallet',$insertboosterincome);
    //              $last_id=$this->db->insert_id();
    //              return array('last_id'=> $last_id,'msg'=>'1');
                 
    //          }else{
    //              return array('last_id'=>0,'msg'=>'0');
    //          }
    //         }
            
    //         
    //     public function creat_level_icome($per_day_isert)
    //     {
    //         if($per_day_isert)
    //         {

    //         $this->db->insert('ax_tbl_level_income',$per_day_isert);

    //         $last_id=$this->db->insert_id();

    //         return array('last_id'=> $last_id,'msg'=>'1');

    //         }
    //     else{

    //         return array('last_id'=>0,'msg'=>'0');
    //         }
    //     }
    //     public function getsigle_levelval($top_id)
    //     {               
    //             $this->db->distinct(); // Add DISTINCT to the query
    //             $this->db->select('top_id, level_id'); // Specify the columns which have commo value 
    //             $this->db->from('ax_tbl_level_income'); // Specify the table
    //             $query = $this->db->order_by('id', 'DESC');
    //             $this->db->where('top_id', $top_id); // Add any conditions if needed

    //             $query = $this->db->get(); // Execute the query

    //             $result = $query->result_array();
    //             return $result;
    //     }
    //     public function get_direct_children($node_id) {
    //         $this->db->select('user_id, teambusiness');
    //         $this->db->from('reg_table');
    //         $this->db->where('sponserd_id', $node_id);
    //         $this->db->order_by('teambusiness', 'DESC'); // Order by money in descending order
    //         $query = $this->db->get();
    
    //         return $query->result(); // Return the result as an array of objects
    //     }
    //     public function count_dirct_user($node_id)
    //     {
           
    //             $this->db->where('sponserd_id', $node_id);
    //             $this->db->from('reg_table');
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //     }
    //     public function getIs_salary_pack($node_id)
    //     {
    //         // $this->db->select('*');
    //         // $this->db->from('salary_wallet');
    //         // $this->db->where('registeruser_id', $node_id);
    //         // $this->db->order_by('id', 'DESC'); // Order by money in descending order
    //         // $query = $this->db->get();
    
    //         // return $query->result(); 
    //         $this->db->where('registeruser_id', $node_id);
    //             $this->db->from('salary_wallet');
    //             $isrowhave = $this->db->count_all_results();
    //             return $isrowhave;
    //     }
    //     public function insert_emails($Insert_msg)
    //     {
    //         if($Insert_msg)
    //         {
    //             $this->db->insert('tbl_ax_email_varification',$Insert_msg);
    //             $last_id=$this->db->insert_id();
    //             return true;
                
    //         }else{
    //             return false;
    //         } 
    //     }
    //     public function insertmysalary($insert_sallry)
    //     {
    //         if($insert_sallry)
    //         {
    //             $this->db->insert('salary_wallet',$insert_sallry);
    //             $last_id=$this->db->insert_id();
    //             return array('last_id'=> $last_id,'msg'=>'1');
                
    //         }else{
    //             return array('last_id'=>0,'msg'=>'0');
    //         } 
    //     }
    //     public function insert_testcr($insert_data)
    //     {

    //         if($insert_data)
    //         {
    //             $this->db->insert('cron_test', $insert_data);
    //             $last_id=$this->db->insert_id();
    //             return array('last_id'=> $last_id,'msg'=>'1');
                
    //         }else{
    //             return array('last_id'=>0,'msg'=>'0');
    //         } 
    //     }

   
    
    // public function insert_booster_working($insert_bosster)
    // {
    //      if($insert_bosster)
    //     {
    //         $this->db->insert('ax_tbl_nonworking',$insert_bosster);
    //         $last_id=$this->db->insert_id();
    //         return array('last_id'=> $last_id,'msg'=>'1');
            
    //     }else{
    //         return array('last_id'=>0,'msg'=>'0');
    //     } 
    // }
    //  public function get_first_details($myspon, $date) {
    //           // echo $takuser_r;
    //              $this->db->select('*');       
    //              $this->db->from('ax_tbl_topup');     
    //              $this->db->where('registeruser_id',$myspon);
    //              $this->db->where('DATE(topupdate)', $date);
    //              //$this->db->where('DATE(wdate)', 'CURDATE()', FALSE);   
    //              $this->db->order_by('id', 'ASC');
    //              $this->db->limit(1);        
    //              // Prevent escaping CURDATE() function
    //              $query = $this->db->get();
    //              return $query->row();

    //         }
          
    //          public function all_count_tadya_top($user_id, $date) {
    //                     $this->db->where('registeruser_id',$user_id);
    //                      $this->db->where('DATE(topupdate)', $date);
    //                     //$this->db->where('DATE(wdate)', 'CURDATE()', FALSE);// FALSE to avoid escaping CURDATE()
    //                     $this->db->from('ax_tbl_topup'); // Replace 'your_table_name' with your actual table name
    //                     return $this->db->count_all_results(); // Returns the count of rows

    //                 }
    //         public function insert_sallary_working($insert_wsallr)
    //         {
    //              if($insert_wsallr)
    //     {
    //         $this->db->insert('ax_tbl_nonworking',$insert_wsallr);
    //         $last_id=$this->db->insert_id();
    //         return array('last_id'=> $last_id,'msg'=>'1');
            
    //     }else{
    //         return array('last_id'=>0,'msg'=>'0');
    //     } 
    //         }
            
}  