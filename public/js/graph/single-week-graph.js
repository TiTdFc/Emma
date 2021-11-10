function SingleWeekGraphFromElementAndDataset(element) {
    const dataset = element.dataset;

    if (!dataset.yaxisMin) {
        throw new Error('Missing dataset.yaxis-min');
    }

    if (!dataset.yaxisMax) {
        throw new Error('Missing dataset.yaxis-max');
    }

    if (!dataset.yaxisTickAmount) {
        throw new Error('Missing dataset.yaxis-tick-amount');
    }

    const series = [];
    const goals = [];
    for (datum in dataset) {
        if (datum.indexOf('series') === 0) {
            const parsedData = JSON.parse(dataset[datum]);

            if (datum === 'series') {
                series.push({
                    name: 'default',
                    data: parsedData
                });
            } else {
                // We skip 7 characters, because we expect the name to be series-<some name>.
                // series- is 7 characters, with a zero based index, that puts us at 6
                const name = datum.substr(6);
                series.push({
                    name,
                    data: parsedData
                });
            }
        } else if (datum.indexOf('goal') === 0) {
            const parsedData = JSON.parse(dataset[datum]);

            if (datum === 'goal') {
                goals.push({
                    name: 'default',
                    data: parsedData,
                });
            } else {
                // We skip 5 characters, because we expect the name to be series-<some name>.
                // goal- is 5 characters, with a zero based index, that puts us at 4
                const name = datum.substr(4);
                goals.push({
                    name,
                    data: parsedData
                });
            }
        }
    }

    return new SingleWeeklyGraph(element, {
        series: series,
        title: dataset.title,
        goal: goals,
        xaxis: {
            title: dataset.xaxisTitle
        },
        yaxis: {
            title: dataset.yaxisTitle,
            min: parseFloat(dataset.yaxisMin),
            max: parseFloat(dataset.yaxisMax),
            tickAmount: dataset.yaxisTickAmount
        },
        colors: dataset.colors
    });
}

class SingleWeeklyGraph {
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
        this.colorPalette = ['#2d7af6FF', '#e08247FF'];

        if (config.colors) {
            this.colorPalette = config.colors.split(',');
        }

        this.options = this.createOptions(config);
        this.chart = new ApexCharts(container, this.options);
    }

    createOptions(config) {
        const height = config.height ? config.height : 360;

        const xaxisConfig = {
            type: 'category',
            labels: {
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
            dataLabels: {
                enabled: false
            },
            tooltip: {
                enabledOnSeries: [0],
                marker: {
                    show: false
                },
                x: {
                    show: true,
                    formatter: (index, data) => {
                        const xValue = data.dataPointIndex - 1;

                        switch (xValue) {
                            case 0:
                                return 'Sunday';
                            case 1:
                                return 'Monday';
                            case 2:
                                return 'Tuesday';
                            case 3:
                                return 'Wednesday';
                            case 4:
                                return 'Thursday';
                            case 5:
                                return 'Friday';
                            case 6:
                                return 'Saturday';
                            default:
                                return undefined;
                        }
                    }
                },
                y: {
                    show: false
                }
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
        };

        const allSeries = [];
        const dashArray = [];
        const strokeWidth = [];
        const markers = [];

        for(const series of config.series) {
            // Add fake data so that we have the actual data points inside the graph
            // Otherwise it's hard to position the data labels below
            series.data.unshift({x: -1, y: null});
            series.data.push({x: 7, y: null});
            allSeries.push(series);
            strokeWidth.push(5);
            markers.push(5); // show markers
            dashArray.push(0); // Make this not dashed
        }

        for(const goal of config.goal) {
            // Add fake data so that we have the actual data points inside the graph
            // Otherwise it's hard to position the data labels below
            goal.data.unshift({x: -1, y: null});
            goal.data.push({x: 7, y: null});
            allSeries.push(goal);
            strokeWidth.push(3); // make dashed goal width smaller
            markers.push(0); // don't show markers
            dashArray.push(10); // make this dashed
        }

        options.series = allSeries;
        options.stroke = {
            width: strokeWidth,
            curve: 'straight',
            dashArray: dashArray,
        };
        options.markers = {
            size: markers
        };

        return options;
    }

    render() {
        this.chart.render();
    }
}