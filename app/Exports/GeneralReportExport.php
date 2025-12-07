<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class GeneralReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;
    protected $category;

    public function __construct($data, $category)
    {
        $this->data = $data;
        $this->category = $category;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        if ($this->category == 'attendance') {
            return ['Employee', 'Date', 'Clock In', 'Clock Out', 'Status'];
        } elseif ($this->category == 'payroll') {
            return ['Employee', 'Month', 'Basic Salary', 'Net Salary', 'Is Paid'];
        } else {
            return ['Name', 'NIK', 'Email', 'Role', 'Status'];
        }
    }

    public function map($row): array
    {
        if ($this->category == 'attendance') {
            return [
                $row->user->name ?? '-',
                Carbon::parse($row->date)->format('Y-m-d'),
                $row->clock_in_time ? Carbon::parse($row->clock_in_time)->format('H:i') : '-',
                $row->clock_out_time ? Carbon::parse($row->clock_out_time)->format('H:i') : '-',
                $row->status,
            ];
        } elseif ($this->category == 'payroll') {
            return [
                $row->user->name ?? '-',
                Carbon::parse($row->month)->format('F Y'),
                $row->basic_salary,
                $row->net_salary,
                $row->is_paid ? 'PAID' : 'UNPAID',
            ];
        } else {
            return [
                $row->name,
                $row->nik,
                $row->email,
                $row->role,
                $row->is_active ? 'Active' : 'Inactive',
            ];
        }
    }
}
