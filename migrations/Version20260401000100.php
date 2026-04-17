<?php

declare(strict_types=1);

namespace AsyncAmazonJp\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 *
 * Migración inicial para tablas de GiftCards.
 *
 * @author bits.JuanDiaz <juan.diaz@bitsamericas.com>
 */
final class Version20260401000100 extends AbstractMigration
{
    #[\Override]
    public function getDescription(): string
    {
        return 'Create gift_cards and gift_card_activities tables';
    }

    #[\Override]
    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE gift_cards (
            id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL,
            uuid CHAR(36) NOT NULL,
            amount NUMERIC(10, 2) NOT NULL,
            currency CHAR(3) NOT NULL,
            claim_code VARCHAR(255) DEFAULT NULL,
            status VARCHAR(32) NOT NULL,
            provider VARCHAR(64) NOT NULL,
            provider_request_id VARCHAR(255) DEFAULT NULL,
            provider_gift_card_id VARCHAR(255) DEFAULT NULL,
            external_reference VARCHAR(255) DEFAULT NULL,
            created_at DATETIME(6) NOT NULL,
            updated_at DATETIME(6) NOT NULL,
            UNIQUE INDEX UNIQ_GIFT_CARDS_UUID (uuid),
            INDEX IDX_GIFT_CARDS_PROVIDER_REQUEST (provider_request_id),
            INDEX IDX_GIFT_CARDS_EXTERNAL_REFERENCE (external_reference),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE gift_card_activities (
            id BIGINT UNSIGNED AUTO_INCREMENT NOT NULL,
            gift_card_id BIGINT UNSIGNED NOT NULL,
            event_type VARCHAR(64) NOT NULL,
            previous_status VARCHAR(32) DEFAULT NULL,
            new_status VARCHAR(32) DEFAULT NULL,
            provider_raw_request JSON DEFAULT NULL,
            provider_raw_response JSON DEFAULT NULL,
            error_message LONGTEXT DEFAULT NULL,
            created_at DATETIME(6) NOT NULL,
            INDEX IDX_GIFT_CARD_ACTIVITIES_GIFT_CARD (gift_card_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('ALTER TABLE gift_card_activities ADD CONSTRAINT FK_GIFT_CARD_ACTIVITIES_GIFT_CARD FOREIGN KEY (gift_card_id) REFERENCES gift_cards (id) ON DELETE CASCADE');
    }

    #[\Override]
    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE gift_card_activities DROP FOREIGN KEY FK_GIFT_CARD_ACTIVITIES_GIFT_CARD');
        $this->addSql('DROP TABLE gift_card_activities');
        $this->addSql('DROP TABLE gift_cards');
    }
}

