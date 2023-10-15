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

   // Edit Button
    $('#edit').click(function() {
        const id = $(this).attr('data-id');

        if (!!scheds[id]) {
            const eventData = scheds[id];
            form.find('[name="id"]').val(id);
            form.find('[name="event_name"]').val(eventData.event_name);
            form.find('[name="description"]').val(eventData.description);
            form.find('[name="venue"]').val(eventData.venue_name);
            form.find('[name="event_started"]').val(String(eventData.event_started).replace(' ', 'T'));
            form.find('[name="event_ended"]').val(String(eventData.event_ended).replace(' ', 'T'));
            details.modal('hide');
            form.find('[name="event_name"]').focus();
        } else {
            alert('Event is undefined');
        }
    });

    // Delete Button / Deleting an Event
    $('#delete').click(function() {
        const id = $(this).attr('data-id');

        if (!!scheds[id]) {
            const _conf = confirm('Are you sure to delete this scheduled event?');
            if (_conf === true) {
                location.href = `../components/core/admin/settings/delete_schedule.php?id=${id}`;
            }
        } else {
            alert('Event is undefined');
        }
    });

    calendar.render();

    var observer = new ResizeObserver(function() {
        calendar.updateSize();  
    });
    
    observer.observe(calendarEl);
    
      // Update size method
    calendar.updateSize = function() {
        calendar.setOption('width', calendarEl.clientWidth);
    };
    
});


