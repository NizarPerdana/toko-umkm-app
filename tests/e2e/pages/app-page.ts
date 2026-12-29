// Tujuan file: page object untuk elemen bersama - flash message, dialog konfirmasi, dan unduhan.
import { expect, type Page } from '@playwright/test';

export class AppPage {
    constructor(private page: Page) {}

    async expectSuccess(text: string) {
        await expect(this.page.getByTestId('flash-success')).toContainText(text);
    }

    async expectError(text: string) {
        await expect(this.page.getByTestId('flash-error')).toContainText(text);
    }

    /** Setujui dialog konfirmasi. */
    async confirm() {
        await this.page.getByRole('button', { name: 'Ya, lanjutkan' }).click();
    }

    /** Klik tautan unduhan, simpan berkasnya, lalu kembalikan nama dan lokasinya. */
    async download(linkName: string, folder: string) {
        const waiting = this.page.waitForEvent('download');
        await this.page.getByRole('link', { name: linkName }).first().click();
        const file = await waiting;
        const path = `docs/testing/${folder}/${file.suggestedFilename()}`;
        await file.saveAs(path);
        return { name: file.suggestedFilename(), path };
    }
}
