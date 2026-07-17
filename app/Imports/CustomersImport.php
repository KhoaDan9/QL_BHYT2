<?php

namespace App\Imports;

use App\Models\Customer;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class CustomersImport implements ToModel, WithStartRow, SkipsEmptyRows
{
    public int $count = 0;
    public function startRow(): int
    {
        return 9;
    }

    public function model(array $row)
    {
        if (empty($row[3])) {
            return null;
        }

        $customer = Customer::where('receipt_number', $row[8])->get()->first();

        if ($customer) {
            return null;
        }

        $insurance_id = $row[2];
        $receipt_date = $this->transformDateTime($row[9]);
        $month_payment = (int)$row[6];

        $this->count++;
        return new Customer([
            'insurance_id' => $insurance_id,
            'name' => $row[3],
            'birth' => $this->transformDateTime($row[4]),
            'receipt_date' => $receipt_date,
            'receipt_number' => $row[8],
            'payment' => $row[7],
            'month_payment' => $month_payment,
            'expired_date' => Carbon::parse($receipt_date)
                ->addMonthsNoOverflow($month_payment)
                ->format('Y-m-d')
        ]);
    }


    private function transformDateTime($dateValue)
    {
        if (empty($dateValue)) {
            return null;
        }

        if (is_numeric($dateValue)) {
            return Date::excelToDateTimeObject($dateValue)
                ->format('Y-m-d');
        }

        return Carbon::createFromFormat(
            'd/m/Y',
            trim($dateValue)
        )->format('Y-m-d');
    }
}
