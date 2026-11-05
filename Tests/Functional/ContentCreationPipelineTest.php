<?php

declare(strict_types=1);

namespace Koh\AiWorkflows\Tests\Functional;

use Koh\AiWorkflows\Application\Service\WorkflowEngine;
use Koh\AiWorkflows\Domain\Contract\AiTaskRepositoryInterface;
use Koh\AiWorkflows\Domain\Contract\ReviewTaskRepositoryInterface;
use Koh\AiWorkflows\Domain\Contract\WorkflowParserInterface;
use Koh\AiWorkflows\Domain\Enum\WorkflowStatus;
use Koh\AiWorkflows\Infrastructure\Persistence\Model\ReviewTask;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Persistence\PersistenceManagerInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * AUD-027-F03: the shipped content-creation pipeline, run end to end on the
 * real container and database — start, the agent's completion and the human
 * approval — the way the two packages meet in an installation.
 *
 * The completion is done exactly as koh/business-agent's complete_ai_task
 * does it: it resumes the instance with the agent's response under the
 * variable "ai_task_response" (WorkflowEngine::AI_TASK_RESPONSE). Before the fix the response
 * stayed a variable, every later step read steps.generate_content.output
 * and the reviewer was asked to approve an empty string.
 */
final class ContentCreationPipelineTest extends FunctionalTestCase
{
    private const ARTICLE = 'THE GENERATED ARTICLE';

    protected array $testExtensionsToLoad = ['koh/ai-workflows'];

    #[Test]
    public function theReviewerSeesTheAgentsContentAndTheDistributeStepReceivesIt(): void
    {
        $definition = $this->get(WorkflowParserInterface::class)->parseFile(
            \sprintf('%s/Resources/Private/Workflows/content-creation.yaml', \dirname(__DIR__, 2)),
        );
        $engine = $this->get(WorkflowEngine::class);

        // 1. Start: the run pauses at the ai_task step with one pending task.
        $instance = $engine->start($definition, ['prompt' => 'Write about sustainable web development'], 1);
        $this->persistAll();
        $instanceUid = (int) $instance->getUid();

        self::assertGreaterThan(0, $instanceUid);
        self::assertSame(WorkflowStatus::Paused->value, $instance->getStatus());
        self::assertSame('generate_content', $instance->getCurrentStep());

        $tasks = $this->get(AiTaskRepositoryInterface::class)->findPending();
        self::assertCount(1, $tasks);
        $task = $tasks[0];
        self::assertSame($instanceUid, $task->getWorkflowInstance(), 'the agent resumes the instance the task names');

        // 2. Completion, as business-agent's complete_ai_task performs it.
        $instance = $engine->resume(
            $task->getWorkflowInstance(),
            // The wire contract is the literal key business-agent sends.
            ['ai_task_response' => ['content' => self::ARTICLE]],
        );
        $this->persistAll();

        self::assertSame(WorkflowStatus::Paused->value, $instance->getStatus());
        self::assertSame('human_review', $instance->getCurrentStep());

        $reviews = $this->get(ReviewTaskRepositoryInterface::class)->findByWorkflowInstance($instanceUid);
        self::assertCount(1, $reviews);
        $review = $reviews[0];
        self::assertInstanceOf(ReviewTask::class, $review);
        self::assertSame(self::ARTICLE, $review->getContentData(), 'the reviewer has to see what the agent produced');

        // 3. Approval, as the review module performs it.
        $instance = $engine->resume($instanceUid, ['reviewResult' => 'approved', 'reviewComment' => '']);
        $this->persistAll();

        self::assertSame(WorkflowStatus::Completed->value, $instance->getStatus());
        $output = \json_decode($instance->getOutputData(), true, 512, \JSON_THROW_ON_ERROR);
        self::assertSame(['content' => self::ARTICLE], $output['generate_content'] ?? null);
        self::assertSame(self::ARTICLE, $output['publish']['content'] ?? null, 'the distribute step receives the content');
    }

    private function persistAll(): void
    {
        $this->get(PersistenceManagerInterface::class)->persistAll();
    }
}
