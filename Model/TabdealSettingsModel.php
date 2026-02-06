<?php

declare(strict_types=1);

namespace MauticPlugin\MauticTabdealBundle\Model;

use Mautic\CoreBundle\Model\AbstractCommonModel;
use MauticPlugin\MauticTabdealBundle\Entity\TabdealSettings;
use MauticPlugin\MauticTabdealBundle\Entity\TabdealSettingsRepository;

/**
 * @extends AbstractCommonModel<TabdealSettings>
 */
class TabdealSettingsModel extends AbstractCommonModel
{
    public function getRepository(): TabdealSettingsRepository
    {
        $repo = $this->em->getRepository(TabdealSettings::class);
        \assert($repo instanceof TabdealSettingsRepository);

        return $repo;
    }

    public function getFirstOrCreate(): TabdealSettings
    {
        $entity = $this->getRepository()->getFirstOrNull();
        if (null !== $entity) {
            return $entity;
        }
        $entity = new TabdealSettings();
        $this->getRepository()->saveEntity($entity);

        return $entity;
    }

    public function saveEntity(object $entity): void
    {
        $this->getRepository()->saveEntity($entity);
    }
}
