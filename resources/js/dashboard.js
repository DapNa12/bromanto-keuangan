let chartPromise = null;

window.loadChartJs = async () => {
    if (!chartPromise) {
        chartPromise = import('chart.js').then((m) => {
            m.Chart.register(
                m.LineController,
                m.LineElement,
                m.PointElement,
                m.DoughnutController,
                m.ArcElement,
                m.CategoryScale,
                m.LinearScale,
                m.Filler,
                m.Legend,
                m.Tooltip
            );
            window.Chart = m.Chart;
            return m.Chart;
        });
    }
    return chartPromise;
};

let markdownRendererPromise = null;

window.renderAiMarkdown = async (markdown) => {
    if (!markdownRendererPromise) {
        markdownRendererPromise = Promise.all([
            import('marked'),
            import('dompurify'),
        ]);
    }
    const [{ marked }, { default: DOMPurify }] = await markdownRendererPromise;
    return DOMPurify.sanitize(marked.parse(markdown || 'No response'));
};
