<?php

declare(strict_types=1);

namespace Sunnysideup\LlmIntegration\Tasks;

use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Sunnysideup\LlmIntegration\Api\BuildContext;

class LLMBuildContextTask extends BuildTask
{
    protected string $title = 'LLM Build Context Task';

    protected static string $description = 'Builds the LLM Context for the current models.';

    protected static string $commandName = 'llm-build-context-task';

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        $obj = BuildContext::singleton();
        $obj->run();

        return Command::SUCCESS;
    }

    public function getOptions(): array
    {
        return [];
    }
}
