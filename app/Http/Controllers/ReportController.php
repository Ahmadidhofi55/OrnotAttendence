<?php
namespace App\Http\Controllers;

use App\Exports\GeneralReportExport;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\User; 
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Main Report Page (Index View Logic).
     */
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate   = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        $category  = $request->category ?? 'attendance';

        $data = [];

        if ($category == 'attendance') {
            $data = Attendance::with('user.position')
                ->whereBetween('date', [$startDate, $endDate])
                ->latest('date')
                ->limit(5)
                ->get();
        } elseif ($category == 'payroll') {
            $data = Payroll::with('user.position')
                ->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay(),
                ])
                ->latest()
                ->limit(5)
                ->get();
        } elseif ($category == 'employees') {
            $data = User::where('role', 'user')->with('position.division')->limit(10)->get();
        }

        return view('admin.reports.index', compact('data', 'startDate', 'endDate', 'category'));
    }

    /**
     * Handle Export Process (PDF/Excel).
     */
    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'category'   => 'required|in:attendance,payroll,employees',
            'type'       => 'required|in:pdf,excel',
        ]);

        $start = $request->start_date;
        $end   = $request->end_date;
        $cat   = $request->category;
        $type  = strtoupper($request->type);

        $data = [];

        if ($cat == 'attendance') {
            $data = Attendance::with('user')
                ->whereDate('date', '>=', $start)
                ->whereDate('date', '<=', $end)
                ->orderBy('date', 'asc')
                ->get();
        } elseif ($cat == 'payroll') {
            $data = Payroll::with('user')
                ->whereBetween('created_at', [
                    Carbon::parse($start)->startOfDay(),
                    Carbon::parse($end)->endOfDay(),
                ])
                ->get();

        } elseif ($cat == 'employees') {
            $data = User::where('role', 'user')->get();
        }

        ActivityLog::record(
            'Export Data',
            "Downloaded {$cat} report ({$type}) for period {$start} to {$end}."
        );

        if ($request->type == 'excel') {
            return Excel::download(new GeneralReportExport($data, $cat), $cat . '_report.xlsx');
        } elseif ($request->type == 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf', [
                'data'     => $data,
                'category' => $cat,
                'start'    => $start,
                'end'      => $end,
            ]);

            return $pdf->download($cat . '_report.pdf');
        }
    }
}
