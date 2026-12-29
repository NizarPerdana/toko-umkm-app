// Tujuan file: uji pengelolaan admin - toko, pengguna, kategori, voucher, banner, dan pengaturan.
import { LoginPage } from './pages/login-page';
import { AppPage } from './pages/app-page';
import { test, expect, admin, CONTOH_GAMBAR } from './support/fixtures';

test('menyetujui pengajuan toko', async ({ page, loginAs }) => {
    await loginAs(admin);
    await page.goto('/admin/stores?status=pending');
    await page.getByRole('link', { name: 'Kaos Kayuh Baimbai' }).click();
    await page.getByRole('button', { name: 'Setujui toko' }).click();
    await new AppPage(page).expectSuccess('Toko disetujui');
    await loginAs('penjual6@tokokita.test');
    await expect(page).toHaveURL(/seller\/dashboard/);
});

test('menangguhkan dan mengaktifkan akun pembeli', async ({ page, loginAs }) => {
    const app = new AppPage(page);
    await loginAs(admin);
    await page.goto('/admin/users?q=pembeli12');
    await page.locator('tbody').getByRole('link').click();
    await page.getByLabel('Alasan penangguhan').fill('Uji penangguhan akun');
    await page.getByRole('button', { name: 'Tangguhkan akun' }).click();
    await app.expectSuccess('Akun ditangguhkan');
    const url = page.url();
    await page.context().clearCookies();
    await new LoginPage(page).submit('pembeli12@tokokita.test');
    await app.expectError('Uji penangguhan akun');
    await loginAs(admin);
    await page.goto(url);
    await page.getByRole('button', { name: 'Aktifkan akun' }).click();
    await app.expectSuccess('Akun diaktifkan');
});

test('CRUD kategori', async ({ page, loginAs }) => {
    const app = new AppPage(page);
    await loginAs(admin);
    await page.goto('/admin/categories/create');
    await page.getByLabel('Nama kategori').fill('Mainan Uji');
    await page.getByRole('button', { name: 'Simpan kategori' }).click();
    await app.expectSuccess('Kategori ditambahkan');
    await page.getByRole('row', { name: /Mainan Uji/ }).getByRole('link', { name: 'Edit' }).click();
    await page.getByLabel('Nama kategori').fill('Mainan Edukatif Uji');
    await page.getByRole('button', { name: 'Simpan kategori' }).click();
    await page.getByRole('row', { name: /Mainan Edukatif Uji/ }).getByRole('button', { name: 'Hapus' }).click();
    await app.confirm();
    await app.expectSuccess('Kategori dihapus');
    await page.getByRole('row', { name: /Camilan/ }).getByRole('button', { name: 'Hapus' }).click();
    await app.confirm();
    await app.expectError('masih dipakai');
});

test('CRUD voucher platform', async ({ page, loginAs }) => {
    const app = new AppPage(page);
    await loginAs(admin);
    await page.goto('/admin/vouchers/create');
    await page.getByLabel('Kode voucher').fill('ujivoucher');
    await page.getByLabel('Nama').fill('Voucher uji');
    await page.getByLabel('Nilai (persen atau Rp)').fill('150');
    await page.getByRole('button', { name: 'Simpan voucher' }).click();
    await expect(page.getByRole('alert')).toBeVisible();
    await page.getByLabel('Nilai (persen atau Rp)').fill('15');
    await page.getByRole('button', { name: 'Simpan voucher' }).click();
    await app.expectSuccess('Voucher ditambahkan');
    const row = page.getByRole('row', { name: /UJIVOUCHER/ });
    await expect(row).toContainText('15%');
    await row.getByRole('button', { name: 'Hapus' }).click();
    await app.confirm();
    await app.expectSuccess('Voucher dihapus');
});

test('CRUD banner beranda', async ({ page, loginAs }) => {
    const app = new AppPage(page);
    await loginAs(admin);
    await page.goto('/admin/banners/create');
    await page.getByLabel('Judul').fill('Banner Uji');
    await page.getByLabel('Gambar').setInputFiles(CONTOH_GAMBAR);
    await page.getByLabel('Tautan tujuan').fill('javascript:alert(1)');
    await page.getByRole('button', { name: 'Simpan banner' }).click();
    await expect(page.getByRole('alert')).toBeVisible();
    await page.getByLabel('Gambar').setInputFiles(CONTOH_GAMBAR);
    await page.getByLabel('Tautan tujuan').fill('/katalog');
    await page.getByRole('button', { name: 'Simpan banner' }).click();
    await app.expectSuccess('Banner ditambahkan');
    await page.getByRole('row', { name: /Banner Uji/ }).getByRole('button', { name: 'Hapus' }).click();
    await app.confirm();
    await app.expectSuccess('Banner dihapus');
});

test('perubahan pengaturan masuk audit log', async ({ page, loginAs }) => {
    await loginAs(admin);
    await page.goto('/admin/settings');
    await page.getByLabel('Minimal pencairan (Rp)').fill('55000');
    await page.getByRole('button', { name: 'Simpan pengaturan' }).click();
    await new AppPage(page).expectSuccess('Pengaturan disimpan');
    await page.goto('/admin/audit-logs?action=setting.updated');
    await expect(page.locator('tbody tr').first()).toContainText('55000');
    await page.goto('/admin/settings');
    await page.getByLabel('Minimal pencairan (Rp)').fill('50000');
    await page.getByRole('button', { name: 'Simpan pengaturan' }).click();
});

test('moderasi produk menyembunyikannya dari katalog', async ({ page, loginAs }) => {
    const app = new AppPage(page);
    await loginAs(admin);
    await page.goto('/admin/products?q=Syal');
    await page.getByPlaceholder('Alasan').fill('Uji moderasi produk');
    await page.getByRole('button', { name: 'Turunkan' }).click();
    await app.expectSuccess('Produk diturunkan');
    expect((await page.request.get('/produk/syal-sasirangan-katun')).status()).toBe(404);
    await page.getByRole('button', { name: 'Pulihkan' }).click();
    await app.expectSuccess('Produk dipulihkan');
});
