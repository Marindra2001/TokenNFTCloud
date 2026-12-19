<?php
/**
 * Tests for TokenNFTCloud
 */

use PHPUnit\Framework\TestCase;
use Tokennftcloud\Tokennftcloud;

class TokennftcloudTest extends TestCase {
    private Tokennftcloud $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftcloud(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftcloud::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
