$(function () {
    function e(e) {
        $.ajax({
            type: "POST",
            url: "../components/core/admin/admin/admin_row.php",
            data: { id: e },
            dataType: "json",
            success: function (e) {
                $(".id").val(e.admin_id),
                    $("#username-detail").text(e.username),
                    $("#email-detail").text(e.email),
                    $("#phone-detail").text(e.phone),
                    $("#role-detail").text(e.role),
                    $("#status-detail").text(e.status),
                    $("#username-edit").val(e.username),
                    $("#email-edit").val(e.email),
                    $("#phone-edit").val(e.phone),
                    $("#username-delete").text(e.username),
                    $("#username-profile").val(e.username),
                    $("#email-profile").val(e.email),
                    $("#phone-profile").val(e.phone),
                    $("#photo-profile").val(e.photo),
                    $("#id-profile-detail").text(e.admin_id),
                    $("#id-account-display").text(e.admin_id);
            },
        });
    }
    $(document).on("click", "#add-admin-btn", function (e) {
        e.preventDefault(), $("#admin-register-modal").modal("show");
    }),
        $(document).on("click", "#admin-details-btn", function (t) {
            t.preventDefault(), $("#admin-details-modal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
        $(document).on("click", "#admin-edit-btn", function (t) {
            t.preventDefault(), $("#admin-edit-modal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
        $(document).on("click", "#admin-delete-btn", function (t) {
            t.preventDefault(), $("#admin-delete-confirm-modal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
        $(document).on("click", ".admin", function (t) {
            t.preventDefault(), $("#admin").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
        $(document).on("click", ".adminChangePass", function (t) {
            t.preventDefault(), $("#adminChangePass").modal("show");
            var a = $(this).data("id");
            e(a);
        });
}),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/customer/customer_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.customer_id),
                        $("#fname").val(e.first_name),
                        $("#lname").val(e.last_name),
                        $("#email").val(e.email),
                        $("#phone").val(e.phone),
                        $("#address").val(e.address),
                        $("#image").val(e.profile),
                        $("#role").val(e.role),
                        $("#status").val(e.status),
                        $("#display_fname_").text(e.first_name),
                        $("#display_lname_").text(e.last_name),
                        $("#display_fname").text(e.first_name),
                        $("#display_lname").text(e.last_name),
                        $("#display_email").text(e.email),
                        $("#display_contact").text(e.phone),
                        $("#display_address").text(e.address),
                        $("#display_image").text(e.profile),
                        $("#display_role").text(e.role),
                        $("#display_status").text(e.status),
                        $("#firstname-profile").val(e.first_name),
                        $("#lastname-profile").val(e.last_name),
                        $("#email-profile").val(e.email),
                        $("#phone-profile").val(e.phone),
                        $("#address-profile").val(e.address);
                },
            });
        }
        $(document).on("click", ".editCustomerbtn", function (t) {
            t.preventDefault(), $("#editCustomer").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
            $(document).on("click", ".customer_details", function (t) {
                t.preventDefault(), $("#displayCustomer").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteCustomer_acc", function (t) {
                t.preventDefault(), $("#deletemodal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", "#customer-profile-update-btn", function (e) {
                e.preventDefault(), $("#customer-confirm-update-modal").modal("show");
            }),
            $(document).on("click", ".customer", function (t) {
                t.preventDefault(), $("#customer").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".customerChangePass", function (t) {
                t.preventDefault(), $("#customerChangePass").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/department/department_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.department_id),
                        $("#fname").val(e.first_name),
                        $("#lname").val(e.last_name),
                        $("#email").val(e.email),
                        $("#phone").val(e.phone),
                        $("#dept_name").val(e.department_name),
                        $("#_email_").val(e.email),
                        $("#_phone_").val(e.phone),
                        $("#_dept_name_").val(e.department_name),
                        $("#image").val(e.profile),
                        $("#role").val(e.role),
                        $("#status").val(e.status),
                        $("#display_fname").text(e.first_name),
                        $("#display_lname").text(e.last_name),
                        $("#display_fname_").text(e.first_name),
                        $("#display_lname_").text(e.last_name),
                        $("#display_email").text(e.email),
                        $("#display_contact").text(e.phone),
                        $("#display_deptname").text(e.department_name),
                        $("#display_image").text(e.profile),
                        $("#display_role").text(e.role),
                        $("#display_status").text(e.status),
                        $("#firstname-profile").val(e.first_name),
                        $("#lastname-profile").val(e.last_name),
                        $("#email-profile").val(e.email),
                        $("#phone-profile").val(e.phone),
                        $("#department-profile").val(e.department_name);
                },
            });
        }
        $(document).on("click", ".addDepartmentbtn", function (e) {
            e.preventDefault(), $("#addDepartment").modal("show");
        }),
            $(document).on("click", ".editDepartmentbtn", function (t) {
                t.preventDefault(), $("#editDepartment").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".department_details", function (t) {
                t.preventDefault(), $("#displayDepartment").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".departmentApproveBtn", function (t) {
                t.preventDefault(), $("#departmentApprovedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".departmentDisapproveBtn", function (t) {
                t.preventDefault(), $("#departmentDisapprovedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteDepartment_acc", function (t) {
                t.preventDefault(), $("#deleteDeptmodal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".department", function (t) {
                t.preventDefault(), $("#department").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".departmentChangePass", function (t) {
                t.preventDefault(), $("#departmentChangePass").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/approvers/approver_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.approver_id),
                        $("#fname").val(e.first_name),
                        $("#lname").val(e.last_name),
                        $("#email").val(e.email),
                        $("#phone").val(e.phone),
                        $("#_email_").val(e.email),
                        $("#_phone_").val(e.phone),
                        $("#image").val(e.profile),
                        $("#role").val(e.role),
                        $("#status").val(e.status),
                        $("#display_fname").text(e.first_name),
                        $("#display_lname").text(e.last_name),
                        $("#display_fname_").text(e.first_name),
                        $("#display_lname_").text(e.last_name),
                        $("#display_email").text(e.email),
                        $("#display_contact").text(e.phone),
                        $("#display_image").text(e.profile),
                        $("#display_role").text(e.role),
                        $("#display_status").text(e.status),
                        $("#firstname-profile").val(e.first_name),
                        $("#lastname-profile").val(e.last_name),
                        $("#email-profile").val(e.email),
                        $("#phone-profile").val(e.phone);
                },
            });
        }
        $(document).on("click", ".addApproverbtn", function (e) {
            e.preventDefault(), $("#addApprover").modal("show");
        }),
            $(document).on("click", ".editApproverbtn", function (t) {
                t.preventDefault(), $("#editApprover").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".approver_details", function (t) {
                t.preventDefault(), $("#displayApprover").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteApprover_acc", function (t) {
                t.preventDefault(), $("#deleteApprovermodal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".approver", function (t) {
                t.preventDefault(), $("#approver").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".approverChangePass", function (t) {
                t.preventDefault(), $("#approverChangePass").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/cashier/cashier_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.cashier_id),
                        $("#fname").val(e.first_name),
                        $("#lname").val(e.last_name),
                        $("#email").val(e.email),
                        $("#phone").val(e.phone),
                        $("#_email_").val(e.email),
                        $("#_phone_").val(e.phone),
                        $("#image").val(e.profile),
                        $("#role").val(e.role),
                        $("#status").val(e.status),
                        $("#display_fname").text(e.first_name),
                        $("#display_lname").text(e.last_name),
                        $("#display_fname_").text(e.first_name),
                        $("#display_lname_").text(e.last_name),
                        $("#display_email").text(e.email),
                        $("#display_contact").text(e.phone),
                        $("#display_image").text(e.profile),
                        $("#display_role").text(e.role),
                        $("#display_status").text(e.status),
                        $("#firstname-profile").val(e.first_name),
                        $("#lastname-profile").val(e.last_name),
                        $("#email-profile").val(e.email),
                        $("#phone-profile").val(e.phone);
                },
            });
        }
        $(document).on("click", ".addCashierbtn", function (e) {
            e.preventDefault(), $("#addCashier").modal("show");
        }),
            $(document).on("click", ".editCashierbtn", function (t) {
                t.preventDefault(), $("#editCashier").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".cashier_details", function (t) {
                t.preventDefault(), $("#displayCashier").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteCashier_acc", function (t) {
                t.preventDefault(), $("#deleteCashiermodal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".cashier", function (t) {
                t.preventDefault(), $("#cashier").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".cashierChangePass", function (t) {
                t.preventDefault(), $("#cashierChangePass").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        $("#request_venue").change(function () {
            const e = $("#request_venue option:selected"),
                t = e.attr("data-price");
            $("#venue_price").val(t);
        });
    }),
    $(function () {
        $("#equipments").change(function () {
            const e = $("#equipments option:selected"),
                t = e
                    .map(function () {
                        return $(this).val();
                    })
                    .get();
            let a = 0;
            for (const e of t) {
                const t = parseInt($('#equipments option[value="' + e + '"]').data("price"));
                a += t;
            }
            $("#equip_price").val(a);
        });
    }),
    $(function () {
        $(document).on("click", ".edit", function (e) {
            e.preventDefault(), $("#edit").modal("show");
            const t = $(this).data("id");
            getRow(t);
        }),
            $(document).on("click", ".delete", function (e) {
                e.preventDefault(), $("#delete").modal("show");
                const t = $(this).data("id");
                getRow(t);
            }),
            $(document).on("click", ".details", function (e) {
                e.preventDefault(), $("#details").modal("show");
                const t = $(this).data("id");
                getRow(t);
            }),
            $(document).on("click", ".logout", function (e) {
                e.preventDefault(), $("#logout").modal("show");
            }),
            $(document).on("click", ".request", function (e) {
                e.preventDefault(), $("#request").modal("show");
                const t = $(this).data("id");
                getRow(t);
            }),
            $(document).on("click", ".book", function (e) {
                e.preventDefault(), $("#book").modal("show");
                const t = $(this).data("id");
                getRow(t);
            }),
            $(document).on("click", ".update_profile", function (e) {
                e.preventDefault(), $("#update_profile").modal("show");
                const t = $(this).data("id");
                getRow(t);
            });
    }),
    $(function () {
        function e(e) {
            try {
                $.ajax({
                    type: "POST",
                    url: "../components/core/admin/venue/venue_row.php",
                    data: { id: e },
                    dataType: "json",
                    success: function (e) {
                        $(".id").val(e.venue_id), 
                        $("#venueName").val(e.venue_name), 
                        $("#venueAddress").val(e.address), 
                        $("#venuePhone").val(e.phone), 
                        $("#venuePrice").val(e.price), 
                        $("#venueDescription").val(e.description), 
                        $("#venue_name_").text(e.venue_name);
                    },
                    error(e) {
                        console.log(e);
                    },
                });
            } catch (e) {
                console.log(e);
            }
        }
        $(document).on("click", "#addVenueBtn", function () {
            $("#addVenuemodal").modal("show");
        }),
            $(document).on("click", ".editVenuebtn", function (t) {
                t.preventDefault(), $("#editVenuemodal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteVenuebtn", function (t) {
                t.preventDefault(), $("#deleteVenuemodal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/eventTypes/eventTypes_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.eventType_id), $("#event_type").val(e.eventType_name);
                },
            });
        }
        $(document).on("click", "#addEvent_typeBtn", function () {
            $("#addEvent_typemodal").modal("show");
        }),
            $(document).on("click", ".editEvent_typebtn", function (t) {
                t.preventDefault(), $("#editEvent_typemodal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteEvent_typebtn", function (t) {
                t.preventDefault(), $("#deleteEvent_typemodal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function formatCurrency(value) {
            // Use locale to format with comma separators
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'PHP', // Replace with your desired currency code
                minimumFractionDigits: 2,
            }).format(value);
        }
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/equipments/equipments_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.equipment_id),
                        $("#name_").val(e.name),
                        $("#price_").val(e.price),
                        $("#equipment_id_").text(e.equipment_id),
                        $("#equipment_name_").text(e.name),
                        $("#equipment_price_").text(formatCurrency(e.price)),
                        $("#display_equipment_name").text(e.name);
                },
            });
        }
        $(document).on("click", "#addEquipmentBtn", function () {
            $("#addEquipment_modal").modal("show");
        }),
            $(document).on("click", ".editEquipmentbtn", function (t) {
                t.preventDefault(), $("#editEquipment_modal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteEquipmentbtn", function (t) {
                t.preventDefault(), $("#deleteEquipment_modal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/approval/customer_approval/approve_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.request_id),
                        $("#user_id").val(e.customer_id),
                        $("#custReject_id").val(e.customer_id),
                        $("#display_organization").text(e.organization),
                        $("#display_eventname").text(e.event_name),
                        $("#display_venue").text(e.venue_name),
                        $("#display_description").text(e.description),
                        $("#display_requestedby").text(e.first_name),
                        $("#display_trequested").text(new Date(e.time_requested).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true}));
                        $("#display_tapproved").text(e.time_approved ? new Date(e.time_approved).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true}) : "N/A");
                        $("#display_trejected").text(e.time_rejected ? new Date(e.time_rejected).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true}) : "N/A");
                        $("#display_tstarted").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true}));
                        $("#display_tended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true}));
                        $("#display_equipments").text(e.equipments),
                        $("#display_approver").text(e.approver_id);
                },
            });
        }
        $(document).on("click", ".CustomerApproveBtn", function (t) {
            t.preventDefault(), $("#CustomerApproveModal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
            $(document).on("click", ".CustomerDisapproveBtn", function (t) {
                t.preventDefault(), $("#CustomerDisapproveModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".customer_details", function (t) {
                t.preventDefault(), $("#displayCustomerApproval").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/approval/department_approval/approve_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.request_id),
                        $("#user_id").val(e.department_id),
                        $("#deptReject_id").val(e.department_id),
                        $("#display_organization").text(e.organization),
                        $("#display_eventname").text(e.event_name),
                        $("#display_venue").text(e.venue_name),
                        $("#display_description").text(e.description),
                        $("#display_requestedby").text(e.first_name),
                        $("#display_trequested").text(e.time_requested),
                        $("#display_tapproved").text(e.time_approved || "N/A"),
                        $("#display_trejected").text(e.time_rejected || "N/A"),
                        $("#display_tstarted").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_tended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_equipments").text(e.equipments),
                        $("#display_approver").text(e.approver_id);
                },
            });
        }
        $(document).on("click", ".DepartmentApproveBtn", function (t) {
            t.preventDefault(), $("#DepartmentApproveModal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
            $(document).on("click", ".DepartmentDisapproveBtn", function (t) {
                t.preventDefault(), $("#DepartmentDisapproveModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".department_details", function (t) {
                t.preventDefault(), $("#displayDepartmentApproval").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/booking_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").text(e.booking_id),
                        $("#display_event_name").text(e.event_name),
                        $("#display_event_type").text(e.event_type),
                        $("#display_organization").text(e.organization),
                        $("#display_discription").text(e.description),
                        $("#display_venue_name").text(e.venue_name),
                        $("#display_event_started").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_event_ended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_booked_by").text(e.bookedBy),
                        $("#display_role").text(e.role);
                },
            });
        }
        $(document).on("click", ".booking-details", function (t) {
            t.preventDefault(), $("#displayBookingModal").modal("show");
            var a = $(this).data("id");
            console.log(a), e(a);
        }),
            $(document).on("click", ".booking-delete", function (t) {
                t.preventDefault(), $("#deleteBookingModal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function formatCurrency(value) {
            // Use locale to format with comma separators
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'PHP', // Replace with your desired currency code
                minimumFractionDigits: 2,
            }).format(value);
        }
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer/transaction_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $("#display_referenceID").text(e.booking_id),
                        $("#display_transactionDate").text(new Date(e.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_customerID").text(e.customer_id),
                        $("#display_eventName").text(e.event_name),
                        $("#display_venue").text(e.venue_name),
                        $("#display_venueDuration").text(e.event_duration),
                        $("#display_equipments").text(e.equipments),
                        $("#display_venueTotal").text(formatCurrency(e.venueTotal_fee)),
                        $("#display_equipmentTotal").text(formatCurrency(e.totalEquipmentFee)),
                        $("#display_status").text(e.paymentStatus.charAt(0).toUpperCase() + e.paymentStatus.slice(1));
                        $("#display_Type").text(e.paymentType),
                        $("#display_totalAmount").text(formatCurrency(e.totalPaymentFee));
                },
            });
        }
        function f(f){
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer/reference_number.php",
                data: { id: f },
                dataType: "json",
                success: function (f) {
                    $(".id").val(f.booking_id),
                    $("#displayRefNumber").text(f.reference_number ? f.reference_number : "N/A");
                },
            });
        }
        $(document).on("click", ".transaction", function (t) {
            t.preventDefault(), $("#displayTransaction").modal("show");
            var a = $(this).data("id");
            e(a);
            f(a);
        });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/department/booking_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $("#requestID").val(e.deptRequest_id),
                        $("#venueName").val(e.venue_name),
                        $("#venueNameConfirm").val(e.venue_name),
                        $("#equipments").val(e.equipments),
                        $("#eventName").val(e.event_name),
                        $("#eventNameConfirm").val(e.event_name),
                        $("#event_type").val(e.event_type),
                        $("#org").val(e.organization),
                        $("#description").val(e.description),
                        $("#event_started").val(e.event_started),
                        $("#event_ended").val(e.event_ended),
                        $("#display_event_name").text(e.event_name),
                        $("#display_event_type").text(e.event_type),
                        $("#display_organization").text(e.organization),
                        $("#display_discription").text(e.description),
                        $("#display_venue_name").text(e.venue_name),
                        $("#display_equipments").text(e.equipments),
                        $("#display_event_started").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_event_ended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                },
            });
        }
        $(document).on("click", ".deptbook-details", function (t) {
            t.preventDefault(), $("#displayDeptBookingModal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
            $(document).on("click", ".deptbook-edit", function (t) {
                t.preventDefault(), $("#deptbookEditModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deptbook-confirm", function (t) {
                t.preventDefault(), $("#deptbookConfirmModal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function formatCurrency(value) {
            // Use locale to format with comma separators
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'PHP', // Replace with your desired currency code
                minimumFractionDigits: 2,
            }).format(value);
        }
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer/booking_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $("#requestID").val(e.customerRequest_id),
                        $("#bookVenueName").val(e.venue_name),
                        $("#bookEquipments").val(e.equipments),
                        $("#bookEventName").val(e.event_name),
                        $("#bookEventType").val(e.event_type),
                        $("#bookOrg").val(e.organization),
                        $("#description").val(e.description),
                        $("#bookEventStart").val(e.event_started),
                        $("#bookEventEnd").val(e.event_ended),
                        $("#bookTotal_payment").val(formatCurrency(e.totalPaymentFee)),
                        $("#display_event_name").text(e.event_name),
                        $("#display_event_type").text(e.event_type),
                        $("#display_organization").text(e.organization),
                        $("#display_discription").text(e.description),
                        $("#display_venue_name").text(e.venue_name),
                        $("#display_equipments").text(e.equipments),
                        $("#display_event_started").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_event_ended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                },
            });
        }
        $(document).on("click", ".customerBook-details", function (t) {
            t.preventDefault(), $("#displayCustomerBookingModal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
            $(document).on("click", ".customerBook-edit", function (t) {
                t.preventDefault(), $("#customerBookEditModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".booking-pay", function (t) {
                t.preventDefault(), $("#customerBookPaymentModal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer/booking_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $("#requestID").val(e.customerRequest_id),
                        $("#venueName").val(e.venue_name),
                        $("#equipments_").val(e.equipments),
                        $("#eventName").val(e.event_name),
                        $("#event_type").val(e.event_type),
                        $("#org").val(e.organization),
                        $("#description").val(e.description),
                        $("#event_started").val(e.event_started),
                        $("#event_ended").val(e.event_ended),
                        $("#total_payment").val(e.totalPaymentFee),
                        $("#display_event_name").text(e.event_name),
                        $("#display_event_type").text(e.event_type),
                        $("#display_organization").text(e.organization),
                        $("#display_discription").text(e.description),
                        $("#display_venue_name").text(e.venue_name),
                        $("#display_equipments").text(e.equipments),
                        $("#display_event_started").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true })),
                        $("#display_event_ended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                },
            });
        }
        $(document).on("click", ".booking-pay", function (t) {
            t.preventDefault(), $("#customerBookPayModal").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
            $(document).on("click", ".booking-pay", function (t) {
                t.preventDefault(), $("#customerBookPaymentModal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function formatCurrency(value) {
            // Use locale to format with comma separators
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'PHP', // Replace with your desired currency code
                minimumFractionDigits: 2,
            }).format(value);
        }
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer/transaction_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $(".booker_id").val(e.customer_id),
                        $(".request_id").val(e.customerRequest_id),
                        $("#display_referenceID").text(e.booking_id),
                        $("#display_transactionDate").text(new Date(e.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_customerID").text(e.customer_id),
                        $("#display_eventName").text(e.event_name),
                        $("#edit_eventName").val(e.event_name),
                        $("#display_customerName").text(e.first_name + " " + e.last_name),
                        $("#sender").text(e.first_name + " " + e.last_name),
                        $("#display_venue").text(e.venue_name),
                        $("#edit_venue").val(e.venue_name),
                        $("#display_venueDuration").text(e.event_duration),
                        $("#display_equipments").text(e.equipments),
                        $("#display_venueTotal").text(formatCurrency(e.venueTotal_fee)),
                        $("#display_equipmentTotal").text(formatCurrency(e.totalEquipmentFee)),
                        $("#display_booking_status").text(e.status.charAt(0).toUpperCase() + e.status.slice(1)),
                        $("#display_payment_status").text(e.paymentStatus.charAt(0).toUpperCase() + e.paymentStatus.slice(1)),
                        $("#display_payment_type").text("Cash"=== e.paymentType ? "Cash (Walk-in)":e.paymentType),
                        $("#display_event_started").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#display_event_ended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true }));
                        $("#edit_event_started").val(e.event_started),
                        $("#edit_event_ended").val(e.event_ended),
                        $(".edit_equipmentTotal").val(e.totalEquipmentFee),
                        $("#display_totalAmount").text(formatCurrency(e.totalPaymentFee));
                },
            });

        }
        
        function f(f){
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer/reference_number.php",
                data: { id: f },
                dataType: "json",
                success: function (f) {
                    $(".id").val(f.booking_id),
                        $("#reference_number").text(f.reference_number),
                        $("#refNumInput").val(f.reference_number);
                },
            });
        }
        $(document).on("click", ".showBookingDetails", function (t) {
            t.preventDefault(), $("#displayCustomerBookingSchedule").modal("show");
            var a = $(this).data("id");
            e(a);
            f(a);
        }),
            $(document).on("click", ".showPaidBtn", function (t) {
                t.preventDefault(), $("#CustomerPaidModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".UndoPaidBtn", function (t) {
                t.preventDefault(), $("#UndoGcashPaidModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".GcashConfirmBtn", function (t) {
                t.preventDefault(), $("#GcashConfirmModal").modal("show");
                var a = $(this).data("id");
                e(a);
                f(a);
            }),
            $(document).on("click", ".updateReferenceBtn", function (t) {
                t.preventDefault(), $("#updateReferenceModal").modal("show");
                var a = $(this).data("id");
                e(a);
                f(a);
            }),
            $(document).on("click", ".notifyCustomerBtn", function (t) {
                t.preventDefault(), $("#notifyCustomerModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".markFailedBtn", function (t) {
                t.preventDefault(), $("#markFailedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".UndoFailedBtn", function (t) {
                t.preventDefault(), $("#UndoFailedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).ready(function () {
                $("input[name='reason']:not('#other_reason')").change(function () {
                    $("#message").prop("disabled", true);
                    $("#message").val("");
                });
                $("#other_reason").change(function () {
                    if ($(this).is(":checked")) {
                        $("#message").prop("disabled", false);
                        $("#message").attr("placeholder", "Please specify the reason for Unverified.");
                    } else {
                        $("#message").prop("disabled", true);
                        $("#message").val("");
                    }
                });
            }), 
            $(document).ready(function () {
                $("input[name='reason2']:not('#other_reason2')").change(function () {
                    $("#message2").prop("disabled", true);
                    $("#message2").val("");
                });
                $("#other_reason2").change(function () {
                    if ($(this).is(":checked")) {
                        $("#message2").prop("disabled", false);
                        $("#message2").attr("placeholder", "Please specify the reason for Failure.");
                    } else {
                        $("#message2").prop("disabled", true);
                        $("#message2").val("");
                    }
                });
            }),             
            $(document).on("click", ".showDeleteBookingBtn", function (t) {
                t.preventDefault(), $("#CustomerDeleteBookingModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".showUnpaidBtn", function (t) {
                t.preventDefault(), $("#CustomerUnpaidModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".showCancelCustomerBtn", function (t) {
                t.preventDefault(), $("#CustomerBookingCancel").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".showCustomerScheduleBtn", function (t) {
                t.preventDefault(), $("#customerSchedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".editCustomerSchedulebtn", function (t) {
                t.preventDefault(), $("#editCustomerSched").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".showCustomerUnscheduleBtn", function (t) {
                t.preventDefault(), $("#customerUnSchedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/department/transaction_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $(".booker_id").val(e.department_id),
                        $(".request_id").val(e.deptRequest_id),
                        $("#display_referenceID").text(e.booking_id),
                        $("#display_transactionDate").text(new Date(e.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true })),
                        $("#display_departmentID").text(e.department_id),
                        $("#display_eventName").text(e.event_name),
                        $("#display_departmentName").text(e.first_name + " " + e.last_name),
                        $("#display_Dept").text(e.department_name),
                        $("#display_equipments").text(e.equipments),
                        $("#display_venue").text(e.venue_name),
                        $("#display_eventStart").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true })),
                        $("#display_eventEnd").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: true })),
                        $("#edit_event_started").val(e.event_started),
                        $("#edit_event_ended").val(e.event_ended),
                        $("#edit_venue").val(e.venue_name),
                        $("#edit_eventName").val(e.event_name),
                        $("#display_booking_status").text(e.status.charAt(0).toUpperCase() + e.status.slice(1));
                },
            });
        }
        $(document).on("click", ".showDeptBookingDetails", function (t) {
            t.preventDefault(), $("#displayDepartmentBookingSchedule").modal("show");
            var a = $(this).data("id");
            e(a);
        }),
            $(document).on("click", ".showScheduleBtn", function (t) {
                t.preventDefault(), $("#DepartmentSchedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".showDelDeptBookingBtn", function (t) {
                t.preventDefault(), $("#DepartmentDeleteBookingModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".showUnscheduleBtn", function (t) {
                t.preventDefault(), $("#DepartmentUnSchedModal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".editDeptSchedulebtn", function (t) {
                t.preventDefault(), $("#editDeptSched").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".showCancelDeptBtn", function (t) {
                t.preventDefault(), $("#DeptBookingCancel").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/department_type/department_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.dept_id), $("#dept-name").val(e.dept_name);
                },
            });
        }
        $(document).on("click", "#addDepartmentBtn", function () {
            $("#addDepartmentmodal").modal("show");
        }),
            $(document).on("click", ".editDepartmentbtn", function (t) {
                t.preventDefault(), $("#editDepartmentmodal").modal("show");
                var a = $(this).data("id");
                e(a);
            }),
            $(document).on("click", ".deleteDepartmentbtn", function (t) {
                t.preventDefault(), $("#deleteDepartmentmodal").modal("show");
                var a = $(this).data("id");
                e(a);
            });
    });


