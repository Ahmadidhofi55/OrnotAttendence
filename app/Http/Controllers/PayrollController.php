<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\User;
use App\Models\ActivityLog; 
use App\Services\Pph21Calculator;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PayrollController extends Controller
{
    /**
     * Display a listing of payrolls.
     */
    public function index(Request $request)
    {
        $query = Payroll::with('user.position.division')->latest();

        if ($request->has('month') && $request->month != '') {
            $query->where('month', $request->month);
        }

        $payrolls = $query->paginate(5);

        return view('admin.payrolls.index', compact('payrolls'));
    }

    /**
     * Show the form for generating payroll.
     */
    public function create()
    {
        $employees = User::where('role', 'user')
            ->where('is_active', true)
            ->with(['position', 'allowances'])
            ->get();

        return view('admin.payrolls.create', compact('employees'));
    }

    /**
     * Store (Generate) Payroll Automatically.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'             => 'required|exists:users,id',
            'month'               => 'required|string',
            'total_days_attended' => 'required|integer|min:0|max:31',
        ]);

        $user = User::with(['position', 'allowances'])->findOrFail($request->user_id);

        // Check for Duplicates
        $exists = Payroll::where('user_id', $user->id)
            ->where('month', $request->month)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Payroll for this employee in this period already exists!');
        }

        // --- AUTOMATIC CALCULATION ENGINE ---
        // (Keeping your calculation logic intact for consistency)

        $basicSalary = $user->position->basic_salary ?? 0;
        $positionAllowance = $user->position->position_allowance ?? 0;
        $mealRate = $user->position->daily_meal_allowance ?? 0;
        $transportRate = $user->position->daily_transportation_allowance ?? 0;
        $totalMeal = $mealRate * $request->total_days_attended;
        $totalTransport = $transportRate * $request->total_days_attended;
        $otherAllowances = $user->allowances->where('type', 'allowance')->sum('pivot.amount');
        $otherDeductions = $user->allowances->where('type', 'deduction')->sum('pivot.amount');

        $grossIncome = $basicSalary + $positionAllowance + $totalMeal + $totalTransport + $otherAllowances;

        $bpjsTK = ($basicSalary + $positionAllowance) * 0.02;
        $bpjsBase = min(($basicSalary + $positionAllowance), 12000000);
        $bpjsHealth = $bpjsBase * 0.01;

        // PPH 21 Calculation (Assuming Pph21Calculator is configured correctly)
        $pph21 = class_exists(Pph21Calculator::class)
                 ? Pph21Calculator::calculate($grossIncome, $user->status_ptkp)
                 : 0;

        $totalAllowance = $positionAllowance + $totalMeal + $totalTransport + $otherAllowances;
        $totalDeductions = $otherDeductions + $bpjsTK + $bpjsHealth + $pph21;

        $netSalary = ($basicSalary + $totalAllowance) - $totalDeductions;

        // 3. Save Snapshot to Database
        $payroll = Payroll::create([
            'user_id'             => $user->id,
            'month'               => $request->month,
            'total_days_attended' => $request->total_days_attended,

            'basic_salary'        => $basicSalary,
            'total_allowance'     => $totalAllowance,

            'bpjs_tk_employee'    => $bpjsTK,
            'bpjs_kes_employee'   => $bpjsHealth,
            'pph21'               => $pph21,

            'net_salary'          => $netSalary,
            'is_paid'             => false,
        ]);

        ActivityLog::record(
            'Generate Payroll',
            "Generated payroll for {$user->name} for period {$request->month}"
        );

        return redirect()->route('admin.payrolls.index')
            ->with('success', 'Payroll calculated and generated successfully!');
    }

    /**
     * Display the specified payroll (Payslip).
     */
    public function show(Payroll $payroll)
    {
        $payroll->load('user.position.division');
        return view('admin.payrolls.show', compact('payroll'));
    }

    /**
     * Mark as Paid.
     */
    public function markAsPaid(Payroll $payroll)
    {
        $payroll->update([
            'is_paid' => true,
            'paid_at' => now(),
        ]);

        ActivityLog::record(
            'Mark Paid',
            "Marked salary for {$payroll->user->name} ({$payroll->month}) as paid."
        );

        return back()->with('success', 'Status updated to PAID.');
    }

    /**
     * Remove the specified payroll.
     */
    public function destroy(Payroll $payroll)
    {
        $name = $payroll->user->name ?? 'Unknown Employee';
        $month = $payroll->month;

        $payroll->delete();

        ActivityLog::record(
            'Delete Payroll',
            "Deleted payroll record for {$name} ({$month})."
        );

        return back()->with('success', 'Payroll record deleted successfully.');
    }
}
