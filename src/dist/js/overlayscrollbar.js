$(function() {
    $("body").overlayScrollbars({
        className : "os-theme-dark",
        resize : "both",
        sizeAutoCapable : true,
        paddingAbsolute : true,
        scrollbars : {
            visibility : "auto",
            autoHide : "leave",
            autoHideDelay : 300,
            dragScrolling : true,
            clickScrolling : false,
            touchSupport : true,
            snapHandle : false
        }
    });
});