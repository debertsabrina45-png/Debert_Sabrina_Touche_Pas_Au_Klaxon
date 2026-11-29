
<?php

/**
 * Tests unitaires du modèle Trip.
 *
 * @package Tests\Unit
 */

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../app/Models/Trip.php';

class TripTest extends TestCase
{
    private Trip $trip;

    /**
     * Prépare le modèle avant chaque test.
     */
    protected function setUp(): void
    {
        $this->trip = new Trip();
    }

    /**
     * Vérifie qu'un trajet peut être créé.
     */
    public function testCreateTrip(): void
    {
        $departure = (new DateTimeImmutable('+30 days'))
            ->setTime(10, 0)
            ->format('Y-m-d H:i:s');

        $arrival = (new DateTimeImmutable('+30 days'))
            ->setTime(12, 0)
            ->format('Y-m-d H:i:s');

        $tripId = $this->trip->create(
            1,
            1,
            2,
            $departure,
            $arrival,
            3
        );

        try {
            $this->assertGreaterThan(0, $tripId);

            $createdTrip = $this->trip->getById($tripId);

            $this->assertIsArray($createdTrip);
            $this->assertSame(3, (int) $createdTrip['nombre_places_total']);
            $this->assertSame(3, (int) $createdTrip['nombre_places_disponibles']);
        } finally {
            $this->trip->deleteForAdmin($tripId);
        }
    }

    /**
     * Vérifie qu'un trajet peut être modifié par son auteur.
     */
    public function testUpdateTrip(): void
    {
        $departure = (new DateTimeImmutable('+30 days'))
            ->setTime(10, 0)
            ->format('Y-m-d H:i:s');

        $arrival = (new DateTimeImmutable('+30 days'))
            ->setTime(12, 0)
            ->format('Y-m-d H:i:s');

        $tripId = $this->trip->create(
            1,
            1,
            2,
            $departure,
            $arrival,
            3
        );

        try {
            $newDeparture = (new DateTimeImmutable('+31 days'))
                ->setTime(10, 0)
                ->format('Y-m-d H:i:s');

            $newArrival = (new DateTimeImmutable('+31 days'))
                ->setTime(13, 0)
                ->format('Y-m-d H:i:s');

            $result = $this->trip->updateForUser(
                $tripId,
                1,
                1,
                2,
                $newDeparture,
                $newArrival,
                4
            );

            $this->assertTrue($result);

            $updatedTrip = $this->trip->getById($tripId);

            $this->assertIsArray($updatedTrip);
            $this->assertSame(4, (int) $updatedTrip['nombre_places_total']);
            $this->assertSame(4, (int) $updatedTrip['nombre_places_disponibles']);
        } finally {
            $this->trip->deleteForAdmin($tripId);
        }
    }

    /**
     * Vérifie qu'un trajet peut être supprimé par son auteur.
     */
    public function testDeleteTrip(): void
    {
        $departure = (new DateTimeImmutable('+30 days'))
            ->setTime(10, 0)
            ->format('Y-m-d H:i:s');

        $arrival = (new DateTimeImmutable('+30 days'))
            ->setTime(12, 0)
            ->format('Y-m-d H:i:s');

        $tripId = $this->trip->create(
            1,
            1,
            2,
            $departure,
            $arrival,
            3
        );

        $result = $this->trip->deleteForUser($tripId, 1);

        $this->assertTrue($result);
        $this->assertFalse($this->trip->getById($tripId));
    }

    /**
     * Vérifie qu'un trajet avec deux agences identiques est refusé.
     */
    public function testCreateTripWithSameAgencies(): void
    {
        $departure = (new DateTimeImmutable('+30 days'))
            ->setTime(10, 0)
            ->format('Y-m-d H:i:s');

        $arrival = (new DateTimeImmutable('+30 days'))
            ->setTime(12, 0)
            ->format('Y-m-d H:i:s');

        $this->expectException(InvalidArgumentException::class);

        $this->trip->create(
            1,
            1,
            1,
            $departure,
            $arrival,
            3
        );
    }

    /**
     * Vérifie qu'un nombre de places nul est refusé.
     */
    public function testCreateTripWithZeroSeats(): void
    {
        $departure = (new DateTimeImmutable('+30 days'))
            ->setTime(10, 0)
            ->format('Y-m-d H:i:s');

        $arrival = (new DateTimeImmutable('+30 days'))
            ->setTime(12, 0)
            ->format('Y-m-d H:i:s');

        $this->expectException(InvalidArgumentException::class);

        $this->trip->create(
            1,
            1,
            2,
            $departure,
            $arrival,
            0
        );
    }
}
