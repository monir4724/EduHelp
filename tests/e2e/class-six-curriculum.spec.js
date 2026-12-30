import { test, expect } from '@playwright/test';

test('class six demo profile exposes curriculum subjects and English lessons', async ({ page }) => {
  await page.goto('/login.html');
  await page.getByText('ডেমো লগইন (Local Testing)').click();
  await page.locator('#demo-email').fill('student@eduhelp.local');
  await page.locator('#demo-password').fill('Student@1234');
  await page.locator('#demo-login-btn').click();
  await expect(page).toHaveURL(/\/dashboard\.html$/);

  await page.goto('/syllabus.html');
  await expect(page.locator('body')).toContainText('My Syllabus');
  await expect(page.locator('body')).toContainText('ইংরেজি');

  await page.goto('/take-test.html');
  await expect(page.locator('body')).toContainText('MCQ Practice');
  await expect(page.locator('body')).toContainText('ইংরেজি');
});
