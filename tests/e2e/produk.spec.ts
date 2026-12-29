// Tujuan file: uji CRUD produk, varian, stok, validasi langsung, dan filter.
import { AppPage } from './pages/app-page';
import { test, expect, query, seller, CONTOH_GAMBAR } from './support/fixtures';

test('tambah, lihat, ubah, dan hapus produk', async ({ page, loginAs }) => {
    await loginAs(seller);
    const app = new AppPage(page);
    await page.goto('/seller/products/create');
    await page.getByLabel('Nama produk').fill('Selendang Uji Otomatis');
    await page.getByLabel('Kategori').selectOption({ label: 'Pakaian & Fashion / Batik & Sasirangan' });
    await page.getByLabel('Harga jual (Rp)').fill('99000');
    await page.getByLabel('Harga modal (Rp)').fill('60000');
    await page.getByLabel('Berat (gram)').fill('200');
    await page.getByLabel('Stok awal').fill('12');
    await page.getByLabel('Foto produk').setInputFiles(CONTOH_GAMBAR);
    await page.getByRole('button', { name: 'Simpan produk' }).click();
    await app.expectSuccess('Produk berhasil ditambahkan');
    await expect(page.getByRole('heading', { name: 'Selendang Uji Otomatis' })).toBeVisible();
    await expect(page.getByText('Rp 99.000')).toBeVisible();
    await expect(page.getByRole('cell', { name: 'Stok awal' })).toBeVisible();
    const [saved] = await query('SELECT * FROM products WHERE name = ?', ['Selendang Uji Otomatis']);
    expect(saved.stock).toBe(12);

    await page.getByRole('link', { name: 'Edit', exact: true }).click();
    await page.getByLabel('Harga jual (Rp)').fill('105000');
    await page.getByRole('button', { name: 'Simpan produk' }).click();
    await app.expectSuccess('Produk berhasil diperbarui');
    await expect(page.getByText('Rp 105.000')).toBeVisible();

    await page.goto('/seller/products?q=Selendang');
    await page.getByRole('button', { name: 'Hapus' }).click();
    await page.getByRole('button', { name: 'Batal' }).click();
    await expect(page.getByRole('link', { name: 'Selendang Uji Otomatis' })).toBeVisible();
    await page.getByRole('button', { name: 'Hapus' }).click();
    await app.confirm();
    await app.expectSuccess('Produk berhasil dihapus');
    const [removed] = await query('SELECT deleted_at FROM products WHERE id = ?', [saved.id]);
    expect(removed.deleted_at).not.toBeNull();
});

test('validasi langsung menahan isian yang salah', async ({ page, loginAs }) => {
    await loginAs(seller);
    await page.goto('/seller/products/create');
    await page.getByLabel('Nama produk').fill('Abc');
    await page.getByLabel('Harga jual (Rp)').fill('-5');
    await page.getByLabel('Stok awal').fill('1.5');
    await page.getByRole('button', { name: 'Simpan produk' }).click();
    await expect(page.getByTestId('live-name')).toHaveText('Nama minimal 5 karakter.');
    await expect(page.getByTestId('live-price')).toHaveText('Harga harus lebih dari 0.');
    await expect(page.getByTestId('live-stock')).toContainText('angka bulat');
    await expect(page).toHaveURL(/products\/create/);
});

test('kelola varian produk', async ({ page, loginAs }) => {
    await loginAs(seller);
    const app = new AppPage(page);
    const [product] = await query("SELECT p.id FROM products p JOIN stores s ON s.id = p.store_id WHERE s.slug = 'sasirangan-banua' AND p.has_variants = 1 LIMIT 1");
    await page.goto(`/seller/products/${product.id}/variants`);
    await page.getByLabel('Nama varian').fill('XXL');
    await page.getByLabel('SKU').fill('UJI-XXL');
    await page.getByLabel('Stok awal').fill('7');
    await page.getByRole('button', { name: 'Simpan varian' }).click();
    await app.expectSuccess('Varian berhasil disimpan');
    const row = page.getByRole('row', { name: /UJI-XXL/ });
    await expect(row).toContainText('7');
    await row.getByRole('button', { name: 'Hapus' }).click();
    await app.confirm();
    await expect(page.getByRole('row', { name: /UJI-XXL/ })).toHaveCount(0);
});

test('penyesuaian stok tercatat di buku besar', async ({ page, loginAs }) => {
    await loginAs(seller);
    const [product] = await query("SELECT p.id, p.name, p.stock FROM products p WHERE p.store_id = 1 AND p.has_variants = 0 AND p.deleted_at IS NULL ORDER BY id DESC LIMIT 1");
    await page.goto('/seller/stock-movements');
    await page.getByLabel('Produk', { exact: true }).selectOption(String(product.id));
    await page.getByLabel('Jumlah').fill('5');
    await page.getByLabel('Keterangan').fill('Uji stok masuk');
    await page.getByRole('button', { name: 'Simpan penyesuaian' }).click();
    await new AppPage(page).expectSuccess('Stok berhasil disesuaikan');
    await expect(page.getByRole('row', { name: /Uji stok masuk/ })).toContainText(`${product.stock + 5}`);
});

test('pencarian dan filter produk di katalog dan daftar penjual', async ({ page, loginAs }) => {
    await page.goto('/katalog?category=makanan-minuman&max_price=30000&sort=termurah');
    const prices = (await page.locator('article p.font-bold').allInnerTexts()).map((t) => Number(t.match(/Rp ([\d.]+)/)![1].replace(/\./g, '')));
    expect(prices.length).toBeGreaterThan(1);
    expect(Math.max(...prices)).toBeLessThanOrEqual(30000);
    expect(prices).toEqual([...prices].sort((a, b) => a - b));
    await page.goto('/katalog?q=tidak-ada-produk-ini');
    await expect(page.getByText('Tidak ada produk yang cocok')).toBeVisible();

    await loginAs(seller);
    await page.goto('/seller/products?category=kaos-kemeja&min_price=90000');
    await expect(page.getByRole('link', { name: 'Kaos Lukis Jukung' })).toBeVisible();
    await expect(page.getByRole('link', { name: 'Kaos Pasar Terapung' })).toHaveCount(0);
});
