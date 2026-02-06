<?php

namespace MauticPlugin\MauticTabdealBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Mautic\CoreBundle\Doctrine\Mapping\ClassMetadataBuilder;

class TabdealSettings
{
    private ?int $id = null;

    private bool $isChecked = false;

    private ?string $textFieldOne = null;

    private ?string $textFieldTwo = null;

    public static function loadMetadata(ORM\ClassMetadata $metadata): void
    {
        $builder = new ClassMetadataBuilder($metadata);
        $builder->setTable('tabdeal_settings')
            ->setCustomRepositoryClass(TabdealSettingsRepository::class)
            ->addId();

        $builder->addNamedField('isChecked', Types::BOOLEAN, 'is_checked');
        $builder->addNamedField('textFieldOne', Types::STRING, 'text_field_one', true);
        $builder->addNamedField('textFieldTwo', Types::STRING, 'text_field_two', true);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIsChecked(): bool
    {
        return $this->isChecked;
    }

    public function setIsChecked(bool $isChecked): self
    {
        $this->isChecked = $isChecked;

        return $this;
    }

    public function getTextFieldOne(): ?string
    {
        return $this->textFieldOne;
    }

    public function setTextFieldOne(?string $textFieldOne): self
    {
        $this->textFieldOne = $textFieldOne;

        return $this;
    }

    public function getTextFieldTwo(): ?string
    {
        return $this->textFieldTwo;
    }

    public function setTextFieldTwo(?string $textFieldTwo): self
    {
        $this->textFieldTwo = $textFieldTwo;

        return $this;
    }
}
