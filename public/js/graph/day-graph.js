function DayGraphFromElementAndDataset(element) {
    const dataset = element.dataset;

    const graph = new DayGraph(element, {
        activity: 'Activity',
        title: dataset.title,
        series: JSON.parse(dataset.series),
        xaxis: {
            categories: JSON.parse(dataset.categories)
        },
        yaxis: {
            title: dataset.yaxisTitle,
            min: dataset.yMin,
            max: dataset.yMax,
            tickAmount: dataset.yaxisTickAmount,
        }
    });

    return graph;
}

class DayGraph {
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
            categories: config.xaxis.categories,
            axisBorder: {
                show: false,
            },
            axisTicks: {
                show: false,
            },
            labels: {
                show: false,
            },
        }

        if (config.xaxis.title) {
            xaxisConfig.title = {
                text: config.xaxis.title,
            }
        }

        const options = {
            chart: {
                type: 'bar',
                height: height,
                width: '100%',
                toolbar: {
                    show: false,
                }
            },
            grid: {
                show: true,
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                yaxis: {
                    lines: {
                        show: true
                    }
                }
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
            }],
            legend: {
                show: false,
            },
            xaxis: {
                ...xaxisConfig
            },
            yaxis: {
                show: true,
                tickAmount: 6,
                min: parseInt(config.yaxis.min),
                max: parseInt(config.yaxis.max),
                title: {
                    text: config.yaxis.title ? config.yaxis.title : undefined
                },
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

        if (config.yaxis.tickAmount) {
            options.yaxis.tickAmount = config.yaxis.tickAmount;
        }

        return options;
    }

    render() {
        this.chart.render();
    }
}