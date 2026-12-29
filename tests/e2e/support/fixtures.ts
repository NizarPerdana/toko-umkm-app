// Tujuan file: fixture login per peran dan pembaca data seeder.
import { test as base, type Page } from '@playwright/test';
import mysql from 'mysql2/promise';
import { LoginPage } from '../pages/login-page';

export const CONTOH_GAMBAR = 'tests/e2e/files/contoh.png';
export const buyer = 'pembeli1@tokokita.test';
export const seller = 'penjual1@tokokita.test';
export const admin = 'admin@tokokita.test';

/** Jalankan SELECT pada basis data uji untuk mengambil akun atau memeriksa data tersimpan. */
export async function query<T = any>(sql: string, params: any[] = []): Promise<T[]> {
    const db = await mysql.createConnection({ host: process.env.DB_HOST ?? '127.0.0.1', user: process.env.DB_USERNAME ?? 'root', password: process.env.DB_PASSWORD ?? '', database: 'tokokita_e2e' });
    const [rows] = await db.query(sql, params);
    await db.end();
    return rows as T[];
}

type Fixtures = { loginAs: (email: string) => Promise<Page> };

export const test = base.extend<Fixtures>({
    /** Masuk sebagai pengguna tertentu; memanggilnya lagi berarti berganti akun. */
    loginAs: async ({ page, context }, use) => {
        await use(async (email) => {
            await context.clearCookies();
            await new LoginPage(page).login(email);
            return page;
        });
    },
});

export { expect } from '@playwright/test';
