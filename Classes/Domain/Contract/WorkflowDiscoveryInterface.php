<?php

declare(strict_types=1);

namespace Koh\AiWorkflows\Domain\Contract;

use Koh\AiWorkflows\Domain\Model\WorkflowDefinition;

interface WorkflowDiscoveryInterface
{
    /**
     * What a workflow name may look like: the base name of a YAML file in the
     * workflow directory. No separators and no dots, so a name can never
     * leave the directory (AUD-027-F01).
     */
    public const NAME_PATTERN = '/^[A-Za-z0-9][A-Za-z0-9_-]*$/';

    /**
     * @return array<string, WorkflowDefinition>
     */
    public function discoverWorkflows(string $directory): array;

    /**
     * Returns null for a name that does not match NAME_PATTERN or does not
     * name a file directly in the directory.
     */
    public function getWorkflow(string $directory, string $name): ?WorkflowDefinition;
}
