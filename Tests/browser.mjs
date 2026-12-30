// Works the module in a real FreeScout in a real browser: node browser.mjs <conversation id>
import assert from "node:assert/strict";
import { mkdirSync } from "node:fs";
import { chromium } from "playwright";

const site = "http://127.0.0.1:8000";
mkdirSync("shots", { recursive: true });
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1400, height: 900 } });
const problems = [];
page.on("pageerror", (error) => problems.push(String(error)));
try {
  await page.goto(`${site}/login`);
  await page.fill("#email", "ana@example.com");
  await page.fill("#password", "password1");
  await page.click("button[type=submit]");
  await page.waitForURL((url) => !url.pathname.includes("login"));

  await page.goto(`${site}/app-settings/automatio-research`);
  await page.fill("#automatioresearch_api_key", "wrong");
  await page.click("form.form-horizontal button[type=submit]");
  await page.getByText("API key is not valid").first().waitFor();
  await page.fill("#automatioresearch_api_key", "test-key");
  await page.click("form.form-horizontal button[type=submit]");
  await page.waitForLoadState();
  assert.equal(await page.getByText("API key is not valid").count(), 0);
  assert.match(await page.inputValue("#automatioresearch_api_key"), /^\*+$/, "The key is not shown");
  await page.screenshot({ path: "shots/settings.png" });

  await page.goto(`${site}/conversation/${process.argv[2]}`);
  const desk = page.locator(".automatio-desk");
  await page.click(".automatio-research-take");
  assert.match(await desk.locator("textarea").inputValue(), /we get a heat pump next month/);
  await page.screenshot({ path: "shots/question.png" });
  await desk.locator("textarea").fill("Do heat pumps work in winter? Our customer asks before she buys a thermostat. [hostile]");
  await desk.getByRole("button", { name: "Start" }).click();
  await desk.getByText("moves heat instead of making it").waitFor({ timeout: 30_000 });
  assert.equal(await page.evaluate(() => window.automatioInjected), undefined, "HTML from an answer was run");
  await page.screenshot({ path: "shots/panel.png" });
  await desk.getByRole("button", { name: "Save as a note" }).click();
  await desk.getByRole("link", { name: "Show the note" }).click();
  await page.locator(".thread-type-note").getByText("moves heat instead of making it").first().waitFor();
  assert.equal(await page.evaluate(() => window.automatioInjected), undefined, "HTML from an answer was run in the note");
  await page.screenshot({ path: "shots/note.png" });
  assert.deepEqual(problems, []);
  console.log("The module works in FreeScout.");
} catch (error) {
  await page.screenshot({ path: "shots/failed.png", fullPage: true });
  throw error;
} finally {
  await browser.close();
}
