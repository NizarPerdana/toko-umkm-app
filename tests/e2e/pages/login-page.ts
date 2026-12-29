// Tujuan file: page object halaman login.
import { expect, type Page } from '@playwright/test';

export class LoginPage {
    constructor(private page: Page) {}

    async submit(email: string, password = 'password') {
        await this.page.goto('/login');
        await this.page.getByLabel('Email').fill(email);
        await this.page.getByLabel('Kata sandi').fill(password);
        await this.page.locator('main').getByRole('button', { name: 'Masuk' }).click();
    }

    async login(email: string) {
        await this.submit(email);
        await expect(this.page.getByTestId('user-menu')).toBeVisible();
    }
}
