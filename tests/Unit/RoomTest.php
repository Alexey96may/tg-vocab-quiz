<?php declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Classes\Room;

final class RoomTest extends TestCase
{
    public Room $room;

    protected function setUp(): void
    {
        $chatArray = ['id' => '-235252325332'];
        $this->room = new Room($chatArray);
    }

    public function testGetID(): void
    {
        $this->assertSame('-235252325332', $this->room->getID());
    }

    public function testGetIDForPrivateUser(): void
    {
        $room = new Room(['id' => '235252325332']);
        $this->assertSame('235252325332', $room->getID());
    }
}