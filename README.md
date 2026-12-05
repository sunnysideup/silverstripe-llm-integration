# LLM Integration

[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-llm-integration.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-llm-integration)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-llm-integration/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-llm-integration/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-llm-integration/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-llm-integration?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/llm-integration/version)](https://packagist.org/packages/sunnysideup/llm-integration)
[![License](https://poser.pugx.org/sunnysideup/llm-integration/license)](https://packagist.org/packages/sunnysideup/llm-integration)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/llm-integration/d/monthly)](https://packagist.org/packages/sunnysideup/llm-integration)

## TL;DR

### Possible Sequence

1. ask question
2. lock down asking questions - show loading spinner
3. send question to back-end
4. every 10 seconds, poll for getting php answers 'admin/ask-question/getphpanswers'
5. every 10 seconds, poll for running php answers 'admin/ask-question/runphpcode'
6. every 10 seconds, poll for the final answer 'admin/ask-question/getfinalanswer'

### Outstanding issues (Silverstripe 6 review)

- src/Control/AskQuestion.php (`runphpcode`): `eval()` of LLM-generated PHP; ADMIN-only but remote code execution by design (prompt injection risk). Use only in dev/sandboxed environments. Severity: high (by design, experimental module).
- src/Control/AskQuestion.php: state-changing actions are triggered via GET (no CSRF token); ADMIN-only. Severity: low.
- composer.json (suggest): `khalsa-jio/silverstripe-ai-nexus` not SS6 compatible yet and not used by the code; `hudhaifas/silverstripe-gpt-actions` left as suggestion. Severity: low.
- Namespace change to `Sunnysideup\LlmIntegration` may affect stored `ClassName` values; test `dev/build` on a copy. Severity: low.

## Requirements

See [composer.json](composer.json) for details.

### Suggested modules

See [composer.json](composer.json) for details.

## Installation

```shell
composer require sunnysideup/llm-integration
```

### Configuration

In the `_config` folder you will find the `llm-integration.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

1. copy these `llm-integration.yml.example` files into your
   `app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
2. remove the .example extension,
3. delete the lines you do not care about, and
4. adjust the configurations that you would like to use.

## Contributing

We welcome any contributions.
See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance

You can pay us to create an improved / adapted version of this module for your own projects.
Please contact us if you like to find out more: [www.sunnysideup.co.nz](https://www.sunnysideup.co.nz).
For example, we can write tests for this module.

## Author

Sunny Side Up Ltd.

## Looking for Silverstripe Modules?

To find other modules, please visit [ssmods.com](https://ssmods.com/).
