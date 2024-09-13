<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240913023932 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE bot_poll_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE bot_poll_answers_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE bot_user_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE bot_poll (id INT NOT NULL, id_poll VARCHAR(255) NOT NULL, status VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN bot_poll.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE bot_poll_answers (id INT NOT NULL, id_poll VARCHAR(255) NOT NULL, id_bot_user INT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, answer_object JSON DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN bot_poll_answers.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE bot_user (id INT NOT NULL, nickname VARCHAR(255) DEFAULT NULL, firstname VARCHAR(255) DEFAULT NULL, lastname VARCHAR(255) DEFAULT NULL, middlename VARCHAR(255) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id_user INT NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN bot_user.created_at IS \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE bot_poll_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE bot_poll_answers_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE bot_user_id_seq CASCADE');
        $this->addSql('DROP TABLE bot_poll');
        $this->addSql('DROP TABLE bot_poll_answers');
        $this->addSql('DROP TABLE bot_user');
    }
}
