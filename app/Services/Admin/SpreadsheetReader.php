<?php

namespace App\Services\Admin;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

/**
 * Reads a CSV or XLSX file as plain text. Phone numbers and PIN codes keep every digit:
 * no cell is ever converted to a number.
 */
class SpreadsheetReader
{
    private const MAX_UNPACKED_BYTES = 50 * 1024 * 1024;

    /**
     * @return array{sheet: ?string, rows: array<int, list<string>>} rows keyed by their number in the file
     */
    public function read(string $path, string $extension, string $preferredSheet, int $maxRows): array
    {
        return strtolower($extension) === 'xlsx'
            ? $this->readXlsx($path, $preferredSheet, $maxRows)
            : ['sheet' => null, 'rows' => $this->readCsv($path, $maxRows)];
    }

    /**
     * @return array<int, list<string>>
     */
    private function readCsv(string $path, int $maxRows): array
    {
        $handle = fopen($path, 'rb') ?: throw new RuntimeException('The file could not be opened.');
        $firstLine = (string) fgets($handle);
        $delimiter = collect([',', ';', "\t"])->sortByDesc(fn (string $candidate) => substr_count($firstLine, $candidate))->first();
        rewind($handle);

        $rows = [];
        $number = 0;

        while (($cells = fgetcsv($handle, null, $delimiter, '"', '')) !== false) {
            $number++;

            if ($number === 1) {
                $cells[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $cells[0]);
            }

            $cells = array_map(fn ($cell) => $this->clean((string) $cell), $cells);

            if (implode('', $cells) !== '') {
                $rows[$number] = $cells;
            }

            $this->assertRowLimit($rows, $maxRows);
        }

        fclose($handle);

        return $rows;
    }

    /**
     * @return array{sheet: string, rows: array<int, list<string>>}
     */
    private function readXlsx(string $path, string $preferredSheet, int $maxRows): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            throw new RuntimeException('The file is not a readable Excel workbook (.xlsx).');
        }

        try {
            $unpacked = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $unpacked += $zip->statIndex($i)['size'] ?? 0;
            }

            if ($unpacked > self::MAX_UNPACKED_BYTES) {
                throw new RuntimeException('The workbook is too large to import. Save only the supplier sheet and try again.');
            }

            [$sheetName, $sheetPath] = $this->locateSheet($zip, $preferredSheet);
            $strings = $this->sharedStrings($zip);
            $sheet = $this->xml($zip, $sheetPath);
            $rows = [];

            foreach ($sheet->sheetData->row as $row) {
                $cells = [];

                foreach ($row->c as $cell) {
                    $column = $this->columnIndex((string) $cell['r']) ?? count($cells);
                    $cells[$column] = $this->cellText($cell, $strings);
                }

                if (implode('', $cells) === '') {
                    continue;
                }

                $complete = [];
                for ($i = 0; $i <= max(array_keys($cells)); $i++) {
                    $complete[] = $cells[$i] ?? '';
                }

                $rows[(int) $row['r'] ?: count($rows) + 1] = $complete;
                $this->assertRowLimit($rows, $maxRows);
            }

            return ['sheet' => $sheetName, 'rows' => $rows];
        } finally {
            $zip->close();
        }
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function locateSheet(ZipArchive $zip, string $preferredSheet): array
    {
        $workbook = $this->xml($zip, 'xl/workbook.xml');
        $targets = [];

        foreach ($this->xml($zip, 'xl/_rels/workbook.xml.rels')->Relationship as $relationship) {
            $targets[(string) $relationship['Id']] = (string) $relationship['Target'];
        }

        $sheets = [];
        foreach ($workbook->sheets->sheet as $sheet) {
            $id = (string) $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            $target = $targets[$id] ?? null;

            if ($target !== null) {
                $sheets[(string) $sheet['name']] = str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/'.$target;
            }
        }

        if ($sheets === []) {
            throw new RuntimeException('The workbook does not contain a readable sheet.');
        }

        foreach ($sheets as $name => $target) {
            if (strcasecmp(trim((string) $name), $preferredSheet) === 0) {
                return [(string) $name, $target];
            }
        }

        return [(string) array_key_first($sheets), reset($sheets)];
    }

    /**
     * @return list<string>
     */
    private function sharedStrings(ZipArchive $zip): array
    {
        if ($zip->locateName('xl/sharedStrings.xml') === false) {
            return [];
        }

        $strings = [];
        foreach ($this->xml($zip, 'xl/sharedStrings.xml')->si as $item) {
            $strings[] = $this->richText($item);
        }

        return $strings;
    }

    private function richText(SimpleXMLElement $item): string
    {
        $text = (string) $item->t;

        foreach ($item->r as $run) {
            $text .= (string) $run->t;
        }

        return $text;
    }

    /**
     * @param  list<string>  $strings
     */
    private function cellText(SimpleXMLElement $cell, array $strings): string
    {
        $value = match ((string) $cell['t']) {
            's' => $strings[(int) $cell->v] ?? '',
            'inlineStr' => $this->richText($cell->is),
            'b' => (string) $cell->v === '1' ? 'Yes' : 'No',
            'e' => '',
            default => (string) $cell->v,
        };

        // Excel stores long numbers such as phone numbers as 9.87654321E9.
        if (preg_match('/^\d(?:\.\d+)?E\+?\d+$/i', $value)) {
            $value = number_format((float) $value, 0, '', '');
        }

        return $this->clean($value);
    }

    private function columnIndex(string $reference): ?int
    {
        if (! preg_match('/^([A-Z]+)/', $reference, $match)) {
            return null;
        }

        $index = 0;
        foreach (str_split($match[1]) as $letter) {
            $index = $index * 26 + ord($letter) - 64;
        }

        return $index - 1;
    }

    private function xml(ZipArchive $zip, string $name): SimpleXMLElement
    {
        $content = $zip->getFromName($name);
        $xml = $content === false ? false : simplexml_load_string($content, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

        return $xml ?: throw new RuntimeException('The workbook is damaged or uses an unsupported format.');
    }

    private function clean(string $value): string
    {
        if (! mb_check_encoding($value, 'UTF-8')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
        }

        return trim(preg_replace('/[\p{Zs}\s]+/u', ' ', $value));
    }

    /**
     * @param  array<int, list<string>>  $rows
     */
    private function assertRowLimit(array $rows, int $maxRows): void
    {
        if (count($rows) > $maxRows + 1) {
            throw new RuntimeException("The file has more than {$maxRows} rows. Split it and import the parts one by one.");
        }
    }
}
