// Tujuan file: uji penolakan pembayaran, refund, komplain, dan pencairan dana.
import { AppPage } from './pages/app-page';
import { test, expect, query, admin, seller, CONTOH_GAMBAR } from './support/fixtures';

test('admin wajib memberi alasan saat menolak bukti pembayaran', async ({ page, loginAs }) => {
    await loginAs(admin);
    const app = new AppPage(page);
    const [payment] = await query("SELECT id FROM payments WHERE status = 'pending' ORDER BY id LIMIT 1");
    await page.goto(`/admin/payments/${payment.id}`);
    await page.getByRole('button', { name: 'Tolak bukti' }).click();
    await expect(page.getByRole('alert')).toContainText('Periksa kembali');
    await page.getByLabel(/Alasan/).fill('Nominal pada bukti tidak terbaca');
    await page.getByRole('button', { name: 'Tolak bukti' }).click();
    await app.expectSuccess('Bukti pembayaran ditolak');
    const [after] = await query('SELECT status FROM payments WHERE id = ?', [payment.id]);
    expect(after.status).toBe('unpaid');
});

test('penjual mengajukan pencairan lalu admin mentransfer', async ({ page, loginAs }) => {
    const app = new AppPage(page);
    const [before] = await query('SELECT available_balance, held_withdrawal FROM store_wallets WHERE store_id = 1');
    await loginAs(seller);
    await page.goto('/seller/withdrawals/create');
    await page.getByLabel('Nominal (Rp)').fill('1000');
    await page.getByRole('button', { name: 'Ajukan pencairan' }).click();
    await app.expectError('Minimal pencairan');
    await page.getByLabel('Nominal (Rp)').fill('75000');
    await page.getByRole('button', { name: 'Ajukan pencairan' }).click();
    await app.expectSuccess('Pengajuan pencairan dikirim');
    const [row] = await query('SELECT id FROM withdrawals WHERE store_id = 1 ORDER BY id DESC LIMIT 1');

    await loginAs(admin);
    await page.goto(`/admin/withdrawals/${row.id}`);
    await page.getByLabel('Nomor referensi').fill('TRF-UJI');
    await page.getByLabel('Bukti transfer').setInputFiles(CONTOH_GAMBAR);
    await page.getByRole('button', { name: 'Tandai sudah ditransfer' }).click();
    await app.expectSuccess('Pencairan selesai');
    const [after] = await query('SELECT available_balance, held_withdrawal FROM store_wallets WHERE store_id = 1');
    expect(Number(after.available_balance)).toBe(Number(before.available_balance) - 75000);
    expect(after.held_withdrawal).toBe(before.held_withdrawal);
});

test('admin menyelesaikan refund', async ({ page, loginAs }) => {
    const [refund] = await query("SELECT r.id FROM refunds r WHERE r.status = 'pending' ORDER BY r.id LIMIT 1");
    test.skip(!refund, 'Tidak ada refund yang menunggu.');
    await loginAs(admin);
    await page.goto(`/admin/refunds/${refund.id}`);
    await page.getByLabel('Nomor referensi').fill('RF-UJI');
    await page.getByLabel('Bukti transfer').setInputFiles(CONTOH_GAMBAR);
    await page.getByRole('button', { name: 'Selesaikan refund' }).click();
    await new AppPage(page).expectSuccess('Refund selesai');
});
