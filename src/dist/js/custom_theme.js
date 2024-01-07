FullCalendar.Bootstrap = (function (e, o, t) {
    "use strict";
    class r extends t.Theme {}
    (r.prototype.classes = {
        root: "fc-theme-bootstrap",
        table: "table-bordered",
        tableCellShaded: "table-active",
        buttonGroup: "btn-group",
        button: "btn btn-primary",
        buttonActive: "active",
        popover: "popover",
        popoverHeader: "popover-header",
        popoverContent: "popover-body",
    }),
        (r.prototype.baseIconClass = "bi"),
        (r.prototype.iconClasses = { close: "bi bi-x-lg", prev: "bi bi-chevron-left", next: "bi bi-chevron-right", prevYear: "bi bi-chevron-double-left", nextYear: "bi bi-chevron-double-right" }),
        (r.prototype.rtlIconClasses = { prev: "bi bi-chevron-right", next: "bi bi-chevron-left", prevYear: "bi bi-chevron-double-right", nextYear: "bi bi-chevron-double-left" }),
        (r.prototype.iconOverrideOption = "ButtonIcons"),
        (r.prototype.iconOverrideCustomButtonOption = "icon"),
        (r.prototype.iconOverridePrefix = "bi");
    var n = ".fc-theme-bootstrap a:not([href]){color:inherit}.fc-theme-bootstrap .fc-more-link:hover{text-decoration:none}";
    t.injectStyles(n);
    var i = o.createPlugin({ name: "@fullcalendar/bootstrap", themeClasses: { bootstrap: r } }),
        l = { __proto__: null, BootstrapTheme: r };
    return o.globalPlugins.push(i), (e.Internal = l), (e.default = i), Object.defineProperty(e, "__esModule", { value: !0 }), e;
})({}, FullCalendar, FullCalendar.Internal);
