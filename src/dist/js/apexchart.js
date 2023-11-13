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
    },
    tooltip: {
        y: {
        formatter: function (val) {
            // Check if the decimal part is zero
            if (val % 1 === 0) {
              // Convert the value to an integer
                const formattedValue = parseInt(val);
                return formattedValue;
            } else {
              // Return the original value
                return val;
            }
        }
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
        name: "Revenue",
        data: revenueData,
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
            // Check if the value is greater than or equal to 1,000
            if (val >= 1000) {
              // Format the value with commas
                return "₱" + val.toLocaleString("en-PH");
            } else {
              // Format the value without commas
                return "₱" + val.toFixed(2);
            }
            }
        }
    }
}

var chartBar = new ApexCharts(document.querySelector('#profit'), optionsBar);
chartBar.render();