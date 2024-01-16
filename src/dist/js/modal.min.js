$(function () {
    function a(a) {
        $.ajax({
            type: "POST",
            url: "../components/core/admin/admin/admin_row.php",
            data: { id: a },
            dataType: "json",
            success: function (a) {
                $(".id").val(a.admin_id),
                    $("#username-detail").text(a.username),
                    $("#email-detail").text(a.email),
                    $("#phone-detail").text(a.phone),
                    $("#role-detail").text(a.role),
                    $("#status-detail").text(a.status),
                    $("#username-edit").val(a.username),
                    $("#email-edit").val(a.email),
                    $("#phone-edit").val(a.phone),
                    $("#username-delete").text(a.username),
                    $("#username-profile").val(a.username),
                    $("#email-profile").val(a.email),
                    $("#phone-profile").val(a.phone),
                    $("#photo-profile").val(a.photo),
                    $("#id-profile-detail").text(a.admin_id),
                    $("#id-account-display").text(a.admin_id);
            },
        });
    }
    $(document).on("click", "#add-admin-btn", function (a) {
        a.preventDefault(), $("#admin-register-modal").modal("show");
    }),
        $(document).on("click", "#admin-details-btn", function (n) {
            n.preventDefault(), $("#admin-details-modal").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
        $(document).on("click", "#admin-edit-btn", function (n) {
            n.preventDefault(), $("#admin-edit-modal").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
        $(document).on("click", "#admin-delete-btn", function (n) {
            n.preventDefault(), $("#admin-delete-confirm-modal").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
        $(document).on("click", ".admin", function (n) {
            n.preventDefault(), $("#admin").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
        $(document).on("click", ".adminChangePass", function (n) {
            n.preventDefault(), $("#adminChangePass").modal("show");
            var o = $(this).data("id");
            a(o);
        });
}),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/customer/customer_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.customer_id),
                        $("#fname").val(a.first_name),
                        $("#lname").val(a.last_name),
                        $("#email").val(a.email),
                        $("#phone").val(a.phone),
                        $("#address").val(a.address),
                        $("#image").val(a.profile),
                        $("#role").val(a.role),
                        $("#status").val(a.status),
                        $("#display_fname_").text(a.first_name),
                        $("#display_lname_").text(a.last_name),
                        $("#display_fname").text(a.first_name),
                        $("#display_lname").text(a.last_name),
                        $("#display_email").text(a.email),
                        $("#display_contact").text(a.phone),
                        $("#display_address").text(a.address),
                        $("#display_image").text(a.profile),
                        $("#display_role").text(a.role),
                        $("#display_status").text(a.status),
                        $("#firstname-profile").val(a.first_name),
                        $("#lastname-profile").val(a.last_name),
                        $("#email-profile").val(a.email),
                        $("#phone-profile").val(a.phone),
                        $("#address-profile").val(a.address);
                },
            });
        }
        $(document).on("click", ".editCustomerbtn", function (n) {
            n.preventDefault(), $("#editCustomer").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
            $(document).on("click", ".customer_details", function (n) {
                n.preventDefault(), $("#displayCustomer").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteCustomer_acc", function (n) {
                n.preventDefault(), $("#deletemodal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", "#customer-profile-update-btn", function (a) {
                a.preventDefault(), $("#customer-confirm-update-modal").modal("show");
            }),
            $(document).on("click", ".customer", function (n) {
                n.preventDefault(), $("#customer").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".customerChangePass", function (n) {
                n.preventDefault(), $("#customerChangePass").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/department/department_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.department_id),
                        $("#fname").val(a.first_name),
                        $("#lname").val(a.last_name),
                        $("#email").val(a.email),
                        $("#phone").val(a.phone),
                        $("#dept_name").val(a.department_name),
                        $("#_email_").val(a.email),
                        $("#_phone_").val(a.phone),
                        $("#_dept_name_").val(a.department_name),
                        $("#image").val(a.profile),
                        $("#role").val(a.role),
                        $("#status").val(a.status),
                        $("#display_fname").text(a.first_name),
                        $("#display_lname").text(a.last_name),
                        $("#display_fname_").text(a.first_name),
                        $("#display_lname_").text(a.last_name),
                        $("#display_email").text(a.email),
                        $("#display_contact").text(a.phone),
                        $("#display_deptname").text(a.department_name),
                        $("#display_image").text(a.profile),
                        $("#display_role").text(a.role),
                        $("#display_status").text(a.status),
                        $("#firstname-profile").val(a.first_name),
                        $("#lastname-profile").val(a.last_name),
                        $("#email-profile").val(a.email),
                        $("#phone-profile").val(a.phone),
                        $("#department-profile").val(a.department_name);
                },
            });
        }
        $(document).on("click", ".addDepartmentbtn", function (a) {
            a.preventDefault(), $("#addDepartment").modal("show");
        }),
            $(document).on("click", ".editDepartmentbtn", function (n) {
                n.preventDefault(), $("#editDepartment").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".department_details", function (n) {
                n.preventDefault(), $("#displayDepartment").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".departmentApproveBtn", function (n) {
                n.preventDefault(), $("#departmentApprovedModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".departmentDisapproveBtn", function (n) {
                n.preventDefault(), $("#departmentDisapprovedModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteDepartment_acc", function (n) {
                n.preventDefault(), $("#deleteDeptmodal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".department", function (n) {
                n.preventDefault(), $("#department").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".departmentChangePass", function (n) {
                n.preventDefault(), $("#departmentChangePass").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/approvers/approver_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.approver_id),
                        $("#fname").val(a.first_name),
                        $("#lname").val(a.last_name),
                        $("#email").val(a.email),
                        $("#phone").val(a.phone),
                        $("#_email_").val(a.email),
                        $("#_phone_").val(a.phone),
                        $("#image").val(a.profile),
                        $("#role").val(a.role),
                        $("#status").val(a.status),
                        $("#display_fname").text(a.first_name),
                        $("#display_lname").text(a.last_name),
                        $("#display_fname_").text(a.first_name),
                        $("#display_lname_").text(a.last_name),
                        $("#display_email").text(a.email),
                        $("#display_contact").text(a.phone),
                        $("#display_image").text(a.profile),
                        $("#display_role").text(a.role),
                        $("#display_status").text(a.status),
                        $("#firstname-profile").val(a.first_name),
                        $("#lastname-profile").val(a.last_name),
                        $("#email-profile").val(a.email),
                        $("#phone-profile").val(a.phone);
                },
            });
        }
        $(document).on("click", ".addApproverbtn", function (a) {
            a.preventDefault(), $("#addApprover").modal("show");
        }),
            $(document).on("click", ".editApproverbtn", function (n) {
                n.preventDefault(), $("#editApprover").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".approver_details", function (n) {
                n.preventDefault(), $("#displayApprover").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteApprover_acc", function (n) {
                n.preventDefault(), $("#deleteApprovermodal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".approver", function (n) {
                n.preventDefault(), $("#approver").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".approverChangePass", function (n) {
                n.preventDefault(), $("#approverChangePass").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/cashier/cashier_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.cashier_id),
                        $("#fname").val(a.first_name),
                        $("#lname").val(a.last_name),
                        $("#email").val(a.email),
                        $("#phone").val(a.phone),
                        $("#_email_").val(a.email),
                        $("#_phone_").val(a.phone),
                        $("#image").val(a.profile),
                        $("#role").val(a.role),
                        $("#status").val(a.status),
                        $("#display_fname").text(a.first_name),
                        $("#display_lname").text(a.last_name),
                        $("#display_fname_").text(a.first_name),
                        $("#display_lname_").text(a.last_name),
                        $("#display_email").text(a.email),
                        $("#display_contact").text(a.phone),
                        $("#display_image").text(a.profile),
                        $("#display_role").text(a.role),
                        $("#display_status").text(a.status),
                        $("#firstname-profile").val(a.first_name),
                        $("#lastname-profile").val(a.last_name),
                        $("#email-profile").val(a.email),
                        $("#phone-profile").val(a.phone);
                },
            });
        }
        $(document).on("click", ".addCashierbtn", function (a) {
            a.preventDefault(), $("#addCashier").modal("show");
        }),
            $(document).on("click", ".editCashierbtn", function (n) {
                n.preventDefault(), $("#editCashier").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".cashier_details", function (n) {
                n.preventDefault(), $("#displayCashier").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteCashier_acc", function (n) {
                n.preventDefault(), $("#deleteCashiermodal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".cashier", function (n) {
                n.preventDefault(), $("#cashier").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".cashierChangePass", function (n) {
                n.preventDefault(), $("#cashierChangePass").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a() {
            let a = Number(m.value);
            if (isNaN(a) || a <= 0 || "" === u.value || "" === p.value) return void (v.value = "0");
            let n = new Date(0, 0, 0, u.value.slice(0, 2), u.value.slice(3)),
                o = new Date(0, 0, 0, p.value.slice(0, 2), p.value.slice(3));
            if (o < n) return void (v.value = "End time cannot be before start time");
            if ((o - n) / 36e5 < 1) return void (v.value = "Minimum duration is 1 hour only");
            let i = (o.getTime() - n.getTime()) / 36e5;
            v.value = (a * i).toFixed(2);
        }
        function n() {
            let a = parseFloat(l.val()),
                n = parseFloat(s.val()),
                o = a * n;
            c.val(isNaN(o) ? 0 : o.toFixed(2));
        }
        function o() {
            let a = new Date(i.value),
                n = new Date(d.value);
            if (isNaN(a.getTime()) || isNaN(n.getTime())) return void (r.value = "0");
            if (n < a) return void (r.value = "End date cannot be before start date");
            let o = n.getTime() - a.getTime();
            r.value = Math.ceil(o / 864e5) + 1;
        }
        let i = document.getElementById("date-start"),
            d = document.getElementById("date-end"),
            r = document.getElementById("total_days"),
            l = $("#totalDuration"),
            s = $("#venue_price"),
            c = $("#total_price"),
            m = document.getElementById("total_days"),
            u = document.getElementById("start_time"),
            p = document.getElementById("end_time"),
            v = document.getElementById("totalDuration");
        m.addEventListener("change", a),
            u.addEventListener("change", a),
            p.addEventListener("change", a),
            i.addEventListener("input", o),
            d.addEventListener("input", o),
            i.addEventListener("input", a),
            d.addEventListener("input", a),
            l.change(n),
            s.change(n),
            m.addEventListener("change", n),
            u.addEventListener("change", n),
            p.addEventListener("change", n),
            n(),
            a(),
            o(),
            $("#request_venue").change(function () {
                let a = $("#request_venue option:selected"),
                    o = a.attr("data-price");
                let venueCapacity = a.attr("data-max");
                $("#venue_price").val(o), n();
                $("#number_of_attendees").attr("max", venueCapacity);
                console.log(venueCapacity);

                // Restriction logic
                $("#number_of_attendees").on("input", function () {
                    var maxCapacity = parseInt($("#number_of_attendees").attr("max"));
                    var inputValue = parseInt($(this).val());

                    if (inputValue > maxCapacity) {
                        $(this).val(maxCapacity); // Restrict the input value
                        alert("The maximum number of attendees cannot exceed the venue capacity.");
                    }
                });
            });
    }),
    $(function () {
        $("#equipments").change(function () {
            let a = $("#equipments option:selected"),
                n = a
                    .map(function () {
                        return $(this).val();
                    })
                    .get(),
                o = 0;
            for (let i of n) {
                let d = parseInt($('#equipments option[value="' + i + '"]').data("price"));
                o += d;
            }
            $("#equip_price").val(o);
        });
    }),
    $(function () {
        $(document).on("click", ".edit", function (a) {
            a.preventDefault(), $("#edit").modal("show");
            let n = $(this).data("id");
            getRow(n);
        }),
            $(document).on("click", ".delete", function (a) {
                a.preventDefault(), $("#delete").modal("show");
                let n = $(this).data("id");
                getRow(n);
            }),
            $(document).on("click", ".details", function (a) {
                a.preventDefault(), $("#details").modal("show");
                let n = $(this).data("id");
                getRow(n);
            }),
            $(document).on("click", ".logout", function (a) {
                a.preventDefault(), $("#logout").modal("show");
            }),
            $(document).on("click", ".request", function (a) {
                a.preventDefault(), $("#request").modal("show");
                let n = $(this).data("id");
                getRow(n);
            }),
            $(document).on("click", ".book", function (a) {
                a.preventDefault(), $("#book").modal("show");
                let n = $(this).data("id");
                getRow(n);
            }),
            $(document).on("click", ".update_profile", function (a) {
                a.preventDefault(), $("#update_profile").modal("show");
                let n = $(this).data("id");
                getRow(n);
            });
    }),
    $(function () {
        function a(a) {
            try {
                $.ajax({
                    type: "POST",
                    url: "../components/core/admin/venue/venue_row.php",
                    data: { id: a },
                    dataType: "json",
                    success: function (a) {
                        $(".id").val(a.venue_id),
                            $("#venueName").val(a.venue_name),
                            $("#venueAddress").val(a.location),
                            $("#venuePhone").val(a.contact),
                            $("#venuePrice").val(a.price),
                            $("#venueCapacity").val(a.capacity),
                            $("#venueArea").val(a.area),
                            $("#venueAmenities").val(a.amenities),
                            $("#venueRestrictions").val(a.restrictions),
                            $("#venueDescription").val(a.description),
                            $("#venue_name_").text(a.venue_name);
                    },
                    error(a) {
                        console.log(a);
                    },
                });
            } catch (n) {
                console.log(n);
            }
        }
        $(document).on("click", "#addVenueBtn", function () {
            $("#addVenuemodal").modal("show");
        }),
            $(document).on("click", ".editVenuebtn", function (n) {
                n.preventDefault(), $("#editVenuemodal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteVenuebtn", function (n) {
                n.preventDefault(), $("#deleteVenuemodal").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/eventTypes/eventTypes_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.eventType_id), $("#event_type").val(a.eventType_name);
                },
            });
        }
        $(document).on("click", "#addEvent_typeBtn", function () {
            $("#addEvent_typemodal").modal("show");
        }),
            $(document).on("click", ".editEvent_typebtn", function (n) {
                n.preventDefault(), $("#editEvent_typemodal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteEvent_typebtn", function (n) {
                n.preventDefault(), $("#deleteEvent_typemodal").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/equipments/equipments_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    var n;
                    $(".id").val(a.equipment_id),
                        $("#name_").val(a.name),
                        $("#price_").val(a.price),
                        $("#equipment_id_").text(a.equipment_id),
                        $("#equipment_name_").text(a.name),
                        $("#equipment_price_").text(((n = a.price), new Intl.NumberFormat("en-US", { style: "currency", currency: "PHP", minimumFractionDigits: 2 }).format(n))),
                        $("#display_equipment_name").text(a.name);
                },
            });
        }
        $(document).on("click", "#addEquipmentBtn", function () {
            $("#addEquipment_modal").modal("show");
        }),
            $(document).on("click", ".editEquipmentbtn", function (n) {
                n.preventDefault(), $("#editEquipment_modal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteEquipmentbtn", function (n) {
                n.preventDefault(), $("#deleteEquipment_modal").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/approval/customer_approval/approve_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.request_id),
                        $("#user_id").val(a.customer_id),
                        $("#custReject_id").val(a.customer_id),
                        $("#custDelete_id").val(a.customer_id),
                        $("#display_organization").text(a.organization),
                        $("#display_eventname").text(a.event_name),
                        $("#display_venue").text(a.venue_name),
                        $("#display_description").text(a.description),
                        $("#display_requestedby").text(a.first_name),
                        $("#display_trequested").text(new Date(a.time_requested).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tapproved").text(a.time_approved ? new Date(a.time_approved).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_trejected").text(a.time_rejected ? new Date(a.time_rejected).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_tstarted").text(new Date(a.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tended").text(new Date(a.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_equipments").text(a.equipments),
                        $("#display_approver").text(a.approver_id);
                },
            });
        }
        $(document).on("click", ".CustomerApproveBtn", function (n) {
            n.preventDefault(), $("#CustomerApproveModal").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
            $(document).on("click", ".CustomerDisapproveBtn", function (n) {
                n.preventDefault(), $("#CustomerDisapproveModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".showDeleteRequestBtn", function (n) {
                n.preventDefault(), $("#CustomerDeleteRequestModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".customer_details", function (n) {
                n.preventDefault(), $("#displayCustomerApproval").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/approval/department_approval/approve_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.request_id),
                        $("#user_id").val(a.department_id),
                        $("#deptReject_id").val(a.department_id),
                        $(".reqDelete").val(a.request_id),
                        $(".dept").val(a.department_id),
                        $("#display_organization").text(a.organization),
                        $("#display_eventname").text(a.event_name),
                        $("#display_venue").text(a.venue_name),
                        $("#display_description").text(a.description),
                        $("#display_requestedby").text(a.first_name),
                        $("#display_trequested").text(new Date(a.time_requested).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tapproved").text(a.time_approved ? new Date(a.time_approved).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_trejected").text(a.time_rejected ? new Date(a.time_rejected).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }) : "N/A"),
                        $("#display_tstarted").text(new Date(a.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_tended").text(new Date(a.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_equipments").text(a.equipments),
                        $("#display_approver").text(a.approver_id);
                },
            });
        }
        $(document).on("click", ".DepartmentApproveBtn", function (n) {
            n.preventDefault(), $("#DepartmentApproveModal").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
            $(document).on("click", ".DepartmentDisapproveBtn", function (n) {
                n.preventDefault(), $("#DepartmentDisapproveModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".showDeleteDeptRequestBtn", function (n) {
                n.preventDefault(), $("#DeptDeleteRequestModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".department_details", function (n) {
                n.preventDefault(), $("#displayDepartmentApproval").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/booking_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").text(a.booking_id),
                        $("#display_event_name").text(a.event_name),
                        $(".bookingReference").text(t.book_ref_number),
                        $("#display_event_type").text(a.event_type),
                        $("#display_organization").text(a.organization),
                        $("#display_discription").text(a.description),
                        $("#display_venue_name").text(a.venue_name),
                        $("#display_event_started").text(new Date(a.event_started).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_event_ended").text(new Date(a.event_ended).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_booked_by").text(a.bookedBy),
                        $("#display_role").text(a.role);
                },
            });
        }
        $(document).on("click", ".booking-details", function (n) {
            n.preventDefault(), $("#displayBookingModal").modal("show");
            var o = $(this).data("id");
            console.log(o), a(o);
        }),
            $(document).on("click", ".booking-delete", function (n) {
                n.preventDefault(), $("#deleteBookingModal").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            return new Intl.NumberFormat("en-US", { style: "currency", currency: "PHP", minimumFractionDigits: 2 }).format(a);
        }
        $(document).on("click", ".transaction", function (n) {
            n.preventDefault(), $("#displayTransaction").modal("show");
            var o,
                i,
                d = $(this).data("id");
            (o = d),
                $.ajax({
                    type: "POST",
                    url: "../components/core/admin/booking/customer_booking/transaction_row.php",
                    data: { id: o },
                    dataType: "json",
                    success: function (n) {
                        $(".id").val(n.booking_id),
                            $("#display_referenceID").text(n.book_ref_number),
                            $("#display_transactionDate").text(new Date(n.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                            $("#display_customerID").text(n.customer_id),
                            $(".bookingReference").text(n.book_ref_number),
                            $("#display_eventName").text(n.event_name),
                            $("#display_venue").text(n.venue_name),
                            $("#display_venueDuration").text(n.event_duration),
                            $("#display_equipments").text(n.equipments),
                            $("#display_venueTotal").text(a(n.venueTotal_fee)),
                            $("#display_equipmentTotal").text(a(n.totalEquipmentFee)),
                            $("#display_status").text(n.paymentStatus.charAt(0).toUpperCase() + n.paymentStatus.slice(1)),
                            $("#display_Type").text(n.paymentType),
                            $(".totalPayment").text(a(n.totalPaymentFee)),
                            $("#display_totalAmount").text(a(n.totalPaymentFee));
                    },
                }),
                (i = d),
                $.ajax({
                    type: "POST",
                    url: "../components/core/admin/booking/customer_booking/reference_number.php",
                    data: { id: i },
                    dataType: "json",
                    success: function (a) {
                        $(".id").val(a.booking_id), $("#displayRefNumber").text(a.reference_number ? a.reference_number : "N/A");
                    },
                });
        });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/department_booking/booking_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.booking_id),
                        $("#venueName").val(a.venue_name),
                        $("#venueNameConfirm").val(a.venue_name),
                        $("#eventName").val(a.event_name),
                        $("#eventNameConfirm").val(a.event_name),
                        $("#deptReferenceNumber").text(a.book_ref_number),
                        $("#event_type").val(a.event_type),
                        $("#org").val(a.organization),
                        $("#description").val(a.description),
                        $("#event_started").val(a.start_date),
                        $("#event_ended").val(a.end_date),
                        $("#eventNamedisplay").text(a.event_name),
                        $("#eventTypedisplay").text(a.event_type),
                        $("#eventOrgdisplay").text(a.organization),
                        $("#eventDescdisplay").text(a.description),
                        $("#eventVenuedisplay").text(a.venue_name),
                        $("#eventStatusdisplay").text(a.status),
                        $("#eventDurationdisplay").text(a.event_duration),
                        $("#eventStartDate").text(a.sdate),
                        $("#eventEndDate").text(a.edate),
                        $("#eventTime").text(a.time);
                },
            });
        }
        $(document).on("click", ".deptbook-details", function (n) {
            n.preventDefault(), $("#displayDeptBookingModal").modal("show");
            var o = $(this).data("id");
            console.log(o), a(o);
        }),
            $(document).on("click", ".deptbook-edit", function (n) {
                n.preventDefault(), $("#deptbookEditModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deptbook-confirm", function (n) {
                n.preventDefault(), $("#deptbookConfirmModal").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/booking_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.booking_id),
                        $("#bookVenueName").val(a.venue_name),
                        $("#bookEquipments").val(a.equipments),
                        $("#bookEventName").val(a.event_name),
                        $("#bookEventType").val(a.event_type),
                        $("#bookOrg").val(a.organization),
                        $("#description").val(a.description),
                        $("#bookEventStart").val(a.start_date),
                        $("#bookEventEnd").val(a.end_date),
                        $("#bookTotal_payment").val(a.totalPaymentFee),
                        $(".bookingReference").text(a.book_ref_number),
                        $("#display_event_name").text(a.event_name),
                        $("#display_event_type").text(a.event_type),
                        $("#display_organization").text(a.organization),
                        $("#display_discription").text(a.description),
                        $("#display_venue_name").text(a.venue_name),
                        $(".totalPayment").text(a.totalPaymentFee),
                        $("#display_event_started").text(new Date(a.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_event_ended").text(new Date(a.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }));
                },
            });
        }
        $(document).on("click", ".customerBook-details", function (n) {
            n.preventDefault(), $("#displayCustomerBookingModal").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
            $(document).on("click", ".customerBook-edit", function (n) {
                n.preventDefault(), $("#customerBookEditModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".booking-pay", function (n) {
                n.preventDefault(), $("#customerBookPaymentModal").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/transaction_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.booking_id),
                        $("#venueName").val(a.venue_name),
                        $("#equipments_").val(a.equipments),
                        $("#eventName").val(a.event_name),
                        $(".bookingReference").text(t.book_ref_number),
                        $("#event_type").val(a.event_type),
                        $("#org").val(a.organization),
                        $("#description").val(a.description),
                        $("#event_started").val(a.start_date),
                        $("#event_ended").val(a.end_date),
                        $("#total_payment").val(a.totalPaymentFee),
                        $("#display_event_name").text(a.event_name),
                        $("#display_event_type").text(a.event_type),
                        $("#display_organization").text(a.organization),
                        $("#display_discription").text(a.description),
                        $("#display_venue_name").text(a.venue_name),
                        $(".totalPayment").text(t.totalPaymentFee),
                        $("#display_time").text(t.time),
                        $("#display_event_started").text(new Date(a.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_event_ended").text(new Date(a.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 }));
                },
            });
        }
        $(document).on("click", ".booking-pay", function (n) {
            n.preventDefault(), $("#customerBookPayModal").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
            $(document).on("click", ".booking-pay", function (n) {
                n.preventDefault(), $("#customerBookPaymentModal").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            return new Intl.NumberFormat("en-US", { style: "currency", currency: "PHP", minimumFractionDigits: 2 }).format(a);
        }
        function n(n) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/transaction_row.php",
                data: { id: n },
                dataType: "json",
                success: function (n) {
                    $(".id").val(n.booking_id),
                        $(".booker_id").val(n.customer_id),
                        $(".book_id").val(n.booking_id),
                        $("#display_referenceID").text(n.book_ref_number),
                        $(".bookingReference").text(n.book_ref_number),
                        $("#display_transactionDate").text(new Date(n.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_paymentDate").text(new Date(n.payment_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_customerID").text(n.customer_id),
                        $("#display_eventName").text(n.event_name),
                        $("#edit_eventName").val(n.event_name),
                        $("#display_customerName").text(n.first_name + " " + n.last_name),
                        $(".customerName").text(n.first_name + " " + n.last_name),
                        $("#sender").text(n.first_name + " " + n.last_name),
                        $("#display_venue").text(n.venue_name),
                        $("#edit_venue").val(n.venue_name),
                        $("#display_venueDuration").text(n.event_duration),
                        $("#display_time").text(n.time),
                        $("#display_venueTotal").text(a(n.venueTotal_fee)),
                        $("#display_equipmentTotal").text(a(n.totalEquipmentFee)),
                        $("#display_booking_status").text(n.status.charAt(0).toUpperCase() + n.status.slice(1)),
                        $("#display_payment_status").text(n.paymentStatus.charAt(0).toUpperCase() + n.paymentStatus.slice(1)),
                        $("#display_payment_type").text("Cash" === n.paymentType ? "Cash (Walk-in)" : n.paymentType),
                        $(".payment_type").text("Cash" === n.paymentType ? "Cash (Walk-in)" : n.paymentType),
                        $("#display_event_started").text(new Date(n.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric" })),
                        $("#display_event_ended").text(new Date(n.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric" })),
                        $("#date-start").val(n.start_date),
                        $("#date-end").val(n.end_date),
                        $("#start_time").val(n.start_time),
                        $("#end_time").val(n.end_time),
                        $(".totalPayment").text(a(n.totalPaymentFee)),
                        $("#totalDuration").value(n.event_duration),
                        $("#venue_price").value(n.price),
                        $("#display_totalAmount").text(a(n.totalPaymentFee));
                },
            });
        }
        function o(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/customer_booking/reference_number.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.booking_id),
                        $("#reference_number").text(a.reference_number),
                        $("#refNumInput").val(a.reference_number),
                        $(".screenshot").html('<img src="../../src/uploads/g-screenshot/' + a.screenshot + '" alt="GCash Payment Screenshot" class="img-fluid mt-1 rounded-lg">');
                },
            });
        }
        $(document).on("click", ".showBookingDetails", function (a) {
            a.preventDefault(), $("#displayCustomerBookingSchedule").modal("show");
            var i = $(this).data("id");
            n(i), o(i);
        }),
            $(document).on("click", ".showPaidBtn", function (a) {
                a.preventDefault(), $("#CustomerPaidModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".UndoPaidBtn", function (a) {
                a.preventDefault(), $("#UndoGcashPaidModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".GcashConfirmBtn", function (a) {
                a.preventDefault(), $("#GcashConfirmModal").modal("show");
                var i = $(this).data("id");
                n(i), o(i);
            }),
            $(document).on("click", ".updateReferenceBtn", function (a) {
                a.preventDefault(), $("#updateReferenceModal").modal("show");
                var i = $(this).data("id");
                n(i), o(i);
            }),
            $(document).on("click", ".notifyCustomerBtn", function (a) {
                a.preventDefault(), $("#notifyCustomerModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".markFailedBtn", function (a) {
                a.preventDefault(), $("#markFailedModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".UndoFailedBtn", function (a) {
                a.preventDefault(), $("#UndoFailedModal").modal("show");
                var o = $(this).data("id");
                n(o);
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
            $(document).on("click", ".showDeleteBookingBtn", function (a) {
                a.preventDefault(), $("#CustomerDeleteBookingModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".showUnpaidBtn", function (a) {
                a.preventDefault(), $("#CustomerUnpaidModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".showCancelCustomerBtn", function (a) {
                a.preventDefault(), $("#CustomerBookingCancel").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".reasonCancelationBtn", function (a) {
                a.preventDefault(), $("#reasonCancelationModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".showCustomerScheduleBtn", function (a) {
                a.preventDefault(), $("#customerSchedModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".editCustomerSchedulebtn", function (a) {
                a.preventDefault(), $("#editCustomerSched").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".changePaymentMethod", function (a) {
                a.preventDefault(), $("#changePaymentMethodModal").modal("show");
                var o = $(this).data("id");
                n(o);
            }),
            $(document).on("click", ".showCustomerUnscheduleBtn", function (a) {
                a.preventDefault(), $("#customerUnSchedModal").modal("show");
                var o = $(this).data("id");
                n(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/department_booking/transaction_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.booking_id),
                        $(".booker_id").val(a.department_id),
                        $(".book_id").val(a.booking_id),
                        $("#display_referenceID").text(a.book_ref_number),
                        $(".bookingReference").text(a.book_ref_number),
                        $("#display_transactionDate").text(new Date(a.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_departmentID").text(a.department_id),
                        $("#display_eventName").text(a.event_name),
                        $("#display_departmentName").text(a.first_name + " " + a.last_name),
                        $(".deptbooker").text(a.first_name + " " + a.last_name),
                        $("#display_Dept").text(a.department_name),
                        $(".dept").text(a.department_name),
                        $("#display_venue").text(a.venue_name),
                        $(".startDate").text(new Date(a.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric" })),
                        $(".endDate").text(new Date(a.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric" })),
                        $("#date-start").val(a.start_date),
                        $("#date-end").val(a.end_date),
                        $("#display_time").text(a.time),
                        $("#display_sdate").text(a.sdate),
                        $("#display_edate").text(a.edate),
                        $("#display_duration").text(a.event_duration),
                        $("#start_time").val(a.start_time),
                        $("#end_time").val(a.end_time),
                        $("#edit_venue").val(a.venue_name),
                        $("#edit_eventName").val(a.event_name),
                        $("#display_booking_status").text(a.status.charAt(0).toUpperCase() + a.status.slice(1));
                },
            });
        }
        $(document).on("click", ".showDeptBookingDetails", function (n) {
            n.preventDefault(), $("#displayDepartmentBookingSchedule").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
            $(document).on("click", ".showScheduleBtn", function (n) {
                n.preventDefault(), $("#DepartmentSchedModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".showDelDeptBookingBtn", function (n) {
                n.preventDefault(), $("#DepartmentDeleteBookingModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".showUnscheduleBtn", function (n) {
                n.preventDefault(), $("#DepartmentUnSchedModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".editDeptSchedulebtn", function (n) {
                n.preventDefault(), $("#editDeptSched").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".showCancelDeptBtn", function (n) {
                n.preventDefault(), $("#DeptBookingCancel").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/department_type/department_row.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.dept_id), $("#dept-name").val(a.dept_name);
                },
            });
        }
        $(document).on("click", "#addDepartmentBtn", function () {
            $("#addDepartmentmodal").modal("show");
        }),
            $(document).on("click", ".editDepartmentbtn", function (n) {
                n.preventDefault(), $("#editDepartmentmodal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".deleteDepartmentbtn", function (n) {
                n.preventDefault(), $("#deleteDepartmentmodal").modal("show");
                var o = $(this).data("id");
                a(o);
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
            $(document).on("click", ".termsAndCondition", function (a) {
                a.preventDefault(), $("#termsAndConditionsModal").modal("show");
            }),
            $(document).ready(function () {
                $(".paymentMethods").click(function () {
                    $("#paymentMethodsInfoModal").modal("show");
                });
            });
    }),
    $(function () {
        function a(a) {
            $.ajax({
                type: "POST",
                url: "../components/core/admin/booking/school_events/transaction.php",
                data: { id: a },
                dataType: "json",
                success: function (a) {
                    $(".id").val(a.school_event_id),
                        $(".book_id").val(a.school_event_id),
                        $("#display_referenceID").text(a.book_ref_number),
                        $(".bookingReference").text(a.book_ref_number),
                        $("#display_transactionDate").text(new Date(a.transaction_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric", hour: "numeric", minute: "numeric", hour12: !0 })),
                        $("#display_eventName").text(a.event_name),
                        $("#display_venue").text(a.venue_name),
                        $(".startDate").text(new Date(a.start_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric" })),
                        $(".endDate").text(new Date(a.end_date).toLocaleString("en-US", { month: "short", day: "numeric", year: "numeric" })),
                        $("#date-start").val(a.start_date),
                        $("#date-end").val(a.end_date),
                        $("#display_time").text(a.time),
                        $("#display_sdate").text(a.sdate),
                        $("#display_edate").text(a.edate),
                        $("#display_duration").text(a.event_duration),
                        $("#start_time").val(a.start_time),
                        $("#end_time").val(a.end_time),
                        $("#edit_venue").val(a.venue_name),
                        $("#edit_eventName").val(a.event_name),
                        $("#display_booking_status").text(a.status.charAt(0).toUpperCase() + a.status.slice(1));
                },
            });
        }
        $(document).on("click", ".showSchoolBookingDetails", function (n) {
            n.preventDefault(), $("#displaySchoolEventSchedule").modal("show");
            var o = $(this).data("id");
            a(o);
        }),
            $(document).on("click", ".showDelSchoolBookingBtn", function (n) {
                n.preventDefault(), $("#DeleteSchoolEventModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".showDel2SchoolBookingBtn", function (n) {
                n.preventDefault(), $("#Delete2SchoolEventModal").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".editSchoolSchedulebtn", function (n) {
                n.preventDefault(), $("#editSchoolSched").modal("show");
                var o = $(this).data("id");
                a(o);
            }),
            $(document).on("click", ".showCancelSchoolBtn", function (n) {
                n.preventDefault(), $("#CancellSchoolEvent").modal("show");
                var o = $(this).data("id");
                a(o);
            });
    }),
    $(function () {
        $(document).on("click", ".editTerms", function (a) {
            var n;
            a.preventDefault(),
                $("#displayEditTermsModal").modal("show"),
                (n = $(this).data("id")),
                $.ajax({
                    type: "POST",
                    url: "../components/core/admin/terms_and_conditions/terms_row.php",
                    data: { id: n },
                    dataType: "json",
                    success: function (a) {
                        $(".id").val(a.id), $(".term_title").val(a.title), $(".term_description").val(a.description);
                    },
                });
        }),
        $(document).on("click", "addTerms", function (a) {
            a.preventDefault(), $("#addTermsModal").modal("show");
        }),
        $(document).on("click", ".deleteTerms", function (a) {
            var n;
            a.preventDefault(), $("#deleteTermsModal").modal("show"),
            (n = $(this).data("id")),
                $.ajax({
                    type: "POST",
                    url: "../components/core/admin/terms_and_conditions/terms_row.php",
                    data: { id: n },
                    dataType: "json",
                    success: function (a) {
                        $(".id").val(a.id), $(".term_title").val(a.title), $(".term_description").val(a.description);
                    },
                });
        });
    }),
    $(function () {
        setInterval(function a() {
            fetch("../components/core/admin/booking/customer_booking/automatic_cancellation.php")
                .then((a) => a.text())
                .catch((a) => {
                    console.error("Error:", a);
                });
        }, 1e3);
    }),
    $(function () {
        setInterval(function a() {
            let n = new XMLHttpRequest();
            n.open("POST", "../components/core/admin/booking/ended_events.php"),
                (n.onload = () => {
                    200 === n.status || console.error("Failed to update schedule:", n.statusText);
                }),
                n.send();
        }, 1e3),
            setInterval(function a() {
                let n = new XMLHttpRequest();
                n.open("POST", "../components/core/admin/booking/ongoing_events.php"),
                    (n.onload = () => {
                        200 === n.status || console.error("Failed to update schedule:", n.statusText);
                    }),
                    n.send();
            }, 1e3);
    }),
    $(function () {
        $(document).on("click", ".showQrcodeCustomer", function (a) {
            a.preventDefault(), $("#showQrcodeModalCustomer").modal("show");
            var n = $(this).data("id");
            e(n);
        }),
            $(document).on("click", ".showQrcodeDepartment", function (a) {
                a.preventDefault(), $("#showQrcodeModalDepartment").modal("show");
                var n = $(this).data("id");
                e(n);
            });
    });
