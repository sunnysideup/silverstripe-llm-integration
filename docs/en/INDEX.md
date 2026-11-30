
# Possible Sequence

1. ask question
2. lock down asking questions - show loading spinner
3. send question to back-end
4. every 10 seconds, poll for getting php answers 'admin/ask-question/getphpanswers'
5. every 10 seconds, poll for running php answers 'admin/ask-question/runphpcode'
6. every 10 seconds, poll for the final answer 'admin/ask-question/getfinalanswer'


## Outstanding issues (Silverstripe 6 review)
- src/Control/AskQuestion.php (`runphpcode`): `eval()` of LLM-generated PHP; ADMIN-only but remote code execution by design (prompt injection risk). Use only in dev/sandboxed environments. Severity: high (by design, experimental module).
- src/Control/AskQuestion.php: state-changing actions are triggered via GET (no CSRF token); ADMIN-only. Severity: low.
- composer.json (suggest): `khalsa-jio/silverstripe-ai-nexus` not SS6 compatible yet and not used by the code; `hudhaifas/silverstripe-gpt-actions` left as suggestion. Severity: low.
- Namespace change to `Sunnysideup\LlmIntegration` may affect stored `ClassName` values; test `dev/build` on a copy. Severity: low.
