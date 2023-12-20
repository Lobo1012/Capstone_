// Nav About link
document.getElementById("aboutLink").addEventListener("click", function() {
    document.getElementById("about").scrollIntoView({behavior: "smooth"});
});

// Nav Pricing link
document.getElementById("pricingLink").addEventListener("click", function() {
    document.getElementById("pricing").scrollIntoView({behavior: "smooth"});
});

// Nav Events link
document.getElementById("eventsLink").addEventListener("click", function() {
    document.getElementById("schedule").scrollIntoView({behavior: "smooth"});
});

// Explore Schedules link
document.getElementById("exploreScheduleLink").addEventListener("click", function() {
    document.getElementById("schedule").scrollIntoView({behavior: "smooth"});
});

// Footer logo link
document.getElementById("footerLogoLink").addEventListener("click", function() {
    document.getElementById("homeHeader").scrollIntoView({behavior: "smooth"});
});

// Footer logo link
document.getElementById("footerHomeLink").addEventListener("click", function() {
    document.getElementById("homeHeader").scrollIntoView({behavior: "smooth"});
});

// Footer about link
document.getElementById("footerAboutLink").addEventListener("click", function() {
    document.getElementById("about").scrollIntoView({behavior: "smooth"});
});

// Footer pricing link
document.getElementById("footerPricingLink").addEventListener("click", function() {
    document.getElementById("pricing").scrollIntoView({behavior: "smooth"});
});

// Footer logo link
document.getElementById("footerScheduleLink").addEventListener("click", function() {
    document.getElementById("schedule").scrollIntoView({behavior: "smooth"});
});

// Footer logo link
document.getElementById("footerBrandLink").addEventListener("click", function() {
    document.getElementById("homeHeader").scrollIntoView({behavior: "smooth"});
});

// Gallery about link
document.getElementById("galleryAboutLink").addEventListener("click", function() {
    window.parent.postMessage("scroll-to-about", "*");
});

// Gallery about link
document.getElementById("galleryPricingLink").addEventListener("click", function() {
    window.parent.postMessage("scroll-to-pricing", "*");
});

// Gallery about link
document.getElementById("galleryEventLink").addEventListener("click", function() {
    window.parent.postMessage("scroll-to-schedule", "*");
});

// Gallery footer about link
document.getElementById("galleryFooterAboutLink").addEventListener("click", function() {
    window.parent.postMessage("scroll-to-about", "*");
});

// Gallery footer about link
document.getElementById("galleryFooterPricingLink").addEventListener("click", function() {
    window.parent.postMessage("scroll-to-pricing", "*");
});

// Gallery footer about link
document.getElementById("galleryFooterScheduleLink").addEventListener("click", function() {
    window.parent.postMessage("scroll-to-schedule", "*");
});