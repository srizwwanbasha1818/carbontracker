// Carbon Emission Calculator

// Emission factors (kg CO₂e per unit)
const EMISSION_FACTORS = {
    car: 0.21,      // per km
    bus: 0.08,      // per km
    train: 0.05,    // per km
    flight: 0.25,   // per km
    electricity: 0.45, // per kWh
    diet_meat: 6.0,    // per meat meal
    diet_veg: 2.0      // per veg meal
};

// Get user's carbon logs
function getUserLogs() {
    const user = getCurrentUser();
    if (!user) return [];
    const key = `carbon_logs_${user.id}`;
    return JSON.parse(localStorage.getItem(key) || '[]');
}

// Save carbon log
function saveCarbonLog(log) {
    const user = getCurrentUser();
    if (!user) return false;
    const key = `carbon_logs_${user.id}`;
    const logs = getUserLogs();
    logs.push({
        ...log,
        id: Date.now(),
        timestamp: new Date().toISOString()
    });
    localStorage.setItem(key, JSON.stringify(logs));
    return true;
}

// Calculate emission based on activity type and quantity
function calculateEmission(type, quantity) {
    let emission = 0;
    
    switch(type) {
        case 'car':
            emission = quantity * EMISSION_FACTORS.car;
            break;
        case 'bus':
            emission = quantity * EMISSION_FACTORS.bus;
            break;
        case 'train':
            emission = quantity * EMISSION_FACTORS.train;
            break;
        case 'flight':
            emission = quantity * EMISSION_FACTORS.flight;
            break;
        case 'electricity':
            emission = quantity * EMISSION_FACTORS.electricity;
            break;
        case 'diet':
            // If quantity > 1, assume vegetarian, else meat-based
            emission = quantity * (quantity > 1 ? EMISSION_FACTORS.diet_veg : EMISSION_FACTORS.diet_meat);
            break;
        default:
            emission = 0;
    }
    
    return emission;
}

// Get total emissions for a date range
function getTotalEmissions(startDate, endDate) {
    const logs = getUserLogs();
    let total = 0;
    
    logs.forEach(log => {
        const logDate = new Date(log.date);
        if (logDate >= startDate && logDate <= endDate) {
            total += log.emission;
        }
    });
    
    return total;
}

// Get current month total emissions
function getCurrentMonthTotal() {
    const now = new Date();
    const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
    const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);
    return getTotalEmissions(startOfMonth, endOfMonth);
}

// Get daily average for current month
function getDailyAverage() {
    const total = getCurrentMonthTotal();
    const now = new Date();
    const daysInMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
    return total / daysInMonth;
}

// Get emissions by category for current month
function getEmissionsByCategory() {
    const logs = getUserLogs();
    const now = new Date();
    const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
    const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);
    const categories = {
        car: 0, bus: 0, train: 0, flight: 0, electricity: 0, diet: 0
    };
    
    logs.forEach(log => {
        const logDate = new Date(log.date);
        if (logDate >= startOfMonth && logDate <= endOfMonth) {
            if (categories[log.type] !== undefined) {
                categories[log.type] += log.emission;
            }
        }
    });
    
    return categories;
}

// Get weekly trend data
function getWeeklyTrend() {
    const logs = getUserLogs();
    const weeklyData = [];
    const today = new Date();
    
    for (let i = 6; i >= 0; i--) {
        const date = new Date(today);
        date.setDate(today.getDate() - i);
        date.setHours(0, 0, 0, 0);
        
        let dailyTotal = 0;
        logs.forEach(log => {
            const logDate = new Date(log.date);
            logDate.setHours(0, 0, 0, 0);
            if (logDate.getTime() === date.getTime()) {
                dailyTotal += log.emission;
            }
        });
        weeklyData.push(dailyTotal);
    }
    
    return weeklyData;
}

// Get recent activities (last 5)
function getRecentActivities() {
    const logs = getUserLogs();
    return logs.sort((a, b) => new Date(b.date) - new Date(a.date)).slice(0, 5);
}

// Get report data for a period
function getReportData(period) {
    const logs = getUserLogs();
    const now = new Date();
    const data = [];
    let labels = [];
    
    if (period === 'week') {
        // Last 7 days
        for (let i = 6; i >= 0; i--) {
            const date = new Date(now);
            date.setDate(now.getDate() - i);
            const dateStr = date.toISOString().split('T')[0];
            labels.push(dateStr.slice(5));
            
            let total = 0;
            logs.forEach(log => {
                if (log.date === dateStr) total += log.emission;
            });
            data.push(total);
        }
    } else if (period === 'month') {
        // Last 30 days
        for (let i = 29; i >= 0; i--) {
            const date = new Date(now);
            date.setDate(now.getDate() - i);
            const dateStr = date.toISOString().split('T')[0];
            if (i % 5 === 0 || i === 0) labels.push(dateStr.slice(5));
            else labels.push('');
            
            let total = 0;
            logs.forEach(log => {
                if (log.date === dateStr) total += log.emission;
            });
            data.push(total);
        }
    } else if (period === 'year') {
        // Last 12 months
        for (let i = 11; i >= 0; i--) {
            const date = new Date(now.getFullYear(), now.getMonth() - i, 1);
            const monthStr = date.toLocaleString('default', { month: 'short' });
            labels.push(monthStr);
            
            let total = 0;
            logs.forEach(log => {
                const logDate = new Date(log.date);
                if (logDate.getMonth() === date.getMonth() && logDate.getFullYear() === date.getFullYear()) {
                    total += log.emission;
                }
            });
            data.push(total);
        }
    }
    
    return { labels, data };
}

