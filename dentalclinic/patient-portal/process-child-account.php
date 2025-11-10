<?php
session_start();
include('include/config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['guardianUserID']) && !empty($_POST['childUserID']) && !empty($_POST['relationshipType'])) {
        $guardianUserID = mysqli_real_escape_string($con, $_POST['guardianUserID']);
        $childUserID = mysqli_real_escape_string($con, $_POST['childUserID']);
        $relationshipType = mysqli_real_escape_string($con, $_POST['relationshipType']);

        // Check if the relationship already exists
        $checkExisting = mysqli_query($con, 
            "SELECT child_user_id FROM parent_child_link 
             WHERE parent_user_id='$guardianUserID' AND child_user_id='$childUserID'");
        
        if (mysqli_num_rows($checkExisting) > 0) {
            echo "You have already linked as this child's guardian.";
        } else {
            $query = "INSERT INTO parent_child_link (parent_user_id, child_user_id, relationship_type) 
                      VALUES ('$guardianUserID', '$childUserID', '$relationshipType')";

            if (mysqli_query($con, $query)) {
                echo "success"; // This will be handled by AJAX
            } else {
                echo "Error: " . mysqli_error($con);
            }
        }
    } else {
        echo "Please fill in all fields.";
    }
} else {
    echo "Invalid request.";
}
?>
