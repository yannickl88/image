<?php
namespace Yannickl88\Image\Exception;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ImageException::class)]
class ImageExceptionTest extends TestCase
{
    public function testGeneric()
    {
        $previous = new \RuntimeException();
        $e = new ImageException("foobar", 24, $previous);

        self::assertSame("foobar", $e->getMessage());
        self::assertSame(24, $e->getCode());
        self::assertSame($previous, $e->getPrevious());
    }
}
