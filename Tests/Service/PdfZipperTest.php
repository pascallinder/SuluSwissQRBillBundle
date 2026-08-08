<?php

declare(strict_types=1);

namespace Linderp\SuluSwissQRBillBundle\Tests\Service;

use Linderp\SuluSwissQRBillBundle\Service\PdfZipper;
use PHPUnit\Framework\TestCase;

final class PdfZipperTest extends TestCase
{
    public function testItCreatesAZipWithEveryGeneratedPdf(): void
    {
        $zipPath = (new PdfZipper())->zip([
            'ada_lovelace.pdf' => 'first-pdf',
            'grace_hopper.pdf' => 'second-pdf',
        ]);

        try {
            self::assertFileExists($zipPath);

            $archive = new \ZipArchive();
            self::assertTrue($archive->open($zipPath));
            self::assertSame(2, $archive->numFiles);
            self::assertSame('first-pdf', $archive->getFromName('ada_lovelace.pdf'));
            self::assertSame('second-pdf', $archive->getFromName('grace_hopper.pdf'));
            $archive->close();
        } finally {
            if (is_file($zipPath)) {
                unlink($zipPath);
            }
        }
    }
}
