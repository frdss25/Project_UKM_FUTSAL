<?php

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class MemberSpreadsheetReader
{
    /**
     * Membaca file CSV atau XLSX tanpa dependency berat.
     * Mengembalikan array baris asosiatif dengan kunci terstandar:
     * nim, nama, angkatan, posisi, no_hp, tanggal_gabung
     */
    public function read(string $path, string $extension): array
    {
        $ext = strtolower($extension);

        $rawRows = match ($ext) {
            'csv', 'txt' => $this->readCsv($path),
            'xlsx' => $this->readXlsx($path),
            default => throw new RuntimeException('Format file harus .xlsx atau .csv.'),
        };

        if (count($rawRows) < 2) {
            return [];
        }

        $headerRow = array_shift($rawRows);
        $headerMap = [];
        foreach ($headerRow as $idx => $rawHeader) {
            $normalized = $this->normalizeHeader((string) $rawHeader);
            if ($normalized !== null) {
                $headerMap[$idx] = $normalized;
            }
        }

        if (! in_array('nim', $headerMap, true) || ! in_array('nama', $headerMap, true)) {
            throw new RuntimeException('Header file wajib memiliki minimal kolom "nim" dan "nama".');
        }

        $result = [];
        foreach ($rawRows as $rowIndex => $row) {
            $mapped = [
                '_row' => $rowIndex + 2,
                'nim' => '',
                'nama' => '',
                'angkatan' => '',
                'posisi' => '',
                'no_hp' => '',
                'tanggal_gabung' => '',
            ];

            foreach ($headerMap as $colIdx => $field) {
                $mapped[$field] = trim((string) ($row[$colIdx] ?? ''));
            }

            if ($mapped['nim'] === '' && $mapped['nama'] === '') {
                continue;
            }

            // Rapikan tanggal serial Excel jika terbaca sebagai angka
            if ($mapped['tanggal_gabung'] !== '' && is_numeric($mapped['tanggal_gabung'])) {
                $mapped['tanggal_gabung'] = $this->excelSerialToDate((float) $mapped['tanggal_gabung']);
            }

            $result[] = $mapped;
        }

        return $result;
    }

    private function readCsv(string $path): array
    {
        $content = file_get_contents($path);
        if ($content === false) {
            throw new RuntimeException('Gagal membaca file CSV.');
        }

        // Hapus UTF-8 BOM jika ada (umum dari Excel)
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $firstLine = strtok($content, "\r\n") ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $rows = [];
        $handle = fopen('php://memory', 'r+');
        fwrite($handle, $content);
        rewind($handle);

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = $data;
        }
        fclose($handle);

        return $rows;
    }

    private function readXlsx(string $path): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak aktif. Gunakan format .csv sebagai alternatif.');
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File Excel (.xlsx) tidak valid atau rusak.');
        }

        // 1. Baca sharedStrings.xml jika tersedia
        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $xml = @simplexml_load_string($sharedXml);
            if ($xml instanceof SimpleXMLElement) {
                foreach ($xml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $text = '';
                        foreach ($si->r as $run) {
                            $text .= (string) $run->t;
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }
        }

        // 2. Baca sheet pertama
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            throw new RuntimeException('Sheet pertama pada file Excel tidak ditemukan.');
        }

        $sheet = @simplexml_load_string($sheetXml);
        if (! ($sheet instanceof SimpleXMLElement) || ! isset($sheet->sheetData)) {
            throw new RuntimeException('Isi file Excel tidak dapat dibaca.');
        }

        $rows = [];
        foreach ($sheet->sheetData->row as $xmlRow) {
            $rowCells = [];
            $maxCol = -1;

            foreach ($xmlRow->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colLetters = preg_replace('/[^A-Z]/', '', strtoupper($ref));
                $colIdx = $colLetters !== '' ? $this->columnLettersToIndex($colLetters) : ($maxCol + 1);
                $maxCol = max($maxCol, $colIdx);

                $type = (string) ($cell['t'] ?? '');
                if ($type === 's') {
                    $strIdx = (int) ($cell->v ?? 0);
                    $rowCells[$colIdx] = $sharedStrings[$strIdx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $rowCells[$colIdx] = (string) ($cell->is->t ?? '');
                } else {
                    $rowCells[$colIdx] = isset($cell->v) ? (string) $cell->v : '';
                }
            }

            if ($maxCol >= 0) {
                $ordered = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $ordered[$i] = $rowCells[$i] ?? '';
                }
                $rows[] = $ordered;
            }
        }

        return $rows;
    }

    private function normalizeHeader(string $raw): ?string
    {
        $clean = preg_replace('/^\xEF\xBB\xBF/', '', trim(strtolower($raw)));
        $clean = preg_replace('/[^a-z0-9]+/', '_', $clean);
        $clean = trim($clean, '_');

        return match ($clean) {
            'nim', 'username', 'npm' => 'nim',
            'nama', 'nama_lengkap', 'name', 'nama_anggota' => 'nama',
            'angkatan', 'tahun_angkatan' => 'angkatan',
            'posisi', 'posisi_bermain', 'role_posisi' => 'posisi',
            'no_hp', 'hp', 'telepon', 'no_wa', 'whatsapp', 'no_telp' => 'no_hp',
            'tanggal_gabung', 'tgl_gabung', 'join_date', 'tanggal_bergabung' => 'tanggal_gabung',
            default => null,
        };
    }

    private function columnLettersToIndex(string $letters): int
    {
        $index = 0;
        $length = strlen($letters);
        for ($i = 0; $i < $length; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }

        return $index - 1;
    }

    private function excelSerialToDate(float $serial): string
    {
        // Excel epoch: 1899-12-30
        $unix = (int) round(($serial - 25569) * 86400);

        return gmdate('Y-m-d', $unix);
    }
}
