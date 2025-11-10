document.addEventListener("click", function (event) {
    const item = event.target.closest(".mark-as-read");
    if (!item) return;

    event.preventDefault(); // Stop default action only for AJAX

    const type = item.getAttribute("data-type");
    console.log("Notification Type:", type);

    fetch("update-notification.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `type=${type}`
    })
    .then(response => response.json())
    .then(data => {
        console.log("Server Response:", data);

        if (data.success) {
            item.querySelector(".badge-warning")?.remove();
            let pendingBadge = document.getElementById("pendingCountBadge");
            if (pendingBadge) {
                let currentCount = parseInt(pendingBadge.textContent);
                let newCount = Math.max(0, currentCount - 1);
                pendingBadge.textContent = newCount;
                if (newCount === 0) {
                    pendingBadge.style.display = "none";
                }
            }
        }

        // ✅ Redirect to the link after updating
        if (item.href) {
            window.location.href = item.href;
        }
    })
    .catch(error => console.error("Error:", error));
});
