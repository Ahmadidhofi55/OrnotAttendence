@extends('layout.user')

@section('content')
    <div class="container">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h5 class="m-0 font-weight-bold text-primary">
                    Salary Slip Details - Month {{ $payslip->month }} {{ $payslip->year }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Employee Name:</strong> {{ $payslip->user->name }}</p>
                        <p><strong>Position:</strong> {{ $payslip->user->position->name }}</p>
                    </div>
                    <div class="col-md-6 text-right">
                        <p><strong>Pay Period:</strong>
                            {{ \Carbon\Carbon::parse($payslip->payment_date)->translatedFormat('d F Y') }}</p>
                        <p><strong>ID Payslip:</strong> {{ $payslip->id }}</p>
                    </div>
                </div>

                <hr>

                <h6 class="text-success mt-4">Earnings</h6>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td>(Basic Salary)</td>
                            <td class="text-right">Rp {{ number_format($payslip->basic_salary, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Transportation Allowance</td>
                            <td class="text-right">Rp {{ number_format($payslip->transport_allowance, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Meal Allowance</td>
                            <td class="text-right">Rp {{ number_format($payslip->meal_allowance, 0, ',', '.') }}</td>
                        </tr>

                    </tbody>
                    <tfoot>
                        <tr class="table-success">
                            <th>TOTAL GROSS INCOME</th>
                            <th class="text-right">Rp {{ number_format($payslip->gross_salary, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>


                <h6 class="text-danger mt-4"> Deductions</h6>
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <td> (Tax / PPh)</td>
                            <td class="text-right">Rp {{ number_format($payslip->pph21, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td> BPJS TK</td>
                            <td class="text-right">Rp {{ number_format($payslip->bpjs_tk_employee, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td> BPJS Kes</td>
                            <td class="text-right">Rp {{ number_format($payslip->bpjs_kes_employee, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="table-danger">
                            <th>TOTAL DEDUCTIONS</th>
                            <th class="text-right">Rp {{ number_format($payslip->bpjs_tk_employee + $payslip->bpjs_kes_employee + $payslip->pph21, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-12 text-center">
                        <h4 class="text-primary">
                            NET PAY
                        </h4>
                        <h2 class="text-success">
                            Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}
                        </h2>
                    </div>
                </div>

                <div class="text-right mt-4">
                    <a href="{{ route('user.payslip') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left fa-3"></i> Exit Page
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection
