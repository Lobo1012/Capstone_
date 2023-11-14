// Admin Function
$(function() {
    // Add Admin Modal
    $(document).on('click', '#add-admin-btn', function(e) {
        e.preventDefault();
        $('#admin-register-modal').modal('show');
    });

    // Details Admin Modal
    $(document).on('click', '#admin-details-btn', function(e) {
        e.preventDefault();
        $('#admin-details-modal').modal('show');
        var id = $(this).data('id');
        getAdminRow(id);
    });

    // Edit Admin Modal
    $(document).on('click', '#admin-edit-btn', function(e) {
        e.preventDefault();
        $('#admin-edit-modal').modal('show');
        var id = $(this).data('id');
        getAdminRow(id);
    });

    // Delete Admin Modal
    $(document).on('click', '#admin-delete-btn', function(e) {
        e.preventDefault();
        $('#admin-delete-confirm-modal').modal('show');
        var id = $(this).data('id');
        getAdminRow(id);
    });

    // Edit Admin Profile Modal
    $(document).on('click', '.admin', function(e) {
        e.preventDefault();
        $('#admin').modal('show');
        var id = $(this).data('id');
        getAdminRow(id);
    });

    // Change Password Admin Modal
    $(document).on('click', '.adminChangePass', function(e) {
        e.preventDefault();
        $('#adminChangePass').modal('show');
        var id = $(this).data('id');
        getAdminRow(id);
    });

    // Get Admin Data
    function getAdminRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/admin/admin_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.admin_id);
                $('#username-detail').text(response.username);
                $('#email-detail').text(response.email);
                $('#phone-detail').text(response.phone);
                $('#role-detail').text(response.role);
                $('#status-detail').text(response.status);
                $('#username-edit').val(response.username);
                $('#email-edit').val(response.email);
                $('#phone-edit').val(response.phone);
                $('#username-delete').text(response.username);
                $('#username-profile').val(response.username);
                $('#email-profile').val(response.email);
                $('#phone-profile').val(response.phone);
                $('#photo-profile').val(response.photo);
                $('#id-profile-detail').text(response.admin_id);
                $('#id-account-display').text(response.admin_id);
            }
        });
    }
});

// Customer Function
$(function() {
    // Edit Customer Modal
    $(document).on('click', '.editCustomerbtn', function(e) {
        e.preventDefault();
        $('#editCustomer').modal('show');
        var id = $(this).data('id');
        getCustomerRow(id);
    });

    // Details customer Modal
    $(document).on('click', '.customer_details', function(e) {
        e.preventDefault();
        $('#displayCustomer').modal('show');
        var id = $(this).data('id');
        getCustomerRow(id);
    });

    // Delete customer Modal
    $(document).on('click', '.deleteCustomer_acc', function(e) {
        e.preventDefault();
        $('#deletemodal').modal('show');
        var id = $(this).data('id');
        getCustomerRow(id);
    });

    // Customer Confirm Update Profile Modal
    $(document).on('click', '#customer-profile-update-btn', function(e) {
        e.preventDefault();
        $('#customer-confirm-update-modal').modal('show');
    });

    // Edit Profile Modal
    $(document).on('click', '.customer', function(e) {
        e.preventDefault();
        $('#customer').modal('show');
        var id = $(this).data('id');
        getCustomerRow(id);
    });

    // Change Password Customer Modal
    $(document).on('click', '.customerChangePass', function(e) {
        e.preventDefault();
        $('#customerChangePass').modal('show');
        var id = $(this).data('id');
        getCustomerRow(id);
    });

    // Get Customer Data
    function getCustomerRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/customer/customer_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.customer_id);
                $('#fname').val(response.first_name);
                $('#lname').val(response.last_name);
                $('#email').val(response.email);
                $('#phone').val(response.phone);
                $('#address').val(response.address);
                $('#image').val(response.profile);
                $('#role').val(response.role);
                $('#status').val(response.status);
                $('#display_fname_').text(response.first_name);
                $('#display_lname_').text(response.last_name);
                $('#display_fname').text(response.first_name);
                $('#display_lname').text(response.last_name);
                $('#display_email').text(response.email);
                $('#display_contact').text(response.phone);
                $('#display_address').text(response.address);
                $('#display_image').text(response.profile);
                $('#display_role').text(response.role);
                $('#display_status').text(response.status);
                $('#firstname-profile').val(response.first_name);
                $('#lastname-profile').val(response.last_name);
                $('#email-profile').val(response.email);
                $('#phone-profile').val(response.phone);
                $('#address-profile').val(response.address);
            }
        });
    }
});

// Department Function
$(function() {
    // Add Department Modal
    $(document).on('click', '.addDepartmentbtn', function(e) {
        e.preventDefault();
        $('#addDepartment').modal('show');
    });

    // Edit Department Modal
    $(document).on('click', '.editDepartmentbtn', function(e) {
        e.preventDefault();
        $('#editDepartment').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Details Department Modal
    $(document).on('click', '.department_details', function(e) {
        e.preventDefault();
        $('#displayDepartment').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Approve Department Modal
    $(document).on('click', '.departmentApproveBtn', function(e) {
        e.preventDefault();
        $('#departmentApprovedModal').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Dissaprove Department Modal
    $(document).on('click', '.departmentDisapproveBtn', function(e) {
        e.preventDefault();
        $('#departmentDisapprovedModal').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Delete Department Modal
    $(document).on('click', '.deleteDepartment_acc', function(e) {
        e.preventDefault();
        $('#deleteDeptmodal').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Edit Profile Modal
    $(document).on('click', '.department', function(e) {
        e.preventDefault();
        $('#department').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Change Password Department Modal
    $(document).on('click', '.departmentChangePass', function(e) {
        e.preventDefault();
        $('#departmentChangePass').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Get Department Data
    function getDepartmentRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/department/department_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.department_id);
                $('#fname').val(response.first_name);
                $('#lname').val(response.last_name);
                $('#email').val(response.email);
                $('#phone').val(response.phone);
                $('#dept_name').val(response.department_name);
                $('#_email_').val(response.email);
                $('#_phone_').val(response.phone);
                $('#_dept_name_').val(response.department_name);
                $('#image').val(response.profile);
                $('#role').val(response.role);
                $('#status').val(response.status);
                $('#display_fname').text(response.first_name);
                $('#display_lname').text(response.last_name);
                $('#display_fname_').text(response.first_name);
                $('#display_lname_').text(response.last_name);
                $('#display_email').text(response.email);
                $('#display_contact').text(response.phone);
                $('#display_deptname').text(response.department_name);
                $('#display_image').text(response.profile);
                $('#display_role').text(response.role);
                $('#display_status').text(response.status);
                $('#firstname-profile').val(response.first_name);
                $('#lastname-profile').val(response.last_name);
                $('#email-profile').val(response.email);
                $('#phone-profile').val(response.phone);
                $('#department-profile').val(response.department_name);
            }
        });
    }
});

// Approver Function
$(function() {
    // Add Approver Modal
    $(document).on('click', '.addApproverbtn', function(e) {
        e.preventDefault();
        $('#addApprover').modal('show');
    });

    // Edit Approver Modal
    $(document).on('click', '.editApproverbtn', function(e) {
        e.preventDefault();
        $('#editApprover').modal('show');
        var id = $(this).data('id');
        getApproverRow(id);
    });

    // Details Approver Modal
    $(document).on('click', '.approver_details', function(e) {
        e.preventDefault();
        $('#displayApprover').modal('show');
        var id = $(this).data('id');
        getApproverRow(id);
    });

    // Delete Approver Modal
    $(document).on('click', '.deleteApprover_acc', function(e) {
        e.preventDefault();
        $('#deleteApprovermodal').modal('show');
        var id = $(this).data('id');
        getApproverRow(id);
    });

    // Edit Profile Modal
    $(document).on('click', '.approver', function(e) {
        e.preventDefault();
        $('#approver').modal('show');
        var id = $(this).data('id');
        getApproverRow(id);
    });
    
    // Change Password Approver Modal
    $(document).on('click', '.approverChangePass', function(e) {
        e.preventDefault();
        $('#approverChangePass').modal('show');
        var id = $(this).data('id');
        getApproverRow(id);
    });

    // Get Approver Data
    function getApproverRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/approvers/approver_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.approver_id);
                $('#fname').val(response.first_name);
                $('#lname').val(response.last_name);
                $('#email').val(response.email);
                $('#phone').val(response.phone);
                $('#_email_').val(response.email);
                $('#_phone_').val(response.phone);
                $('#image').val(response.profile);
                $('#role').val(response.role);
                $('#status').val(response.status);
                $('#display_fname').text(response.first_name);
                $('#display_lname').text(response.last_name);
                $('#display_fname_').text(response.first_name);
                $('#display_lname_').text(response.last_name);
                $('#display_email').text(response.email);
                $('#display_contact').text(response.phone);
                $('#display_image').text(response.profile);
                $('#display_role').text(response.role);
                $('#display_status').text(response.status);
                $('#firstname-profile').val(response.first_name);
                $('#lastname-profile').val(response.last_name);
                $('#email-profile').val(response.email);
                $('#phone-profile').val(response.phone);
            }
        });
    }
});

// Request Venue Function
$(function() {
    $('#request_venue').change(function() {
        const selectedVenue = $('#request_venue option:selected');
        const venuePrice = selectedVenue.attr('data-price');
        $('#venue_price').val(venuePrice);
    });
});

// Equipments Function
$(function() {
    $('#equipments').change(function() {
        const selectedEquipment = $('#equipments option:selected');
        const equipmentIds = selectedEquipment.map(function() {
            return $(this).val();
        }).get();
    
        // Calculate the total price of the selected equipment
        let totalEquipmentPrice = 0;

        for (const equipmentId of equipmentIds) {
            // Get the price of the equipment
            const equipmentPrice = parseInt($('#equipments option[value="' + equipmentId + '"]').data('price'));
            // Add the equipment price to the total price
            totalEquipmentPrice += equipmentPrice;
        }

        // Set the total price in the input field
        $('#equip_price').val(totalEquipmentPrice);
    });
});

// Modal Function
$(function() {
    // Edit Modal
    $(document).on('click', '.edit', function(e) {
        e.preventDefault();
        $('#edit').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Delete Modal
    $(document).on('click', '.delete', function(e) {
        e.preventDefault();
        $('#delete').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Details Modal
    $(document).on('click', '.details', function(e) {
        e.preventDefault();
        $('#details').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Admin Logout Modal
    $(document).on('click', '.logout', function(e) {
        e.preventDefault();
        $('#logout').modal('show'); 
    });

    // Request Modal
    $(document).on('click', '.request', function(e) {
        e.preventDefault();
        $('#request').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Book Modal
    $(document).on('click', '.book', function(e) {
        e.preventDefault();
        $('#book').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });

    // Update Profile Modal
    $(document).on('click', '.update_profile', function(e) {
        e.preventDefault();
        $('#update_profile').modal('show');
        const id = $(this).data('id');
        getRow(id);
    });    
});

// Venue Function
$(function() {
    // Add Venue Modal
    $(document).on('click', '#addVenueBtn', function () {
        $('#addVenuemodal').modal('show');
    });

    // Edit venue Modal
    $(document).on('click', '.editVenuebtn', function(e) {
        e.preventDefault();
        $('#editVenuemodal').modal('show');
        var id = $(this).data('id');
        getVenueRow(id);
    });

    // Delete venue Modal
    $(document).on('click', '.deleteVenuebtn', function(e) {
        e.preventDefault();
        $('#deleteVenuemodal').modal('show');
        var id = $(this).data('id');
        getVenueRow(id);
    });

    // Get Venue Data
    function getVenueRow(id) {
        try {
            $.ajax({
                type: 'POST',
                url: '../components/core/admin/venue/venue_row.php',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    $('.id').val(response.venue_id);
                    $('#venueName').val(response.venue_name);
                    $('#venuePrice').val(response.price);
                    $('#venue_name_').text(response.venue_name);
                },
                error(error) {
                    console.log(error);
                }
            });
        } catch (e) {
            console.log(e);
        }
    }
});

// Event Type Function
$(function() {
    // Add Event Type Modal
    $(document).on('click', '#addEvent_typeBtn', function () {
        $('#addEvent_typemodal').modal('show');
    });

    // Edit Event_Type //
    $(document).on('click', '.editEvent_typebtn', function(e) {
        e.preventDefault();
        $('#editEvent_typemodal').modal('show');
        var id = $(this).data('id');
        getEvent_typeRow(id);
    });

    // Delete Event Type Modal
    $(document).on('click', '.deleteEvent_typebtn', function(e) {
        e.preventDefault();
        $('#deleteEvent_typemodal').modal('show');
        var id = $(this).data('id');
        getEvent_typeRow(id);
    });

    // Get Event Type Data
    function getEvent_typeRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/eventTypes/eventTypes_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.eventType_id);
                $('#event_type').val(response.eventType_name);
            }
        });
    }
});

// Equipment Function
$(function() {
    // Add Equipment Modal
    $(document).on('click', '#addEquipmentBtn', function () {
        $('#addEquipment_modal').modal('show');
    });

    // Edit Equipment Modal
    $(document).on('click', '.editEquipmentbtn', function(e) {
        e.preventDefault();
        $('#editEquipment_modal').modal('show');
        var id = $(this).data('id');
        getEquipmentsRow(id);
    });

    // Delete Equipment Modal
    $(document).on('click', '.deleteEquipmentbtn', function(e) {
        e.preventDefault();
        $('#deleteEquipment_modal').modal('show');
        var id = $(this).data('id');
        getEquipmentsRow(id);
    });

    // Get Equipment Data
    function getEquipmentsRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/equipments/equipments_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.equipment_id);
                $('#name_').val(response.name);
                $('#price_').val(response.price);
                $('#equipment_id_').text(response.equipment_id);
                $('#equipment_name_').text(response.name);
                $('#equipment_price_').text(response.price);
                $('#display_equipment_name').text(response.name);
            }
        });
    }
});

// Customer Approval Function
$(function() {

     // Customer Approve Modal
    $(document).on('click', '.CustomerApproveBtn', function(e) {
        e.preventDefault();
        $('#CustomerApproveModal').modal('show');
        var id = $(this).data('id');
        getCustomerApprovalRow(id);
    });

    // Disapprove Confirmation Modal
    $(document).on('click', '.CustomerDisapproveBtn', function(e) {
        e.preventDefault();
        $('#CustomerDisapproveModal').modal('show');
        var id = $(this).data('id');
        getCustomerApprovalRow(id);
    });

    // Display Customer Approval Modal
    $(document).on('click', '.customer_details', function(e) {
        e.preventDefault();
        $('#displayCustomerApproval').modal('show');
        var id = $(this).data('id');
        getCustomerApprovalRow(id);
    });

    // Get Approval Data
    function getCustomerApprovalRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/approval/customer_approval/approve_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.request_id);
                $('#user_id').val(response.customer_id);
                $('#custReject_id').val(response.customer_id);
                $('#display_organization').text(response.organization);
                $('#display_eventname').text(response.event_name);
                $('#display_venue').text(response.venue_name);
                $('#display_description').text(response.description);
                $('#display_requestedby').text(response.first_name);
                $('#display_trequested').text(response.time_requested);
                $('#display_tapproved').text(response.time_approved);
                $('#display_trejected').text(response.time_rejected);
                $('#display_tstarted').text(response.event_started);
                $('#display_tended').text(response.event_ended);
                $('#display_equipments').text(response.equipments);
                $('#display_approver').text(response.approver_id);
                
            }
        });
    }
});

// Department Approval Function
$(function() {

      // Department Approve Modal
        $(document).on('click', '.DepartmentApproveBtn', function(e) {
        e.preventDefault();
        $('#DepartmentApproveModal').modal('show');
        var id = $(this).data('id');
        getDepartmentApprovalRow(id);
    });

    // Disapprove Confirmation Modal
    $(document).on('click', '.DepartmentDisapproveBtn', function(e) {
        e.preventDefault();
        $('#DepartmentDisapproveModal').modal('show');
        var id = $(this).data('id');
        getDepartmentApprovalRow(id);
    });
    // Display Department Approval Modal
    $(document).on('click', '.department_details', function(e) {
        e.preventDefault();
        $('#displayDepartmentApproval').modal('show');
        var id = $(this).data('id');
        getDepartmentApprovalRow(id);
    });
    
    // Get Approval Data
    function getDepartmentApprovalRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/approval/department_approval/approve_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.request_id);
                $('#user_id').val(response.department_id);
                $('#custReject_id').val(response.department_id);
                $('#display_organization').text(response.organization);
                $('#display_eventname').text(response.event_name);
                $('#display_venue').text(response.venue_name);
                $('#display_description').text(response.description);
                $('#display_requestedby').text(response.first_name);
                $('#display_trequested').text(response.time_requested);
                $('#display_tapproved').text(response.time_approved);
                $('#display_trejected').text(response.time_rejected);
                $('#display_tstarted').text(response.event_started);
                $('#display_tended').text(response.event_ended);
                $('#display_equipments').text(response.equipments);
                $('#display_approver').text(response.approver_id);
            }
        });
    }
});

// Bookings Function
$(function() {
    // Details Booking Modal
    $(document).on('click', '.booking-details', function(e) {
        e.preventDefault();
        $('#displayBookingModal').modal('show');
        var id = $(this).data('id');
        console.log(id);
        getApproverRow(id);
    });
    
    // Delete Booking Modal
    $(document).on('click', '.booking-delete', function(e) {
        e.preventDefault();
        $('#deleteBookingModal').modal('show');
        var id = $(this).data('id');
        getApproverRow(id);
    });

    // Get Booking Data
    function getApproverRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/booking/booking_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').text(response.booking_id);
                $('#display_event_name').text(response.event_name);
                $('#display_event_type').text(response.event_type);
                $('#display_organization').text(response.organization);
                $('#display_discription').text(response.description);
                $('#display_venue_name').text(response.venue_name);
                $('#display_event_started').text(response.event_started);
                $('#display_event_ended').text(response.event_ended);
                $('#display_booked_by').text(response.bookedBy);
                $('#display_role').text(response.role);
            }
        });
    }
});

// Transaction Function
$(function() {
    // Display Transaction Modal
    $(document).on('click', '.transaction', function(e) {
        e.preventDefault();
        $('#displayTransaction').modal('show');
        var id = $(this).data('id');
        getCustomerTransactionRow(id);
    });
    
    // Get Transaction Data
    function getCustomerTransactionRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/booking/customer/transaction_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.booking_id);
                $('#display_referenceID').text(response.booking_id);
                $('#display_transactionDate').text(response.transaction_date);
                $('#display_customerID').text(response.customer_id);
                $('#display_eventName').text(response.event_name);
                $('#display_venue').text(response.venue_name);
                $('#display_venueDuration').text(response.event_duration);
                $('#display_equipments').text(response.equipments);
                $('#display_venueTotal').text('₱' + response.venueTotal_fee);
                $('#display_equipmentTotal').text('₱' + response.totalEquipmentFee);
                $('#display_status').text(response.paymentStatus);
                $('#display_totalAmount').text('₱' + response.totalPaymentFee);
            }
        });
    }
});

