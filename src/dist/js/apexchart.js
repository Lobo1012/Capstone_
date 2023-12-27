var commonOptions = {
    chart: { height: 380, width: "100%", stacked: !0, fontFamily: "Roboto, sans-serif" },
    theme: { palette: 'palette1'},
    xaxis: { categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"] },
    yaxis: { axisBorder: { show: !1 }, axisTicks: { show: !1 }, labels: { style: { colors: "#78909c" } } },
},
    optionsBarCustomers = {
        ...commonOptions,
        chart: { ...commonOptions.chart, type: "bar" },
        plotOptions: { bar: { columnWidth: "45%", horizontal: !1 } },
        series: [
            { name: "Customers", data: customerData },
            { name: "Department", data: departmentData },
        ],
        title: { text: "Total Monthly Booked", align: "left", style: { fontFamily: "Roboto, sans-serif", fontWeight: "bold", fontSize: "20px" } },
        tooltip: {
            y: {
                formatter: function (t) {
                    const e = t % 1 == 0 ? parseInt(t) : t;
                    return e;
                },
            },
        },
    },

    optionsBarApproved = {
        ...commonOptions,
        chart: { ...commonOptions.chart, type: "bar" },
        plotOptions: { bar: { columnWidth: "45%", horizontal: !1 } },
        series: [
            { name: "Customers", data: customerData },
            { name: "Department", data: departmentData },
        ],
        title: { text: "Total Monthly Approved", align: "left", style: { fontFamily: "Roboto, sans-serif", fontWeight: "bold", fontSize: "20px" } },
        tooltip: {
            y: {
                formatter: function (t) {
                    const e = t % 1 == 0 ? parseInt(t) : t;
                    return e;
                },
            },
        },
    },

    optionsBarRevenue = {
        ...commonOptions,
        chart: { ...commonOptions.chart, type: "bar" },
        plotOptions: { bar: { columnWidth: "45%", horizontal: !0 } },
        series: [{ name: "Revenue", data: revenueData }],
        title: { text: "Total Monthly Revenue", align: "left", style: { fontFamily: "Roboto, sans-serif", fontWeight: "bold", fontSize: "20px" } },
        tooltip: {
            y: {
                formatter: function (t) {
                    return t >= 1e3 ? "₱" + t.toLocaleString("en-PH") : "₱" + t.toFixed(2);
                },
            },
        },
    },
    chartBarCustomers = new ApexCharts(document.querySelector("#books"), optionsBarCustomers);
    chartBarCustomers.render();
    chartBarApproved = new ApexCharts(document.querySelector("#approved"), optionsBarApproved);
    chartBarApproved.render();
    var chartBarRevenue = new ApexCharts(document.querySelector("#profit"), optionsBarRevenue);
    chartBarRevenue.render();