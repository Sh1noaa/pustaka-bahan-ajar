<?php

namespace App\Services;

use App\Models\StoredFile;
use Illuminate\Support\Facades\Storage;

class PptxShowcaseService
{
    /**
     * Extract strictly the first 1-3 slides from a PPTX archive (stored on local disk or Postgres stored_files).
     * Never returns slide 4+ so full presentation content stays protected.
     *
     * @return array{total_slides: int, slides: list<array{number: int, title: string, lines: list<string>}>}|null
     */
    public static function extractPreviewSlides(?string $storagePath, int $maxSlides = 3): ?array
    {
        if (! filled($storagePath) || ! class_exists(\ZipArchive::class)) {
            return null;
        }

        $tempFile = null;
        $zipPath = null;

        if (Storage::disk('local')->exists($storagePath)) {
            $zipPath = Storage::disk('local')->path($storagePath);
        } else {
            $record = StoredFile::query()->find($storagePath);
            if (! $record) {
                return null;
            }
            $binary = base64_decode($record->content_base64, true);
            if ($binary === false) {
                return null;
            }
            $tempFile = tempnam(sys_get_temp_dir(), 'pptx_prev_');
            if ($tempFile === false) {
                return null;
            }
            file_put_contents($tempFile, $binary);
            $zipPath = $tempFile;
        }

        try {
            $zip = new \ZipArchive();
            if ($zip->open($zipPath) !== true) {
                return null;
            }

            $slideEntries = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (is_string($name) && preg_match('#^ppt/slides/slide(\d+)\.xml$#i', $name, $m)) {
                    $slideEntries[(int) $m[1]] = $name;
                }
            }

            ksort($slideEntries);
            $totalSlides = count($slideEntries);
            $selected = array_slice($slideEntries, 0, $maxSlides, true);
            $slides = [];

            foreach ($selected as $slideNumber => $entryName) {
                $xmlContent = $zip->getFromName($entryName);
                if (! is_string($xmlContent)) {
                    continue;
                }

                $lines = self::extractParagraphLines($xmlContent);
                $title = $lines[0] ?? ('Slide ' . $slideNumber);
                $bodyLines = array_slice($lines, 1, 8);

                $slides[] = [
                    'number' => $slideNumber,
                    'title' => $title,
                    'lines' => $bodyLines,
                ];
            }

            $zip->close();

            return [
                'total_slides' => $totalSlides,
                'slides' => $slides,
            ];
        } catch (\Throwable) {
            return null;
        } finally {
            if ($tempFile && file_exists($tempFile)) {
                @unlink($tempFile);
            }
        }
    }

    /**
     * Parse DrawingML paragraphs (<a:p>) safely without external entity resolution (XXE-safe).
     *
     * @return list<string>
     */
    private static function extractParagraphLines(string $xml): array
    {
        $prev = libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $loaded = $dom->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        if (! $loaded) {
            return [];
        }

        $xpath = new \DOMXPath($dom);
        $xpath->registerNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');

        $lines = [];
        $paragraphs = $xpath->query('//a:p');
        if (! $paragraphs) {
            return [];
        }

        foreach ($paragraphs as $p) {
            $runs = $xpath->query('.//a:t', $p);
            if (! $runs || $runs->length === 0) {
                continue;
            }
            $text = '';
            foreach ($runs as $run) {
                $text .= $run->textContent;
            }
            $clean = trim(preg_replace('/\s+/', ' ', $text) ?? '');
            if ($clean !== '') {
                $lines[] = $clean;
            }
        }

        return $lines;
    }
}
