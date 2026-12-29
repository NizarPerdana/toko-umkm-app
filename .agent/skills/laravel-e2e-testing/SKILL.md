---
name: laravel-e2e-testing
description: Cara menulis dan menjalankan test end-to-end Playwright untuk TokoKita.
---
# Skill: Test E2E Playwright TokoKita

## Struktur
```text
tests/e2e/
  support/fixtures.ts   login per peran (loginAs) dan pembaca basis data (query)
  pages/                page object: login-page.ts, app-page.ts
  files/                berkas contoh untuk unggahan
  <modul>.spec.ts       satu berkas per modul
```

## Aturan
- Server uji berjalan di port 8001 dengan basis data `tokokita_e2e`, jadi data kerja aman. Basis data ini di-reset setiap kali test dijalankan.
- Masuk dengan `await loginAs(seller)`; konstanta `buyer`, `seller`, `admin` tersedia di fixtures.
- Pilih elemen lewat `getByRole`, `getByLabel`, atau `getByTestId`; hindari kelas CSS.
- Tindakan hapus memunculkan dialog; setujui dengan `app.confirm()`.
- Selain tampilan, periksa data tersimpan dengan `query('SELECT ...')`.
- Setiap test menyiapkan datanya sendiri dan tidak bergantung pada urutan.

## Perintah
```bash
npx playwright test                      # semua
npx playwright test produk.spec.ts       # satu berkas
npx playwright test --headed             # browser terlihat
npx playwright test --trace on           # rekam trace lengkap
npx playwright show-report docs/testing/playwright-report
```

## Bila gagal
419: `@csrf` hilang. 422: nama field berbeda dengan Form Request. 403: cek Policy dan peran. 500: baca `storage/logs/laravel.log`.

## MCP
Konfigurasi ada di `.vscode/mcp.json`. Antigravity membaca konfigurasi MCP miliknya sendiri; tambahkan isi yang sama lewat menu MCP Servers di Antigravity.
