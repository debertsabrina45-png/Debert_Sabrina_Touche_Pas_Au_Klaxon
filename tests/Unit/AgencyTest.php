
<?php

/**
 * Tests unitaires du modèle Agency.
 *
 * @package Tests\Unit
 */

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../app/Models/Agency.php';

class AgencyTest extends TestCase
{
    /**
     * Vérifie qu'une agence peut être créée.
     */
    public function testCreateAgency(): void
    {
        $agency = new Agency();

        $city = 'VilleTest' . uniqid();

        $agencyId = $agency->create($city);

        $this->assertGreaterThan(0, $agencyId);

        $agencies = $agency->getAll();

        $createdAgency = array_filter(
            $agencies,
            static fn (array $item): bool => (int) $item['id'] === $agencyId
        );

        $this->assertCount(1, $createdAgency);

        $agency->delete($agencyId);
    }

    /**
     * Vérifie qu'une agence peut être modifiée.
     */
    public function testUpdateAgency(): void
    {
        $agency = new Agency();

        $agencyId = $agency->create('VilleAvant' . uniqid());

        $newCity = 'VilleApres' . uniqid();

        $result = $agency->update($agencyId, $newCity);

        $this->assertTrue($result);

        $agencies = $agency->getAll();

        $updatedAgency = array_filter(
            $agencies,
            static fn (array $item): bool => (int) $item['id'] === $agencyId
        );

        $this->assertCount(1, $updatedAgency);

        $this->assertSame(
            $newCity,
            array_values($updatedAgency)[0]['ville']
        );

        $agency->delete($agencyId);
    }

    /**
     * Vérifie qu'une agence peut être supprimée.
     */
    public function testDeleteAgency(): void
    {
        $agency = new Agency();

        $agencyId = $agency->create('VilleSuppression' . uniqid());

        $result = $agency->delete($agencyId);

        $this->assertTrue($result);

        $this->assertFalse($agency->delete($agencyId));
    }

    /**
     * Vérifie qu'un nom de ville vide est refusé.
     */
    public function testCreateAgencyWithEmptyCity(): void
    {
        $agency = new Agency();

        $this->expectException(InvalidArgumentException::class);

        $agency->create('   ');
    }

    /**
     * Vérifie qu'un identifiant invalide est refusé.
     */
    public function testDeleteAgencyWithInvalidId(): void
    {
        $agency = new Agency();

        $this->expectException(InvalidArgumentException::class);

        $agency->delete(0);
    }
}
