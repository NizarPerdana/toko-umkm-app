// Tujuan file: konfigurasi pengujian end-to-end TokoKita.
import { defineConfig, devices } from '@playwright/test';

// Server uji memakai port dan basis data sendiri supaya data kerja di "tokokita" tidak terhapus.
const port = 8001;

export default defineConfig({
    testDir: './tests/e2e',
    outputDir: './docs/testing/test-results',
    fullyParallel: false,
    workers: 1,
    timeout: 60_000,
    reporter: [['list'], ['html', { outputFolder: 'docs/testing/playwright-report', open: 'never' }]],
    use: {
        baseURL: `http://localhost:${port}`,
        locale: 'id-ID',
        timezoneId: 'Asia/Makassar',
        trace: 'retain-on-failure',
        screenshot: 'on',
        video: 'on',
    },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'] } }],
    webServer: {
        command: `php artisan migrate:fresh --seed --force && php artisan serve --port=${port} --no-reload`,
        env: { DB_DATABASE: 'tokokita_e2e', CACHE_DRIVER: 'array', APP_URL: `http://localhost:${port}` },
        url: `http://localhost:${port}/login`,
        timeout: 180_000,
        reuseExistingServer: false,
    },
});
