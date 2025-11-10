<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient | Add Child</title>
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link rel="icon" type="image/x-icon" href="ignacio dental logo.jpg">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
</head>
<body>
    <div id="app">
        <?php include('include/sidebar.php'); ?>
        <div class="app-content">
            <?php include('include/header.php'); ?>

            <div class="main-content">
                <div class="container">
                    <h1 class="mainTitle">Patient | Add Child</h1>
                    <p style="color:red;">
                        <?php if (!empty($_SESSION['msg1'])) { echo htmlentities($_SESSION['msg1']); unset($_SESSION['msg1']); } ?>
                    </p>
                    <div class="panel panel-white">
                        <div class="panel-heading">
                            <h5 class="panel-title">Link Child Account</h5>
                        </div>
                        <div class="panel-body">
                            <form method="post">
                                <div class="form-group">
                                    <label for="parentUserID">Guardian User ID</label>
                                    <input type="text" name="guardianUserID" class="form-control" value="<?php echo htmlentities($_SESSION['id']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="childUserID">Child Email</label>
                                    <input type="text" name="childEmail" class="form-control" id="childEmail" required placeholder="Enter Child Email">
                                </div>
                                <div class="form-group">
                                    <label for="childUserID">Child User ID</label>
                                    <input type="text" name="childUserID" class="form-control" id="childUserID" required placeholder="Enter Child User ID">
                                    <small id="childIDStatus"></small>
                                </div>
                                <div class="form-group">
                                    <label for="relationshipType">Relationship</label>
                                    <select name="relationshipType" class="form-control" required>
                                        <option value="">Select Relationship</option>
                                        <option value="father">Father</option>
                                        <option value="mother">Mother</option>
                                        <option value="guardian">Guardian</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include('include/footer.php'); ?>
    </div>
    <!-- Modal for OTP verification -->
    <div id="otpModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Enter OTP</h5>
                </div>
                <div class="modal-body">
                    <input type="text" id="otpInput" class="form-control" placeholder="Enter OTP">
                    <p id="otpMessage" style="color: red; display: none;">Invalid OTP!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" id="verifyOtpBtn" class="btn btn-primary">Verify OTP</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
    <script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
    <script src="vendor/autosize/autosize.min.js"></script>
    <script src="vendor/selectFx/classie.js"></script>
    <script src="vendor/selectFx/selectFx.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/form-elements.js"></script>
    
    <script>
    $(document).ready(function () {
        function validateChild() {
            var childID = $("#childUserID").val().trim();
            var childEmail = $("#childEmail").val().trim();
            var saveButton = $("button[type='submit']");
            
            $.post("validate-child.php", { childUserID: childID, childEmail: childEmail }, function (response) {
                if (response.trim() === "exists") {
                    $("#childIDStatus").html("<span style='color: green;'>Status (200) : User Found</span>");
                    saveButton.prop("disabled", false); // Enable button
                } else {
                    $("#childIDStatus").html("<span style='color: red;'>Status (404) : User Not Found</span>");
                    saveButton.prop("disabled", true); // Disable button
                }
            }).fail(function () {
                $("#childIDStatus").html("<span style='color: red;'>Status (400) : Bad Request</span>");
                saveButton.prop("disabled", true);
            });
        }

        // Call function when User ID or Email fields change
        $("#childUserID, #childEmail").on("input", validateChild);
    });
    </script>

    <script>
    $(document).ready(function () {
        var otpSent = false; // Track if OTP has been sent

        // Show OTP modal & send OTP when clicking "Save"
        $("form").on("submit", function (e) {
            e.preventDefault(); // Prevent form submission

            var childUserID = $("#childUserID").val().trim();
            var childEmail = $("#childEmail").val().trim();
            var relationshipType = $("select[name='relationshipType']").val();

            if (!childUserID || !childEmail || !relationshipType) {
                alert("Please fill in all fields before proceeding.");
                return;
            }

            // Show OTP modal
            $("#otpModal").modal("show");

            if (!otpSent) {
                // Send OTP request
                $.post("send-otp.php", { childEmail: childEmail }, function (response) {
                    if (response.trim() === "success") {
                        $("#otpMessage").text("OTP sent to child's email.").css("color", "green").show();
                        otpSent = true; // Mark OTP as sent
                    } else {
                        $("#otpMessage").text("Failed to send OTP. Try again.").css("color", "red").show();
                    }
                }).fail(function () {
                    $("#otpMessage").text("Error sending OTP. Please check network.").css("color", "red").show();
                });
            }
        });

        // Verify OTP and insert data into database
        $("#verifyOtpBtn").on("click", function () {
            var otp = $("#otpInput").val().trim();

            if (otp === "") {
                $("#otpMessage").text("Please enter the OTP.").css("color", "red").show();
                return;
            }

            $.post("verify-otp.php", { otp: otp }, function (response) {
                if (response.trim() === "success") {
                    $("#otpModal").modal("hide");

                    // Send form data to PHP script via AJAX
                    var formData = $("form").serialize(); // Get all form data

                    $.post("process-child-account.php", formData, function (dbResponse) {
                        if (dbResponse.trim() === "success") {
                            alert("Child account linked successfully!");
                            window.location.href = "child-list.php"; // Redirect after success
                        } else {
                            alert("Error: " + dbResponse);
                        }
                    }).fail(function () {
                        alert("Error inserting data into database.");
                    });

                } else if (response.trim() === "expired") {
                    $("#otpMessage").text("OTP expired! Request a new one.").css("color", "red").show();
                    otpSent = false; // Allow re-sending OTP
                } else {
                    $("#otpMessage").text("Invalid OTP!").css("color", "red").show();
                }
            }).fail(function () {
                $("#otpMessage").text("Error verifying OTP. Please try again.").css("color", "red").show();
            });
        });
    });
    </script>

</body>
</html>
