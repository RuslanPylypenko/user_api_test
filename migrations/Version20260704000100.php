<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260704000100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add api token hash to existing users table';
    }

    public function up(Schema $schema): void
    {
        if (!$schema->hasTable('users') || $schema->getTable('users')->hasColumn('api_token_hash')) {
            return;
        }

        $this->addSql('ALTER TABLE users ADD api_token_hash VARCHAR(64) DEFAULT NULL');
        $this->addSql('UPDATE users SET api_token_hash = SHA2(CONCAT(id, UUID()), 256) WHERE api_token_hash IS NULL');
        $this->addSql('ALTER TABLE users CHANGE api_token_hash api_token_hash VARCHAR(64) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX uniq_users_api_token_hash ON users (api_token_hash)');
    }

    public function down(Schema $schema): void
    {
        if (!$schema->hasTable('users') || !$schema->getTable('users')->hasColumn('api_token_hash')) {
            return;
        }

        $this->addSql('DROP INDEX uniq_users_api_token_hash ON users');
        $this->addSql('ALTER TABLE users DROP api_token_hash');
    }
}