// Bookings Function
$(function() {
    // Details Department Booking Modal
    $(document).on('click', '.deptbook-details', function(e) {
        e.preventDefault();
        $('#displayDeptBookingModal').modal('show');
        var id = $(this).data('id');
        getDeptBookingRow(id);
    });
    
    // Edit Department Booking Modal
    $(document).on('click', '.deptbook-edit', function(e) {
        e.preventDefault();
        $('#deptbookEditModal').modal('show');
        var id = $(this).data('id');
        getDeptBookingRow(id);
    });

    // Confirm Department Booking Modal
    $(document).on('click', '.deptbook-confirm', function(e) {
        e.preventDefault();
        $('#deptbookConfirmModal').modal('show');
        var id = $(this).data('id');
        getDeptBookingRow(id);
    });

    // Get Booking Data
    function getDeptBookingRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/booking/department/booking_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.booking_id);
                $('#requestID').val(response.deptRequest_id);
                $('#venueName').val(response.venue_name);
                $('#venueNameConfirm').val(response.venue_name);
                $('#equipments').val(response.equipments);
                $('#eventName').val(response.event_name);
                $('#eventNameConfirm').val(response.event_name);
                $('#event_type').val(response.event_type);
                $('#org').val(response.organization);
                $('#description').val(response.description);
                $('#event_started').val(response.event_started);
                $('#event_ended').val(response.event_ended);
                $('#display_event_name').text(response.event_name);
                $('#display_event_type').text(response.event_type);
                $('#display_organization').text(response.organization);
                $('#display_discription').text(response.description);
                $('#display_venue_name').text(response.venue_name);
                $('#display_equipments').text(response.equipments);
                $('#display_event_started').text(response.event_started);
                $('#display_event_ended').text(response.event_ended);
            }
        });
    }
});

