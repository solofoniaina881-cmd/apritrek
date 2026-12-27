<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226125421 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE formation (id INT AUTO_INCREMENT NOT NULL, code_formation VARCHAR(15) NOT NULL, nom_formation VARCHAR(50) DEFAULT NULL, description_formation LONGTEXT DEFAULT NULL, niveau_formation VARCHAR(20) DEFAULT NULL, date_debut_f DATE DEFAULT NULL, date_fin_f DATE DEFAULT NULL, type_formation VARCHAR(20) DEFAULT NULL, duree_formation VARCHAR(20) DEFAULT NULL, domaine_formation VARCHAR(25) DEFAULT NULL, capacite_max_f INT DEFAULT NULL, lieu_formation VARCHAR(20) DEFAULT NULL, image_formation VARCHAR(255) DEFAULT NULL, mode_paiement JSON DEFAULT NULL, status_formation JSON DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE inscription (id INT AUTO_INCREMENT NOT NULL, code_inscription VARCHAR(15) NOT NULL, nom_participant VARCHAR(100) NOT NULL, prenom_participant VARCHAR(100) DEFAULT NULL, email_participant VARCHAR(255) DEFAULT NULL, telephon_participant VARCHAR(15) DEFAULT NULL, date_inscription DATE NOT NULL, status_inscription JSON DEFAULT NULL, frais_formation NUMERIC(10, 2) DEFAULT NULL, motant_payer NUMERIC(10, 2) NOT NULL, reste_payer NUMERIC(10, 2) NOT NULL, mode_paiement VARCHAR(20) DEFAULT NULL, reference_paiement VARCHAR(20) DEFAULT NULL, observation LONGTEXT DEFAULT NULL, image_participant VARCHAR(255) DEFAULT NULL, formation_id INT DEFAULT NULL, INDEX IDX_5E90F6D65200282E (formation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE offre (id INT AUTO_INCREMENT NOT NULL, code_offre VARCHAR(15) NOT NULL, nom_offre VARCHAR(100) NOT NULL, detail_offre LONGTEXT DEFAULT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, duree_offre VARCHAR(20) DEFAULT NULL, capacite_max INT DEFAULT NULL, place_disponible INT DEFAULT NULL, status_offre JSON DEFAULT NULL, localisation_offre VARCHAR(255) DEFAULT NULL, destination_offre VARCHAR(100) DEFAULT NULL, image_offre VARCHAR(255) DEFAULT NULL, service_id INT DEFAULT NULL, INDEX IDX_AF86866FED5CA9E6 (service_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE services (id INT AUTO_INCREMENT NOT NULL, code_service VARCHAR(15) NOT NULL, nom_services VARCHAR(100) DEFAULT NULL, description_services LONGTEXT DEFAULT NULL, prix_services INT NOT NULL, image_services VARCHAR(255) DEFAULT NULL, prix_service NUMERIC(10, 2) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, disponibilite_services TINYINT DEFAULT NULL, status_services JSON DEFAULT NULL, user_id INT DEFAULT NULL, INDEX IDX_7332E169A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, code_user VARCHAR(15) NOT NULL, nom_users VARCHAR(100) DEFAULT NULL, prenom_users VARCHAR(100) DEFAULT NULL, date_naiss DATE NOT NULL, lieu_naiss VARCHAR(100) NOT NULL, sexe_users VARCHAR(255) DEFAULT NULL, domicile_users VARCHAR(100) DEFAULT NULL, arrondissement VARCHAR(50) DEFAULT NULL, profession_users VARCHAR(50) DEFAULT NULL, pere_users VARCHAR(150) DEFAULT NULL, mere_users VARCHAR(150) NOT NULL, cin_users VARCHAR(15) DEFAULT NULL, date_cin DATE DEFAULT NULL, lieu_cin VARCHAR(100) DEFAULT NULL, duplicata_cin TINYINT DEFAULT NULL, date_duplicata DATE DEFAULT NULL, lieu_duplicata VARCHAR(100) DEFAULT NULL, photo_users VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, email_users VARCHAR(255) DEFAULT NULL, telephon_users VARCHAR(15) DEFAULT NULL, motpasse_users VARCHAR(255) NOT NULL, roles JSON NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT FK_5E90F6D65200282E FOREIGN KEY (formation_id) REFERENCES formation (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE offre ADD CONSTRAINT FK_AF86866FED5CA9E6 FOREIGN KEY (service_id) REFERENCES services (id)');
        $this->addSql('ALTER TABLE services ADD CONSTRAINT FK_7332E169A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY FK_5E90F6D65200282E');
        $this->addSql('ALTER TABLE offre DROP FOREIGN KEY FK_AF86866FED5CA9E6');
        $this->addSql('ALTER TABLE services DROP FOREIGN KEY FK_7332E169A76ED395');
        $this->addSql('DROP TABLE formation');
        $this->addSql('DROP TABLE inscription');
        $this->addSql('DROP TABLE offre');
        $this->addSql('DROP TABLE services');
        $this->addSql('DROP TABLE users');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
