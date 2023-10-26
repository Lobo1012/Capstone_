
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const details = $('#modal-default');
    const form = $('#schedule-form');
    let calendar;

    const events = [];

    if (!!scheds) {
        Object.keys(scheds).forEach(k => {
            const row = scheds[k];
            events.push({
                id: row.id,
                title: row.event_name,
                start: row.event_started,
                end: row.event_ended,
            });
        });
    }

    const date = new Date();
    const d = date.getDate();
    const m = date.getMonth();
    const y = date.getFullYear();

    // Display details
    calendar = new FullCalendar.Calendar(calendarEl, {
        themeSystem: 'bootstrap',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek',
        },
        selectable: true,
        events: events,
        
        eventClick: function(info) {
            const id = info.event.id;

            if (!!scheds[id]) {
                const eventData = scheds[id];
                details.find('#event-name').text(eventData.event_name);
                details.find('#description').text(eventData.description);
                details.find('#venue').text(eventData.venue_name);
                details.find('#start').text(eventData.sdate);
                details.find('#end').text(eventData.edate);
                details.find('#edit,#delete').attr('data-id', id);
                details.modal('show');
            } else {
                alert('Event is undefined');
            }
        },
        editable: true,
    });

    // Form reset listener
    form.on('reset', function() {
        form.find('input:hidden').val('');
        form.find('input:visible').first().focus();
    });

<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
    calendar.render();

    var observer = new ResizeObserver(function() {
        calendar.updateSize();  
    });
    
    observer.observe(calendarEl);
    
      // Update size method
    // Update size method
    calendar.updateSize = function() {
        calendar.setOption('width', calendarEl.clientWidth);
    };
    
});


