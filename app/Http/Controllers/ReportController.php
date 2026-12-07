<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$complaints, $summary, $filters] = $this->buildReportData($request);
        $categories = Category::orderBy('name')->get();

        return view('reports.index', compact('complaints', 'summary', 'filters', 'categories'));
    }

    public function exportPdf(Request $request): Response
    {
        [$complaints, $summary, $filters] = $this->buildReportData($request);

        $pdf = Pdf::loadView('reports.pdf', compact('complaints', 'summary', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('rekap-aduan-' . now()->format('Ymd-His') . '.pdf');
    }

    private function buildReportData(Request $request): array
    {
        $filters = [
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'status' => $request->input('status'),
            'category_id' => $request->input('category_id'),
        ];

        $query = Complaint::with(['category', 'user'])->latest();

        if (! empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (! empty($filters['status']) && array_key_exists($filters['status'], Complaint::STATUSES)) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        $complaints = $query->get();

        $summary = [
            'total' => $complaints->count(),
            'menunggu' => $complaints->where('status', 'menunggu')->count(),
            'diproses' => $complaints->where('status', 'diproses')->count(),
            'selesai' => $complaints->where('status', 'selesai')->count(),
            'ditolak' => $complaints->where('status', 'ditolak')->count(),
        ];

        return [$complaints, $summary, $filters];
    }
}
