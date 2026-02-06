<?php

namespace MauticPlugin\MauticTabdealBundle\Entity;

use Mautic\CoreBundle\Entity\CommonRepository;

/**
 * @extends CommonRepository<TabdealSettings>
 */
class TabdealSettingsRepository extends CommonRepository
{
    public function getTableAlias(): string
    {
        return 'ts';
    }

    public function getFirstOrNull(): ?TabdealSettings
    {
        $qb = $this->createQueryBuilder($this->getTableAlias());
        $qb->setMaxResults(1);
        $result = $qb->getQuery()->getResult();

        return $result[0] ?? null;
    }
}
