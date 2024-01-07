$(document).ready(function () {
    function e() {
        $.ajax({
            url: "./src/components/core/admin/page/fetch_schedules.php",
            method: "GET",
            success: function (e) {
                try {
                    if (((e = JSON.parse(e)), 0 === e.length))
                        $("#scheduleContainer").html('<p class="mb-10 text-lg font-normal text-gray-500 dark:text-gray-400 lg:text-center lg:text-xl xl:px-60">No available schedules at the moment. Book your event now!</p>');
                    else {
                        for (var t = '<div class="-my-4 divide-y divide-gray-200 dark:divide-gray-700">', r = 0; r < e.length; r++) {
                            var a = e[r];
                            (t += '<div class="flex flex-col gap-2 py-4 sm:gap-6 sm:flex-row sm:items-center">'),
                                (t += '<p class="w-50 text-lg font-normal text-gray-500 sm:text-right dark:text-gray-400 shrink-0">'),
                                (t += a.start_time + " - " + a.end_time),
                                (t += "</p>"),
                                (t += '<h3 class="text-lg font-semibold text-gray-900 dark:text-white">'),
                                (t += '<a href="#" class="font-medium text-gray-600 dark:text-gray-400 dark:hover:text-white hover:underline">'),
                                (t += a.event_name),
                                (t += "</a>"),
                                (t += "</h3>"),
                                (t += "</div>");
                        }
                        (t += "</div>"), $("#scheduleContainer").html(t);
                    }
                } catch (e) {
                    console.error("Error parsing JSON response:", e);
                }
            },
            error: function () {
                console.error("Error fetching schedules.");
            },
        });
    }
    e(), setInterval(e, 1e3);
});
