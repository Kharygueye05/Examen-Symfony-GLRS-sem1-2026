<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260107160948 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE patient ALTER prenom TYPE VARCHAR(100)');
        $this->addSql('ALTER TABLE patient ALTER nom TYPE VARCHAR(100)');
        $this->addSql('ALTER TABLE patient ALTER adresse TYPE VARCHAR(200)');
        $this->addSql('ALTER TABLE patient ALTER telephone TYPE VARCHAR(20)');
        $this->addSql('ALTER TABLE patient ALTER login TYPE VARCHAR(50)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE patient ALTER prenom TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE patient ALTER nom TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE patient ALTER adresse TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE patient ALTER telephone TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE patient ALTER login TYPE VARCHAR(255)');
    }
}
