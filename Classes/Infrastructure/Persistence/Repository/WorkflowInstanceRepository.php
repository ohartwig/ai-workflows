<?php

declare(strict_types=1);

namespace Koh\AiWorkflows\Infrastructure\Persistence\Repository;

use Koh\AiWorkflows\Domain\Contract\WorkflowInstanceRepositoryInterface;
use Koh\AiWorkflows\Infrastructure\Persistence\Model\WorkflowInstance;
use TYPO3\CMS\Extbase\Persistence\Exception\IllegalObjectTypeException;
use TYPO3\CMS\Extbase\Persistence\Repository;

/**
 * @extends Repository<WorkflowInstance>
 */
class WorkflowInstanceRepository extends Repository implements WorkflowInstanceRepositoryInterface
{
    public function __construct()
    {
        parent::__construct();
        $this->objectType = WorkflowInstance::class;
    }

    /**
     * The engine needs the instance's uid the moment the run starts: it is
     * written into every AI task and review task the run creates, and it is
     * the key the agent (complete_ai_task) and the reviewer resume the run
     * by. Extbase assigns a uid on persistAll() only and refuses update() of
     * an object that is still new, so the instance is persisted right away.
     * Without this the engine's first update() threw and no workflow could
     * start on a real database (found while proving AUD-027-F03).
     *
     * @param object $object
     */
    public function add($object): void
    {
        if (!$object instanceof WorkflowInstance) {
            throw new IllegalObjectTypeException('The object given to add() was not a workflow instance.', 1762300002);
        }
        parent::add($object);
        $this->persistenceManager->persistAll();
    }

    /**
     * @param int $uid
     *
     * @return WorkflowInstance|null
     */
    public function findByUid($uid)
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->matching($query->equals('uid', $uid));
        /** @var WorkflowInstance|null $result */
        $result = $query->execute()->getFirst();

        return $result;
    }

    /**
     * @return list<WorkflowInstance>
     */
    public function findByStatus(string $status): array
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->matching($query->equals('status', $status));
        /** @var list<WorkflowInstance> $results */
        $results = $query->execute()->toArray();

        return $results;
    }
}
