function WeeklyGraphFromElementAndDataset(element) {
    const dataset = element.dataset;

    if (!dataset.series) {
        throw new Error('Missing dataset.series');
    }

    if (!dataset.goal) {
        throw new Error('Missing dataset.goal');
    }

    if (!dataset.xaxisTitle) {
        throw new Error('Missing dataset.xaxis-title');
    }

    if (!dataset.yaxisMin) {
        throw new Error('Missing dataset.yaxis-min');
    }

    if (!dataset.yaxisMax) {
        throw new Error('Missing dataset.yaxis-max');
    }

    if (!dataset.yaxisTickAmount) {
        throw new Error('Missing dataset.yaxis-tick-amount');
    }

    return new WeeklyGraph(element, {
        series: JSON.parse(dataset.series),
        title: dataset.title,
        goal: JSON.parse(dataset.goal),
        xaxis: {
            title: dataset.xaxisTitle
        },
        yaxis: {
            title: dataset.yaxisTitle,
            min: parseFloat(dataset.yaxisMin),
            max: parseFloat(dataset.yaxisMax),
            tickAmount: dataset.yaxisTickAmount
        }
    });
}

class WeeklyGraph {
    colorPalette;
    chart;
    options;

    /**
     * @param {Element} container the the html element this graph should be displayed in
     * @param config configuration for the chart
     * @param {string} config.title The title of the graph
     * @param {string} config.activity what we are measuring like exercise, mental exercise, etc.
     * @param {number} config.xaxis.title title for xaxis
     * @param {number} config.height height of the bar, optional
     */
    constructor(container, config) {
        this.colorPalette = ['#2d7af6FF'];
        this.options = this.createOptions(config);
        this.chart = new ApexCharts(container, this.options);
    }

    createOptions(config) {
        const height = config.height ? config.height : 360;

        const xaxisConfig = {
            axisBorder: {
                show: false,
            },
            axisTicks: {
                show: true,
            },
            type: 'category',
            tickAmount: 12,
            tickPlacement: 'between',
            labels: {
                show: true,
                formatter: (input) => {
                    if (input < 5) {
                        return 'Jan';
                    }

                    if (input < 9) {
                        return 'Feb';
                    }

                    if (input < 13) {
                        return 'Mar';
                    }

                    if (input < 18) {
                        return 'Apr';
                    }

                    if (input < 22) {
                        return 'May';
                    }

                    if (input < 25) {
                        return 'Jun';
                    }

                    if (input < 30) {
                        return 'Jul';
                    }

                    if (input < 35) {
                        return 'Aug';
                    }

                    if (input < 39) {
                        return 'Sept';
                    }

                    if (input < 43) {
                        return 'Oct';
                    }

                    if (input < 47) {
                        return 'Nov';
                    }

                    if (input < 52) {
                        return 'Dec';
                    }

                    return '|';
                }
            },
        }

        const options = {
            chart: {
                height: height,
                type: 'line',
                toolbar: {
                    show: false,
                }
            },
            grid: {
                show: true,
                xaxis: {
                    lines: {
                        show: true
                    }
                },
                yaxis: {
                    lines: {
                        show: true
                    }
                }
            },
            stroke: {
                width: [5,3],
                curve: 'straight',
                dashArray: [0, 10]
            },
            markers: {
                size: [5, 0]
            },
            plotOptions: {
                bar: {
                    distributed: true,
                    columnWidth: '33%'
                }
            },
            tooltip: {
                enabled: true,
                x: {
                    show: false
                },
                marker: {
                    show: false
                }
            },
            dataLabels: {
                enabled: false
            },
            colors: this.colorPalette,
            series: [{
                name: 'Amount',
                data: config.series,
            }, {
                name: 'Goal',
                data: config.goal
            }],
            legend: {
                show: false,
            },
            xaxis: {
                ...xaxisConfig
            },
            yaxis: {
                show: true,
                tickAmount: config.yaxis.tickAmount,
                title: {
                    text: (config.yaxis && config.yaxis.title) ? config.yaxis.title : undefined,
                    style: {
                        fontSize: 18,
                        fontWeight: 400
                    }
                },
                min: config.yaxis.min,
                max: config.yaxis.max,
                labels: {
                    style: {
                        fontSize: 18
                    }
                }
            },
            title: {
                text: config.title,
                align: 'center',
                style: {
                    fontSize: '22px'
                }
            }
        }

        return options;
    }

    render() {
        this.chart.render();
    }
}