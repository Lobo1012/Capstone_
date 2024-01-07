$(function () {
    function e() {
        $.ajax({
            url: "../components/core/admin/cashier/clear_notification.php",
            method: "POST",
            success: function () {
                Swal.fire({ icon: "success", title: "Notifications cleared successfully", showConfirmButton: !1, timer: 2500, timerProgressBar: !0 });
            },
            error: function () {
                Swal.fire({ icon: "error", title: "Failed to clear notifications. Please try again later." });
            },
        });
    }
    $(document).on("click", ".cashierClearAllNotifications", function () {
        e();
    }),
        $(document).ready(function () {
            function e() {
                $.ajax({
                    url: "../components/core/admin/cashier/fetch_notification.php",
                    method: "GET",
                    success: function (e) {
                        try {
                            e = JSON.parse(e);
                            var n = e.cashier_notif_count,
                                i = "";
                            if (0 === n) i += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                            else {
                                if ("notifications" in e)
                                    for (var r = 0; r < e.notifications.length; r++) {
                                        var a = e.notifications[r],
                                            c = a.notification_type,
                                            s = a.notification_message,
                                            u = a.created_at,
                                            d = "Asia/Manila",
                                            l = new Date(u);
                                        l = new Intl.DateTimeFormat("en-US", { timeZone: d }).format(l);
                                        var f,
                                            m = new Date(),
                                            p = Math.abs(m - new Date(u));
                                        (f =
                                            p < 6e4
                                                ? "Just now"
                                                : p < 36e5
                                                ? Math.floor(p / 6e4) + " minutes ago"
                                                : p < 72e5
                                                ? "1 hour ago"
                                                : p < 864e5
                                                ? Math.floor(p / 36e5) + " hours ago"
                                                : new Intl.DateTimeFormat("en-US", { month: "short", day: "numeric", hour: "numeric", minute: "numeric", timeZone: d }).format(new Date(u))),
                                            (i += '<div class="dropdown-item">'),
                                            (i += '    <h3 class="dropdown-item-title">' + t(o(c)) + "</h3>"),
                                            (i += '    <p class="text-sm">' + t(o(s)) + "</p>"),
                                            (i += '    <p class="text-sm text-muted">' + f + "</p>"),
                                            (i += "</div>");
                                    }
                                else console.error("Error: No notifications property found in response data.");
                                (i += '<div class="dropdown-divider"></div>'), (i += '<button class="dropdown-item mt-1 text-danger cashierClearAllNotifications">Clear all notifications</button>');
                            }
                            $("#cashierNotificationList").html(i);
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
            function o(e) {
                return e.charAt(0).toUpperCase() + e.slice(1);
            }
            e(), setInterval(e, 3e3);
        });
}),
    $(document).ready(function () {
        function e() {
            $.ajax({
                url: "../components/core/admin/cashier/fetch_notification.php",
                method: "GET",
                success: function (e) {
                    try {
                        e = JSON.parse(e);
                        var n = e.cashier_notif_count,
                            i = "";
                        if (0 === n) i += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                        else {
                            if ("notifications" in e)
                                for (var r = 0; r < e.notifications.length; r++) {
                                    var a = e.notifications[r],
                                        c = a.notification_type,
                                        s = a.notification_message,
                                        u = a.created_at,
                                        d = "Asia/Manila",
                                        l = new Date(u);
                                    l = new Intl.DateTimeFormat("en-US", { timeZone: d }).format(l);
                                    var f,
                                        m = new Date(),
                                        p = Math.abs(m - new Date(u));
                                    (f =
                                        p < 6e4
                                            ? "Just now"
                                            : p < 36e5
                                            ? Math.floor(p / 6e4) + " minutes ago"
                                            : p < 72e5
                                            ? "1 hour ago"
                                            : p < 864e5
                                            ? Math.floor(p / 36e5) + " hours ago"
                                            : new Intl.DateTimeFormat("en-US", { month: "short", day: "numeric", hour: "numeric", minute: "numeric", timeZone: d }).format(new Date(u))),
                                        (i += '<div class="dropdown-item">'),
                                        (i += '    <h3 class="dropdown-item-title">' + t(o(c)) + "</h3>"),
                                        (i += '    <p class="text-sm">' + t(o(s)) + "</p>"),
                                        (i += '    <p class="text-sm text-muted">' + f + "</p>"),
                                        (i += "</div>");
                                }
                            else console.error("Error: No notifications property found in response data.");
                            (i += '<div class="dropdown-divider"></div>'), (i += '<button class="dropdown-item mt-1 text-danger cashierClearAllNotifications">Clear all notifications</button>');
                        }
                        $("#cashierNotificationList").html(i);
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
        function o(e) {
            return e.charAt(0).toUpperCase() + e.slice(1);
        }
        e(),
            setInterval(e, 3e3),
            $(document).ready(function () {
                function e() {
                    $.ajax({
                        url: "../components/core/admin/cashier/fetch_ViewedCount.php",
                        type: "GET",
                        data: { action: "getIsViewedCount" },
                        success: function (e) {
                            $("#cashierNotificationisViewedCount").text(e);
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
                        url: "../components/core/admin/cashier/fetch_ViewedCount.php",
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
