# Automatio Research for FreeScout

Ask a question next to a conversation. An AI agent looks it up on the web and answers with its sources. One click keeps the answer as an internal note.

![The answer, saved as an internal note](docs/note.png)

## What it does

- **Ask a question.** For example: `Do air-source heat pumps work in winter? Answer in five short sentences with sources.` The agent opens real web pages, so an answer takes from half a minute to a few minutes. You can go on working in the meantime.
- **Read a page.** Paste an address and get its text.
- **Save as a note.** The answer becomes a note in your name. The customer does not see it.
- **Add the customer's message** puts the last message into the question, so that you can read and shorten it first.

![The question beside the conversation](docs/answer.png)

## Install

You need FreeScout 1.8.200 or newer and PHP 7.4 or newer.

1. Download the [latest version](https://github.com/automatio-co/freescout-automatio/archive/refs/heads/main.zip), unpack it, rename the folder to `AutomatioResearch` and put it into the folder `Modules` of FreeScout.
2. Open Manage > Modules and activate "Automatio Research".
3. Make an account at https://automatio.ai (free to start with 1,000 credits, no card) and [make an API key](https://automatio.ai/integrations?tab=api-keys). Tick "Agent runs", limit the key to "Web & SEO" and "Browser", and set a spend budget.
4. Open Manage > Settings > Automatio Research and paste the key. FreeScout checks it when you save.

## What is sent

Only the text you write in the box. Nothing of the conversation, the customer or the mailbox is sent unless you put it there. It goes to Automatio, an outside service ([privacy](https://automatio.ai/privacy)). The key is stored encrypted and never reaches the browser.

Each question uses credits of the Automatio account the key belongs to. The panel shows how many.

An answer can be read and saved only by the person who asked, and only while they may work on the conversation.

## Tests

[CI](.github/workflows/ci.yml) installs FreeScout, runs `Tests/AutomatioResearchTest.php` in it, and works the module in a real browser.

The folder `lib` holds [automatio-php](https://github.com/automatio-co/automatio-php), the PHP client.

Help: support@automatio.ai or an [issue](https://github.com/automatio-co/freescout-automatio/issues). Licence: MIT.
