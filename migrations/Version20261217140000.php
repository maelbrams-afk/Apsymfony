<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261217140000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create authentication, vehicle fleet and maintenance reference tables.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE app_user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, UNIQUE INDEX UNIQ_88BDF3E9E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE medical_visitor (id INT AUTO_INCREMENT NOT NULL, last_name VARCHAR(100) NOT NULL, first_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, phone VARCHAR(30) DEFAULT NULL, region VARCHAR(100) NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_8CE70151E7927C74 (email), UNIQUE INDEX UNIQ_8CE70151A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE vehicle (id INT AUTO_INCREMENT NOT NULL, make VARCHAR(80) NOT NULL, model VARCHAR(80) NOT NULL, registration VARCHAR(20) NOT NULL, year INT NOT NULL, mileage INT NOT NULL, status VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_1B80E48662A8A7A7 (registration), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE vehicle_assignment (id INT AUTO_INCREMENT NOT NULL, start_date DATE NOT NULL, end_date DATE NOT NULL, visitor_id INT NOT NULL, vehicle_id INT NOT NULL, INDEX IDX_B557CB2770BEE6D (visitor_id), INDEX IDX_B557CB27545317D1 (vehicle_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE maintenance_type (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(100) NOT NULL, UNIQUE INDEX UNIQ_43CD37E5EA750E8 (label), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE maintenance (id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, mileage INT NOT NULL, cost NUMERIC(10, 2) NOT NULL, vehicle_id INT NOT NULL, type_id INT NOT NULL, INDEX IDX_2F84F8E9545317D1 (vehicle_id), INDEX IDX_2F84F8E9C54C8C93 (type_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE maintenance_attachment (id INT AUTO_INCREMENT NOT NULL, file_name VARCHAR(255) NOT NULL, file_path VARCHAR(500) NOT NULL, category VARCHAR(80) NOT NULL, added_at DATETIME NOT NULL, maintenance_id INT NOT NULL, INDEX IDX_5E185935F6C202BC (maintenance_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE medical_visitor ADD CONSTRAINT FK_AAF97D80A76ED395 FOREIGN KEY (user_id) REFERENCES app_user (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE vehicle_assignment ADD CONSTRAINT FK_B557CB2770BEE6D FOREIGN KEY (visitor_id) REFERENCES medical_visitor (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE vehicle_assignment ADD CONSTRAINT FK_B557CB27545317D1 FOREIGN KEY (vehicle_id) REFERENCES vehicle (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE maintenance ADD CONSTRAINT FK_2F84F8E9545317D1 FOREIGN KEY (vehicle_id) REFERENCES vehicle (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE maintenance ADD CONSTRAINT FK_2F84F8E9C54C8C93 FOREIGN KEY (type_id) REFERENCES maintenance_type (id) ON DELETE RESTRICT');
        $this->addSql('ALTER TABLE maintenance_attachment ADD CONSTRAINT FK_5E185935F6C202BC FOREIGN KEY (maintenance_id) REFERENCES maintenance (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE medical_visitor DROP FOREIGN KEY FK_AAF97D80A76ED395');
        $this->addSql('ALTER TABLE vehicle_assignment DROP FOREIGN KEY FK_B557CB2770BEE6D');
        $this->addSql('ALTER TABLE vehicle_assignment DROP FOREIGN KEY FK_B557CB27545317D1');
        $this->addSql('ALTER TABLE maintenance DROP FOREIGN KEY FK_2F84F8E9545317D1');
        $this->addSql('ALTER TABLE maintenance DROP FOREIGN KEY FK_2F84F8E9C54C8C93');
        $this->addSql('ALTER TABLE maintenance_attachment DROP FOREIGN KEY FK_5E185935F6C202BC');
        $this->addSql('DROP TABLE maintenance_attachment');
        $this->addSql('DROP TABLE maintenance');
        $this->addSql('DROP TABLE maintenance_type');
        $this->addSql('DROP TABLE vehicle_assignment');
        $this->addSql('DROP TABLE vehicle');
        $this->addSql('DROP TABLE medical_visitor');
        $this->addSql('DROP TABLE app_user');
    }
}
