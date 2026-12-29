<?php

// Tujuan file: dasar bersama semua ekspor Excel; isi diambil dari dataset ReportService.

namespace App\Exports;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

abstract class BaseReportExport extends DefaultValueBinder implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithCustomStartCell, WithCustomValueBinder, WithEvents, WithHeadings, WithStrictNullComparison, WithStyles, WithTitle
{
    /** Baris judul tabel; baris di atasnya berisi kop laporan. */
    private const HEADER_ROW = 5;

    public function __construct(protected array $dataset, protected array $meta)
    {
    }

    /** Nama lembar kerja. */
    abstract public function title(): string;

    /** Data dimulai setelah kop laporan. */
    public function startCell(): string
    {
        return 'A'.self::HEADER_ROW;
    }

    /** Baris data ditambah baris total. Angka tetap bertipe angka agar bisa dihitung ulang. */
    public function collection(): Collection
    {
        $keys = array_keys($this->dataset['columns']);
        $rows = collect($this->dataset['rows'])->map(fn ($row) => array_map(fn ($key) => match (true) {
            $row[$key] instanceof CarbonInterface => Date::dateTimeToExcel($row[$key]),
            ($this->dataset['columns'][$key][1] ?? '') === 'percent' => $row[$key] / 100,
            default => $row[$key],
        }, $keys));

        if ($this->dataset['totals']) {
            $rows->push(array_map(fn ($key, $i) => $i === 0 ? ($this->dataset['totals_label'] ?? 'Total') : ($this->dataset['totals'][$key] ?? null), $keys, array_keys($keys)));
        }

        return $rows;
    }

    /** Teks selalu ditulis sebagai teks, sehingga masukan pengguna seperti "=1+1" tidak menjadi rumus. */
    public function bindValue(Cell $cell, $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    /** Judul kolom. */
    public function headings(): array
    {
        return array_column($this->dataset['columns'], 0);
    }

    /** Header dan baris total ditebalkan. */
    public function styles(Worksheet $sheet): array
    {
        $styles = [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            self::HEADER_ROW => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0F766E']]],
        ];

        if ($this->dataset['totals']) {
            $styles[self::HEADER_ROW + count($this->dataset['rows']) + 1] = ['font' => ['bold' => true], 'borders' => ['top' => ['borderStyle' => 'thin']]];
        }

        return $styles;
    }

    /** Format angka per kolom sesuai jenis datanya. */
    public function columnFormats(): array
    {
        $formats = ['money' => '"Rp" #,##0', 'number' => '#,##0', 'signed' => '+#,##0;-#,##0;0', 'percent' => '0.0%', 'decimal' => '0.00', 'date' => 'dd/mm/yyyy', 'datetime' => 'dd/mm/yyyy hh:mm'];

        return collect(array_values($this->dataset['columns']))->mapWithKeys(fn ($column, $i) => [Coordinate::stringFromColumnIndex($i + 1) => $formats[$column[1] ?? ''] ?? '@'])->all();
    }

    /** Tulis kop laporan dan bekukan baris judul. */
    public function registerEvents(): array
    {
        return [AfterSheet::class => function (AfterSheet $event) {
            $sheet = $event->sheet->getDelegate();
            foreach ([$this->dataset['title'], $this->meta['owner'], $this->meta['period']] as $i => $text) {
                $sheet->setCellValueExplicit('A'.($i + 1), $text, 's');
            }
            // Kop laporan di kolom A lebih panjang dari datanya, jadi lebar kolom ini ditetapkan sendiri.
            $isDate = str_starts_with(array_values($this->dataset['columns'])[0][1] ?? '', 'date');
            $sheet->getColumnDimension('A')->setAutoSize(false)->setWidth($isDate ? 24 : 42);
            $sheet->getPageSetup()->setOrientation('landscape')->setFitToWidth(1)->setFitToHeight(0);
            $sheet->freezePane('A'.(self::HEADER_ROW + 1));
        }];
    }
}
