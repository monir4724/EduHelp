import { test, expect } from '@playwright/test';

test('demo login rejects bad credentials and accepts the valid student account', async ({ page }) => {
  await page.goto('/login.html');
  await page.getByText('ডেমো লগইন (Local Testing)').click();
  await page.locator('#demo-email').fill('student@eduhelp.local');
  await page.locator('#demo-password').fill('Wrong@1234');
  await page.locator('#demo-login-btn').click();
  await expect(page.locator('#demo-login-alert')).toContainText('ইমেইল বা পাসওয়ার্ড সঠিক নয়');

  await page.locator('#demo-password').fill('Student@1234');
  await page.locator('#demo-login-btn').click();
  await expect(page).toHaveURL(/\/dashboard\.html$/);
  await expect(page.locator('body')).toContainText('Welcome back');
});
