document.addEventListener("DOMContentLoaded", function () {
    const monthFilterEl = document.getElementById('kpiMonthFilter');

    // Perform an immediate fetch execution as soon as the DOM finishes building
    updateSalesMeterRealtime();

    // Long-polling interval loop to check for database updates every 5 seconds
    setInterval(updateSalesMeterRealtime, 5000);

    // 🔄 TRIGGER IMMEDIATE DATABASE RE-QUERY WHEN DROPDOWN VALUE CHANGES
    if (monthFilterEl) {
        monthFilterEl.addEventListener('change', function () {
            triggerKpiFilterUpdate();
        });
    }

    document.addEventListener('kpiSbuFilterUpdated', function (e) {
        updateSalesMeterRealtime();
    });
});

function triggerKpiFilterUpdate() {
    updateSalesMeterRealtime();
    const monthFilterEl = document.getElementById('kpiMonthFilter');
    const selectedPeriod = monthFilterEl ? monthFilterEl.value : 'current';
    const dateFromEl = document.getElementById('dateFrom');
    const dateToEl = document.getElementById('dateTo');
    const dateFrom = dateFromEl ? dateFromEl.value : '';
    const dateTo = dateToEl ? dateToEl.value : '';

    const event = new CustomEvent('kpiFilterUpdated', {
        detail: {
            period: selectedPeriod,
            dateFrom: dateFrom,
            dateTo: dateTo
        }
    });
    document.dispatchEvent(event);
}

function formatCurrencyShorthand(value) {
    const num = parseFloat(value);
    if (isNaN(num) || num <= 0) return "0";
    if (num >= 1000000) {
        return (num / 1000000).toFixed(num % 1000000 === 0 ? 0 : 1) + 'M';
    }
    if (num >= 1000) {
        return (num / 1000).toFixed(num % 1000 === 0 ? 0 : 1) + 'K';
    }
    return num.toString();
}

function updateSalesMeterRealtime() {
    let targetGoal = 0;
    const targets = window.dashboardConfig && window.dashboardConfig.targets 
        ? window.dashboardConfig.targets 
        : { km_pp: 5000000, km_mfp: 5000000, riso_machine: 5000000, km_consumables: 5000000, riso_consumables: 5000000 };
    
    const selectedSbu = window.currentSbuFilter || 'all';
    
    if (selectedSbu === 'all') {
        targetGoal = (targets.km_pp || 0) + (targets.km_mfp || 0) + (targets.riso_machine || 0) + (targets.km_consumables || 0) + (targets.riso_consumables || 0);
    } else {
        const sbus = selectedSbu.split(',');
        if (sbus.includes('km_pp')) targetGoal += (targets.km_pp || 0);
        if (sbus.includes('km_mfp')) targetGoal += (targets.km_mfp || 0);
        if (sbus.includes('riso_machine')) targetGoal += (targets.riso_machine || 0);
        if (sbus.includes('km_consumables')) targetGoal += (targets.km_consumables || 0);
        if (sbus.includes('riso_consumables')) targetGoal += (targets.riso_consumables || 0);
    }
    
    // Fallback if something went wrong
    if (targetGoal === 0) targetGoal = 20000000;

    // 🎯 Dynamically reads whatever option PHP selected automatically on page boot
    const monthFilterEl = document.getElementById('kpiMonthFilter');
    const selectedPeriod = monthFilterEl ? monthFilterEl.value : 'current';

    // Show/hide the custom date range section
    const customDateRangeEl = document.getElementById('customDateRange');
    if (customDateRangeEl) {
        if (selectedPeriod === 'custom') {
            customDateRangeEl.style.display = 'block';
        } else {
            customDateRangeEl.style.display = 'none';
        }
    }

    let url = `../php/get_1KpiSalesTotal.php?period=${selectedPeriod}&sbu=${selectedSbu}`;
    if (selectedPeriod === 'custom') {
        const dateFromEl = document.getElementById('dateFrom');
        const dateToEl = document.getElementById('dateTo');
        const dateFrom = dateFromEl ? dateFromEl.value : '';
        const dateTo = dateToEl ? dateToEl.value : '';
        url += `&dateFrom=${encodeURIComponent(dateFrom)}&dateTo=${encodeURIComponent(dateTo)}`;
    }

    fetch(url)
        .then(response => response.json())
        .then(res => {
            if (res && res.success) {
                const totalSales = res.totalSales;

                let percentage = (totalSales / targetGoal) * 100;
                let cappedPercentage = Math.min(percentage, 200);

                let needleRotation = -90 + (cappedPercentage * 1.125);
                let fillSweepDegrees = cappedPercentage * 1.125;

                const bodyEl = document.querySelector('.gauge-body');
                const needleEl = document.querySelector('.gauge-needle');
                const targetLineEl = document.querySelector('.gauge-target-line');
                const displayValueEl = document.querySelector('.gauge-value-display');
                const targetDisplayEl = document.getElementById('targetAmountDisplay');
                const textMetricEl = document.getElementById('metricSubtextDisplay');

                if (!bodyEl || !needleEl) return;

                if (targetLineEl) {
                    const dynamicLabelText = formatCurrencyShorthand(targetGoal);
                    targetLineEl.setAttribute('data-target', dynamicLabelText);
                }

                bodyEl.style.setProperty('--body-fill-sweep', `${fillSweepDegrees}deg`);
                needleEl.style.transform = `translateX(-50%) rotate(${needleRotation}deg)`;

                if (displayValueEl) {
                    displayValueEl.innerHTML = `${percentage.toFixed(1)}%`;
                }
                if (targetDisplayEl) {
                    targetDisplayEl.innerHTML = `Target: ₱${targetGoal.toLocaleString('en-US', { maximumFractionDigits: 0 })}`;
                }
                if (textMetricEl) {
                    textMetricEl.innerHTML = `Current Sales: <strong>₱${totalSales.toLocaleString('en-US', { minimumFractionDigits: 2 })}</strong>`;
                }

                if (displayValueEl) displayValueEl.className = "gauge-value-display";

                if (percentage < 45.00) {
                    bodyEl.style.setProperty('--bar-color', '#dc3545');
                    if (displayValueEl) displayValueEl.classList.add('text-state-low');
                } else if (percentage >= 45.00 && percentage < 100.00) {
                    bodyEl.style.setProperty('--bar-color', '#fd7e14');
                    if (displayValueEl) displayValueEl.classList.add('text-state-mid');
                } else {
                    bodyEl.style.setProperty('--bar-color', '#198754');
                    if (displayValueEl) displayValueEl.classList.add('text-state-high');
                }
            }
        })
        .catch(err => console.error("Error updating real-time KPI sales tracking array:", err));
}