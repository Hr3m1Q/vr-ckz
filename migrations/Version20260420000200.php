<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260420000200 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename user table to app_user to avoid PostgreSQL reserved keyword conflicts';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE "user" RENAME TO app_user');
        $this->addSql('ALTER INDEX UNIQ_IDENTIFIER_EMAIL RENAME TO UNIQ_APP_USER_EMAIL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER INDEX UNIQ_APP_USER_EMAIL RENAME TO UNIQ_IDENTIFIER_EMAIL');
        $this->addSql('ALTER TABLE app_user RENAME TO "user"');
    }
}

