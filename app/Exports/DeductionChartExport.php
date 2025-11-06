<?php
namespace App\Exports;

use App\Models\WorkgroupDeduction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DeductionChartExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $rowCount = 0;

    public function __construct($workgroup)
    {
        $this->workgroup = $workgroup;
    }

    public function collection()
    {
        return WorkgroupDeduction::where("workgroup_id", $this->workgroup)->get();

    }

    /**
     * Map the data for export.
     *
     * @param mixed $payment
     * @return array
     */
    public function map($deduction): array
    {
        $this->rowCount++;
        return [
            $this->rowCount,
            $deduction->id,
            $deduction->deduction_name,
            $deduction->deduction_code,
            $deduction->status,
        ];
    }

    public function headings(): array
    {
        // Specify the headings for the columns
        return [
            'S/No',
            'Deduction ID',
            'Deduction Name',
            'Deduction Code',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Apply bold font style to the headings row
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
        ]);
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_TEXT,
            'I' => NumberFormat::FORMAT_TEXT,
        ];
    }
}