// Initialize dashboard
function initDashboard() {
    const user = getCurrentUser();
    if (!user) return;
    
    // Update stats cards
    const monthlyTotal = getCurrentMonthTotal();
    const dailyAvg = getDailyAverage();
    const offsetTrees = Math.ceil(monthlyTotal / 21); // 21kg CO2 per tree per year
    
    document.getElementById('total-emissions') && (document.getElementById('total-emissions').innerText = monthlyTotal.toFixed(1));
    document.getElementById('daily-avg') && (document.getElementById('daily-avg').innerText = dailyAvg.toFixed(1));
    document.getElementById('offset-needed') && (document.getElementById('offset-needed').innerText = offsetTrees);
    document.getElementById('welcome-message') && (document.getElementById('welcome-message').innerText = `Welcome back, ${user.name}! Here's your carbon footprint summary`);
    
    // Update recent activities
    const recentList = document.getElementById('recent-list');
    if (recentList) {
        const recent = getRecentActivities();
        recentList.innerHTML = '';
        if (recent.length === 0) {
            recentList.innerHTML = '<li>No activities logged yet. <a href="track.html">Track your first activity!</a></li>';
        } else {
            recent.forEach(activity => {
                const li = document.createElement('li');
                li.innerHTML = `
                    <span><strong>${activity.type.toUpperCase()}</strong>: ${activity.quantity} → ${activity.emission.toFixed(1)} kg CO₂e</span>
                    <small>${activity.date}</small>
                `;
                recentList.appendChild(li);
            });
        }
    }
    
    // Initialize charts
    initCategoryChart();
    initTrendChart();
}

// Initialize category chart
function initCategoryChart() {
    const canvas = document.getElementById('categoryChart');
    if (!canvas) return;
    
    const categories = getEmissionsByCategory();
    const ctx = canvas.getContext('2d');
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Car', 'Bus', 'Train', 'Flight', 'Electricity', 'Diet'],
            datasets: [{
                data: Object.values(categories),
                backgroundColor: ['#2d6a4f', '#40916c', '#52b788', '#74c69d', '#95d5b2', '#b7e4c7'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
}

// Initialize trend chart
function initTrendChart() {
    const canvas = document.getElementById('trendChart');
    if (!canvas) return;
    
    const weeklyData = getWeeklyTrend();
    const ctx = canvas.getContext('2d');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Today'],
            datasets: [{
                label: 'kg CO₂e',
                data: weeklyData,
                borderColor: '#2d6a4f',
                backgroundColor: 'rgba(45, 106, 79, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#2d6a4f',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top' }
            }
        }
    });
}

// Track form handler
document.addEventListener('DOMContentLoaded', function() {
    const emissionForm = document.getElementById('emission-form');
    if (emissionForm) {
        const activityType = document.getElementById('activity-type');
        const unitLabel = document.getElementById('unit-label');
        
        // Update unit label based on activity type
        if (activityType) {
            activityType.addEventListener('change', function() {
                const type = this.value;
                if (type === 'electricity') {
                    unitLabel.textContent = 'kilowatt-hours (kWh)';
                } else if (type === 'diet') {
                    unitLabel.textContent = 'meals (1 = meat, 2+ = vegetarian)';
                } else {
                    unitLabel.textContent = 'kilometers (km)';
                }
            });
        }
        
        emissionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const type = document.getElementById('activity-type').value;
            const quantity = parseFloat(document.getElementById('quantity').value);
            const dateInput = document.getElementById('date');
            const date = dateInput.value || new Date().toISOString().split('T')[0];
            
            if (!type) {
                showMessage('Please select an activity type', 'error');
                return;
            }
            
            if (isNaN(quantity) || quantity <= 0) {
                showMessage('Please enter a valid quantity', 'error');
                return;
            }
            
            const emission = calculateEmission(type, quantity);
            
            // Display result
            document.getElementById('emission-value').textContent = emission.toFixed(2);
            const scaleFill = document.getElementById('scale-fill');
            if (scaleFill) {
                const percentage = Math.min(100, (emission / 50) * 100);
                scaleFill.style.width = percentage + '%';
            }
            document.getElementById('result-card').style.display = 'block';
            
            // Save button handler
            const saveBtn = document.getElementById('save-btn');
            saveBtn.onclick = function() {
                const log = {
                    type: type,
                    quantity: quantity,
                    emission: emission,
                    date: date
                };
                
                if (saveCarbonLog(log)) {
                    showMessage('Activity saved successfully!', 'success');
                    setTimeout(() => {
                        window.location.href = 'dashboard.html';
                    }, 1500);
                } else {
                    showMessage('Please login to save activities', 'error');
                }
            };
        });
    }
    
    // Reports page
    const refreshBtn = document.getElementById('refresh-report');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            const period = document.getElementById('report-period').value;
            generateReport(period);
        });
        
        // Generate initial report
        generateReport('week');
    }
});