// Invoice Function
$(function() {
    // Display Customer Booking Modal
    $(document).on('click', '.customerBook-details', function(e) {
        e.preventDefault();
        $('#displayCustomerBookingModal').modal('show');
        var id = $(this).data('id');
        getCustomerBookingRow(id);
    });
    
        // Edit Customer Booking Modal
        $(document).on('click', '.customerBook-edit', function(e) {
            e.preventDefault();
            $('#customerBookEditModal').modal('show');
            var id = $(this).data('id');
            getCustomerBookingRow(id);
        });

        // Confirm Customer Booking Modal
        $(document).on('click', '.booking-pay', function(e) {
            e.preventDefault();
            $('#customerBookPaymentModal').modal('show');
            var id = $(this).data('id');
            getCustomerBookingRow(id);
        });
        
    
        // Display Booking Data
        function getCustomerBookingRow(id) {
            $.ajax({
                type: 'POST',
                url: '../components/core/admin/booking/customer/booking_row.php',
                data: {
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    $('.id').val(response.booking_id);
                    $('#requestID').val(response.customerRequest_id);
                    $('#bookVenueName').val(response.venue_name);
                    $('#bookEquipments').val(response.equipments);
                    $('#bookEventName').val(response.event_name);
                    $('#bookEventType').val(response.event_type);
                    $('#bookOrg').val(response.organization);
                    $('#description').val(response.description);
                    $('#bookEventStart').val(response.event_started);
                    $('#bookEventEnd').val(response.event_ended);
                    $('#bookTotal_payment').val(response.totalPaymentFee);
                    $('#display_event_name').text(response.event_name);
                    $('#display_event_type').text(response.event_type);
                    $('#display_organization').text(response.organization);
                    $('#display_discription').text(response.description);
                    $('#display_venue_name').text(response.venue_name);
                    $('#display_equipments').text(response.equipments);
                    $('#display_event_started').text(response.event_started);
                    $('#display_event_ended').text(response.event_ended);
                }
            });
        }
    });
    
