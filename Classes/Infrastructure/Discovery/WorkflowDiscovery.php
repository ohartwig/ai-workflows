<?php

declare(strict_types=1);

namespace Koh\AiWorkflows\Infrastructure\Discovery;

use Koh\AiWorkflows\Domain\Contract\WorkflowDiscoveryInterface;
use Koh\AiWorkflows\Domain\Contract\WorkflowParserInterface;
use Koh\AiWorkflows\Domain\Model\WorkflowDefinition;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class WorkflowDiscovery implements WorkflowDiscoveryInterface
{
    public function __construct(
        private readonly WorkflowParserInterface $parser,
    ) {}

    /**
     * @return array<string, WorkflowDefinition>
     */
    public function discoverWorkflows(string $directory): array
    {
        $resolvedPath = GeneralUtility::getFileAbsFileName($directory);
        if ('' === $resolvedPath || !is_dir($resolvedPath)) {
            return [];
        }

        $workflows = [];
        $pattern = rtrim($resolvedPath, '/') . '/*.yaml';
        $files = glob($pattern);
        if (false === $files) {
            return [];
        }
        foreach ($files as $file) {
            $workflows[basename($file, '.yaml')] = $this->parser->parseFile($file);
        }

        return $workflows;
    }

    /**
     * A workflow name is a file name below the workflow directory and nothing
     * else (AUD-027-F01). The name reaches this method from a backend request
     * and the CLI, so it is checked before any path is built from it: only a
     * plain identifier is accepted, and the resolved file has to sit directly
     * in the configured directory after symlinks are resolved.
     */
    public function getWorkflow(string $directory, string $name): ?WorkflowDefinition
    {
        if (1 !== preg_match(self::NAME_PATTERN, $name)) {
            return null;
        }

        $resolvedPath = GeneralUtility::getFileAbsFileName($directory);
        if ('' === $resolvedPath) {
            return null;
        }

        $realDirectory = realpath($resolvedPath);
        if (false === $realDirectory || !is_dir($realDirectory)) {
            return null;
        }

        $filePath = rtrim($resolvedPath, '/') . '/' . $name . '.yaml';
        $realFile = realpath($filePath);
        if (false === $realFile || !is_file($realFile) || dirname($realFile) !== $realDirectory) {
            return null;
        }

        return $this->parser->parseFile($filePath);
    }
}
