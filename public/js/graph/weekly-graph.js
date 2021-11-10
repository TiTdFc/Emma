function WeeklyGraphFromElementAndDataset(element) {
    const dataset = element.dataset;

    if (!dataset.series) {
        throw new Error('Missing dataset.series');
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

    const config = {
        series: JSON.parse(dataset.series),
        title: dataset.title,
        xaxis: {
            title: dataset.xaxisTitle,
            labels: {}
        },
        yaxis: {
            title: dataset.yaxisTitle,
            min: parseFloat(dataset.yaxisMin),
            max: parseFloat(dataset.yaxisMax),
            tickAmount: dataset.yaxisTickAmount
        }
    };

    if (dataset.goal) {
        config.goal = JSON.parse(dataset.goal);
    }

    if (dataset.xaxisLabelFormat) {
        config.xaxis.labels.format = dataset.xaxisLabelFormat;
    }

    return new WeeklyGraph(element, config);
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
            type: 'datetime',
            axisTicks: {
                show: true,
            },
            labels: {
                show: true,
                format: config.xaxis.labels.format || 'MMM yyyy'
            },
            tooltip: {
                show: true,
            },
            crosshairs: {
                show: false,
            }
        }

        if (config.xaxis.title) {
            xaxisConfig.title = {
                text: config.xaxis.title,
                style: {
                    fontSize: 18,
                    fontWeight: 400
                }
            }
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
                enabledOnSeries: [0],
                marker: {
                    show: false
                },
                x: {
                    show: true
                },
                y: {
                    show: false
                }
            },
            dataLabels: {
                enabled: false
            },
            colors: this.colorPalette,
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
                },
            },
            title: {
                text: config.title,
                align: 'center',
                style: {
                    fontSize: '22px'
                }
            }
        }

        const series = [];
        if (config.series) {
            series.push({
                name: 'Amount',
                data: config.series,
            });
        }

        if (config.goal) {
            series.push({
                name: 'Goal',
                data: config.goal
            });
        }

        options.series = series;

        return options;
    }

    render() {
        this.chart.render();
    }
}