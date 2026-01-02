<?php
include "db.php";

// Check if the update button was clicked and data is submitted
if (isset($_POST['update'])) {

    // Check if $_POST['id'] is an array
    if (isset($_POST['id']) && is_array($_POST['id'])) {
        // Iterate over the array of IDs
        foreach ($_POST['id'] as $id => $value) {

            // Ensure the classement and id are properly sanitized
            $classement = mysqli_real_escape_string($link, $_POST['classement'][$id]);
            $id = mysqli_real_escape_string($link, $id); // $id should be the key in $_POST['id']

            // Update query to set classement for each id
            $update = mysqli_query($link, "UPDATE etudiant SET classement = '$classement' WHERE id = '$id'");

            // Check if update was successful
            if (!$update) {
                // If any query fails, handle it here
                echo "Error updating record for ID: $id";
                exit;
            }
        }

        // If everything went well, redirect with a success message
        $result = "yes";
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?result=" . urlencode($result));
        exit;
    } else {
        echo "No valid IDs provided.";
    }
}
?>
