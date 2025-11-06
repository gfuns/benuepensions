<?php
namespace App\Imports;

use App\Models\ExtradeductionImport;
use App\Models\WorkGroup;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Throwable;

class ExtraDeductionDataImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $workgroup;
    protected $error;

    public function __construct($workgroup, $trackingcode)
    {
        $this->workgroup    = $workgroup;
        $this->trackingcode = $trackingcode;
        $this->error        = null;
    }

    public function model(array $row)
    {
        try {
            return new ExtradeductionImport([
                'workgroup_id'    => $this->workgroup,
                'employee_number' => $row['employee_number'],
                'deduction_id'    => $row['deduction_id'],
                'config_type'     => $row['config_type'],
                'amount'          => $row['amount'],
                'percentage'      => $row['percentage'],
                'tenure'          => $row['tenure'],
                'tracking_code'   => $this->trackingcode,
            ]);
        } catch (\QueryException $e) {
            $this->error = "An error occured during upload with the following message: " . $e->getMessage();
            throw new \Exception('There was an error inserting the row: ' . json_encode($row));
            return null;
        }
    }

    public function onError(Throwable $e)
    {
        // Handle the error, log it or notify the user
        Log::error($e->getMessage());
    }

    public function getError()
    {
        return $this->error;
    }

    public function rules(): array
    {
        return [
            '*.employee_number' => 'required',
            '*.deduction_id'    => 'required',
            '*.config_type'     => 'required',
            '*.amount'          => 'required',
            '*.tenure'          => 'required',
            '*.percentage'      => 'required',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'employee_number.required' => 'The Employee Number Field is Mandatory for all records. Please check the excel file to ensure that the employee number fields are filled properly',
            'deduction_id.required'    => 'The Deduction ID Field is Mandatory for all records. Please check the excel file to ensure that the deduction ID fields are filled properly',
            'amount.required'          => 'The Amount is Mandatory for all records. Please check the excel file to ensure that the amount fields are filled properly',
            'config_type.required'     => 'The Config Type is Mandatory for all records. Please check the excel file to ensure that the config type fields are filled properly',
            'percentage.required'      => 'The Percentage is Mandatory for all records. Please check the excel file to ensure that the percentage fields are filled properly',
            'tenure.required'          => 'The Tenure Field is Mandatory for all records. Please check the excel file to ensure that the tenure fields are filled properly.',

        ];
    }
}
