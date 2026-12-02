<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    // ✅ ดึงข้อมูลจาก DB ตามช่วงวันที่
    public function collection()
    {
        return Sale::whereBetween('created_at', [$this->startDate, $this->endDate])
            ->with('customer')
            ->get();
    }

    // ✅ หัวตารางใน Excel
    public function headings(): array
    {
        return [
            'Invoice',
            'Customer',
            'Total Amount (THB)',
            'Date'
        ];
    }

    // ✅ รูปแบบข้อมูลในแต่ละแถว
    public function map($sale): array
    {
        return [
            $sale->invoice_no,
            $sale->customer->name ?? '-',
            number_format($sale->total_amount, 2),
            $sale->created_at->format('d/m/Y H:i'),
        ];
    }
}
