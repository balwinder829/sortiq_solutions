<?php

namespace App\Exports;

use App\Models\EmployeeWorkReport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EmployeeWorkReportsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
{
    $query = EmployeeWorkReport::with('employee')
        ->whereNull('deleted_at');

    // If records are selected, export only selected records.
    if ($this->request->filled('ids')) {

        $query->whereIn('id', $this->request->input('ids'));

    } else {

        // Otherwise, apply the existing filters.
        if ($this->request->filled('employee_id')) {
            $query->where('employee_id', $this->request->employee_id);
        }

        if ($this->request->filled('from_date')) {
            $query->whereDate('report_date', '>=', $this->request->from_date);
        }

        if ($this->request->filled('to_date')) {
            $query->whereDate('report_date', '<=', $this->request->to_date);
        }
    }

    return $query
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->get();
}

    public function headings(): array
    {
        return [
            'Report ID',
            'Employee Code',
            'Employee Name',
            'Report Date',
            'Report Content',
            'Status',
            'Admin Note',
            'Submitted At',
            'Reviewed At',
        ];
    }

    public function map($report): array
    {
        return [
            $report->id,
            optional($report->employee)->emp_code ?? '',
            optional($report->employee)->emp_name ?? '',
            $report->report_date
                ? \Carbon\Carbon::parse($report->report_date)->format('d-m-Y')
                : '',
            $this->cleanEditorContent($report->report_content),
            ucfirst($report->status),
            $report->admin_note ?? '',
            $report->submitted_at
                ? \Carbon\Carbon::parse($report->submitted_at)->format('d-m-Y h:i A')
                : '',
            $report->reviewed_at
                ? \Carbon\Carbon::parse($report->reviewed_at)->format('d-m-Y h:i A')
                : '',
        ];
    }

    private function cleanEditorContent($content)
{
    if (empty($content)) {
        return '';
    }

    // Convert HTML entities into readable characters.
    $content = html_entity_decode(
        $content,
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    // Preserve line breaks and paragraphs.
    $content = preg_replace(
        '/<\s*br\s*\/?>/i',
        "\n",
        $content
    );

    $content = preg_replace(
        '/<\/\s*(p|div|h[1-6]|li|tr)\s*>/i',
        "\n",
        $content
    );

    // Remove HTML tags.
    $content = strip_tags($content);

    // Decode any remaining entities.
    $content = html_entity_decode(
        $content,
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    // Normalize whitespace.
    $content = preg_replace('/[ \t]+/', ' ', $content);
    $content = preg_replace('/\n\s*\n+/', "\n\n", $content);

    return trim($content);
}
}
