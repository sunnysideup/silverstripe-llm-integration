# Upgrading to Silverstripe 6

## 🚨 Items requiring manual follow-up

**🚨 CRITICAL REVIEW REQUIRED: `khalsa-jio/silverstripe-ai-nexus` was removed from `require`.** It has no Silverstripe 6 compatible stable release. It is now only listed under `suggest`, and a VCS repository (`https://github.com/sunnysideup/silverstripe-ai-nexus.git`) was added to `composer.json`. Check whether any code depends on it. If it does, run `composer require khalsa-jio/silverstripe-ai-nexus:^0.1` after fixing compatibility by hand. If it does not, remove the `suggest` entry and the VCS repository.

**🚨 CRITICAL REVIEW REQUIRED: `src/Control/AskQuestion.php` (`runphpcode`) calls `eval()` on LLM-generated PHP.** It is restricted to ADMIN users, but it is remote code execution by design and open to prompt injection. Enable it only in dev or sandboxed environments. This was not changed by the upgrade.

**🚨 CRITICAL REVIEW REQUIRED: the namespace change (see below) may affect database tables and stored `ClassName` values.** Back up your database, then run `dev/build` on a copy and check that existing threads, questions/answers and context records are still present.

**🚨 `src/Api/ChatWithChatGPT.php`:** the LLM system prompt still says "standard Silverstripe 5 project". Update it to 6 if you want the generated code to target SS6.

**🚨 `sunnysideup/sswebpack_engine_only` is pinned to `dev-main` (require-dev).** This is an unstable branch. Pin it to a tagged release once one exists.

## Requirements

- ⚠️ BREAKING CHANGE: `silverstripe/framework` is now `^6.0` and `silverstripe/admin` is now `^3.0`. SS5 is no longer supported.
- Removed `phpunit/phpunit` from `require-dev`. Tests now use the version supplied by the Silverstripe 6 dev dependencies.

## Namespace change

⚠️ BREAKING CHANGE: all classes now live in `Sunnysideup\LlmIntegration\...`.

The previous code used a mix of `Sunnysideup\LLMIntegration` and the misspelt `Sunnnysideup\LLMIntegration` (three n's). Both are gone. The new namespace matches the composer PSR-4 autoload and `_config/routes.yml`.

Do the following in your project:

- Replace `Sunnysideup\LLMIntegration\` and `Sunnnysideup\LLMIntegration\` with `Sunnysideup\LlmIntegration\` in all PHP, YAML (config, Injector, extensions, routes) and templates.
- Check any code that calls `ChatWithChatGPT::singleton()`, `BuildContext`, `BuildThread`, the models (`LLMThreadProvider`, `LLMQuestionAndAnswer`, `ModelContextProvider`), `LLMIntegrationAdmin`, `AskQuestion` or `EditModelTrait`.
- Add a legacy class name mapping if your database holds old class names (see the 🚨 note above).
- Prompts or context already stored in the database that mention `\Sunnysideup\LLMIntegration\Api\ChatWithChatGPT` need to be regenerated or edited. The built-in prompt now uses the new name.

## Templates

⚠️ BREAKING CHANGE: `templates/Sunnysideup/LlmInteraction/` was renamed to `templates/Sunnysideup/LlmIntegration/`, so the path matches the controller namespace. Move any theme overrides of `Control/AskQuestion.ss` to the new path.

## Build task

⚠️ BREAKING CHANGE: `LLMBuildContextTask` was rewritten for the SS6 `BuildTask` API.

- `run($request)` is replaced by `execute(InputInterface $input, PolyOutput $output): int`.
- `private static $segment` is replaced by `protected static string $commandName` (same value: `llm-build-context-task`).
- `$title` is now `protected string`, and `$description` is now `protected static string`.
- `getOptions(): array` was added (returns no options).
- Run it from the CLI with `sake tasks:llm-build-context-task`, or from `/dev/tasks`. Update any cron jobs or deploy scripts that call the old `sake dev/tasks/llm-build-context-task` form.

## Forms

⚠️ BREAKING CHANGE: `AskQuestion` uses `RequiredFieldsValidator` instead of `RequiredFields`. Update any subclass or extension that builds this form's validator.
