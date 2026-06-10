<?php

namespace App\Exports;

use App\Models\Application;
use Illuminate\Support\Facades\URL;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ApplicationExport implements FromCollection, WithMapping, WithHeadings, WithColumnFormatting
{
    public $applications;

    public function __construct($applications)
    {
        $this->applications = $applications;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->applications->get();
    }

    public function map($row): array
{
    $team = $row->team ?? [];

    // Existing flattened team (keep)
    $flattenedTeam = array_map(function ($member) {
        return implode(' | ', array_map(
            fn($key, $value) => ucfirst($key) . ": $value",
            array_keys($member),
            $member
        ));
    }, $team);

    // ✅ NEW: Only names
    $teamNames = array_map(fn ($m) => $m['name'] ?? '', $team);

    // ✅ NEW: Contact details
    $teamContacts = array_map(function ($m) {
        return ($m['phone'] ?? '') . ' / ' . ($m['email'] ?? '');
    }, $team);

    return [
        $row->uid,
        $row->startup_name,
        $row->name,
        $row->email,
        $row->phone,

        // ✅ NEW FIELDS
        $row->applicant_type ?? '',
        $row->institution_name ?? '',
        $row->district ?? '',
optional($row->created_at)->format('d M Y'),
$row->evaluation['sector'] ?? '',

        implode(", ", $teamNames),
        implode("\n", $teamContacts),

        // Existing
        implode("\n", $flattenedTeam),
        $row->company_type,
        $row->year_of_registration,
        $row->industry,
        $row->technology,
        $row->business_type,
        $row->startup_stage,
        $row->revenue_stage,
        $row->score ?? "Not Scored",
        URL::signedRoute('submissions.view', [$row->hid])
    ];
}

   public function headings(): array
{
    return [
        "Unique ID",
        "Startup Name",
        "Name",
        "Email",
        "Phone",

        // ✅ NEW
        "Applicant Type",
        "Institution Name",
        "District",
        "Application Received Date",
        "Sector",
        "Team Members",
        "Team Contacts",

        // Existing
        "Full Team Details",
        "Company Type",
        "Registered",
        "Sector",
        "Technology",
        "Business Type",
        "Stage",
        "Revenue Stage",
        "Score",
        "Link"
    ];
}

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_TEXT
        ];
    }
}
