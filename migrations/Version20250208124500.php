<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20250208124500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add prof table and link students to users';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE prof (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_EC2C24FA76ED395 (user_id), UNIQUE INDEX UNIQ_EC2C24FAE7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE prof ADD CONSTRAINT FK_EC2C24FA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE student ADD user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF33A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B723AF33A76ED395 ON student (user_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE prof DROP FOREIGN KEY FK_EC2C24FA76ED395');
        $this->addSql('DROP TABLE prof');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF33A76ED395');
        $this->addSql('DROP INDEX UNIQ_B723AF33A76ED395 ON student');
        $this->addSql('ALTER TABLE student DROP user_id');
    }
}
