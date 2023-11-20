$(function() {
    function clearApproverNotifications() {
        $.ajax({
            url: "../components/core/admin/approvers/clear_notification.php",
            method: 'POST',
            success: function () {
                // Display a success message using SweetAlert
                Swal.fire({
                    icon: 'success',
                    title: 'Notifications cleared successfully',
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true
                });
            },
            error: function () {
                // Display an error message using SweetAlert
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to clear notifications. Please try again later.'
                });
            }
        });
    }
    
    $(document).on('click', '.approverClearAllNotifications', function () {
        clearApproverNotifications();
    });
    
    $(document).ready(function() {
        // Function to fetch notifications
        function fetchApproverNotifications() {
            $.ajax({
                url: "../components/core/admin/approvers/fetch_notification.php",
                method: 'GET',
                success: function(data) {
                    try {
                        data = JSON.parse(data); // Parse the JSON string into an object
                        var notificationCount = data.approver_notif_count;
                        var notificationList = '';
        
                        if (notificationCount === 0) {
                            notificationList += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                        } else {
                            if ('notifications' in data) {      // Check if 'notifications' property exists
                                for (var i = 0; i < data.notifications.length; i++) {
                                    var notification = data.notifications[i];
                                    var notificationType = notification.notification_type;
                                    var notificationMessage = notification.notification_message;
                                    var notificationTime = notification.created_at;
        
                                    // Set the timezone to Asia/Manila
                                    var timeZone = 'Asia/Manila';

                                    // Convert notificationTime to Date object
                                    var notificationTimeObject = new Date(notificationTime);
                                    notificationTimeObject = new Intl.DateTimeFormat('en-US', { timeZone: timeZone }).format(notificationTimeObject);

                                    // Calculate time difference between notificationTime and current time
                                    var currentTime = new Date();
                                    var timeDiff = Math.abs(currentTime - new Date(notificationTime));

                                    var timeDisplay;

                                    if (timeDiff < 60 * 1000) {
                                        // If less than 1 minute, display seconds ago
                                        timeDisplay = 'Just now';
                                    } else if (timeDiff < 60 * 60 * 1000) {
                                        // If less than 1 hour, display minutes ago
                                        timeDisplay = Math.floor(timeDiff / (60 * 1000)) + ' minutes ago';
                                    } else if (timeDiff < 2 * 60 * 60 * 1000) {
                                        // If less than 2 hours, display 1 hour ago
                                        timeDisplay = '1 hour ago';
                                    } else if (timeDiff < 24 * 60 * 60 * 1000) {
                                        // If less than or equal to 24 hours, display hours ago
                                        timeDisplay = Math.floor(timeDiff / (60 * 60 * 1000)) + ' hours ago';
                                    } else {
                                        // If more than 1 day, display the date and time
                                        timeDisplay = new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: 'numeric', timeZone: timeZone }).format(new Date(notificationTime));
                                    }

        
                                    notificationList += '<div class="dropdown-item">';
                                    notificationList += '    <h3 class="dropdown-item-title">' + escapeHtml(ucfirst(notificationType)) + '</h3>';
                                    notificationList += '    <p class="text-sm">' + escapeHtml(ucfirst(notificationMessage)) + '</p>';
                                    notificationList += '    <p class="text-sm text-muted">' + timeDisplay + '</p>';
                                    notificationList += '</div>';
                                }
                            } else {
                                console.error('Error: No notifications property found in response data.');
                            }
        
                            notificationList += '<div class="dropdown-divider"></div>';
                            notificationList += '<button class="dropdown-item mt-1 text-danger approverClearAllNotifications">Clear all notifications</button>';
                        }
        
                        $('#approverNotificationList').html(notificationList);
                    } catch (e) {
                        console.error('Error parsing JSON response:', e);
                    }
                },
                error: function () {
                    console.error('Error fetching notifications.');
                }
            });
        }
        // Fetch notifications initially
        fetchApproverNotifications();

        // Set up an interval to fetch notifications every 60 seconds (adjust as needed)
        setInterval(fetchApproverNotifications, 3000);

        function escapeHtml(str) {
            var div = document.createElement('div');
            div.appendChild(document.createTextNode(str));
            return div.innerHTML;
        }

        function ucfirst(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        }
    });
});


