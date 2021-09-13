function GoalGraphFromElementAndDataset(element) {
    const dataset = element.dataset;

    return new GoalGraph(element, {
        activity: dataset.activity,
        title: dataset.title,
        amount: dataset.amount,
        goal: dataset.goal,
        xaxis: {
            title: dataset.xaxisTitle
        }
    });
}

class GoalGraph {
    colorPalette;
    chart;
    options;

    /**
     *
     * @param {Element} container the the html element this graph should be displayed in
     * @param config configuration for the chart
     * @param {string} config.activity what we are measuring like exercise, mental exercise, etc.
     * @param {string} config.title The title of the graph
     * @param {number} config.amount how much of the activity we have done
     * @param {number} config.goal our goal for the activity. Must be >= config.amount
     * @param {number} config.xaxis.title title for xaxis
     * @param {number} config.height height of the bar, optional
     */
    constructor(container, config) {
        this.colorPalette = ['#2d7af6FF', '#ffffffff', '#E1C000ff'];
        this.options = this.createOptions(config);
        this.chart = new ApexCharts(container, this.options);
    }

    createOptions(config) {
        let amount = config.amount;
        let amountTillGoal = config.goal - config.amount;
        let overGoal = 0;

        if (amountTillGoal < 0) {
            amount = config.goal;
            overGoal = -amountTillGoal;
            amountTillGoal = 0;
        }

        const max = Math.max(config.amount, config.goal);
        const height = config.height ? config.height : 170;

        const options = {
            chart: {
                type: 'bar',
                height: height,
                width: '100%',
                stacked: true,
                toolbar: {
                    show: false,
                },
                dropShadow: {
                    enabled: false,
                    enabledOnSeries: undefined,
                    top: 0,
                    left: 0,
                    blur: 3,
                    color: '#000',
                    opacity: 0.35
                }

            },
            series: [{
                name: 'Amount',
                data: [{
                    x: config.activity,
                    y: amount
                }],
            }, {
                name: "Till goal",
                data: [{
                    x: config.activity,
                    y: amountTillGoal,
                }],
            }, {
                name: "Over goal",
                data: [{
                    x: config.activity,
                    y: overGoal,
                }],
            }],
            grid: {
                show: false,
            },
            plotOptions: {
                bar: {
                    horizontal: true,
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
            legend: {
                show: false,
            },
            xaxis: {
                categories: [config.activity],
                axisBorder: {
                    show: false
                },
                min: 0,
                max: max,
                title: {
                    text: config.xaxis.title,
                    offsetY: 10,
                    style: {
                        fontSize: '16px',
                        fontWeight: 400,
                    }
                },
                labels: {
                    style: {
                        fontSize: 18
                    }
                }
            },
            yaxis: {
                show: false,
            },
            title: {
                text: config.title,
                align: 'center',
                style: {
                    fontSize: '18px'
                }
            }
        }

        return options;
    }

    render() {
        this.chart.render();
    }
}

