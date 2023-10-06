// Timepicker es6 //

const event_start = new tempusDominus.TempusDominus(document.getElementById('event_start'),);

const event_end = new tempusDominus.TempusDominus(document.getElementById('event_end'),);

// customize timepicker bootstrap 5 icons //

new tempusDominus.TempusDominus(document.getElementById('event_start'),
    {
        display: {
        icons: {
            type: 'icons',
            time: 'bi bi-clock',
            date: 'bi bi-calendar-date',
            up: 'bi bi-arrow-up',
            down: 'bi bi-arrow-down',
            previous: 'bi bi-chevron-left',
            next: 'bi bi-chevron-right',
            today: 'bi bi-clock-history',
            clear: 'bi bi-trash',
            close: 'bi bi-x'
        },
        sideBySide: false,
        calendarWeeks: false,
        viewMode: 'calendar',
        toolbarPlacement: 'bottom',
        keepOpen: false,
        buttons: {
            today: false,
            clear: false,
            close: false
        },
        components: {
            calendar: true,
            date: true,
            month: true,
            year: true,
            decades: true,
            clock: true,
            hours: true,
            minutes: true,
            seconds: false,
        //deprecated use localization.hourCycle = 'h24' instead
            useTwentyfourHour: undefined
        },
        inline: false,
        theme: 'light'
        }
    })


    new tempusDominus.TempusDominus(document.getElementById('event_end'),
    {
        display: {
        icons: {
            type: 'icons',
            time: 'bi bi-clock',
            date: 'bi bi-calendar-date',
            up: 'bi bi-arrow-up',
            down: 'bi bi-arrow-down',
            previous: 'bi bi-chevron-left',
            next: 'bi bi-chevron-right',
            today: 'bi bi-clock-history',
            clear: 'bi bi-trash',
            close: 'bi bi-x'
        },
        sideBySide: false,
        calendarWeeks: false,
        viewMode: 'calendar',
        toolbarPlacement: 'bottom',
        keepOpen: false,
        buttons: {
            today: false,
            clear: false,
            close: false
        },
        components: {
            calendar: true,
            date: true,
            month: true,
            year: true,
            decades: true,
            clock: true,
            hours: true,
            minutes: true,
            seconds: false,
        //deprecated use localization.hourCycle = 'h24' instead
            useTwentyfourHour: undefined
        },
        inline: false,
        theme: 'light'
        }
    })
