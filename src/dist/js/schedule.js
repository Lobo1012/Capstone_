document.addEventListener("DOMContentLoaded", function () {
    const e = document.getElementById("calendar"),
        t = $("#modal-default"),
        n = $("#schedule-form");
    let d;
    const s = [];
    scheds &&
        Object.keys(scheds).forEach((e) => {
            const t = scheds[e];
            s.push({ id: t.schedule_id, title: t.event_name, start: t.startdate, end: t.enddate, color: t.color });
        }),
        (d = new FullCalendar.Calendar(e, {
            themeSystem: "bootstrap",
            headerToolbar: { left: "prev,next today", center: "title", right: "dayGridMonth" },
            selectable: !0,
            events: s,
            eventClick: function (e) {
                const n = e.event.id;
                if (scheds && scheds[n]) {
                    const e = scheds[n];
                    t.find("#event-name").text(e.event_name),
                    t.find("#organization").text(e.organization),
                    t.find("#description").text(e.description),
                    t.find("#event-type").text(e.event_type),
                    t.find("#venue").text(e.venue_name),
                    t.find("#prep-time").text(function() {
                        if (e.preparation_time === null) {
                          return "No preparation time";
                        } else {
                          const hours = e.preparation_time === 1 ? "hour" : "hours";
                          return `${e.preparation_time} ${hours} preparation before the event start.`;
                        }
                      }),
                    t.find("#start").text(e.sdate),
                    t.find("#end").text(e.edate),
                    t.find("#time").text(e.time),
                    t.find("#status").text("scheduled" === e.status ? "Not Started" : e.status.charAt(0).toUpperCase() + e.status.slice(1))
                    .css("color", function() {
                        switch (e.status) {
                        case "ongoing":
                            return "#22c55e";
                        case "scheduled":
                            return "#3b82f6";
                        case "ended":
                            return "#f43f5e";
                        default:
                            return "black"; // Default color for other statuses
                        }
                    }),
                    t.find("#role").text(e.role),
                    t.find("#edit,#delete").attr("data-id", n),
                    t.modal("show");
                } else alert("Event is undefined");
            },
        })),
        n.on("reset", function () {
            n.find("input:hidden").val(""), n.find("input:visible").first().focus();
        }),
        d.render();
    const i = new ResizeObserver(function () {
        d.updateSize();
    });
    i.observe(e),
    (d.updateSize = function () {
        d.setOption("width", e.clientWidth);
    });
});

