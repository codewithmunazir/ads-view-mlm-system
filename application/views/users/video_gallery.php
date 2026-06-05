<?php include('uheader.php');?>
          <!-- ========== App Menu End ========== -->

          <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

<!-- Start Container Fluid -->
<div class="container-xxl">

     <div class="row">
          <div class="col-lg-12">
               <div class="card">
                    <div class="card-header">
                         <h4 class="card-title">Roles Information</h4>
                    </div>
                    <div class="card-body">
                         <div class="row">
                              <div class="col-lg-6">
                           <!--    <button id="openVideoBtn">Open Video</button>
-->
<div id="progress-bar-container" style="display: none; width: 640px; height: 10px; background-color: #f3f3f3; margin-top: 10px;">
    <div id="progress-bar" style="height: 100%; background-color: green; width: 0%;"></div>
</div>
<?php
  $istopupyu=$userDetai->istopup;
  if($istopupyu==1)
  {
      $currentHour = date('H');
                    $startHour = 8;
                    $endHour = 20;
 $live_date=date('Y-m-d H:i:s');
                    $day_name = date('l', strtotime($live_date));
      
                    // // if($currentHour >= $startHour && $currentHour <= $endHour &&  $day_name != "Sunday" && $day_name != "Saturday")
                    // {
                    //     $user_iid=$userDetai->user_id;
                    //         $isvalue=check_user_video_exists($user_iid);
                    //              if($isvalue) {
                    //                 echo '<h2 class="text-danger"> You already seen today ads</h2>';
                    //                 }else{
                    //                     echo '<button id="openVideoBtn">Open Video</button>';
                    //                 } 
                    // } 
                    // else{
                    //       echo '<h2 class="text-warning">Daily ads View Income Monday to Saturday 8AM to 8PM</h2>';   
                    // }
  echo '<button id="openVideoBtn">Open Video</button>';
  }
  else{
    echo '<h2 class="text-warning">Activate your account watch video & Earn !</h2>';   
  }
                
//

?>


<!-- Div to contain the YouTube video player -->
<div id="player-container" style="display: none; width: 640px; height: 360px;"></div>

<!-- Progress Bar -->


<!-- Progress bar container (hidden initially) -->


                              </div>
                         </div>

                    </div>
                    <div class="card-footer border-top">
                         <!-- <a href="#!" class="btn btn-primary">Save Change</a> -->
                    </div>
               </div>
               
          </div>
     </div>


</div>
<!-- End Container Fluid -->

       <?php include('ufooter.php');?>
       <script src="https://www.youtube.com/iframe_api"></script>
   <script src="https://www.youtube.com/iframe_api"></script>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

<script>
var player;
var videoWatchTime = 0; // Store the time watched
var progressBarInterval;
var videoId = '<?= $video_id; ?>'; // Inject the PHP variable here
var isVideoPlaying = false; // To track if the video is already playing
var isProgressRunning = false; // To track if the progress bar is running

// YouTube Iframe API function to create the player
function onYouTubeIframeAPIReady() {
    player = new YT.Player('player-container', {
        height: '360',
        width: '640',
        videoId: videoId, // Use the dynamically fetched video ID
        events: {
            'onReady': onPlayerReady,
            'onStateChange': onPlayerStateChange
        }
    });
}

// When the player is ready
function onPlayerReady(event) {
    // No need to track video duration or current time in this case
}

// When the video state changes
function onPlayerStateChange(event) {
    if (event.data == YT.PlayerState.PLAYING) {
        startProgressBar();
        // Track the watch time when the video is playing
        var startTime = player.getCurrentTime(); // Get the starting time for reference
        
        setInterval(function() {
            videoWatchTime = player.getCurrentTime() - startTime; // Track the elapsed time from the start
        }, 1000); // Update every second
    }

    if (event.data == YT.PlayerState.ENDED) {
        // When video ends, stop the progress bar and save the watch time
        clearInterval(progressBarInterval);
        sendWatchTimeToServer(videoWatchTime);
        isVideoPlaying = false; // Allow next click after video ends
        isProgressRunning = false; // Allow re-clicking after progress finishes
        $('#openVideoBtn').prop('disabled', false); // Re-enable the button after completion
    }
}

// Open the video when the button is clicked
$('#openVideoBtn').click(function() {
    // Prevent multiple clicks if the video is playing or progress bar is running
    if (isVideoPlaying || isProgressRunning) {
        return; // Prevent clicking again while the video is playing or progress bar is running
    }

    $('#player-container').show();
    player.playVideo(); // Start playing the video
    $('#progress-bar-container').show(); // Show the progress bar
    startProgressBar();
    isVideoPlaying = true; // Mark video as playing
    isProgressRunning = true; // Mark progress bar as running
    $(this).prop('disabled', true); // Disable the button after click
});

