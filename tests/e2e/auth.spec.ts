// Tujuan file: uji registrasi, login, logout, dan pembatasan akses.
import { LoginPage } from './pages/login-page';
import { AppPage } from './pages/app-page';
import { test, expect, admin, buyer, seller } from './support/fixtures';

test('login mengarahkan setiap peran ke halaman yang tepat', async ({ page, loginAs }) => {
    await loginAs(seller);
    await expect(page).toHaveURL(/seller\/dashboard/);
    await loginAs(admin);
    await expect(page).toHaveURL(/admin\/dashboard/);
    await loginAs(buyer);
    await expect(page).toHaveURL(/\/$/);
});

test('login dengan kata sandi salah ditolak', async ({ page }) => {
    await new LoginPage(page).submit(buyer, 'salah-sandi');
    await expect(page.getByRole('alert').first()).toBeVisible();
    await expect(page).toHaveURL(/login/);
});

test('registrasi akun baru lalu keluar', async ({ page }) => {
    await page.goto('/register');
    await page.getByLabel('Nama lengkap').fill('Pembeli Uji');
    await page.getByLabel('Email').fill('uji.baru@tokokita.test');
    await page.getByLabel('Nomor telepon').fill('081234567890');
    await page.getByLabel('Kata sandi', { exact: true }).fill('rahasia-123');
    await page.getByLabel('Ulangi kata sandi').fill('rahasia-123');
    await page.locator('main').getByRole('button', { name: 'Daftar' }).click();
    await new AppPage(page).expectSuccess('Selamat datang');
    await page.getByTestId('user-menu').click();
    await page.getByRole('button', { name: 'Keluar' }).click();
    await expect(page.getByRole('link', { name: 'Masuk' })).toBeVisible();
});

test('pembeli tidak dapat membuka panel admin', async ({ page, loginAs }) => {
    await loginAs(buyer);
    await page.goto('/admin/users');
    await expect(page.getByRole('heading', { name: 'Akses ditolak' })).toBeVisible();
});
