$(function () {
    function e(e) {
        $.ajax({
            url: "../components/core/admin/admin/clear_notification.php",
            method: "POST",
            data: { adminNotifId: e },
            success: function () {
                Swal.fire({ icon: "success", title: "Notifications cleared successfully", showConfirmButton: !1, timer: 2500, timerProgressBar: !0 });
            },
            error: function () {
                Swal.fire({ icon: "error", title: "Failed to clear notifications. Please try again later." });
            },
        });
    }
    $(document).on("click", ".adminClearNotification", function () {
        var t = $(this).data("id");
        e(t);
    }),
        $(document).ready(function () {
            function e() {
                $.ajax({
                    url: "../components/core/admin/admin/fetch_notification.php",
                    method: "GET",
                    success: function (e) {
                        try {
                            e = JSON.parse(e);
                            var o = e.admin_notif_count,
                                i = "";
                            if (0 === o) i += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                            else {
                                if ("notifications" in e)
                                    for (var r = 0; r < e.notifications.length; r++) {
                                        var a = e.notifications[r],
                                            c = a.notification_type,
                                            s = a.notification_message,
                                            d = a.created_at,
                                            u = "Asia/Manila",
                                            f = new Date(d);
                                        f = new Intl.DateTimeFormat("en-US", { timeZone: u }).format(f);
                                        var m,
                                            l = new Date(),
                                            p = Math.abs(l - new Date(d));
                                        (m =
                                            p < 6e4
                                                ? "Just now"
                                                : p < 36e5
                                                ? Math.floor(p / 6e4) + " minutes ago"
                                                : p < 72e5
                                                ? "1 hour ago"
                                                : p < 864e5
                                                ? Math.floor(p / 36e5) + " hours ago"
                                                : new Intl.DateTimeFormat("en-US", { month: "short", day: "numeric", hour: "numeric", minute: "numeric", timeZone: u }).format(new Date(d))),
                                            (i += '<div class="dropdown-item">'),
                                            (i += '    <h3 class="dropdown-item-title">' + t(n(c)) + "</h3>"),
                                            (i += '    <p class="text-sm">' + t(n(s)) + "</p>"),
                                            (i += '    <p class="text-sm text-muted">' + m + "</p>"),
                                            (i += "</div>");
                                    }
                                else console.error("Error: No notifications property found in response data.");
                                (i += '<div class="dropdown-divider"></div>'), (i += '<button class="dropdown-item mt-1 text-danger adminClearNotification" data-id="' + e.department_id + '">Clear all notifications</button>');
                            }
                            $("#adminNotificationList").html(i);
                        } catch (e) {
                            console.error("Error parsing JSON response:", e);
                        }
                    },
                    error: function () {
                        console.error("Error fetching notifications.");
                    },
                });
            }
            function t(e) {
                var t = document.createElement("div");
                return t.appendChild(document.createTextNode(e)), t.innerHTML;
            }
            function n(e) {
                return e.charAt(0).toUpperCase() + e.slice(1);
            }
            e(), setInterval(e, 3e3);
        }),
        $(document).ready(function () {
            function e() {
                $.ajax({
                    url: "../components/core/admin/admin/fetch_ViewedCount.php",
                    type: "GET",
                    data: { action: "getIsViewedCount" },
                    success: function (e) {
                        $("#adminNotificationisViewedCount").text(e);
                    },
                    error: function (e) {
                        console.error("Error fetching is_viewed count:", e);
                    },
                });
            }
            e(), setInterval(e, 3e3);
        }),
        $(document).ready(function () {
            function e() {
                $.ajax({
                    url: "../components/core/admin/admin/fetch_ViewedCount.php",
                    type: "GET",
                    data: { action: "updateIsViewed" },
                    success: function (e) {
                        try {
                            var t = JSON.parse(e);
                            "success" === t.status || console.error("Error updating is_viewed:", t.message);
                        } catch (e) {
                            console.error("Error parsing JSON response:", e);
                        }
                    },
                    error: function (e) {
                        console.error("Error updating is_viewed:", e);
                    },
                });
            }
            $("#notification_bell").click(function () {
                e();
            });
        });
});
