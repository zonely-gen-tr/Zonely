# Contributing to Zonely

If a player cannot complete a purchase, a translation is missing, or a dashboard page breaks, a small reproducible example helps us fix it.

## Choose where to start

- **Something broke.** Search [existing issues](https://github.com/zonely-gen-tr/Zonely/issues). If nobody has reported it, [file a bug report](https://github.com/zonely-gen-tr/Zonely/issues/new?template=bug_report.md).
- **You have an idea.** [Suggest a feature](https://github.com/zonely-gen-tr/Zonely/issues/new?template=feature_request.md) and describe the task you want to make easier.
- **You found a security problem.** Use the [private reporting instructions](SECURITY.md).

Include the version shown in **Dashboard → Upgrades**. For setup problems, include your PHP and ionCube Loader versions. Replace real domains, customer data, and credentials with examples.

## Prepare a change

1. Read the [software license](../LICENSE.md) and [community guidelines](CODE_OF_CONDUCT.md). Start from the latest `main` in a local working copy. Ask the maintainers before publishing a modified copy.
2. Keep the change focused. Work in the editable files and leave the distributed controller binaries, signing material, and release metadata to the maintainers.
3. Test on a disposable installation with sample data. Run `php -l path/to/file.php` on each changed PHP file. For interface changes, test a direct page load and navigation from another page. Check both a narrow and a wide screen.
4. If you changed a translation, include the language, the page, and the previous and proposed wording. If you changed an upgrade path, test it with an existing installation as well as a fresh one.
5. Review the diff for unrelated formatting, credentials, database exports, and user uploads. Include your test results in the pull request and mention any checks you could not run.

Only contribute work you have permission to share. Identify third-party code or assets and include their license information. See the [installation guide](https://docs.zonely.gen.tr/getting-started/installation) for setup instructions.
