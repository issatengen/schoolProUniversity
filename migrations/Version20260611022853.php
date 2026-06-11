<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260611022853 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE classe (id INT AUTO_INCREMENT NOT NULL, school_id INT NOT NULL, shool_year_id INT NOT NULL, school_level_id INT DEFAULT NULL, class_code VARCHAR(10) NOT NULL, class_label VARCHAR(50) DEFAULT NULL, INDEX IDX_8F87BF96C32A47EE (school_id), INDEX IDX_8F87BF962E28C33E (shool_year_id), INDEX IDX_8F87BF96A1F77FE3 (school_level_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE coefficient (id INT AUTO_INCREMENT NOT NULL, subject_id INT NOT NULL, speciality_id INT NOT NULL, code VARCHAR(10) DEFAULT NULL, value INT NOT NULL, INDEX IDX_3F061B6123EDC87 (subject_id), INDEX IDX_3F061B613B5A08D7 (speciality_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE credit (id INT AUTO_INCREMENT NOT NULL, value INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE credit_subject (credit_id INT NOT NULL, subject_id INT NOT NULL, INDEX IDX_C14A5955CE062FF9 (credit_id), INDEX IDX_C14A595523EDC87 (subject_id), PRIMARY KEY(credit_id, subject_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE deduction (id INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, amount INT NOT NULL, description VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE deduction_registration (deduction_id INT NOT NULL, registration_id INT NOT NULL, INDEX IDX_E742EBAC2319F88E (deduction_id), INDEX IDX_E742EBAC833D8F43 (registration_id), PRIMARY KEY(deduction_id, registration_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE evaluated_competence (id INT AUTO_INCREMENT NOT NULL, classe_id INT NOT NULL, subject_id INT NOT NULL, code VARCHAR(20) NOT NULL, description LONGTEXT DEFAULT NULL, INDEX IDX_9848BCF8F5EA509 (classe_id), INDEX IDX_9848BCF23EDC87 (subject_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE installment (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(10) NOT NULL, label VARCHAR(70) DEFAULT NULL, start_date DATE DEFAULT NULL, end_date DATE NOT NULL, amount INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE installment_speciality_classe (installment_id INT NOT NULL, speciality_classe_id INT NOT NULL, INDEX IDX_8D5FAFE0F03B5436 (installment_id), INDEX IDX_8D5FAFE087E4E00B (speciality_classe_id), PRIMARY KEY(installment_id, speciality_classe_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE language (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(5) NOT NULL, label VARCHAR(100) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE level (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(10) NOT NULL, label VARCHAR(70) DEFAULT NULL, status VARCHAR(10) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE mark (id INT AUTO_INCREMENT NOT NULL, subject_id INT NOT NULL, sequence_id INT NOT NULL, user_id INT NOT NULL, registration_id INT NOT NULL, value DOUBLE PRECISION NOT NULL, date DATE NOT NULL, INDEX IDX_6674F27123EDC87 (subject_id), INDEX IDX_6674F27198FB19AE (sequence_id), INDEX IDX_6674F271A76ED395 (user_id), INDEX IDX_6674F271833D8F43 (registration_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE payment (id INT AUTO_INCREMENT NOT NULL, payment_reason_id INT DEFAULT NULL, date DATE NOT NULL, amount INT NOT NULL, author VARCHAR(100) DEFAULT NULL, INDEX IDX_6D28840D1A923ABA (payment_reason_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE payment_registration (payment_id INT NOT NULL, registration_id INT NOT NULL, INDEX IDX_45810BD4C3A3BB (payment_id), INDEX IDX_45810BD833D8F43 (registration_id), PRIMARY KEY(payment_id, registration_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE payment_reason (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(10) DEFAULT NULL, label VARCHAR(60) DEFAULT NULL, description VARCHAR(200) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE permission (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(10) NOT NULL, level INT NOT NULL, actions VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE permission_role (permission_id INT NOT NULL, role_id INT NOT NULL, INDEX IDX_6A711CAFED90CCA (permission_id), INDEX IDX_6A711CAD60322AC (role_id), PRIMARY KEY(permission_id, role_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE registration (id INT AUTO_INCREMENT NOT NULL, student_id INT DEFAULT NULL, school_year_id INT DEFAULT NULL, code VARCHAR(20) NOT NULL, date DATETIME NOT NULL, status VARCHAR(10) DEFAULT NULL, INDEX IDX_62A8A7A7CB944F1A (student_id), INDEX IDX_62A8A7A7D2EECC3F (school_year_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE role (id INT AUTO_INCREMENT NOT NULL, role_code VARCHAR(10) NOT NULL, role_label VARCHAR(30) DEFAULT NULL, role_description VARCHAR(100) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE school (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(200) NOT NULL, code VARCHAR(30) DEFAULT NULL, address VARCHAR(255) DEFAULT NULL, city VARCHAR(50) NOT NULL, logo VARCHAR(255) DEFAULT NULL, status VARCHAR(10) DEFAULT NULL, stamp VARCHAR(100) DEFAULT NULL, autorization_number VARCHAR(120) DEFAULT NULL, website VARCHAR(100) DEFAULT NULL, email VARCHAR(150) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE schoolFees (id INT AUTO_INCREMENT NOT NULL, speciality_id INT DEFAULT NULL, classe_id INT DEFAULT NULL, level_id INT DEFAULT NULL, fees INT DEFAULT NULL, code VARCHAR(20) DEFAULT NULL, INDEX IDX_616FFA033B5A08D7 (speciality_id), INDEX IDX_616FFA038F5EA509 (classe_id), INDEX IDX_616FFA035FB14BA7 (level_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE school_level (id INT AUTO_INCREMENT NOT NULL, school_year_id INT NOT NULL, code VARCHAR(10) NOT NULL, label VARCHAR(50) NOT NULL, INDEX IDX_44107A09D2EECC3F (school_year_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE school_year (id INT AUTO_INCREMENT NOT NULL, school_year_label VARCHAR(10) NOT NULL, curent_year DATE DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE sequence (id INT AUTO_INCREMENT NOT NULL, term_id INT DEFAULT NULL, school_year_id INT DEFAULT NULL, sequence_code VARCHAR(10) NOT NULL, sequence_label VARCHAR(30) NOT NULL, status VARCHAR(10) DEFAULT NULL, INDEX IDX_5286D72BE2C35FC (term_id), INDEX IDX_5286D72BD2EECC3F (school_year_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE speciality (id INT AUTO_INCREMENT NOT NULL, level_id INT NOT NULL, speciality_code VARCHAR(10) NOT NULL, speciality_label VARCHAR(30) NOT NULL, INDEX IDX_F3D7A08E5FB14BA7 (level_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE speciality_classe (speciality_id INT NOT NULL, classe_id INT NOT NULL, INDEX IDX_1887C2543B5A08D7 (speciality_id), INDEX IDX_1887C2548F5EA509 (classe_id), PRIMARY KEY(speciality_id, classe_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE student (id INT AUTO_INCREMENT NOT NULL, classe_id INT NOT NULL, user_id INT DEFAULT NULL, speciality_id INT DEFAULT NULL, language_id INT NOT NULL, matricule VARCHAR(10) NOT NULL, student_name VARCHAR(50) NOT NULL, student_last_name VARCHAR(70) NOT NULL, date_of_birth DATE DEFAULT NULL, sex VARCHAR(20) NOT NULL, address VARCHAR(255) DEFAULT NULL, parent_phone INT DEFAULT NULL, parent_email VARCHAR(100) DEFAULT NULL, place_of_birth VARCHAR(70) DEFAULT NULL, stdent_picture VARCHAR(100) DEFAULT NULL, status VARCHAR(10) DEFAULT NULL, INDEX IDX_B723AF338F5EA509 (classe_id), INDEX IDX_B723AF33A76ED395 (user_id), INDEX IDX_B723AF333B5A08D7 (speciality_id), INDEX IDX_B723AF3382F1BAF4 (language_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE student_attendance (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, date DATE NOT NULL, time TIME NOT NULL, status INT NOT NULL, INDEX IDX_803CE070A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE student_attendance_registration (student_attendance_id INT NOT NULL, registration_id INT NOT NULL, INDEX IDX_EE76AB843A1228B (student_attendance_id), INDEX IDX_EE76AB8833D8F43 (registration_id), PRIMARY KEY(student_attendance_id, registration_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE subject (id INT AUTO_INCREMENT NOT NULL, subject_code VARCHAR(10) NOT NULL, subject_label VARCHAR(30) NOT NULL, subject_description VARCHAR(70) DEFAULT NULL, coefficient INT NOT NULL, hours INT DEFAULT NULL, start_date DATE DEFAULT NULL, end_date DATE DEFAULT NULL, hours_per_week INT DEFAULT NULL, hourly_rate INT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE subject_classe (subject_id INT NOT NULL, classe_id INT NOT NULL, INDEX IDX_79E76B123EDC87 (subject_id), INDEX IDX_79E76B18F5EA509 (classe_id), PRIMARY KEY(subject_id, classe_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE subject_group (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(10) NOT NULL, label VARCHAR(100) NOT NULL, status VARCHAR(10) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE subject_group_subject (subject_group_id INT NOT NULL, subject_id INT NOT NULL, INDEX IDX_42E493FC629992F (subject_group_id), INDEX IDX_42E493F23EDC87 (subject_id), PRIMARY KEY(subject_group_id, subject_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE subject_group_speciality (subject_group_id INT NOT NULL, speciality_id INT NOT NULL, INDEX IDX_45F2E213C629992F (subject_group_id), INDEX IDX_45F2E2133B5A08D7 (speciality_id), PRIMARY KEY(subject_group_id, speciality_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE term (id INT AUTO_INCREMENT NOT NULL, school_year_id INT NOT NULL, term_label VARCHAR(70) NOT NULL, term_code VARCHAR(10) NOT NULL, status VARCHAR(10) DEFAULT NULL, INDEX IDX_A50FE78DD2EECC3F (school_year_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, language_id INT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, user_name VARCHAR(70) NOT NULL, user_last_name VARCHAR(70) NOT NULL, phone INT NOT NULL, picture VARCHAR(100) DEFAULT NULL, status VARCHAR(10) NOT NULL, address VARCHAR(150) DEFAULT NULL, INDEX IDX_8D93D64982F1BAF4 (language_id), UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE user_subject (user_id INT NOT NULL, subject_id INT NOT NULL, INDEX IDX_A3C32070A76ED395 (user_id), INDEX IDX_A3C3207023EDC87 (subject_id), PRIMARY KEY(user_id, subject_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE user_role (user_id INT NOT NULL, role_id INT NOT NULL, INDEX IDX_2DE8C6A3A76ED395 (user_id), INDEX IDX_2DE8C6A3D60322AC (role_id), PRIMARY KEY(user_id, role_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE user_school (user_id INT NOT NULL, school_id INT NOT NULL, INDEX IDX_9CCCC186A76ED395 (user_id), INDEX IDX_9CCCC186C32A47EE (school_id), PRIMARY KEY(user_id, school_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE user_school_assignment (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, school_id INT NOT NULL, assigned_date DATE DEFAULT NULL, code VARCHAR(20) NOT NULL, status VARCHAR(10) DEFAULT NULL, INDEX IDX_7D7B7F63A76ED395 (user_id), INDEX IDX_7D7B7F63C32A47EE (school_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE user_school_assignment_role (user_school_assignment_id INT NOT NULL, role_id INT NOT NULL, INDEX IDX_25B7C72C43A07DB9 (user_school_assignment_id), INDEX IDX_25B7C72CD60322AC (role_id), PRIMARY KEY(user_school_assignment_id, role_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', available_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', delivered_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE classe ADD CONSTRAINT FK_8F87BF96C32A47EE FOREIGN KEY (school_id) REFERENCES school (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE classe ADD CONSTRAINT FK_8F87BF962E28C33E FOREIGN KEY (shool_year_id) REFERENCES school_year (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE classe ADD CONSTRAINT FK_8F87BF96A1F77FE3 FOREIGN KEY (school_level_id) REFERENCES school_level (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE coefficient ADD CONSTRAINT FK_3F061B6123EDC87 FOREIGN KEY (subject_id) REFERENCES subject (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE coefficient ADD CONSTRAINT FK_3F061B613B5A08D7 FOREIGN KEY (speciality_id) REFERENCES speciality (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE credit_subject ADD CONSTRAINT FK_C14A5955CE062FF9 FOREIGN KEY (credit_id) REFERENCES credit (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE credit_subject ADD CONSTRAINT FK_C14A595523EDC87 FOREIGN KEY (subject_id) REFERENCES subject (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE deduction_registration ADD CONSTRAINT FK_E742EBAC2319F88E FOREIGN KEY (deduction_id) REFERENCES deduction (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE deduction_registration ADD CONSTRAINT FK_E742EBAC833D8F43 FOREIGN KEY (registration_id) REFERENCES registration (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evaluated_competence ADD CONSTRAINT FK_9848BCF8F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evaluated_competence ADD CONSTRAINT FK_9848BCF23EDC87 FOREIGN KEY (subject_id) REFERENCES subject (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE installment_speciality_classe ADD CONSTRAINT FK_8D5FAFE0F03B5436 FOREIGN KEY (installment_id) REFERENCES installment (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE installment_speciality_classe ADD CONSTRAINT FK_8D5FAFE087E4E00B FOREIGN KEY (speciality_classe_id) REFERENCES schoolFees (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark ADD CONSTRAINT FK_6674F27123EDC87 FOREIGN KEY (subject_id) REFERENCES subject (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark ADD CONSTRAINT FK_6674F27198FB19AE FOREIGN KEY (sequence_id) REFERENCES sequence (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark ADD CONSTRAINT FK_6674F271A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark ADD CONSTRAINT FK_6674F271833D8F43 FOREIGN KEY (registration_id) REFERENCES registration (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE payment ADD CONSTRAINT FK_6D28840D1A923ABA FOREIGN KEY (payment_reason_id) REFERENCES payment_reason (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE payment_registration ADD CONSTRAINT FK_45810BD4C3A3BB FOREIGN KEY (payment_id) REFERENCES payment (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE payment_registration ADD CONSTRAINT FK_45810BD833D8F43 FOREIGN KEY (registration_id) REFERENCES registration (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE permission_role ADD CONSTRAINT FK_6A711CAFED90CCA FOREIGN KEY (permission_id) REFERENCES permission (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE permission_role ADD CONSTRAINT FK_6A711CAD60322AC FOREIGN KEY (role_id) REFERENCES role (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A7CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A7D2EECC3F FOREIGN KEY (school_year_id) REFERENCES school_year (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE schoolFees ADD CONSTRAINT FK_616FFA033B5A08D7 FOREIGN KEY (speciality_id) REFERENCES speciality (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE schoolFees ADD CONSTRAINT FK_616FFA038F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE schoolFees ADD CONSTRAINT FK_616FFA035FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE school_level ADD CONSTRAINT FK_44107A09D2EECC3F FOREIGN KEY (school_year_id) REFERENCES school_year (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE sequence ADD CONSTRAINT FK_5286D72BE2C35FC FOREIGN KEY (term_id) REFERENCES term (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE sequence ADD CONSTRAINT FK_5286D72BD2EECC3F FOREIGN KEY (school_year_id) REFERENCES school_year (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE speciality ADD CONSTRAINT FK_F3D7A08E5FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE speciality_classe ADD CONSTRAINT FK_1887C2543B5A08D7 FOREIGN KEY (speciality_id) REFERENCES speciality (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE speciality_classe ADD CONSTRAINT FK_1887C2548F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student ADD CONSTRAINT FK_B723AF338F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student ADD CONSTRAINT FK_B723AF33A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student ADD CONSTRAINT FK_B723AF333B5A08D7 FOREIGN KEY (speciality_id) REFERENCES speciality (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student ADD CONSTRAINT FK_B723AF3382F1BAF4 FOREIGN KEY (language_id) REFERENCES language (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student_attendance ADD CONSTRAINT FK_803CE070A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student_attendance_registration ADD CONSTRAINT FK_EE76AB843A1228B FOREIGN KEY (student_attendance_id) REFERENCES student_attendance (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student_attendance_registration ADD CONSTRAINT FK_EE76AB8833D8F43 FOREIGN KEY (registration_id) REFERENCES registration (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_classe ADD CONSTRAINT FK_79E76B123EDC87 FOREIGN KEY (subject_id) REFERENCES subject (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_classe ADD CONSTRAINT FK_79E76B18F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_subject ADD CONSTRAINT FK_42E493FC629992F FOREIGN KEY (subject_group_id) REFERENCES subject_group (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_subject ADD CONSTRAINT FK_42E493F23EDC87 FOREIGN KEY (subject_id) REFERENCES subject (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_speciality ADD CONSTRAINT FK_45F2E213C629992F FOREIGN KEY (subject_group_id) REFERENCES subject_group (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_speciality ADD CONSTRAINT FK_45F2E2133B5A08D7 FOREIGN KEY (speciality_id) REFERENCES speciality (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE term ADD CONSTRAINT FK_A50FE78DD2EECC3F FOREIGN KEY (school_year_id) REFERENCES school_year (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user ADD CONSTRAINT FK_8D93D64982F1BAF4 FOREIGN KEY (language_id) REFERENCES language (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_subject ADD CONSTRAINT FK_A3C32070A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_subject ADD CONSTRAINT FK_A3C3207023EDC87 FOREIGN KEY (subject_id) REFERENCES subject (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_role ADD CONSTRAINT FK_2DE8C6A3A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_role ADD CONSTRAINT FK_2DE8C6A3D60322AC FOREIGN KEY (role_id) REFERENCES role (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school ADD CONSTRAINT FK_9CCCC186A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school ADD CONSTRAINT FK_9CCCC186C32A47EE FOREIGN KEY (school_id) REFERENCES school (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment ADD CONSTRAINT FK_7D7B7F63A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment ADD CONSTRAINT FK_7D7B7F63C32A47EE FOREIGN KEY (school_id) REFERENCES school (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment_role ADD CONSTRAINT FK_25B7C72C43A07DB9 FOREIGN KEY (user_school_assignment_id) REFERENCES user_school_assignment (id) ON DELETE CASCADE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment_role ADD CONSTRAINT FK_25B7C72CD60322AC FOREIGN KEY (role_id) REFERENCES role (id) ON DELETE CASCADE
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE classe DROP FOREIGN KEY FK_8F87BF96C32A47EE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE classe DROP FOREIGN KEY FK_8F87BF962E28C33E
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE classe DROP FOREIGN KEY FK_8F87BF96A1F77FE3
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE coefficient DROP FOREIGN KEY FK_3F061B6123EDC87
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE coefficient DROP FOREIGN KEY FK_3F061B613B5A08D7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE credit_subject DROP FOREIGN KEY FK_C14A5955CE062FF9
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE credit_subject DROP FOREIGN KEY FK_C14A595523EDC87
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE deduction_registration DROP FOREIGN KEY FK_E742EBAC2319F88E
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE deduction_registration DROP FOREIGN KEY FK_E742EBAC833D8F43
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evaluated_competence DROP FOREIGN KEY FK_9848BCF8F5EA509
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE evaluated_competence DROP FOREIGN KEY FK_9848BCF23EDC87
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE installment_speciality_classe DROP FOREIGN KEY FK_8D5FAFE0F03B5436
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE installment_speciality_classe DROP FOREIGN KEY FK_8D5FAFE087E4E00B
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark DROP FOREIGN KEY FK_6674F27123EDC87
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark DROP FOREIGN KEY FK_6674F27198FB19AE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark DROP FOREIGN KEY FK_6674F271A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE mark DROP FOREIGN KEY FK_6674F271833D8F43
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE payment DROP FOREIGN KEY FK_6D28840D1A923ABA
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE payment_registration DROP FOREIGN KEY FK_45810BD4C3A3BB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE payment_registration DROP FOREIGN KEY FK_45810BD833D8F43
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE permission_role DROP FOREIGN KEY FK_6A711CAFED90CCA
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE permission_role DROP FOREIGN KEY FK_6A711CAD60322AC
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A7CB944F1A
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A7D2EECC3F
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE schoolFees DROP FOREIGN KEY FK_616FFA033B5A08D7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE schoolFees DROP FOREIGN KEY FK_616FFA038F5EA509
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE schoolFees DROP FOREIGN KEY FK_616FFA035FB14BA7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE school_level DROP FOREIGN KEY FK_44107A09D2EECC3F
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE sequence DROP FOREIGN KEY FK_5286D72BE2C35FC
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE sequence DROP FOREIGN KEY FK_5286D72BD2EECC3F
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE speciality DROP FOREIGN KEY FK_F3D7A08E5FB14BA7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE speciality_classe DROP FOREIGN KEY FK_1887C2543B5A08D7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE speciality_classe DROP FOREIGN KEY FK_1887C2548F5EA509
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student DROP FOREIGN KEY FK_B723AF338F5EA509
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student DROP FOREIGN KEY FK_B723AF33A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student DROP FOREIGN KEY FK_B723AF333B5A08D7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student DROP FOREIGN KEY FK_B723AF3382F1BAF4
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student_attendance DROP FOREIGN KEY FK_803CE070A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student_attendance_registration DROP FOREIGN KEY FK_EE76AB843A1228B
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE student_attendance_registration DROP FOREIGN KEY FK_EE76AB8833D8F43
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_classe DROP FOREIGN KEY FK_79E76B123EDC87
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_classe DROP FOREIGN KEY FK_79E76B18F5EA509
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_subject DROP FOREIGN KEY FK_42E493FC629992F
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_subject DROP FOREIGN KEY FK_42E493F23EDC87
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_speciality DROP FOREIGN KEY FK_45F2E213C629992F
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE subject_group_speciality DROP FOREIGN KEY FK_45F2E2133B5A08D7
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE term DROP FOREIGN KEY FK_A50FE78DD2EECC3F
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user DROP FOREIGN KEY FK_8D93D64982F1BAF4
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_subject DROP FOREIGN KEY FK_A3C32070A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_subject DROP FOREIGN KEY FK_A3C3207023EDC87
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_role DROP FOREIGN KEY FK_2DE8C6A3A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_role DROP FOREIGN KEY FK_2DE8C6A3D60322AC
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school DROP FOREIGN KEY FK_9CCCC186A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school DROP FOREIGN KEY FK_9CCCC186C32A47EE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment DROP FOREIGN KEY FK_7D7B7F63A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment DROP FOREIGN KEY FK_7D7B7F63C32A47EE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment_role DROP FOREIGN KEY FK_25B7C72C43A07DB9
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE user_school_assignment_role DROP FOREIGN KEY FK_25B7C72CD60322AC
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE classe
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE coefficient
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE credit_subject
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE deduction
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE deduction_registration
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE evaluated_competence
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE installment
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE installment_speciality_classe
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE language
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE level
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE mark
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE payment
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE payment_registration
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE payment_reason
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE permission
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE permission_role
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE registration
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE role
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE school
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE schoolFees
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE school_level
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE school_year
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE sequence
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE speciality
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE speciality_classe
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE student
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE student_attendance
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE student_attendance_registration
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE subject
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE subject_classe
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE subject_group
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE subject_group_subject
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE subject_group_speciality
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE term
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user_subject
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user_role
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user_school
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user_school_assignment
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user_school_assignment_role
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE messenger_messages
        SQL);
    }
}