// Generate report
function generateReport(period) {
    const { labels, data } = getReportData(period);
    const total = data.reduce((a, b) => a + b, 0);
    const avg = total / data.filter(d => d > 0).length;
    const trend = data.length >= 2 ? (data[data.length - 1] > data[0] ? 'increasing 📈' : 'decreasing 📉') : 'stable ➡️';
    
    // Update summary
    document.getElementById('total-summary') && (document.getElementById('total-summary').textContent = total.toFixed(1) + ' kg');
    document.getElementById('avg-summary') && (document.getElementById('avg-summary').textContent = avg.toFixed(1) + ' kg');
    document.getElementById('trend-summary') && (document.getElementById('trend-summary').textContent = trend);
    
    // Update chart
    const canvas = document.getElementById('reportChart');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        
        // Destroy existing chart if any
        if (window.reportChartInstance) {
            window.reportChartInstance.destroy();
        }
        
        window.reportChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Carbon Emissions (kg CO₂e)',
                    data: data,
                    backgroundColor: '#2d6a4f',
                    borderRadius: 8,
                    barPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { callbacks: { label: (ctx) => `${ctx.raw.toFixed(1)} kg CO₂e` } }
                },
                scales: {
                    y: { title: { display: true, text: 'kg CO₂e' }, beginAtZero: true },
                    x: { title: { display: true, text: period === 'year' ? 'Month' : 'Date' } }
                }
            }
        });
    }
    
    // Update insights
    const insightsDiv = document.getElementById('insights');
    if (insightsDiv) {
        let insightText = '';
        if (total === 0) {
            insightText = 'No data available for this period. Start tracking your activities!';
        } else if (trend.includes('decreasing')) {
            insightText = `Great job! Your emissions are ${trend}. Keep up the good work! Total: ${total.toFixed(1)} kg CO₂e.`;
        } else if (trend.includes('increasing')) {
            insightText = `Your emissions are ${trend}. Consider using more eco-friendly transportation and reducing energy usage. Total: ${total.toFixed(1)} kg CO₂e.`;
        } else {
            insightText = `Your emissions are ${trend}. Total: ${total.toFixed(1)} kg CO₂e over ${period}.`;
        }
        insightsDiv.innerHTML = `<h3><i class="fas fa-lightbulb"></i> Insights</h3><p>${insightText}</p>`;
    }
    
    // Update recommendations
    const recommendationsDiv = document.getElementById('recommendations');
    const recommendationsList = document.getElementById('recommendations-list');
    if (recommendationsDiv && recommendationsList && total > 0) {
        recommendationsDiv.style.display = 'block';
        const recommendations = [];
        if (avg > 10) recommendations.push('🚗 Try using public transport or carpooling to reduce daily emissions');
        if (avg > 15) recommendations.push('💡 Switch to energy-efficient appliances and LED bulbs');
        if (avg > 20) recommendations.push('🍽️ Consider reducing meat consumption and eating more plant-based meals');
        recommendations.push('🌳 Plant trees to offset your carbon footprint');
        recommendations.push('📱 Track regularly to stay motivated and see progress');
        
        recommendationsList.innerHTML = recommendations.map(rec => `<li>${rec}</li>`).join('');
    }
    
    // Download CSV
    const downloadBtn = document.getElementById('download-report');
    if (downloadBtn) {
        downloadBtn.onclick = () => {
            let csv = `Period,Emissions (kg CO₂e)\n`;
            labels.forEach((label, i) => {
                csv += `${label},${data[i].toFixed(2)}\n`;
            });
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `carbon_report_${period}_${new Date().toISOString().split('T')[0]}.csv`;
            a.click();
            URL.revokeObjectURL(url);
        };
    }
}

// Show message helper
function showMessage(message, type) {
    const messageBox = document.getElementById('message-box');
    if (messageBox) {
        messageBox.textContent = message;
        messageBox.className = `message-box alert-${type}`;
        messageBox.style.display = 'flex';
        setTimeout(() => {
            messageBox.style.display = 'none';
        }, 3000);
    }
}