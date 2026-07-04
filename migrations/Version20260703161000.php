<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260703161000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create users table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE users (
            id INT AUTO_INCREMENT NOT NULL,
            login VARCHAR(8) NOT NULL,
            phone VARCHAR(8) NOT NULL,
            pass VARCHAR(96) NOT NULL,
            role VARCHAR(255) NOT NULL,
            api_token_hash VARCHAR(64) NOT NULL,
            UNIQUE INDEX uniq_users_login (login),
            UNIQUE INDEX uniq_users_api_token_hash (api_token_hash),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE users');
    }
}
