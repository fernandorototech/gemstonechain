<?php
/**
 * Tests for gemstonechain
 */

use PHPUnit\Framework\TestCase;
use Gemstonechain\Gemstonechain;

class GemstonechainTest extends TestCase {
    private Gemstonechain $instance;

    protected function setUp(): void {
        $this->instance = new Gemstonechain(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Gemstonechain::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
