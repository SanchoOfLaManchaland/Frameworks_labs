<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207093037 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE accounts (id INT AUTO_INCREMENT NOT NULL, account_number VARCHAR(34) NOT NULL, balance NUMERIC(12, 2) NOT NULL, currency VARCHAR(3) NOT NULL, client_id INT NOT NULL, UNIQUE INDEX UNIQ_CAC89EACB1A4D127 (account_number), INDEX IDX_CAC89EAC19EB6921 (client_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE clients (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, phone VARCHAR(50) DEFAULT NULL, birth_date DATE DEFAULT NULL, UNIQUE INDEX UNIQ_C82E74E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE loan_types (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, interest_rate NUMERIC(5, 2) NOT NULL, max_amount NUMERIC(12, 2) NOT NULL, max_term_months SMALLINT UNSIGNED NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE loans (id INT AUTO_INCREMENT NOT NULL, amount NUMERIC(12, 2) NOT NULL, term_months SMALLINT UNSIGNED NOT NULL, status VARCHAR(255) NOT NULL, issued_at DATE DEFAULT NULL, client_id INT NOT NULL, loan_type_id INT NOT NULL, INDEX IDX_82C24DBC19EB6921 (client_id), INDEX IDX_82C24DBCEB0302E7 (loan_type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE payments (id INT AUTO_INCREMENT NOT NULL, amount NUMERIC(12, 2) NOT NULL, paid_at DATETIME NOT NULL, loan_id INT NOT NULL, account_id INT NOT NULL, INDEX IDX_65D29B32CE73868F (loan_id), INDEX IDX_65D29B329B6B5FBA (account_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE accounts ADD CONSTRAINT FK_CAC89EAC19EB6921 FOREIGN KEY (client_id) REFERENCES clients (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE loans ADD CONSTRAINT FK_82C24DBC19EB6921 FOREIGN KEY (client_id) REFERENCES clients (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE loans ADD CONSTRAINT FK_82C24DBCEB0302E7 FOREIGN KEY (loan_type_id) REFERENCES loan_types (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE payments ADD CONSTRAINT FK_65D29B32CE73868F FOREIGN KEY (loan_id) REFERENCES loans (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE payments ADD CONSTRAINT FK_65D29B329B6B5FBA FOREIGN KEY (account_id) REFERENCES accounts (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE accounts DROP FOREIGN KEY FK_CAC89EAC19EB6921');
        $this->addSql('ALTER TABLE loans DROP FOREIGN KEY FK_82C24DBC19EB6921');
        $this->addSql('ALTER TABLE loans DROP FOREIGN KEY FK_82C24DBCEB0302E7');
        $this->addSql('ALTER TABLE payments DROP FOREIGN KEY FK_65D29B32CE73868F');
        $this->addSql('ALTER TABLE payments DROP FOREIGN KEY FK_65D29B329B6B5FBA');
        $this->addSql('DROP TABLE accounts');
        $this->addSql('DROP TABLE clients');
        $this->addSql('DROP TABLE loan_types');
        $this->addSql('DROP TABLE loans');
        $this->addSql('DROP TABLE payments');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
