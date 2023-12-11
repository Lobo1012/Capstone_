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
                                r = "";
                            if (0 === n) r += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                            else {
                                if ("notifications" in e)
                                    for (var i = 0; i < e.notifications.length; i++) {
                                        var a = e.notifications[i],
                                            c = a.notification_type,
                                            s = a.notification_message,
                                            u = a.created_at,
                                            d = "Asia/Manila",
                                            l = new Date(u);
                                        l = new Intl.DateTimeFormat("en-US", { timeZone: d }).format(l);
                                        var p,
                                            f = new Date(),
                                            m = Math.abs(f - new Date(u));
                                        (p =
                                            m < 6e4
                                                ? "Just now"
                                                : m < 36e5
                                                ? Math.floor(m / 6e4) + " minutes ago"
                                                : m < 72e5
                                                ? "1 hour ago"
                                                : m < 864e5
                                                ? Math.floor(m / 36e5) + " hours ago"
                                                : new Intl.DateTimeFormat("en-US", { month: "short", day: "numeric", hour: "numeric", minute: "numeric", timeZone: d }).format(new Date(u))),
                                            (r += '<div class="dropdown-item">'),
                                            (r += '    <h3 class="dropdown-item-title">' + t(o(c)) + "</h3>"),
                                            (r += '    <p class="text-sm">' + t(o(s)) + "</p>"),
                                            (r += '    <p class="text-sm text-muted">' + p + "</p>"),
                                            (r += "</div>");
                                    }
                                else console.error("Error: No notifications property found in response data.");
                                (r += '<div class="dropdown-divider"></div>'), (r += '<button class="dropdown-item mt-1 text-danger cashierClearAllNotifications">Clear all notifications</button>');
                            }
                            $("#cashierNotificationList").html(r);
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
                            r = "";
                        if (0 === n) r += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                        else {
                            if ("notifications" in e)
                                for (var i = 0; i < e.notifications.length; i++) {
                                    var a = e.notifications[i],
                                        c = a.notification_type,
                                        s = a.notification_message,
                                        u = a.created_at,
                                        d = "Asia/Manila",
                                        l = new Date(u);
                                    l = new Intl.DateTimeFormat("en-US", { timeZone: d }).format(l);
                                    var p,
                                        f = new Date(),
                                        m = Math.abs(f - new Date(u));
                                    (p =
                                        m < 6e4
                                            ? "Just now"
                                            : m < 36e5
                                            ? Math.floor(m / 6e4) + " minutes ago"
                                            : m < 72e5
                                            ? "1 hour ago"
                                            : m < 864e5
                                            ? Math.floor(m / 36e5) + " hours ago"
                                            : new Intl.DateTimeFormat("en-US", { month: "short", day: "numeric", hour: "numeric", minute: "numeric", timeZone: d }).format(new Date(u))),
                                        (r += '<div class="dropdown-item">'),
                                        (r += '    <h3 class="dropdown-item-title">' + t(o(c)) + "</h3>"),
                                        (r += '    <p class="text-sm">' + t(o(s)) + "</p>"),
                                        (r += '    <p class="text-sm text-muted">' + p + "</p>"),
                                        (r += "</div>");
                                }
                            else console.error("Error: No notifications property found in response data.");
                            (r += '<div class="dropdown-divider"></div>'), (r += '<button class="dropdown-item mt-1 text-danger cashierClearAllNotifications">Clear all notifications</button>');
                        }
                        $("#cashierNotificationList").html(r);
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
