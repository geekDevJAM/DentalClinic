// // $(document).ready(function () {
// //     function updateBadgeCount() {
// //         let badge = $("#pendingCountBadge");
// //         let count = parseInt(badge.text());

// //         if (count > 0) {
// //             count -= 1;
// //             badge.text(count);

// //             if (count === 0) {
// //                 badge.hide(); // Hide badge if no unread notifications
// //             }
// //         }
// //     }

// //     $(".view-appointment, .cancel-appointment").click(function (e) {
// //         e.preventDefault(); // Prevent immediate navigation

// //         let appointmentId = $(this).data("id");
// //         let type = $(this).data("type"); // today, upcoming, or cancelled
// //         let row = $("#row-" + appointmentId);
// //         let url = $(this).attr("href"); // Store the URL for navigation

// //         $.ajax({
// //             url: "update_read_status.php",
// //             type: "POST",
// //             data: { appointmentId: appointmentId, type: type },
// //             success: function (response) {
// //                 if (response.trim() === "success") {
// //                     row.removeClass("unread"); // Remove bold effect
// //                     row.css("font-weight", "normal");

// //                     updateBadgeCount(); // Reduce count dynamically

// //                     // Short delay before redirecting
// //                     setTimeout(() => { 
// //                         if (url !== "#") {
// //                             window.location.href = url;
// //                         }
// //                     }, 300);
// //                 } else {
// //                     if (url !== "#") {
// //                         window.location.href = url; // Navigate if AJAX fails
// //                     }
// //                 }
// //             },
// //             error: function () {
// //                 if (url !== "#") {
// //                     window.location.href = url; // Fallback if AJAX fails
// //                 }
// //             }
// //         });
// //     });
// // });


// function markAsRead(appointmentId, row) {
//     var xhr = new XMLHttpRequest();
//     xhr.open("POST", "update_dentist_notif.php", true);
//     xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

//     xhr.onreadystatechange = function () {
//         if (xhr.readyState == 4) {
//             console.log("AJAX Response:", xhr.responseText); // Debugging
//             if (xhr.status == 200 && xhr.responseText.trim() === "Success") {
//                 row.classList.remove("unread"); // Remove bold effect
//                 updateBadgeCount(); // Refresh the notification count
//             } else {
//                 console.error("Error updating notification:", xhr.responseText);
//             }
//         }
//     };

//     xhr.send("appointmentId=" + appointmentId + "&timestamp=" + new Date().getTime()); // Prevent cache
// }


// // Refresh the badge count
// function updateBadgeCount() {
//     var xhr = new XMLHttpRequest();
//     xhr.open("GET", "get_cancelled_count.php", true); // Get updated count
//     xhr.onreadystatechange = function () {
//         if (xhr.readyState == 4 && xhr.status == 200) {
//             document.getElementById("pendingCountBadge").innerText = xhr.responseText;
//         }
//     };
//     xhr.send();
// }
