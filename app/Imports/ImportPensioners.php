<?php

namespace App\Imports;

use App\Models\TempPensioners;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class importPensioners implements ToModel, WithHeadingRow, WithValidation
{
    protected $workgroup;
    protected $uploadSession;
    protected $error;

    public function __construct($workgroup, $uploadSession)
    {
        $this->workgroup = $workgroup;
        $this->uploadSession = $uploadSession;
        $this->error = null;
    }

    public function model(array $row)
    {
        try {
            return new TempPensioners([
                'workgroup_id' => $this->workgroup,
                'upload_session' => $this->uploadSession,
                'subhead_number' => $row['subhead_number'],
                'file_number' => $row['file_number'],
                'surname' => $row['surname'],
                'first_name' => $row['first_name'],
                'other_names' => $row['other_names'],
                'annual_pension' => $row['annual_pension'],
                'gratuity' => $row['gratuity'],
                'bank' => $row['bank'],
                'account_number' => $row['account_number'],
            ]);

        } catch (\Exception $e) {
            $this->error = "An error occured during upload with the following message: " . $e->getMessage();
            return null;
        }
    }

    public function getError()
    {
        return $this->error;
    }

    public function rules(): array
    {
        return [
            '*.file_number' => 'required',
            '*.surname' => 'required',
            '*.first_name' => 'required',
            '*.annual_pension' => 'required',
            '*.gratuity' => 'required',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'file_number.required' => 'The File Number Field is Mandatory for all records. Please check the excel file to ensure that the file number fields are filled properly',
            'surname.required' => 'The Surname Field is Mandatory for all records. Please check the excel file to ensure that the surname fields are filled properly',
            'first_name.required' => 'The First Name Field is Mandatory for all records. Please check the excel file to ensure that the first name fields are filled properly.',
            'annual_pension.required' => 'The Annual Pension Field is Mandatory for all records. Please check the excel file to ensure that the annual pension fields are filled properly.',
            'gratuity.required' => 'The Gratuity Field is Mandatory for all records. Please check the excel file to ensure that the gratuity fields are filled properly.',

        ];
    }

    public function monthlyPension($annualPension)
    {
        if (isset($monthlyPension)) {
            $monthlyPension = (double) ($annualPension / 12);

            return $monthlyPension;
        } else {
            return null;
        }

    }
}
