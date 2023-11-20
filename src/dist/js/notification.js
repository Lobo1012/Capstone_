
    $(function() {
        function clearCustomerNotifications(customerId) {
            $.ajax({
                url: "../components/core/admin/customer/clear_notification.php",
                method: 'POST',
                data: {
                    customerNotifId: customerId
                },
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
        
        $(document).on('click', '.customerClearNotification', function () {
            var customerId = $(this).data('id');
            clearCustomerNotifications(customerId);
        });
        
        $(document).ready(function() {
            // Function to fetch notifications
            function fetchNotifications() {
                $.ajax({
                    url: "../components/core/admin/customer/fetch_notification.php",
                    method: 'GET',
                    success: function(data) {
                        try {
                            data = JSON.parse(data); // Parse the JSON string into an object
                            var notificationCount = data.customer_notif_count;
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
                            notificationList += '<button class="dropdown-item mt-1 text-danger customerClearNotification" data-id="' + data.customer_id + '">Clear all notifications</button>';
                        }
            
                        $('#notificationList').html(notificationList);
                        $('#notificationCount').text(notificationCount); // Update the notification count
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
            fetchNotifications();

            // Set up an interval to fetch notifications every 60 seconds (adjust as needed)
            setInterval(fetchNotifications, 3000);

            function escapeHtml(str) {
                var div = document.createElement('div');
                div.appendChild(document.createTextNode(str));
                return div.innerHTML;
            }

            function ucfirst(str) {
                return str.charAt(0).toUpperCase() + str.slice(1);
            }
        });
        
        
    }),
    
    $(function() {
        function clearDepartmentNotifications(departmentId) {
            $.ajax({
                url: "../components/core/admin/department/clear_notification.php",
                method: 'POST',
                data: {
                    departmentNotifId: departmentId
                },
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
        
        $(document).on('click', '.departmentClearNotification', function () {
            var departmentId = $(this).data('id');
            clearDepartmentNotifications(departmentId);
        });
        
        $(document).ready(function() {
            // Function to fetch notifications
            function fetchDeptNotifications() {
                $.ajax({
                    url: "../components/core/admin/department/fetch_notification.php",
                    method: 'GET',
                    success: function(data) {
                        try {
                            data = JSON.parse(data); // Parse the JSON string into an object
                            var notificationCount = data.department_notif_count;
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
                            notificationList += '<button class="dropdown-item mt-1 text-danger departmentClearNotification" data-id="' + data.department_id + '">Clear all notifications</button>';
                        }
            
                        $('#deptNotificationList').html(notificationList);
                        $('#deptNotificationCount').text(notificationCount); // Update the notification count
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
            fetchDeptNotifications();

            // Set up an interval to fetch notifications every 60 seconds (adjust as needed)
            setInterval(fetchDeptNotifications, 3000);

            function escapeHtml(str) {
                var div = document.createElement('div');
                div.appendChild(document.createTextNode(str));
                return div.innerHTML;
            }

            function ucfirst(str) {
                return str.charAt(0).toUpperCase() + str.slice(1);
            }
        });
        
        
    }),
    $(function() {
        function clearApproverNotifications(approverId) {
            $.ajax({
                url: "../components/core/admin/approvers/clear_notification.php",
                method: 'POST',
                data: {
                    approverNotifId: approverId
                },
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
        
        $(document).on('click', '.approverClearNotification', function () {
            var approverId = $(this).data('id');
            clearApproverNotifications(approverId);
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
                            notificationList += '<button class="dropdown-item mt-1 text-danger approverClearNotification" data-id="' + data.department_id + '">Clear all notifications</button>';
                        }
            
                        $('#approverNotificationList').html(notificationList);
                        $('#approverNotificationCount').text(notificationCount); // Update the notification count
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
        
        
    }),
    $(function() {
        function clearAdminNotifications(adminId) {
            $.ajax({
                url: "../components/core/admin/admin/clear_notification.php",
                method: 'POST',
                data: {
                    adminNotifId: adminId
                },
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
        
        $(document).on('click', '.adminClearNotification', function () {
            var adminId = $(this).data('id');
            clearAdminNotifications(adminId);
        });
        
        $(document).ready(function() {
            // Function to fetch notifications
            function fetchAdminNotifications() {
                $.ajax({
                    url: "../components/core/admin/admin/fetch_notification.php",
                    method: 'GET',
                    success: function(data) {
                        try {
                            data = JSON.parse(data); // Parse the JSON string into an object
                            var notificationCount = data.admin_notif_count;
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
                            notificationList += '<button class="dropdown-item mt-1 text-danger adminClearNotification" data-id="' + data.department_id + '">Clear all notifications</button>';
                        }
            
                        $('#adminNotificationList').html(notificationList);
                        $('#adminNotificationCount').text(notificationCount); // Update the notification count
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
            fetchAdminNotifications();

            // Set up an interval to fetch notifications every 60 seconds (adjust as needed)
            setInterval(fetchAdminNotifications, 3000);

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