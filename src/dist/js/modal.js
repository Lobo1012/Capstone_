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
            var n = $(this).data("id");
            e(n);
        }),
        $(document).on("click", "#admin-edit-btn", function (t) {
            t.preventDefault(), $("#admin-edit-modal").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
        $(document).on("click", "#admin-delete-btn", function (t) {
            t.preventDefault(), $("#admin-delete-confirm-modal").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
        $(document).on("click", ".admin", function (t) {
            t.preventDefault(), $("#admin").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
        $(document).on("click", ".adminChangePass", function (t) {
            t.preventDefault(), $("#adminChangePass").modal("show");
            var n = $(this).data("id");
            e(n);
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
            var n = $(this).data("id");
            e(n);
        }),
            $(document).on("click", ".customer_details", function (t) {
                t.preventDefault(), $("#displayCustomer").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deleteCustomer_acc", function (t) {
                t.preventDefault(), $("#deletemodal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", "#customer-profile-update-btn", function (e) {
                e.preventDefault(), $("#customer-confirm-update-modal").modal("show");
            }),
            $(document).on("click", ".customer", function (t) {
                t.preventDefault(), $("#customer").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".customerChangePass", function (t) {
                t.preventDefault(), $("#customerChangePass").modal("show");
                var n = $(this).data("id");
                e(n);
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
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".department_details", function (t) {
                t.preventDefault(), $("#displayDepartment").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".departmentApproveBtn", function (t) {
                t.preventDefault(), $("#departmentApprovedModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".departmentDisapproveBtn", function (t) {
                t.preventDefault(), $("#departmentDisapprovedModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deleteDepartment_acc", function (t) {
                t.preventDefault(), $("#deleteDeptmodal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".department", function (t) {
                t.preventDefault(), $("#department").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".departmentChangePass", function (t) {
                t.preventDefault(), $("#departmentChangePass").modal("show");
                var n = $(this).data("id");
                e(n);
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
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".approver_details", function (t) {
                t.preventDefault(), $("#displayApprover").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deleteApprover_acc", function (t) {
                t.preventDefault(), $("#deleteApprovermodal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".approver", function (t) {
                t.preventDefault(), $("#approver").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".approverChangePass", function (t) {
                t.preventDefault(), $("#approverChangePass").modal("show");
                var n = $(this).data("id");
                e(n);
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
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".cashier_details", function (t) {
                t.preventDefault(), $("#displayCashier").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deleteCashier_acc", function (t) {
                t.preventDefault(), $("#deleteCashiermodal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".cashier", function (t) {
                t.preventDefault(), $("#cashier").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".cashierChangePass", function (t) {
                t.preventDefault(), $("#cashierChangePass").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    }),//Booking Calculations
    $(function () {

        const startDateInput = document.getElementById("date-start");
        const endDateInput = document.getElementById("date-end");
        const totalDaysInput = document.getElementById("total_days");
        const durationSelect = $("#totalDuration");
        const venuePriceInput = $("#venue_price");
        const totalPriceInput = $("#total_price");
        const totalOccurence = document.getElementById("total_days");
        const startTimeInput = document.getElementById("start_time");
        const endTimeInput = document.getElementById("end_time");
        const totalDurationInput = document.getElementById("totalDuration");

        // Function to calculate the duration in hours
        function calculateDuration() {
        const totalDays = Number(totalOccurence.value);
        
        if (isNaN(totalDays) || totalDays <= 0 || startTimeInput.value === "" || endTimeInput.value === "") {
            totalDurationInput.value = "0";
            return;
        }
        const startTime = new Date(0, 0, 0, startTimeInput.value.slice(0, 2), startTimeInput.value.slice(3));
        const endTime = new Date(0, 0, 0, endTimeInput.value.slice(0, 2), endTimeInput.value.slice(3));

        // Calculate time difference in milliseconds
        const timeDiff = endTime - startTime;
        const hoursDiff = timeDiff / (1000 * 3600);

        if (endTime < startTime) {
            totalDurationInput.value = "End time cannot be before start time";
            return;
        }

        if (hoursDiff < 1) {
            totalDurationInput.value = "Minimum duration is 1 hour only";
            return;
        }

        const durationInHours = (endTime.getTime() - startTime.getTime()) / (1000 * 60 * 60);
        const totalDuration = totalDays * durationInHours;

        totalDurationInput.value = totalDuration.toFixed(2); // Display duration with 2 decimal places
        }
        

        function updateTotalPrice() {
            const durationHours = parseFloat(durationSelect.val());
            const venuePrice = parseFloat(venuePriceInput.val());

          const totalPrice = durationHours * venuePrice;
          // Check for NaN and set to 0 if necessary
            totalPriceInput.val(isNaN(totalPrice) ? 0.00 : totalPrice.toFixed(2));
        }

        function calculateDays() {
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(endDateInput.value);
    
            // Handle potential errors
            if (isNaN(startDate.getTime()) || isNaN(endDate.getTime())) {
                totalDaysInput.value = "0";
                return;
            }
    
            // Ensure end date is not before start date
            if (endDate < startDate) {
                totalDaysInput.value = "End date cannot be before start date";
                return;
            }
    
            const differenceInMilliseconds = endDate.getTime() - startDate.getTime();
            const differenceInDays = Math.ceil(differenceInMilliseconds / (1000 * 3600 * 24)); // Round up to whole days
            totalDaysInput.value = differenceInDays + 1; // Include both start and end dates
        }
        
        // Add event listeners to update the duration when inputs change
        totalOccurence.addEventListener("change", calculateDuration);
        startTimeInput.addEventListener("change", calculateDuration);
        endTimeInput.addEventListener("change", calculateDuration);

        startDateInput.addEventListener("input", calculateDays); // Use input event for real-time updates
        endDateInput.addEventListener("input", calculateDays);
        startDateInput.addEventListener("input", calculateDuration); // Use input event for real-time updates
        endDateInput.addEventListener("input", calculateDuration);

        // When duration or venue price changes
        durationSelect.change(updateTotalPrice);
        venuePriceInput.change(updateTotalPrice);
        totalOccurence.addEventListener("change", updateTotalPrice);
        startTimeInput.addEventListener("change", updateTotalPrice);
        endTimeInput.addEventListener("change", updateTotalPrice);
        

        // Call it once initially
        updateTotalPrice();
        // Set initial duration on page load
        calculateDuration();
        // Initial calculation
        calculateDays();
        
        $("#request_venue").change(function () {
            const e = $("#request_venue option:selected"),
                t = e.attr("data-price");
            $("#venue_price").val(t);
            // Call it once initially
            updateTotalPrice();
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
            let n = 0;
            for (const e of t) {
                const t = parseInt($('#equipments option[value="' + e + '"]').data("price"));
                n += t;
            }
            $("#equip_price").val(n);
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
                            $("#venueAddress").val(e.location),
                            $("#venuePhone").val(e.contact),
                            $("#venuePrice").val(e.price),
                            $("#venueCapacity").val(e.capacity),
                            $("#venueArea").val(e.area),
                            $("#venueAmenities").val(e.amenities),
                            $("#venueRestrictions").val(e.restrictions),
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
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deleteVenuebtn", function (t) {
                t.preventDefault(), $("#deleteVenuemodal").modal("show");
                var n = $(this).data("id");
                e(n);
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
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deleteEvent_typebtn", function (t) {
                t.preventDefault(), $("#deleteEvent_typemodal").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    }),
    $(function () {
        function e(e) {
            return new Intl.NumberFormat("en-US", { style: "currency", currency: "PHP", minimumFractionDigits: 2 }).format(e);
        }
        function t(t) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/equipments/equipments_row.php",
                data: { id: t },
                dataType: "json",
                success: function (t) {
                    $(".id").val(t.equipment_id),
                        $("#name_").val(t.name),
                        $("#price_").val(t.price),
                        $("#equipment_id_").text(t.equipment_id),
                        $("#equipment_name_").text(t.name),
                        $("#equipment_price_").text(e(t.price)),
                        $("#display_equipment_name").text(t.name);
                },
            });
        }
        $(document).on("click", "#addEquipmentBtn", function () {
            $("#addEquipment_modal").modal("show");
        }),
            $(document).on("click", ".editEquipmentbtn", function (e) {
                e.preventDefault(), $("#editEquipment_modal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".deleteEquipmentbtn", function (e) {
                e.preventDefault(), $("#deleteEquipment_modal").modal("show");
                var n = $(this).data("id");
                t(n);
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
                        $("#custDelete_id").val(e.customer_id),
                        $("#display_organization").text(e.organization),
                        $("#display_eventname").text(e.event_name),
                        $("#display_venue").text(e.venue_name),
                        $("#display_description").text(e.description),
                        $("#display_requestedby").text(e.first_name),
                        $("#display_trequested").text(new Date(e.time_requested).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tapproved").text(e.time_approved ? new Date(e.time_approved).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_trejected").text(e.time_rejected ? new Date(e.time_rejected).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_tstarted").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_equipments").text(e.equipments),
                        $("#display_approver").text(e.approver_id);
                },
            });
        }
        $(document).on("click", ".CustomerApproveBtn", function (t) {
            t.preventDefault(), $("#CustomerApproveModal").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
            $(document).on("click", ".CustomerDisapproveBtn", function (t) {
                t.preventDefault(), $("#CustomerDisapproveModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".showDeleteRequestBtn", function (t) {
                t.preventDefault(), $("#CustomerDeleteRequestModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".customer_details", function (t) {
                t.preventDefault(), $("#displayCustomerApproval").modal("show");
                var n = $(this).data("id");
                e(n);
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
                        $(".reqDelete").val(e.request_id),
                        $(".dept").val(e.department_id),
                        $("#display_organization").text(e.organization),
                        $("#display_eventname").text(e.event_name),
                        $("#display_venue").text(e.venue_name),
                        $("#display_description").text(e.description),
                        $("#display_requestedby").text(e.first_name),
                        $("#display_trequested").text(new Date(e.time_requested).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tapproved").text(e.time_approved ? new Date(e.time_approved).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_trejected").text(e.time_rejected ? new Date(e.time_rejected).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_tstarted").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_equipments").text(e.equipments),
                        $("#display_approver").text(e.approver_id);
                },
            });
        }
        $(document).on("click", ".DepartmentApproveBtn", function (t) {
            t.preventDefault(), $("#DepartmentApproveModal").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
            $(document).on("click", ".DepartmentDisapproveBtn", function (t) {
                t.preventDefault(), $("#DepartmentDisapproveModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".showDeleteDeptRequestBtn", function (t) {
                t.preventDefault(), $("#DeptDeleteRequestModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".department_details", function (t) {
                t.preventDefault(), $("#displayDepartmentApproval").modal("show");
                var n = $(this).data("id");
                e(n);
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
                        $(".bookingReference").text(t.book_ref_number),
                        $("#display_event_type").text(e.event_type),
                        $("#display_organization").text(e.organization),
                        $("#display_discription").text(e.description),
                        $("#display_venue_name").text(e.venue_name),
                        $("#display_event_started").text(new Date(e.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_event_ended").text(new Date(e.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_booked_by").text(e.bookedBy),
                        $("#display_role").text(e.role);
                },
            });
        }
        $(document).on("click", ".booking-details", function (t) {
            t.preventDefault(), $("#displayBookingModal").modal("show");
            var n = $(this).data("id");
            console.log(n), e(n);
        }),
            $(document).on("click", ".booking-delete", function (t) {
                t.preventDefault(), $("#deleteBookingModal").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    }),
    $(function () {
        function e(e) {
            return new Intl.NumberFormat("en-US", { style: "currency", currency: "PHP", minimumFractionDigits: 2 }).format(e);
        }
        function t(t) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/transaction_row.php",
                data: { id: t },
                dataType: "json",
                success: function (t) {
                    $(".id").val(t.booking_id),
                        $("#display_referenceID").text(t.book_ref_number),
                        $("#display_transactionDate").text(new Date(t.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_customerID").text(t.customer_id),
                        $(".bookingReference").text(t.book_ref_number),
                        $("#display_eventName").text(t.event_name),
                        $("#display_venue").text(t.venue_name),
                        $("#display_venueDuration").text(t.event_duration),
                        $("#display_equipments").text(t.equipments),
                        $("#display_venueTotal").text(e(t.venueTotal_fee)),
                        $("#display_equipmentTotal").text(e(t.totalEquipmentFee)),
                        $("#display_status").text(t.paymentStatus.charAt(0).toUpperCase() + t.paymentStatus.slice(1)),
                        $("#display_Type").text(t.paymentType),
                        $(".totalPayment").text(e(t.totalPaymentFee)),
                        $("#display_totalAmount").text(e(t.totalPaymentFee));
                },
            });
        }
        function n(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/reference_number.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id), $("#displayRefNumber").text(e.reference_number ? e.reference_number : "N/A");
                },
            });
        }
        $(document).on("click", ".transaction", function (e) {
            e.preventDefault(), $("#displayTransaction").modal("show");
            var a = $(this).data("id");
            t(a), n(a);
        });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/department_booking/booking_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $("#venueName").val(e.venue_name),
                        $("#venueNameConfirm").val(e.venue_name),
                        $("#eventName").val(e.event_name),
                        $("#eventNameConfirm").val(e.event_name),
                        $("#deptReferenceNumber").text(e.book_ref_number),
                        $("#event_type").val(e.event_type),
                        $("#org").val(e.organization),
                        $("#description").val(e.description),
                        $("#event_started").val(e.start_date),
                        $("#event_ended").val(e.end_date),
                        $("#eventNamedisplay").text(e.event_name),
                        $("#eventTypedisplay").text(e.event_type),
                        $("#eventOrgdisplay").text(e.organization),
                        $("#eventDescdisplay").text(e.description),
                        $("#eventVenuedisplay").text(e.venue_name),
                        $("#eventStatusdisplay").text(e.status),
                        $("#eventDurationdisplay").text(e.event_duration),
                        $("#eventStartDate").text(e.sdate),
                        $("#eventEndDate").text(e.edate),
                        $("#eventTime").text(e.time);
                },
            });
        }
        $(document).on("click", ".deptbook-details", function (t) {
            t.preventDefault(), $("#displayDeptBookingModal").modal("show");
            var n = $(this).data("id");
            console.log(n);
            e(n);
        }),
            $(document).on("click", ".deptbook-edit", function (t) {
                t.preventDefault(), $("#deptbookEditModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deptbook-confirm", function (t) {
                t.preventDefault(), $("#deptbookConfirmModal").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    }),
    $(function () {
        function e(e) {
            return new Intl.NumberFormat("en-US", { style: "currency", currency: "PHP", minimumFractionDigits: 2 }).format(e);
        }
        function t(t) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/booking_row.php",
                data: { id: t },
                dataType: "json",
                success: function (t) {
                    $(".id").val(t.booking_id),
                        $("#bookVenueName").val(t.venue_name),
                        $("#bookEquipments").val(t.equipments),
                        $("#bookEventName").val(t.event_name),
                        $("#bookEventType").val(t.event_type),
                        $("#bookOrg").val(t.organization),
                        $("#description").val(t.description),
                        $("#bookEventStart").val(t.start_date),
                        $("#bookEventEnd").val(t.end_date),
                        $("#bookTotal_payment").val(t.totalPaymentFee),
                        $(".bookingReference").text(t.book_ref_number),
                        $("#display_event_name").text(t.event_name),
                        $("#display_event_type").text(t.event_type),
                        $("#display_organization").text(t.organization),
                        $("#display_discription").text(t.description),
                        $("#display_venue_name").text(t.venue_name),
                        $(".totalPayment").text((t.totalPaymentFee)),
                        $("#display_event_started").text(new Date(t.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_event_ended").text(new Date(t.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }));
                },
            });
        }
        $(document).on("click", ".customerBook-details", function (e) {
            e.preventDefault(), $("#displayCustomerBookingModal").modal("show");
            var n = $(this).data("id");
            t(n);
        }),
            $(document).on("click", ".customerBook-edit", function (e) {
                e.preventDefault(), $("#customerBookEditModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".booking-pay", function (e) {
                e.preventDefault(), $("#customerBookPaymentModal").modal("show");
                var n = $(this).data("id");
                t(n);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/transaction_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $("#venueName").val(e.venue_name),
                        $("#equipments_").val(e.equipments),
                        $("#eventName").val(e.event_name),
                        $(".bookingReference").text(t.book_ref_number),
                        $("#event_type").val(e.event_type),
                        $("#org").val(e.organization),
                        $("#description").val(e.description),
                        $("#event_started").val(e.start_date),
                        $("#event_ended").val(e.end_date),
                        $("#total_payment").val(e.totalPaymentFee),
                        $("#display_event_name").text(e.event_name),
                        $("#display_event_type").text(e.event_type),
                        $("#display_organization").text(e.organization),
                        $("#display_discription").text(e.description),
                        $("#display_venue_name").text(e.venue_name),
                        $(".totalPayment").text((t.totalPaymentFee)),
                        $("#display_time").text(t.time),
                        $("#display_event_started").text(new Date(e.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_event_ended").text(new Date(e.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }));
                },
            });
        }
        $(document).on("click", ".booking-pay", function (t) {
            t.preventDefault(), $("#customerBookPayModal").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
            $(document).on("click", ".booking-pay", function (t) {
                t.preventDefault(), $("#customerBookPaymentModal").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    }),
    $(function () {
        function e(e) {
            return new Intl.NumberFormat("en-US", { style: "currency", currency: "PHP", minimumFractionDigits: 2 }).format(e);
        }
        function t(t) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/transaction_row.php",
                data: { id: t },
                dataType: "json",
                success: function (t) {
                    $(".id").val(t.booking_id),
                        $(".booker_id").val(t.customer_id),
                        $(".book_id").val(t.booking_id),
                        $("#display_referenceID").text(t.book_ref_number),
                        $(".bookingReference").text(t.book_ref_number),
                        $("#display_transactionDate").text(new Date(t.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_paymentDate").text(new Date(t.payment_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_customerID").text(t.customer_id),
                        $("#display_eventName").text(t.event_name),
                        $("#edit_eventName").val(t.event_name),
                        $("#display_customerName").text(t.first_name + " " + t.last_name),
                        $(".customerName").text(t.first_name + " " + t.last_name),
                        $("#sender").text(t.first_name + " " + t.last_name),
                        $("#display_venue").text(t.venue_name),
                        $("#edit_venue").val(t.venue_name),
                        $("#display_venueDuration").text(t.event_duration),
                        $("#display_time").text(t.time),
                        $("#display_venueTotal").text(e(t.venueTotal_fee)),
                        $("#display_equipmentTotal").text(e(t.totalEquipmentFee)),
                        $("#display_booking_status").text(t.status.charAt(0).toUpperCase() + t.status.slice(1)),
                        $("#display_payment_status").text(t.paymentStatus.charAt(0).toUpperCase() + t.paymentStatus.slice(1)),
                        $("#display_payment_type").text("Cash" === t.paymentType ? "Cash (Walk-in)" : t.paymentType),
                        $(".payment_type").text("Cash" === t.paymentType ? "Cash (Walk-in)" : t.paymentType),
                        $("#display_event_started").text(new Date(t.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric"})),
                        $("#display_event_ended").text(new Date(t.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric"})),
                        $("#date-start").val(t.start_date),
                        $("#date-end").val(t.end_date),
                        $("#start_time").val(t.start_time),
                        $("#end_time").val(t.end_time),
                        $(".totalPayment").text(e(t.totalPaymentFee)),
                        $("#totalDuration").value(t.event_duration),
                        $("#venue_price").value(t.price),
                        $("#display_totalAmount").text(e(t.totalPaymentFee));
                },
            });
        }
        function n(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/reference_number.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $("#reference_number").text(e.reference_number),
                        $("#refNumInput").val(e.reference_number),
                        $(".screenshot").html('<img src="../../src/uploads/g-screenshot/' + e.screenshot + '" alt="GCash Payment Screenshot" class="img-fluid mt-1 rounded-lg">');
                },
            });
        }
        $(document).on("click", ".showBookingDetails", function (e) {
            e.preventDefault(), $("#displayCustomerBookingSchedule").modal("show");
            var a = $(this).data("id");
            t(a), n(a);
        }),
            $(document).on("click", ".showPaidBtn", function (e) {
                e.preventDefault(), $("#CustomerPaidModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".UndoPaidBtn", function (e) {
                e.preventDefault(), $("#UndoGcashPaidModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".GcashConfirmBtn", function (e) {
                e.preventDefault(), $("#GcashConfirmModal").modal("show");
                var a = $(this).data("id");
                t(a), n(a);
            }),
            $(document).on("click", ".updateReferenceBtn", function (e) {
                e.preventDefault(), $("#updateReferenceModal").modal("show");
                var a = $(this).data("id");
                t(a), n(a);
            }),
            $(document).on("click", ".notifyCustomerBtn", function (e) {
                e.preventDefault(), $("#notifyCustomerModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".markFailedBtn", function (e) {
                e.preventDefault(), $("#markFailedModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".UndoFailedBtn", function (e) {
                e.preventDefault(), $("#UndoFailedModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).ready(function () {
                $("input[name='reason']:not('#other_reason')").change(function () {
                    $("#message").prop("disabled", !0), $("#message").val("");
                }),
                    $("#other_reason").change(function () {
                        $(this).is(":checked") ? ($("#message").prop("disabled", !1), $("#message").attr("placeholder", "Please specify the reason for Unverified.")) : ($("#message").prop("disabled", !0), $("#message").val(""));
                    });
            }),
            $(document).ready(function () {
                $("input[name='reason2']:not('#other_reason2')").change(function () {
                    $("#message2").prop("disabled", !0), $("#message2").val("");
                }),
                    $("#other_reason2").change(function () {
                        $(this).is(":checked") ? ($("#message2").prop("disabled", !1), $("#message2").attr("placeholder", "Please specify the reason for Failure.")) : ($("#message2").prop("disabled", !0), $("#message2").val(""));
                    });
            }),
            $(document).on("click", ".showDeleteBookingBtn", function (e) {
                e.preventDefault(), $("#CustomerDeleteBookingModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".showUnpaidBtn", function (e) {
                e.preventDefault(), $("#CustomerUnpaidModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".showCancelCustomerBtn", function (e) {
                e.preventDefault(), $("#CustomerBookingCancel").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".reasonCancelationBtn", function (e) {
                e.preventDefault(), $("#reasonCancelationModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".showCustomerScheduleBtn", function (e) {
                e.preventDefault(), $("#customerSchedModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".editCustomerSchedulebtn", function (e) {
                e.preventDefault(), $("#editCustomerSched").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".changePaymentMethod", function (e) {
                e.preventDefault(), $("#changePaymentMethodModal").modal("show");
                var n = $(this).data("id");
                t(n);
            }),
            $(document).on("click", ".showCustomerUnscheduleBtn", function (e) {
                e.preventDefault(), $("#customerUnSchedModal").modal("show");
                var n = $(this).data("id");
                t(n);
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/department_booking/transaction_row.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.booking_id),
                        $(".booker_id").val(e.department_id),
                        $(".book_id").val(e.booking_id),
                        $("#display_referenceID").text(e.book_ref_number),
                        $(".bookingReference").text(e.book_ref_number),
                        $("#display_transactionDate").text(new Date(e.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_departmentID").text(e.department_id),
                        $("#display_eventName").text(e.event_name),
                        $("#display_departmentName").text(e.first_name + " " + e.last_name),
                        $(".deptbooker").text(e.first_name + " " + e.last_name),
                        $("#display_Dept").text(e.department_name),
                        $(".dept").text(e.department_name),
                        $("#display_venue").text(e.venue_name),
                        $(".startDate").text(new Date(e.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric"})),
                        $(".endDate").text(new Date(e.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric"})),
                        $("#date-start").val(e.start_date),
                        $("#date-end").val(e.end_date),
                        $("#display_time").text(e.time),
                        $("#display_sdate").text(e.sdate),
                        $("#display_edate").text(e.edate),
                        $("#display_duration").text(e.event_duration),
                        $("#start_time").val(e.start_time),
                        $("#end_time").val(e.end_time),
                        $("#edit_venue").val(e.venue_name),
                        $("#edit_eventName").val(e.event_name),
                        $("#display_booking_status").text(e.status.charAt(0).toUpperCase() + e.status.slice(1));
                },
            });
        }
        $(document).on("click", ".showDeptBookingDetails", function (t) {
            t.preventDefault(), $("#displayDepartmentBookingSchedule").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
            $(document).on("click", ".showScheduleBtn", function (t) {
                t.preventDefault(), $("#DepartmentSchedModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".showDelDeptBookingBtn", function (t) {
                t.preventDefault(), $("#DepartmentDeleteBookingModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".showUnscheduleBtn", function (t) {
                t.preventDefault(), $("#DepartmentUnSchedModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".editDeptSchedulebtn", function (t) {
                t.preventDefault(), $("#editDeptSched").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".showCancelDeptBtn", function (t) {
                t.preventDefault(), $("#DeptBookingCancel").modal("show");
                var n = $(this).data("id");
                e(n);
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
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".deleteDepartmentbtn", function (t) {
                t.preventDefault(), $("#deleteDepartmentmodal").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    }),
    $(function () {
        $(document).on("click", ".backupBtn", function () {
            $("#backupmodal").modal("show");
        });
    }),
    $(function () {
        $(document).on("click", ".paymentInfoBtn", function () {
            $("#paymentInfomodal").modal("show");
        });
    }),
    $(function () {
        $(document).on("click", ".paymentInfoCashierBtn", function () {
            $("#paymentInfoCashiermodal").modal("show");
        });
    }),
    $(function () {
        $(document).on("click", ".officialsBtn", function () {
            $("#officialsmodal").modal("show");
        }),
        $(document).on("click", ".termsAndCondition", function (e) {
            e.preventDefault(); // Prevent default link behavior
            $("#termsAndConditionsModal").modal("show"); // Show the modal
        }),
        
            $(document).ready(function () {
                $(".paymentMethods").click(function () {
                    $("#paymentMethodsInfoModal").modal("show");
                });
            });
    }),
    $(function () {
        function e(e) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/school_events/transaction.php",
                data: { id: e },
                dataType: "json",
                success: function (e) {
                    $(".id").val(e.school_event_id),
                        $(".book_id").val(e.school_event_id),
                        $("#display_referenceID").text(e.book_ref_number),
                        $(".bookingReference").text(e.book_ref_number),
                        $("#display_transactionDate").text(new Date(e.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_eventName").text(e.event_name),
                        $("#display_venue").text(e.venue_name),
                        $(".startDate").text(new Date(e.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric"})),
                        $(".endDate").text(new Date(e.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric"})),
                        $("#date-start").val(e.start_date),
                        $("#date-end").val(e.end_date),
                        $("#display_time").text(e.time),
                        $("#display_sdate").text(e.sdate),
                        $("#display_edate").text(e.edate),
                        $("#display_duration").text(e.event_duration),
                        $("#start_time").val(e.start_time),
                        $("#end_time").val(e.end_time),
                        $("#edit_venue").val(e.venue_name),
                        $("#edit_eventName").val(e.event_name),
                        $("#display_booking_status").text(e.status.charAt(0).toUpperCase() + e.status.slice(1));
                },
            });
        }
        $(document).on("click", ".showSchoolBookingDetails", function (t) {
            t.preventDefault(), $("#displaySchoolEventSchedule").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
            $(document).on("click", ".showDelSchoolBookingBtn", function (t) {
                t.preventDefault(), $("#DeleteSchoolEventModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".showDel2SchoolBookingBtn", function (t) {
                t.preventDefault(), $("#Delete2SchoolEventModal").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".editSchoolSchedulebtn", function (t) {
                t.preventDefault(), $("#editSchoolSched").modal("show");
                var n = $(this).data("id");
                e(n);
            }),
            $(document).on("click", ".showCancelSchoolBtn", function (t) {
                t.preventDefault(), $("#CancellSchoolEvent").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    }),
    $(function () {

            function checkUnpaidBookings() {
                fetch('../components/core/admin/booking/customer_booking/automatic_cancellation.php') // Replace with the path to your PHP file
                .then(response => response.text())
                .then(responseText => {
                    console.log("Cancellation check response:", responseText); // Log any server-side messages
                })
                .catch(error => {
                    console.error("Error checking unpaid bookings:", error);
                });
            }
            
            setInterval(checkUnpaidBookings, 1000);
    }),
    $(function () {

        function updateEndedSchedule() {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "../components/core/admin/booking/ended_events.php"); // Replace with the path to your PHP file
            xhr.onload = () => {
                if (xhr.status === 200) {
                    // console.log("Schedule updated successfully!");
                } else {
                    console.error("Failed to update schedule:", xhr.statusText);
                }
                };
                xhr.send();
            }
    
        function updateOngoingSchedule() {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "../components/core/admin/booking/ongoing_events.php"); // Replace with the path to your PHP file
            xhr.onload = () => {
                if (xhr.status === 200) {
                    // console.log("Schedule updated successfully!");
                } else {
                    console.error("Failed to update schedule:", xhr.statusText);
                }
                };
                xhr.send();
            }
            
            setInterval(updateEndedSchedule, 1000); 
            setInterval(updateOngoingSchedule, 1000); 
    });


// Qr Code modal //
$(function () {
    $(document).on("click", ".showQrcodeCustomer", function (t) {
        t.preventDefault(), $("#showQrcodeModalCustomer").modal("show");
        var n = $(this).data("id");
        e(n);
    }),
    $(document).on("click", ".showQrcodeDepartment", function (t) {
        t.preventDefault(), $("#showQrcodeModalDepartment").modal("show");
        var n = $(this).data("id");
        e(n);
    });
})