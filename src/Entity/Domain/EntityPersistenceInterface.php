<?php

declare(strict_types=1);

namespace Xver\PhpAppCoreBundle\Entity\Domain;

/**
 * @template TEntity of EntityInterface
 */
interface EntityPersistenceInterface
{
    /**
     * @return EntityRepositoryInterface<TEntity>
     */
    public function getRepository(): EntityRepositoryInterface;

    /**
     * Mark entity to be persisted into datastore when flush is invoked.
     *
     * @param TEntity $entity
     * @return EntityPersistenceInterface<TEntity>
     */
    public function persist(EntityInterface $entity): self;

    /**
     * Persist entity into datastore.
     *
     * @return EntityPersistenceInterface<TEntity>
     */
    public function flush(): self;

    /**
     * Initiate a transaction.
     *
     * @return EntityPersistenceInterface<TEntity>
     */
    public function beginTransaction(): self;

    /**
     * Commit initiated transaction.
     *
     * @return EntityPersistenceInterface<TEntity>
     */
    public function commit(): self;

    /**
     * Rollback.
     *
     * @return EntityPersistenceInterface<TEntity>
     */
    public function rollBack(): self;

    /**
     * Mark entity to be removed from datastore when flush is invoked.
     *
     * @param TEntity $entity
     * @return EntityPersistenceInterface<TEntity>
     */
    public function remove(EntityInterface $entity): self;
}
