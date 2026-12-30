import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import path from 'node:path';

function resetDemoPracticeAttempts() {
  const dbPath = path.resolve('database/database.sqlite');
  execFileSync('python', ['-c', `
import sqlite3
con = sqlite3.connect(${JSON.stringify(dbPath)})
con.execute("PRAGMA foreign_keys=OFF")
user_id = con.execute("SELECT id FROM users WHERE email=?", ("student@eduhelp.local",)).fetchone()
if user_id:
    ids = [r[0] for r in con.execute("SELECT id FROM attempts WHERE user_id=?", (user_id[0],)).fetchall()]
    if ids:
        placeholders = ",".join("?" for _ in ids)
        con.execute(f"DELETE FROM answer_images WHERE answer_id IN (SELECT id FROM answers WHERE attempt_id IN ({placeholders}))", ids)
        con.execute(f"DELETE FROM grading_jobs WHERE answer_id IN (SELECT id FROM answers WHERE attempt_id IN ({placeholders}))", ids)
        con.execute(f"DELETE FROM answers WHERE attempt_id IN ({placeholders})", ids)
        con.execute(f"DELETE FROM attempt_questions WHERE attempt_id IN ({placeholders})", ids)
        con.execute(f"DELETE FROM creative_usage WHERE attempt_section_id IN (SELECT id FROM attempt_sections WHERE attempt_id IN ({placeholders}))", ids)
        con.execute(f"DELETE FROM attempt_sections WHERE attempt_id IN ({placeholders})", ids)
        con.execute(f"DELETE FROM attempts WHERE id IN ({placeholders})", ids)
con.commit()
`]);
}

test('student can start and submit a class six MCQ practice attempt', async ({ page }) => {
  resetDemoPracticeAttempts();
  await page.goto('/login.html');
  await page.getByText('ডেমো লগইন (Local Testing)').click();
  await page.locator('#demo-email').fill('student@eduhelp.local');
  await page.locator('#demo-password').fill('Student@1234');
  await page.locator('#demo-login-btn').click();
  await expect(page).toHaveURL(/\/dashboard\.html$/);

  await page.goto('/take-test.html');
  const practiceButtons = page.getByRole('button', { name: 'MCQ Practice' });
  await expect(practiceButtons.first()).toBeEnabled();
  await practiceButtons.first().click();
  await expect(page).toHaveURL(/\/attempt\.html\?id=\d+$/);

  await expect(page.getByText('পরীক্ষার অংশসমূহ')).toBeVisible();
  await page.locator('#attempt-root').getByRole('button', { name: 'শুরু করুন' }).first().click();
  await page.getByRole('button', { name: 'শুরু করুন' }).last().click();

  const radios = page.locator('input[type="radio"]');
  await expect(radios.first()).toBeVisible({ timeout: 10_000 });
  await radios.first().check();
  await page.locator('#submit-sec-btn').click();
  await page.getByRole('button', { name: 'জমা দিন', exact: true }).click();
  await expect(page).toHaveURL(/\/result\.html\?id=\d+$/);
  await expect(page.getByText('পরীক্ষার ফলাফল')).toBeVisible();
  await expect(page.getByText('চূড়ান্ত নম্বর')).toBeVisible();
});
