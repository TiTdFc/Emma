class CategoryValueGraph {
    chart;

    /**
     * @param {Element} container the the html element this graph should be displayed in
     */
    constructor(container) {
        const options = JSON.parse(container.dataset.options);
        console.log(options);
        this.chart = new ApexCharts(container, options);
    }

    render() {
        this.chart.render();
    }
}