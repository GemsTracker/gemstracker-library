<?php

namespace Gems\Task;

use MUtil\Batch\BatchException;
use MUtil\Task\TaskBatch;
use MUtil\Task\TaskInterface;
use Zalt\Base\TranslatorInterface;

abstract class TaskAbstract implements TaskInterface
{
    protected ?TaskBatch $batch = null;
    public function __construct(
        protected readonly TranslatorInterface $translator
    )
    {
    }

    abstract public function execute(): void;

    public function getBatch(): TaskBatch
    {
        if ($this->batch === null) {
            throw new BatchException(sprintf(
                "Batch not set during execution of task class %s!!",
                __CLASS__
            ));
        }
        return $this->batch;
    }

    public function isFinished(): bool
    {
        return true;
    }

    public function setBatch(TaskBatch $batch): static
    {
        $this->batch = $batch;
        return $this;
    }
}