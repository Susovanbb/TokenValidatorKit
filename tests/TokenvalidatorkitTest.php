<?php
/**
 * Tests for TokenValidatorKit
 */

use PHPUnit\Framework\TestCase;
use Tokenvalidatorkit\Tokenvalidatorkit;

class TokenvalidatorkitTest extends TestCase {
    private Tokenvalidatorkit $instance;

    protected function setUp(): void {
        $this->instance = new Tokenvalidatorkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokenvalidatorkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
