Apex.grid = {
    padding: {
        right: 0,
        left: 0
    }
}

Apex.dataLabels = {
    enabled: false
}

var randomizeArray = function (arg) {
    var array = arg.slice();
    var currentIndex = array.length, temporaryValue, randomIndex;

    while (0 !== currentIndex) {

        randomIndex = Math.floor(Math.random() * currentIndex);
        currentIndex -= 1;

        temporaryValue = array[currentIndex];
        array[currentIndex] = array[randomIndex];
        array[randomIndex] = temporaryValue;
    }

    return array;
}

// Total Booked Per Months //
var optionsBar = {
    chart: {
        type: 'bar',
        height: 380,
        width: '100%',
        stacked: true,
        fontFamily:  'Roboto, sans-serif',
    },
    plotOptions: {
        bar: {
            columnWidth: '45%',
        }
    },
    theme: {
        mode: 'light', 
        monochrome: {
            enabled: true,
            color: '#3b82f6',
            shadeTo: 'light',
            shadeIntensity: 0.65
        },
    },
    series: [{
        name: "Customers",
        data: customerData,
    }, {
        name: "Department",
        data: departmentData,
    }],

    xaxis: {
        labels: {
            show: false
        },
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
    },

    xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    },
    yaxis: {
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
        labels: {
            style: {
                colors: '#78909c'
            }
        }
    },
    title: {
        text: 'Total Monthly Booked',
        align: 'left',
        style: {
            fontFamily:  'Roboto, sans-serif',
            fontWeight:  'bold',
            fontSize: '20px'
        }
    }
    

}

var BookingschartBar = new ApexCharts(document.querySelector('#books'), optionsBar);
BookingschartBar.render();

// Profit total per months //
var optionsBar = {
    chart: {
        type: 'bar',
        height: 380,
        width: '100%',
        stacked: true,
        fontFamily:  'Roboto, sans-serif',
    },
    plotOptions: {
        bar: {
            columnWidth: '45%',
            horizontal: 'true'
        }
    },
    
    theme: {
        mode: 'light',  
        monochrome: {
            enabled: true,
            color: '#3b82f6',
            shadeTo: 'light',
            shadeIntensity: 0.65
        },
    },
    series: [{
        name: "Profit",
        data: [9879, 8273, 29034, 17456, 18945, 24789, 20567, 17567, 22456, 28765, 12643, 14875],
    }, {
        name: "Revenue",
        data: [11293, 9273, 39034, 23456, 28945, 34789, 23567, 24567, 26456, 33765, 15643, 18875],
    },],
    

    xaxis: {
        labels: {
            show: false
        },
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        }
    },

    xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    },
    yaxis: {
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
        labels: {
            style: {
                colors: '#78909c'
            }
        }
    },
    title: {
        text: 'Total Monthly Revenue',
        align: 'left',
        style: {
            fontFamily:  'Roboto, sans-serif',
            fontWeight:  'bold',
            fontSize: '20px'
        }
    },
    tooltip: {
        y: {
            formatter: function (val) {
                return "$ " + val + " thousands"
            }
        }
    }
}

var chartBar = new ApexCharts(document.querySelector('#profit'), optionsBar);
chartBar.render();