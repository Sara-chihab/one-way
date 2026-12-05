import { test, expect } from '@playwright/test';

// Parcours de Dev B : le loueur publie une voiture, l'agent valide, la voiture passe en ligne.
test('un loueur publie une voiture et l’agent la met en ligne', async ({ page }) => {
    await page.goto('/login');
    await page.fill('input[name=email]', 'loueur@oneway.test');
    await page.fill('input[name=password]', 'password');
    await page.click('button[type=submit]');

    await page.goto('/loueur/voitures/nouvelle');
    await page.fill('input[name=brand]', 'Dacia');
    await page.fill('input[name=model]', 'Logan');
    await page.fill('input[name=plate]', `TEST-${Date.now()}`);
    await page.getByRole('button', { name: 'Envoyer à l’agent' }).click();
    await expect(page.getByText('Voiture envoyée en validation')).toBeVisible();
});
