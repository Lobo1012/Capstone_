$(function () {
    function t(t) {
        $.ajax({
            url: "../components/core/admin/department/clear_notification.php",
            method: "POST",
            data: { departmentNotifId: t },
            success: function () {
                Swal.fire({ icon: "success", title: "Notifications cleared successfully", showConfirmButton: !1, timer: 2500, timerProgressBar: !0 });
            },
            error: function () {
                Swal.fire({ icon: "error", title: "Failed to clear notifications. Please try again later." });
            },
        });
    }
    $(document).on("click", ".departmentClearNotification", function () {
        var e = $(this).data("id");
        t(e);
    }),
        $(document).ready(function () {
            function t() {
                $.ajax({
                    url: "../components/core/admin/department/fetch_notification.php",
                    method: "GET",
                    success: function (t) {
                        try {
                            t = JSON.parse(t);
                            var o = t.department_notif_count,
                                i = "";
                            if (0 === o) i += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                            else {
                                if ("notifications" in t)
                                    for (var r = 0; r < t.notifications.length; r++) {
                                        var a = t.notifications[r],
                                            c = a.notification_type,
                                            s = a.notification_message,
                                            d = a.created_at,
                                            u = "Asia/Manila",
                                            f = new Date(d);
                                        f = new Intl.DateTimeFormat("en-US", { timeZone: u }).format(f);
                                        var l,
                                            m = new Date(),
                                            p = Math.abs(m - new Date(d));
                                        (l =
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
                                            (i += '    <h3 class="dropdown-item-title">' + e(n(c)) + "</h3>"),
                                            (i += '    <p class="text-sm">' + e(n(s)) + "</p>"),
                                            (i += '    <p class="text-sm text-muted">' + l + "</p>"),
                                            (i += "</div>");
                                    }
                                else console.error("Error: No notifications property found in response data.");
                                (i += '<div class="dropdown-divider"></div>'), (i += '<button class="dropdown-item mt-1 text-danger departmentClearNotification" data-id="' + t.department_id + '">Clear all notifications</button>');
                            }
                            $("#deptNotificationList").html(i);
                        } catch (t) {
                            console.error("Error parsing JSON response:", t);
                        }
                    },
                    error: function () {
                        console.error("Error fetching notifications.");
                    },
                });
            }
            function e(t) {
                var e = document.createElement("div");
                return e.appendChild(document.createTextNode(t)), e.innerHTML;
            }
            function n(t) {
                return t.charAt(0).toUpperCase() + t.slice(1);
            }
            t(), setInterval(t, 3e3);
        }),
        $(document).ready(function () {
            function t() {
                $.ajax({
                    url: "../components/core/admin/department/fetch_ViewedCount.php",
                    type: "GET",
                    data: { action: "getIsViewedCount" },
                    success: function (t) {
                        $("#deptNotificationCount").text(t);
                    },
                    error: function (t) {
                        console.error("Error fetching is_viewed count:", t);
                    },
                });
            }
            t(), setInterval(t, 1e4);
        }),
        $(document).ready(function () {
            function t() {
                $.ajax({
                    url: "../components/core/admin/department/fetch_ViewedCount.php",
                    type: "GET",
                    data: { action: "updateIsViewed" },
                    success: function (t) {
                        try {
                            var e = JSON.parse(t);
                            "success" === e.status || console.error("Error updating is_viewed:", e.message);
                        } catch (t) {
                            console.error("Error parsing JSON response:", t);
                        }
                    },
                    error: function (t) {
                        console.error("Error updating is_viewed:", t);
                    },
                });
            }
            $("#notification_bell").click(function () {
                t();
            });
        });
});