// Function to start the progress bar for 25 seconds
function startProgressBar() {
    var progressBar = $('#progress-bar');
    var progress = 0;

    progressBar.width(progress + '%'); // Reset the progress bar to 0%

    // Update the progress bar for 25 seconds
    progressBarInterval = setInterval(function() {
        progress += 4; // 4% every second for 25 seconds

        if (progress >= 100) {
            clearInterval(progressBarInterval); // Stop the progress bar after 25 seconds
            sendWatchTimeToServer(videoWatchTime); // Save the watch time after 25 seconds
        }

        progressBar.width(progress + '%'); // Update progress bar width
    }, 1000); // Update every second
}

// Function to send watch time to the server (AJAX)
function sendWatchTimeToServer(watchTime) {
    $.ajax({
        url: '<?= base_url("User/save_watch_time"); ?>', // CodeIgniter controller URL
        method: 'POST',
        data: {
            video_id: videoId, // Use the dynamic video ID
            user_id: '<?= $this->session->userdata("user_id"); ?>' // Dynamic user ID from session
        },
        success: function(response) {
            // Log the server response in case of success
            window.location.href = '<?= base_url("dashboard"); ?>'; 
        },
        error: function(xhr, status, error) {
            // Log the error details
            alert('Task Complete Already.');
            window.location.href = '<?= base_url("dashboard"); ?>'; 
            console.error('Error saving watch time:', error);
            console.log('Response text:', xhr.responseText);
            console.log('Status:', status);
        }
    });
}
</script>


<script>
// var player;
// var videoWatchTime = 0; // Store the time watched
// var progressBarInterval;
// var videoId = '<?= $video_id; ?>'; // Inject the PHP variable here

// // YouTube Iframe API function to create the player
// function onYouTubeIframeAPIReady() {
//     player = new YT.Player('player-container', {
//         height: '360',
//         width: '640',
//         videoId: videoId, // Use the dynamically fetched video ID
//         events: {
//             'onReady': onPlayerReady,
//             'onStateChange': onPlayerStateChange
//         }
//     });
// }

// // When the player is ready
// function onPlayerReady(event) {
//     // No need to track video duration or current time in this case
// }

// // When the video state changes
// function onPlayerStateChange(event) {
//     if (event.data == YT.PlayerState.PLAYING) {
//         startProgressBar();
//         // Track the watch time when the video is playing
//         var startTime = player.getCurrentTime(); // Get the starting time for reference
        
//         setInterval(function() {
//             videoWatchTime = player.getCurrentTime() - startTime; // Track the elapsed time from the start
//         }, 1000); // Update every second
//     }

//     if (event.data == YT.PlayerState.ENDED) {
//         // When video ends, stop the progress bar and save the watch time
//         clearInterval(progressBarInterval);
//         sendWatchTimeToServer(videoWatchTime);
//     }
// }

// // Open the video when the button is clicked
// $('#openVideoBtn').click(function() {
//     $('#player-container').show();
//     player.playVideo(); // Start playing the video
//     $('#progress-bar-container').show(); // Show the progress bar
//     startProgressBar();
// });

// // Function to start the progress bar for 25 seconds
// function startProgressBar() {
//     var progressBar = $('#progress-bar');
//     var progress = 0;

//     progressBar.width(progress + '%'); // Reset the progress bar to 0%

//     // Update the progress bar for 25 seconds
//     progressBarInterval = setInterval(function() {
//         progress += 4; // 4% every second for 25 seconds

//         if (progress >= 100) {
//             clearInterval(progressBarInterval); // Stop the progress bar after 25 seconds
//             sendWatchTimeToServer(videoWatchTime); // Save the watch time after 25 seconds
//         }

//         progressBar.width(progress + '%'); // Update progress bar width
//     }, 1000); // Update every second
// }

// // Function to send watch time to the server (AJAX)
// function sendWatchTimeToServer(watchTime) {
//     $.ajax({
//         url: '<?= base_url("User/save_watch_time"); ?>', // CodeIgniter controller URL
//         method: 'POST',
//         data: {
//             video_id: videoId, // Use the dynamic video ID
//             user_id: '<?= $this->session->userdata("user_id"); ?>' // Dynamic user ID from session
//         },
//         success: function(response) {
//             // Log the server response in case of success
//             //alert('task completed successfully:');
//              window.location.href = '<?= base_url("dashboard"); ?>'; 
//         },
//         error: function(xhr, status, error) {
//             // Log the error details
//               alert('Task Complete Already.');
//              window.location.href = '<?= base_url("dashboard"); ?>'; 
//             console.error('Error saving watch time:', error);
//             console.log('Response text:', xhr.responseText);
//             console.log('Status:', status);
          
//         }

//     });
// }

</script>



    