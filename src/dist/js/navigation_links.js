document.getElementById("aboutLink").addEventListener("click", function () {
    document.getElementById("about").scrollIntoView({ behavior: "smooth" });
}),
    document.getElementById("pricingLink").addEventListener("click", function () {
        document.getElementById("pricing").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("eventsLink").addEventListener("click", function () {
        document.getElementById("schedule").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("exploreScheduleLink").addEventListener("click", function () {
        document.getElementById("schedule").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("footerLogoLink").addEventListener("click", function () {
        document.getElementById("homeHeader").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("footerHomeLink").addEventListener("click", function () {
        document.getElementById("homeHeader").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("footerAboutLink").addEventListener("click", function () {
        document.getElementById("about").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("footerPricingLink").addEventListener("click", function () {
        document.getElementById("pricing").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("footerScheduleLink").addEventListener("click", function () {
        document.getElementById("schedule").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("footerBrandLink").addEventListener("click", function () {
        document.getElementById("homeHeader").scrollIntoView({ behavior: "smooth" });
    }),
    document.getElementById("galleryAboutLink").addEventListener("click", function () {
        window.parent.postMessage("scroll-to-about", "*");
    }),
    document.getElementById("galleryPricingLink").addEventListener("click", function () {
        window.parent.postMessage("scroll-to-pricing", "*");
    }),
    document.getElementById("galleryEventLink").addEventListener("click", function () {
        window.parent.postMessage("scroll-to-schedule", "*");
    }),
    document.getElementById("galleryFooterAboutLink").addEventListener("click", function () {
        window.parent.postMessage("scroll-to-about", "*");
    }),
    document.getElementById("galleryFooterPricingLink").addEventListener("click", function () {
        window.parent.postMessage("scroll-to-pricing", "*");
    }),
    document.getElementById("galleryFooterScheduleLink").addEventListener("click", function () {
        window.parent.postMessage("scroll-to-schedule", "*");
    });
