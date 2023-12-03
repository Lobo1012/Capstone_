document.addEventListener("DOMContentLoaded", function () {
    const e = document.getElementById("calendar"),
        t = $("#modal-default"),
        n = $("#schedule-form");
    let d;
    const i = [];
    scheds &&
        Object.keys(scheds).forEach((e) => {
            const t = scheds[e];
            i.push({ id: t.schedule_id, title: t.event_name, start: t.event_started, end: t.event_ended, color: t.color });
        }),
        (d = new FullCalendar.Calendar(e, {
            themeSystem: "bootstrap",
            headerToolbar: { left: "prev,next today", center: "title", right: "dayGridMonth,timeGridWeek,timeGridDay,listWeek" },
            selectable: !0,
            events: i,
            eventClick: function (e) {
                const n = e.event.id;
                if (scheds && scheds[n]) {
                    const e = scheds[n];
                    t.find("#event-name").text(e.event_name),
                        t.find("#description").text(e.description),
                        t.find("#venue").text(e.venue_name),
                        t.find("#start").text(e.sdate),
                        t.find("#end").text(e.edate),
                        t.find("#status").text(e.status === "scheduled" ? "Not Started" : e.status.charAt(0).toUpperCase() + e.status.slice(1)),
                        t.find("#edit,#delete").attr("data-id", n),
                        t.modal("show");
                } else alert("Event is undefined");
            },
        })),
        n.on("reset", function () {
            n.find("input:hidden").val(""), n.find("input:visible").first().focus();
        }),
        d.render();
    const s = new ResizeObserver(function () {
        d.updateSize();
    });
    s.observe(e),
        (d.updateSize = function () {
            d.setOption("width", e.clientWidth);
        });
});