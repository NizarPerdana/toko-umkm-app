// Tujuan file: interaksi halaman - Alpine.js, grafik Chart.js, dan dialog konfirmasi.
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

const rupiah = (value) => 'Rp ' + Math.round(value).toLocaleString('id-ID');
window.rupiah = rupiah;

/** Permintaan JSON dengan token CSRF; melempar pesan dari server bila gagal. */
window.sendJson = async (url, method, body) => {
    const response = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(body),
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.message ?? 'Permintaan gagal.');
    return data;
};

/** Validasi langsung pada form produk (Latihan 3): nama, harga, dan stok. */
Alpine.data('productForm', () => ({
    errors: {},
    check(event) {
        const { name, value } = event.target;
        const rules = {
            name: () => value.trim().length < 5 && 'Nama minimal 5 karakter.',
            base_price: () => !(Number(value) > 0) && 'Harga harus lebih dari 0.',
            stock: () => !/^\d+$/.test(value) && 'Stok harus angka bulat dan tidak negatif.',
        };
        if (rules[name]) this.errors[name] = rules[name]() || '';
    },
    submit(event) {
        event.target.querySelectorAll('[name=name],[name=base_price],[name=stock]').forEach((el) => this.check({ target: el }));
        if (Object.values(this.errors).some(Boolean)) {
            event.preventDefault();
            event.stopPropagation();
        }
    },
}));

Alpine.start();

// Grafik: konfigurasi berasal dari ReportService::formatChartPayload.
const PALETTE = ['#0f766e', '#f59e0b', '#1d4ed8', '#be185d', '#7c3aed', '#65a30d', '#ea580c', '#475569', '#0891b2'];
document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
    const config = JSON.parse(canvas.dataset.chart);
    const round = ['pie', 'doughnut'].includes(config.type);
    const format = (value) => (config.money ? rupiah(value) : Number(value).toLocaleString('id-ID'));
    const short = (value) => (config.money && Math.abs(value) >= 1e6 ? `Rp ${(value / 1e6).toLocaleString('id-ID')} jt` : format(value));
    const valueAxis = { beginAtZero: true, ticks: { callback: short, precision: 0 }, grid: { color: '#e2e8f0' } };
    const labelAxis = { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: !config.horizontal } };

    new Chart(canvas, {
        type: config.type,
        data: {
            labels: config.labels,
            datasets: config.series.map((series, i) => ({
                ...series,
                borderColor: round ? '#fff' : PALETTE[i],
                backgroundColor: round ? PALETTE : config.type === 'line' ? PALETTE[i] + '22' : PALETTE[i],
                fill: config.type === 'line' && i === 0,
                cubicInterpolationMode: 'monotone',
                pointRadius: config.labels.length > 40 ? 0 : 2,
                borderRadius: config.type === 'bar' ? 3 : 0,
                maxBarThickness: 36,
            })),
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: config.horizontal ? 'y' : 'x',
            interaction: round ? undefined : { mode: 'index', axis: config.horizontal ? 'y' : 'x', intersect: false },
            plugins: {
                legend: { display: round || config.series.length > 1, position: round ? 'right' : 'top', labels: { boxWidth: 12 } },
                tooltip: { callbacks: { label: (ctx) => ` ${round ? ctx.label : ctx.dataset.label}: ${format(ctx.raw)}` } },
            },
            scales: round ? {} : config.horizontal ? { x: valueAxis, y: labelAxis } : { x: labelAxis, y: valueAxis },
        },
    });
});

// Form dengan data-confirm meminta persetujuan lewat <dialog> sebelum dikirim.
const dialog = document.getElementById('confirm-dialog');
let pending = null;
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;
    if (!message || event.target === pending) return;
    event.preventDefault();
    pending = event.target;
    dialog.querySelector('p').textContent = message;
    dialog.showModal();
});
dialog?.addEventListener('close', () => {
    if (dialog.returnValue === 'ya') pending.submit();
    pending = null;
    dialog.returnValue = '';
});
