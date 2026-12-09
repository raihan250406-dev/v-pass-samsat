<?php

namespace App\Exports;

use App\Models\VoucherClaim;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MerchantClaimsExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithCustomStartCell,
    ShouldAutoSize,
    WithTitle,
    WithEvents
{
    protected $merchantId;
    protected $merchant;
    protected $rows;
    protected $totalCount = 0;
    protected $usedCount = 0;
    protected $claimedCount = 0;
    protected $expiredCount = 0;
    protected $rowCounter = 0;

    public function __construct($merchantId)
    {
        $this->merchantId = $merchantId;

        $this->rows = VoucherClaim::whereHas('voucher', function ($q) {
            $q->where('merchant_id', $this->merchantId);
        })
            ->with(['taxpayer', 'voucher.merchant'])
            ->latest('claimed_at')
            ->get();

        $this->merchant = optional($this->rows->first())->voucher->merchant ?? null;

        $nowWib = Carbon::now('Asia/Jakarta');

        foreach ($this->rows as $claim) {
            $this->totalCount++;
            $status = $this->resolveStatus($claim, $nowWib);

            if ($status === 'USED') {
                $this->usedCount++;
            } elseif ($status === 'EXPIRED') {
                $this->expiredCount++;
            } else {
                $this->claimedCount++;
            }
        }
    }

    protected function resolveStatus($claim, Carbon $nowWib): string
    {
        if ($claim->status === 'used' || !empty($claim->used_at)) {
            return 'USED';
        }

        $deadlineRaw = $claim->use_deadline ?? $claim->expires_at ?? null;
        if ($claim->status === 'expired' || ($deadlineRaw && $nowWib->greaterThan(Carbon::parse($deadlineRaw)->setTimezone('Asia/Jakarta')))) {
            return 'EXPIRED';
        }

        return 'CLAIMED';
    }

    public function title(): string
    {
        $rawName = $this->merchant->merchant_name ?? 'Merchant';
        $clean = preg_replace('/[\\\\\/\?\*\[\]:]/', '', $rawName);
        return mb_substr(trim($clean ?: 'Laporan V-PASS'), 0, 31);
    }

    public function collection()
    {
        return $this->rows;
    }

    // Baris 7 jadi header tabel, baris 8+ jadi baris data
    public function startCell(): string
    {
        return 'A7';
    }

    public function headings(): array
    {
        return [
            'NO',
            'KODE REDEEM',
            'NOMOR POLISI (TNKB)',
            'NAMA WAJIB PAJAK',
            'KENDARAAN',
            'JUDUL VOUCHER',
            'PROMO / DISKON',
            'STATUS',
            'WAKTU KLAIM (WIB)',
            'BATAS PAKAI (WIB)',
            'WAKTU DIGUNAKAN (WIB)',
        ];
    }

    public function map($claim): array
    {
        $this->rowCounter++;
        $nowWib = Carbon::now('Asia/Jakarta');
        $statusKey = $this->resolveStatus($claim, $nowWib);

        $statusLabel = 'SIAP DIGUNAKAN';
        if ($statusKey === 'USED') {
            $statusLabel = 'SUDAH DIGUNAKAN';
        } elseif ($statusKey === 'EXPIRED') {
            $statusLabel = 'KEDALUWARSA';
        }

        $taxpayer = $claim->taxpayer;
        $plate = strtoupper(
            $taxpayer->nopol
            ?? $taxpayer->plat_nomor
            ?? $taxpayer->license_plate
            ?? $taxpayer->plate_number
            ?? '-'
        );

        $owner = strtoupper(
            $taxpayer->nama_pemilik
            ?? $taxpayer->owner_name
            ?? $taxpayer->nama
            ?? $taxpayer->name
            ?? '-'
        );

        $vehicle = strtoupper(
            $taxpayer->merk_kendaraan
            ?? $taxpayer->vehicle_brand
            ?? $taxpayer->merk
            ?? $taxpayer->brand
            ?? $taxpayer->tipe_kendaraan
            ?? $taxpayer->vehicle_model
            ?? $taxpayer->jenis_kendaraan
            ?? $taxpayer->vehicle_type
            ?? $taxpayer->kendaraan
            ?? '-'
        );

        $claimedAt = $claim->claimed_at
            ? Carbon::parse($claim->claimed_at)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
            : ($claim->created_at ? Carbon::parse($claim->created_at)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : '-');

        $deadlineRaw = $claim->use_deadline ?? $claim->expires_at ?? null;
        $useDeadline = $deadlineRaw
            ? Carbon::parse($deadlineRaw)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
            : '-';

        $usedAt = $claim->used_at
            ? Carbon::parse($claim->used_at)->setTimezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
            : ($statusKey === 'USED' ? 'Tercatat Terpakai' : '-');

        return [
            $this->rowCounter,
            strtoupper($claim->redeem_code ?? '-'),
            $plate,
            $owner,
            $vehicle,
            $claim->voucher->title ?? '-',
            strtoupper($claim->voucher->discount_label ?? '-'),
            $statusLabel,
            $claimedAt,
            $useDeadline,
            $usedAt,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $headerRow = 7;
                $lastColIndex = count($this->headings());
                $lastCol = Coordinate::stringFromColumnIndex($lastColIndex);
                $dataStartRow = $headerRow + 1;
                $dataEndRow = max($dataStartRow, $headerRow + $this->rows->count());

                // 1. Banner Utama (Row 1 - 2)
                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->setCellValue('A1', 'V-PASS UPPD SAMSAT KABUPATEN PEMALANG — LAPORAN KLAIM & PENGGUNAAN VOUCHER');
                $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'size' => 13,
                        'bold' => true,
                        'color' => ['rgb' => 'FACC15'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0B1E5B'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                        'indent' => 1,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(32);

                $merchantTitle = strtoupper($this->merchant->merchant_name ?? 'MITRA SAMSAT');
                $generatedAt = Carbon::now('Asia/Jakarta')->format('d M Y, H:i') . ' WIB';

                $sheet->mergeCells("A2:{$lastCol}2");
                $sheet->setCellValue('A2', "Merchant: {$merchantTitle}   •   Dicetak: {$generatedAt}   •   Zona Waktu: Asia/Jakarta (WIB)");
                $sheet->getStyle("A2:{$lastCol}2")->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'size' => 10,
                        'italic' => true,
                        'color' => ['rgb' => 'E2E8F0'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '132E85'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                        'indent' => 1,
                    ],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(24);
                $sheet->getRowDimension(3)->setRowHeight(8);

                // 2. Ringkasan KPI (Row 4 - 5)
                $summaryCards = [
                    ['A4:B4', 'A5:B5', 'TOTAL KLAIM', $this->totalCount, 'F8FAFC', '0F172A', 'CBD5E1'],
                    ['C4:D4', 'C5:D5', 'SUDAH DIGUNAKAN', $this->usedCount, 'ECFDF5', '065F46', '6EE7B7'],
                    ['E4:F4', 'E5:F5', 'SIAP DIGUNAKAN', $this->claimedCount, 'EFF6FF', '1E40AF', '93C5FD'],
                    ['G4:H4', 'G5:H5', 'KEDALUWARSA', $this->expiredCount, 'FEF2F2', '991B1B', 'FCA5A5'],
                ];

                foreach ($summaryCards as [$lblRange, $valRange, $label, $value, $bgHex, $fgHex, $borderHex]) {
                    $sheet->mergeCells($lblRange);
                    $sheet->mergeCells($valRange);
                    $topLeftLbl = explode(':', $lblRange)[0];
                    $topLeftVal = explode(':', $valRange)[0];

                    $sheet->setCellValue($topLeftLbl, $label);
                    $sheet->setCellValue($topLeftVal, $value);

                    $sheet->getStyle($lblRange)->applyFromArray([
                        'font' => ['name' => 'Calibri', 'size' => 9, 'bold' => true, 'color' => ['rgb' => $fgHex]],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgHex]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                        'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $borderHex]]],
                    ]);

                    $sheet->getStyle($valRange)->applyFromArray([
                        'font' => ['name' => 'Calibri', 'size' => 14, 'bold' => true, 'color' => ['rgb' => $fgHex]],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgHex]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                        'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $borderHex]]],
                    ]);
                }

                $sheet->mergeCells("I4:{$lastCol}4");
                $sheet->mergeCells("I5:{$lastCol}5");
                $sheet->setCellValue('I4', 'STATUS SISTEM');
                $sheet->setCellValue('I5', 'V-PASS KALCER REWARD');
                $sheet->getStyle("I4:{$lastCol}4")->applyFromArray([
                    'font' => ['name' => 'Calibri', 'size' => 9, 'bold' => true, 'color' => ['rgb' => '713F12']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF9C3']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FDE047']]],
                ]);
                $sheet->getStyle("I5:{$lastCol}5")->applyFromArray([
                    'font' => ['name' => 'Calibri', 'size' => 11, 'bold' => true, 'color' => ['rgb' => '0B1E5B']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF08A']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'borders' => ['outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FDE047']]],
                ]);

                $sheet->getRowDimension(4)->setRowHeight(18);
                $sheet->getRowDimension(5)->setRowHeight(24);
                $sheet->getRowDimension(6)->setRowHeight(10);

                // 3. Header Tabel (Row 7)
                $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
                    'font' => [
                        'name' => 'Calibri',
                        'size' => 10,
                        'bold' => true,
                        'color' => ['rgb' => 'FEF08A'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '0B1E5B'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '1E3A8A'],
                        ],
                    ],
                ]);
                $sheet->getRowDimension($headerRow)->setRowHeight(26);

                // 4. Styling Baris Data (Row 8+)
                if ($this->rows->count() > 0) {
                    $sheet->getStyle("A{$dataStartRow}:{$lastCol}{$dataEndRow}")->applyFromArray([
                        'font' => [
                            'name' => 'Calibri',
                            'size' => 10,
                            'color' => ['rgb' => '0F172A'],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                            'wrapText' => true,
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => 'E2E8F0'],
                            ],
                        ],
                    ]);

                    for ($row = $dataStartRow; $row <= $dataEndRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(22);

                        if (($row - $dataStartRow) % 2 === 1) {
                            $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getFill()->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setRGB('F8FAFC');
                        }

                        $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("B{$row}")->getFont()->setBold(true)->getColor()->setRGB('0B1E5B');
                        $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("C{$row}")->getFont()->setBold(true);
                        $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("G{$row}")->getFont()->setBold(true)->getColor()->setRGB('92400E');
                        $sheet->getStyle("H{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                        $statusVal = (string) $sheet->getCell("H{$row}")->getValue();
                        if ($statusVal === 'SUDAH DIGUNAKAN') {
                            $sheet->getStyle("H{$row}")->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => '065F46']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1FAE5']],
                            ]);
                        } elseif ($statusVal === 'KEDALUWARSA') {
                            $sheet->getStyle("H{$row}")->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => '991B1B']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                            ]);
                        } else {
                            $sheet->getStyle("H{$row}")->applyFromArray([
                                'font' => ['bold' => true, 'color' => ['rgb' => '1E40AF']],
                                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
                            ]);
                        }
                    }
                }

                // 5. Freeze Pane & Auto-Filter
                $sheet->freezePane('A8');
                $sheet->setAutoFilter("A7:{$lastCol}{$dataEndRow}");

                foreach (range('A', $lastCol) as $col) {
                    $currentWidth = $sheet->getColumnDimension($col)->getWidth();
                    if ($currentWidth !== -1) {
                        $sheet->getColumnDimension($col)->setWidth(max($currentWidth + 3, 14));
                    }
                }
                $sheet->getColumnDimension('A')->setWidth(7);
            },
        ];
    }
}