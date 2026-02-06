<?php

declare(strict_types=1);

namespace MauticPlugin\MauticTabdealBundle\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Schema\SchemaException;
use Mautic\IntegrationsBundle\Migration\AbstractMigration;

class Version_1_0_0 extends AbstractMigration
{
    private const TABLE = 'tabdeal_settings';

    protected function isApplicable(Schema $schema): bool
    {
        try {
            $tableName = $this->concatPrefix(self::TABLE);

            return !$schema->hasTable($tableName);
        } catch (SchemaException) {
            return false;
        }
    }

    protected function up(): void
    {
        $prefix = $this->concatPrefix(self::TABLE);
        $this->addSql(<<<SQL
            CREATE TABLE {$prefix} (
                id INT AUTO_INCREMENT NOT NULL,
                is_checked TINYINT(1) DEFAULT 0 NOT NULL,
                text_field_one VARCHAR(255) DEFAULT NULL,
                text_field_two VARCHAR(255) DEFAULT NULL,
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
            SQL);
    }
}