$(function() {
    // Edit Payments Modal
    $(document).on('click', '.booking-pay', function(e) {
        e.preventDefault();
        $('#customerBookPayModal').modal('show');
        var id = $(this).data('id');
        getCustomerBookingRow(id);
    });

    // Confirm Customer Booking Modal
    $(document).on('click', '.booking-pay', function(e) {
        e.preventDefault();
        $('#customerBookPaymentModal').modal('show');
        var id = $(this).data('id');
        getCustomerBookingRow(id);
    });

    // Get Booking Data
    function getCustomerBookingRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/booking/customer/booking_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.booking_id);
                $('#requestID').val(response.customerRequest_id);
                $('#venueName').val(response.venue_name);
                $('#equipments_').val(response.equipments);
                $('#eventName').val(response.event_name);
                $('#event_type').val(response.event_type);
                $('#org').val(response.organization);
                $('#description').val(response.description);
                $('#event_started').val(response.event_started);
                $('#event_ended').val(response.event_ended);
                $('#total_payment').val(response.totalPaymentFee);
                $('#display_event_name').text(response.event_name);
                $('#display_event_type').text(response.event_type);
                $('#display_organization').text(response.organization);
                $('#display_discription').text(response.description);
                $('#display_venue_name').text(response.venue_name);
                $('#display_equipments').text(response.equipments);
                $('#display_event_started').text(response.event_started);
                $('#display_event_ended').text(response.event_ended);
            }
        });
    }
});

// Modal Paid
$(function() {
    // Display Booking Data
    $(document).on('click', '.showBookingDetails', function(e) {
        e.preventDefault();
        $('#displayCustomerBookingSchedule').modal('show');
        var id = $(this).data('id');
        getPaymentRow(id);
    });

    $(document).on('click', '.showPaidBtn', function(e) {
        e.preventDefault();
        $('#CustomerPaidModal').modal('show');
        var id = $(this).data('id');
        getPaymentRow(id);
    });

    $(document).on('click', '.showDeleteBookingBtn', function(e) {
        e.preventDefault();
        $('#CustomerDeleteBookingModal').modal('show');
        var id = $(this).data('id');
        getPaymentRow(id);
    });

    $(document).on('click', '.showUnpaidBtn', function(e) {
        e.preventDefault();
        $('#CustomerUnpaidModal').modal('show');
        var id = $(this).data('id');
        getPaymentRow(id);
    });

    // Get Payment Data
    function getPaymentRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/booking/customer/transaction_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.booking_id);
                $('.booker_id').val(response.customer_id);
                $('#display_referenceID').text(response.booking_id);
                $('#display_transactionDate').text(response.transaction_date);
                $('#display_customerID').text(response.customer_id);
                $('#display_eventName').text(response.event_name);
                $('#display_customerName').text(response.first_name + ' ' + response.last_name);
                $('#display_venue').text(response.venue_name);
                $('#display_venueDuration').text(response.event_duration);
                $('#display_equipments').text(response.equipments);
                $('#display_venueTotal').text('₱' + response.venueTotal_fee);
                $('#display_equipmentTotal').text('₱' + response.totalEquipmentFee);
                $('#display_booking_status').text(response.status);
                $('#display_payment_status').text(response.paymentStatus);
                $('#display_totalAmount').text('₱' + response.totalPaymentFee);
            }
        });
    }
});

// Department Type Function
$(function() {
    // Add Department Type Modal
    $(document).on('click', '#addDepartmentBtn', function () {
        $('#addDepartmentmodal').modal('show');
    });

    // Edit Department Type Modal
    $(document).on('click', '.editDepartmentbtn', function(e) {
        e.preventDefault();
        $('#editDepartmentmodal').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Delete Department Type Modal
    $(document).on('click', '.deleteDepartmentbtn', function(e) {
        e.preventDefault();
        $('#deleteDepartmentmodal').modal('show');
        var id = $(this).data('id');
        getDepartmentRow(id);
    });

    // Get Department Type Data
    function getDepartmentRow(id) {
        $.ajax({
            type: 'POST',
            url: '../components/core/admin/department_type/department_row.php',
            data: {
                id: id
            },
            dataType: 'json',
            success: function(response) {
                $('.id').val(response.dept_id);
                $('#dept-name').val(response.dept_name);
            }
        });
    }
});