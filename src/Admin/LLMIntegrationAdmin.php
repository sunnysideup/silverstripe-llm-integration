<?php

declare(strict_types=1);

namespace Sunnysideup\LlmIntegration\Admin;

use SilverStripe\Admin\ModelAdmin;

use Sunnysideup\LlmIntegration\Model\LLMThreadProvider;
use Sunnysideup\LlmIntegration\Model\LLMQuestionAndAnswer;
use Sunnysideup\LlmIntegration\Model\ModelContextProvider;

class LLMIntegrationAdmin extends ModelAdmin
{
    private static string $menu_title = 'LLM Integration';

    private static string $url_segment = 'llm-integration';

    private static array $managed_models = [
        ModelContextProvider::class,
        LLMThreadProvider::class,
        LLMQuestionAndAnswer::class,
    ];
}
