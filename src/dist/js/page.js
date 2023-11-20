$(document).ready(function () {
    // Function to fetch and display schedules
    function fetchSchedules() {
        $.ajax({
            url: "./src/components/core/admin/page/fetch_schedules.php", // Adjust the path accordingly
            method: 'GET',
            success: function (data) {
                try {
                    data = JSON.parse(data);

                    if (data.length === 0) {
                        // Display a message when there are no schedules
                        $('#scheduleContainer').html('<p class="mb-10 text-lg font-normal text-gray-500 dark:text-gray-400 lg:text-center lg:text-xl xl:px-60">No available schedules at the moment. Book your event now!</p>');
                    } else {
                        // Display schedules
                        var scheduleList = '<div class="-my-4 divide-y divide-gray-200 dark:divide-gray-700">';
                        for (var i = 0; i < data.length; i++) {
                            var schedule = data[i];
                            scheduleList += '<div class="flex flex-col gap-2 py-4 sm:gap-6 sm:flex-row sm:items-center">';
                            scheduleList += '<p class="w-50 text-lg font-normal text-gray-500 sm:text-right dark:text-gray-400 shrink-0">';
                            scheduleList += schedule.start_time + ' - ' + schedule.end_time;
                            scheduleList += '</p>';
                            scheduleList += '<h3 class="text-lg font-semibold text-gray-900 dark:text-white">';
                            scheduleList += '<a href="#" class="font-medium text-gray-600 dark:text-gray-400 dark:hover:text-white hover:underline">';
                            scheduleList += schedule.event_name;
                            scheduleList += '</a>';
                            scheduleList += '</h3>';
                            scheduleList += '</div>';
                        }
                        scheduleList += '</div>';

                        $('#scheduleContainer').html(scheduleList);
                    }
                } catch (e) {
                    console.error('Error parsing JSON response:', e);
                }
            },
            error: function () {
                console.error('Error fetching schedules.');
            }
        });
    }

    // Fetch schedules initially
    fetchSchedules();

    // Set up an interval to fetch schedules every 10 seconds
    setInterval(fetchSchedules, 1000);
});