$(document).ready(function() {
    // Function to fetch notifications
    function fetchApproverNotifications() {
        $.ajax({
            url: "../components/core/admin/approvers/fetch_notification.php",
            method: 'GET',
            success: function(data) {
                try {
                    data = JSON.parse(data); // Parse the JSON string into an object
                    var notificationCount = data.approver_notif_count;
                    var notificationList = '';

                    if (notificationCount === 0) {
                        notificationList += '<div class="dropdown-item text-center">You currently have no notifications.</div>';
                    } else {
                        if ('notifications' in data) {      // Check if 'notifications' property exists
                            for (var i = 0; i < data.notifications.length; i++) {
                                var notification = data.notifications[i];
                                var notificationType = notification.notification_type;
                                var notificationMessage = notification.notification_message;
                                var notificationTime = notification.created_at;

                                // Set the timezone to Asia/Manila
                                    var timeZone = 'Asia/Manila';

                                    // Convert notificationTime to Date object
                                    var notificationTimeObject = new Date(notificationTime);
                                    notificationTimeObject = new Intl.DateTimeFormat('en-US', { timeZone: timeZone }).format(notificationTimeObject);

                                    // Calculate time difference between notificationTime and current time
                                    var currentTime = new Date();
                                    var timeDiff = Math.abs(currentTime - new Date(notificationTime));

                                    var timeDisplay;

                                    if (timeDiff < 60 * 1000) {
                                        // If less than 1 minute, display seconds ago
                                        timeDisplay = 'Just now';
                                    } else if (timeDiff < 60 * 60 * 1000) {
                                        // If less than 1 hour, display minutes ago
                                        timeDisplay = Math.floor(timeDiff / (60 * 1000)) + ' minutes ago';
                                    } else if (timeDiff < 2 * 60 * 60 * 1000) {
                                        // If less than 2 hours, display 1 hour ago
                                        timeDisplay = '1 hour ago';
                                    } else if (timeDiff < 24 * 60 * 60 * 1000) {
                                        // If less than or equal to 24 hours, display hours ago
                                        timeDisplay = Math.floor(timeDiff / (60 * 60 * 1000)) + ' hours ago';
                                    } else {
                                        // If more than 1 day, display the date and time
                                        timeDisplay = new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: 'numeric', timeZone: timeZone }).format(new Date(notificationTime));
                                    }

                                notificationList += '<div class="dropdown-item">';
                                notificationList += '    <h3 class="dropdown-item-title">' + escapeHtml(ucfirst(notificationType)) + '</h3>';
                                notificationList += '    <p class="text-sm">' + escapeHtml(ucfirst(notificationMessage)) + '</p>';
                                notificationList += '    <p class="text-sm text-muted">' + timeDisplay + '</p>';
                                notificationList += '</div>';
                            }
                        } else {
                            console.error('Error: No notifications property found in response data.');
                        }

                        notificationList += '<div class="dropdown-divider"></div>';
                        notificationList += '<button class="dropdown-item mt-1 text-danger approverClearAllNotifications">Clear all notifications</button>';
                    }

                    $('#approverNotificationList').html(notificationList);
                } catch (e) {
                    console.error('Error parsing JSON response:', e);
                }
            },
            error: function () {
                console.error('Error fetching notifications.');
            }
        });
    }

    // Fetch notifications initially
    fetchApproverNotifications();

    // Set up an interval to fetch notifications every 10 seconds (adjust as needed)
    setInterval(fetchApproverNotifications, 10000);

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    function ucfirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    $(document).ready(function() {
        // Function to get the is_viewed count
        function getIsViewedCount() {
            $.ajax({
                url: '../components/core/admin/approvers/fetch_ViewedCount.php', // Replace with the path to your server-side script
                type: 'GET',
                data: { action: 'getIsViewedCount' },
                success: function(response) {
                    // get the content of the span with the received count
                    $('#approverNotificationisViewedCount').text(response);
                },
                error: function(error) {
                    console.error('Error fetching is_viewed count:', error);
                }
            });
        }
    
        // Initial get on page load
        getIsViewedCount();
    
        // Set up a timer to periodically get the count every 10 seconds (10000 milliseconds)
        setInterval(getIsViewedCount, 10000);
    });

    $(document).ready(function() {
        // Function to update is_viewed value
        function updateIsViewed() {
            $.ajax({
                url: '../components/core/admin/approvers/fetch_ViewedCount.php', // Replace with the path to your update script
                type: 'GET',
                data: { action: 'updateIsViewed' },
                success: function(response) {
                    try {
                        var data = JSON.parse(response);
                        if (data.status === 'success') {
                            
                        } else {
                            console.error('Error updating is_viewed:', data.message);
                        }
                    } catch (e) {
                        console.error('Error parsing JSON response:', e);
                    }
                },
                error: function(error) {
                    console.error('Error updating is_viewed:', error);
                }
            });
        }
    
        // Click event for the notification bell
        $('#notification_bell').click(function() {
            // Call the function to update is_viewed value
            updateIsViewed();
        });
    });
});

