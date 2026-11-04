<?php

declare(strict_types=1);

namespace Koh\AiWorkflows\Tests\Unit\Presentation\Controller;

use Koh\AiWorkflows\Application\Service\ExpressionResolver;
use Koh\AiWorkflows\Application\Service\StepExecutor;
use Koh\AiWorkflows\Application\Service\WorkflowEngine;
use Koh\AiWorkflows\Domain\Contract\WorkflowDiscoveryInterface;
use Koh\AiWorkflows\Domain\Contract\WorkflowInstanceFactoryInterface;
use Koh\AiWorkflows\Domain\Contract\WorkflowInstanceRepositoryInterface;
use Koh\AiWorkflows\Domain\Enum\TriggerType;
use Koh\AiWorkflows\Domain\Model\WorkflowDefinition;
use Koh\AiWorkflows\Domain\Model\WorkflowTrigger;
use Koh\AiWorkflows\Presentation\Controller\WorkflowDashboardController;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;

/**
 * AUD-027-F01: executeAction takes the workflow name from the request. It
 * may only start a workflow the configured directory offers — the set
 * startAction lists — and must never build a path from the name.
 */
final class WorkflowDashboardControllerTest extends TestCase
{
    private WorkflowDiscoveryInterface&MockObject $discovery;
    private WorkflowInstanceFactoryInterface&MockObject $instanceFactory;

    /** @var list<string> */
    private array $flashMessages = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->discovery = $this->createMock(WorkflowDiscoveryInterface::class);
        $this->instanceFactory = $this->createMock(WorkflowInstanceFactoryInterface::class);
        $this->flashMessages = [];
    }

    private function controller(): WorkflowDashboardController
    {
        $engine = new WorkflowEngine(
            new StepExecutor([], new ExpressionResolver()),
            $this->createStub(WorkflowInstanceRepositoryInterface::class),
            $this->createStub(EventDispatcherInterface::class),
            $this->instanceFactory,
        );
        // Final and unused by executeAction: an uninitialised instance is enough.
        $moduleTemplateFactory = (new \ReflectionClass(ModuleTemplateFactory::class))->newInstanceWithoutConstructor();

        $controller = $this->getMockBuilder(WorkflowDashboardController::class)
            ->setConstructorArgs([
                $this->createStub(WorkflowInstanceRepositoryInterface::class),
                $this->discovery,
                $engine,
                $moduleTemplateFactory,
            ])
            ->onlyMethods(['addFlashMessage', 'redirect'])
            ->getMock();
        $controller->method('addFlashMessage')->willReturnCallback(
            function (string $body, string $title = '', ContextualFeedbackSeverity $severity = ContextualFeedbackSeverity::OK): void {
                $this->flashMessages[] = $body;
            },
        );
        $controller->method('redirect')->willReturn($this->createStub(ResponseInterface::class));

        return $controller;
    }

    /**
     * @return array<string, array{string}>
     */
    public static function namesOutsideTheDiscoveredSet(): array
    {
        return [
            'traversal' => ['../x'],
            'deep traversal' => ['../../../../../../public/fileadmin/user_upload/sample'],
            'absolute path' => ['/etc/x'],
        ];
    }

    #[Test]
    #[DataProvider('namesOutsideTheDiscoveredSet')]
    public function aNameThatIsNotAnIdentifierIsNotFoundWithoutTouchingTheFilesystem(string $name): void
    {
        $this->discovery->expects(self::never())->method('getWorkflow');
        $this->discovery->expects(self::never())->method('discoverWorkflows');
        $this->instanceFactory->expects(self::never())->method('create');

        $this->controller()->executeAction($name);

        self::assertCount(1, $this->flashMessages);
        self::assertStringStartsWith('Workflow not found', $this->flashMessages[0]);
    }

    #[Test]
    public function anIdentifierThatTheDirectoryDoesNotOfferIsNotFound(): void
    {
        $this->discovery->expects(self::never())->method('getWorkflow');
        $this->discovery->method('discoverWorkflows')->willReturn([
            'content-creation' => new WorkflowDefinition('Content', '', new WorkflowTrigger(TriggerType::Manual), [], []),
        ]);
        $this->instanceFactory->expects(self::never())->method('create');

        $this->controller()->executeAction('somewhere-else');

        self::assertCount(1, $this->flashMessages);
        self::assertStringStartsWith('Workflow not found', $this->flashMessages[0]);
    }
}
