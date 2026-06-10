<div style="max-width: 900px; margin: auto; padding: 16px; background-color: white; color: black;">

    <p style="font-size: 14px; font-weight: bold; margin-bottom: 16px;">
        Dear Cluster Coordinator,
    </p>

    <p style="font-size: 14px; margin-bottom: 10px;">
        Please find below the applications received for
        <strong>{{ $district }}</strong>
        between
        <strong>{{ $fromDate->format('d M Y') }}</strong>
        and
        <strong>{{ $toDate->format('d M Y') }}</strong>.
    </p>

    <p style="font-size: 14px; margin-bottom: 16px;">
        Total Applications:
        <strong>{{ $applications->count() }}</strong>
    </p>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">

        <thead>
            <tr>

                <th style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                    Startup
                </th>

                <th style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                    Program
                </th>

                <th style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                    Cohort
                </th>

                <th style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                    Applied On
                </th>

            </tr>
        </thead>

        <tbody>

            @foreach ($applications as $application)

                <tr>

                    <td style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                        {{ $application->startup_name }}
                    </td>

                    <td style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                        {{ $application->type }}
                    </td>

                    <td style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                        {{ optional($application->cohort)->name ?? '-' }}
                    </td>

                    <td style="border: 1px solid #ccc; padding: 8px; font-size: 13px;">
                        {{ \Carbon\Carbon::parse($application->created_at)->format('d M Y') }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <p style="margin-top: 10px;">
        Kindly review the applications and take the necessary follow-up actions.
    </p>

    <p style="font-weight: 500; font-size: 14px; padding-top: 6px;">
        Thank you!
    </p>

    <p style="font-weight: 500; font-size: 14px; padding-top: 4px;">
        {{ config('app.name') }}
    </p>

</div>