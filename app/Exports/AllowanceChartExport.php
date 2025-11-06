<?php
namespace App\Exports;

use App\Models\WorkgroupAllowance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AllowanceChartExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $rowCount = 0;

    public function __construct($workgroup)
    {
        $this->workgroup = $workgroup;
    }

    public function collection()
    {
        return WorkgroupAllowance::where("workgroup_id", $this->workgroup)->get();

    }

    /**
     * Map the data for export.
     *
     * @param mixed $payment
     * @return array
     */
    public function map($allowance): array
    {
        $this->rowCount++;
        return [
            $this->rowCount,
            $allowance->id,
            $allowance->allowance_name,
            $allowance->allowance_code,
            $allowance->status,
        ];
    }

    public function headings(): array
    {
        // Specify the headings for the columns
        return [
            'S/No',
            'Allowance ID',
            'Allowance Name',
            'Allowance Code',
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
