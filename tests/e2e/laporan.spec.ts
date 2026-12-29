// Tujuan file: uji grafik, dashboard, serta unduhan laporan PDF dan Excel.
import { readFileSync } from 'node:fs';
import { AppPage } from './pages/app-page';
import { test, expect, query, admin, seller } from './support/fixtures';

const reports = {
    seller: ['sales', 'products', 'categories', 'inventory', 'stock-movements', 'customers', 'cashflow', 'cancellations'],
    admin: ['stores', 'commissions', 'reconciliation'],
};

for (const [area, slugs] of Object.entries(reports)) {
    for (const slug of slugs) {
        test(`laporan ${area}/${slug} tampil dan terunduh sebagai PDF dan Excel`, async ({ page, loginAs }) => {
            await loginAs(area === 'admin' ? admin : seller);
            await page.goto(`/${area}/reports/${slug}?preset=12m`);
            await expect(page.getByTestId('report-table').locator('tbody tr').first()).toBeVisible();
            const app = new AppPage(page);

            const pdf = await app.download('Unduh PDF', 'pdf-output');
            expect(pdf.name).toMatch(new RegExp(`^laporan-${slug}-\\d{8}-\\d{8}\\.pdf$`));
            expect(readFileSync(pdf.path).subarray(0, 5).toString()).toBe('%PDF-');

            const excel = await app.download('Unduh Excel', 'spreadsheet-output');
            expect(excel.name).toMatch(new RegExp(`^laporan-${slug}-\\d{8}-\\d{8}\\.xlsx$`));
            expect(readFileSync(excel.path).subarray(0, 2).toString()).toBe('PK');
        });
    }
}

test('invoice dan label pengiriman terunduh', async ({ page, loginAs }) => {
    await loginAs(seller);
    const [order] = await query("SELECT id, invoice_no FROM orders WHERE store_id = 1 AND status = 'selesai' LIMIT 1");
    await page.goto(`/seller/orders/${order.id}`);
    const app = new AppPage(page);
    expect((await app.download('Invoice PDF', 'pdf-output')).name).toBe(`invoice-${order.invoice_no}.pdf`);
    expect((await app.download('Label pengiriman PDF', 'pdf-output')).name).toBe(`label-${order.invoice_no}.pdf`);
});

test('dashboard menampilkan KPI yang cocok dengan basis data dan dua grafik', async ({ page, loginAs }) => {
    await loginAs(admin);
    const [stores] = await query("SELECT COUNT(*) n FROM stores WHERE status = 'active'");
    await expect(page.getByTestId('kpi').getByText('Toko aktif').locator('..')).toContainText(String(stores.n));
    await expect(page.locator('canvas[data-chart]')).toHaveCount(2);
    // Kanvas benar-benar tergambar, bukan sekadar ada di halaman.
    const drawn = await page.locator('canvas[data-chart]').first().evaluate((c: HTMLCanvasElement) => c.getContext('2d')!.getImageData(0, 0, c.width, c.height).data.some((v) => v > 0));
    expect(drawn).toBe(true);
    await page.getByRole('link', { name: 'Refresh data' }).click();
    await new AppPage(page).expectSuccess('Data dimuat ulang');
});
