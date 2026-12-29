// Tujuan file: uji alur belanja lengkap - keranjang, checkout, pembayaran, pengiriman, sampai ulasan.
import { AppPage } from './pages/app-page';
import { test, expect, query, admin, buyer, seller, CONTOH_GAMBAR } from './support/fixtures';

test('belanja dari dua toko sampai ulasan tampil di detail produk', async ({ page, loginAs }) => {
    test.setTimeout(120_000);
    const app = new AppPage(page);
    await loginAs(buyer);
    await page.goto('/produk/kemeja-sasirangan-pria-lengan-pendek');
    await page.getByText('L', { exact: true }).click();
    await page.getByRole('button', { name: 'Tambah ke keranjang' }).click();
    await app.expectSuccess('masuk ke keranjang');
    await page.goto('/produk/dodol-kandangan-original-500gr');
    await page.getByLabel('Jumlah').fill('2');
    await page.getByRole('button', { name: 'Beli sekarang' }).click();
    await expect(page.getByTestId('cart-item')).toHaveCount(2);
    await expect(page.getByTestId('cart-total')).toHaveText('Rp 315.000');
    await page.getByLabel('Jumlah Dodol Kandangan Original 500gr').fill('3');
    await page.getByLabel('Jumlah Dodol Kandangan Original 500gr').blur();
    await expect(page.getByTestId('cart-total')).toHaveText('Rp 355.000');

    await page.getByRole('link', { name: 'Lanjut ke checkout' }).click();
    await expect(page.getByTestId('checkout-store')).toHaveCount(2);
    const [voucher] = await query("SELECT code FROM vouchers WHERE store_id = 1");
    await page.locator('#voucher-1').fill(voucher.code);
    await page.getByTestId('checkout-store').filter({ hasText: 'Sasirangan Banua' }).getByRole('button', { name: 'Pakai' }).click();
    await expect(page.getByText('potongan Rp 10.000')).toBeVisible();
    const shown = await page.getByTestId('checkout-total').innerText();
    await page.getByRole('button', { name: 'Buat pesanan' }).click();
    await app.expectSuccess('Pesanan dibuat');
    await expect(page.getByTestId('grand-total')).toHaveText(shown);
    const code = page.url().split('/').pop()!;
    const orders = await query('SELECT o.id, o.store_id, o.invoice_no FROM orders o JOIN order_groups g ON g.id = o.order_group_id WHERE g.group_code = ? ORDER BY o.store_id', [code]);
    expect(orders).toHaveLength(2);

    await page.getByLabel('Bank pengirim').fill('Bank Uji');
    await page.getByLabel('Bukti transfer').setInputFiles(CONTOH_GAMBAR);
    await page.getByRole('button', { name: 'Kirim bukti' }).click();
    await app.expectSuccess('Bukti pembayaran terkirim');

    await loginAs(admin);
    await page.goto(`/admin/payments?q=${code}`);
    await page.getByRole('link', { name: code }).click();
    await page.getByRole('button', { name: 'Terima pembayaran' }).click();
    await app.expectSuccess('Pembayaran disetujui');

    await loginAs(seller);
    await page.goto(`/seller/orders/${orders[0].id}`);
    await page.getByRole('button', { name: 'Mulai kemas' }).click();
    await app.expectSuccess('sedang dikemas');
    await page.getByLabel('Kurir').fill('Kurir Uji');
    await page.getByLabel('Nomor resi').fill('UJI123456');
    await page.getByRole('button', { name: 'Tandai dikirim' }).click();
    await app.expectSuccess('Pesanan dikirim');

    await loginAs(buyer);
    await page.goto(`/orders/${orders[0].id}`);
    await expect(page.getByText('UJI123456').first()).toBeVisible();
    await page.getByRole('button', { name: 'Pesanan diterima' }).click();
    await app.confirm();
    await app.expectSuccess('Terima kasih');
    await page.getByRole('radio', { name: '5' }).check();
    await page.locator('textarea[name=comment]').fill('Ulasan dari uji otomatis, jahitannya rapi.');
    await page.getByRole('button', { name: 'Kirim ulasan' }).click();
    await app.expectSuccess('Ulasan tersimpan');
    await page.goto('/produk/kemeja-sasirangan-pria-lengan-pendek');
    await expect(page.getByText('Ulasan dari uji otomatis, jahitannya rapi.')).toBeVisible();

    await page.goto(`/orders/${orders[1].id}`);
    await page.getByText('Batalkan pesanan', { exact: true }).first().click();
    await page.getByLabel('Alasan pembatalan').fill('Uji pembatalan pesanan');
    await page.getByRole('button', { name: 'Batalkan pesanan' }).click();
    await app.expectSuccess('berhasil dibatalkan');
    const [refund] = await query('SELECT status FROM refunds WHERE order_id = ?', [orders[1].id]);
    expect(refund.status).toBe('pending');
});

test('daftar pesanan dapat difilter dan berpindah halaman', async ({ page, loginAs }) => {
    await loginAs(seller);
    await page.goto('/seller/orders?status=selesai');
    await expect(page.locator('tbody tr').first()).toContainText('Selesai');
    await page.getByRole('link', { name: 'Berikutnya' }).click();
    await expect(page).toHaveURL(/page=2/);
    await expect(page.locator('tbody tr').first()).toContainText('Selesai');
});
