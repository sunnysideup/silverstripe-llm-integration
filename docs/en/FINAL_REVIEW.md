## Fixed
- src/** (all classes): namespaces/imports had typo `Sunnnysideup` and `LLMIntegration`; changed to `Sunnysideup\LlmIntegration` to match the composer PSR-4 autoload and `_config/routes.yml`.
- templates/Sunnysideup/LlmInteraction -> LlmIntegration: template path now matches the controller namespace.

## 🚨 Security issues needing a human
- src/Control/AskQuestion.php (`runphpcode`): `eval()` of LLM-generated PHP. It is ADMIN-only, but it is remote code execution by design (prompt injection risk). Use only in dev/sandboxed environments.

## ⚠️ Upgrade work still to do
- composer.json: `khalsa-jio/silverstripe-ai-nexus` was removed because it has no SS6-compatible release. Check whether the code needs it.
- src/Api/ChatWithChatGPT.php: LLM prompt text says "Silverstripe 5 project"; update to 6 if desired.
