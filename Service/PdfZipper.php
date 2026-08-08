<?php

namespace Linderp\SuluSwissQRBillBundle\Service;

class PdfZipper
{
    /** @param array<string, string> $files */
    public function zip(array $files): string
    {
        $zip = new \ZipArchive();
        $zipFileName = tempnam(sys_get_temp_dir(), 'zip');
        if (false === $zipFileName) {
            throw new \RuntimeException('Cannot create temporary zip file');
        }

        if ($zip->open($zipFileName, \ZipArchive::CREATE) !== true) {
            unlink($zipFileName);
            throw new \RuntimeException('Cannot create zip archive');
        }

        foreach ($files as $name => $content) {
            $zip->addFromString($name, $content);
        }

        $zip->close();

        return $zipFileName;
    }
}
