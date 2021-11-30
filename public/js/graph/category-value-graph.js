function CategoryValueGraphFromElementAndDataset(element) {
    const dataset = element.dataset;
    const series = JSON.parse(dataset.series);

    return new CategoryValueGraph(element, {
        series: series,
        title: dataset.title,
        graphType: dataset.graphType,
        xaxis: {
            title: dataset.xaxisTitle,
            labels: {
                show: dataset.xaxisLabelsShow
            }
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

class CategoryValueGraph {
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
        this.options = this.createOptions(config);
        this.chart = new ApexCharts(container, this.options);
    }

    createOptions(config) {
        const height = config.height ? config.height : 360;

        const xaxisConfig = {
            type: 'datetime',
            labels: {
                show: config.xaxis.labels.show,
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
                toolbar: {
                    show: false,
                },
            },
            dataLabels: {
                enabledOnSeries: [0],
            },
            tooltip: {
                // enabled: false,
                enabledOnSeries: [0],
                // followCursor: true,
                // marker: {
                //     show: false
                // },
                // x: {
                //     show: true,
                //     formatter: (index, data) => {
                //         const xValue = data.dataPointIndex - 1;
                //
                //         switch (xValue) {
                //             case 0:
                //                 return 'Sunday';
                //             case 1:
                //                 return 'Monday';
                //             case 2:
                //                 return 'Tuesday';
                //             case 3:
                //                 return 'Wednesday';
                //             case 4:
                //                 return 'Thursday';
                //             case 5:
                //                 return 'Friday';
                //             case 6:
                //                 return 'Saturday';
                //             default:
                //                 return undefined;
                //         }
                //     }
                // },
                // y: {
                //     show: false
                // }
            },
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

        const dashArray = [];
        const strokeWidth = [];
        const markers = [];
        options.series = [];
        options.colors = [];

        for(const series of config.series) {
            options.series.push({
                type: series.type,
                name: series.name,
                data: series.data,
            });

            strokeWidth.push(series.width);
            markers.push(series.markerSize); // show markers
            dashArray.push(series.dash); // Make this not dashed
            options.colors.push(series.color);
        }

        options.stroke = {
            width: strokeWidth,
            curve: 'straight',
            dashArray: dashArray,
        };

        options.markers = {
            size: markers
        };

        console.log(options);

        return options;
    }

    render() {
        this.chart.render();
    }
}