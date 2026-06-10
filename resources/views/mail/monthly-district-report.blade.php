<div style="max-width: 900px; margin:auto; background:white; padding:20px; color:black;">

    <p style="font-size:14px; font-weight:bold;">
        Dear Team,
    </p>

    <p style="font-size:14px;">
Please find the monthly district-wise application report from IDEA Box attached below.
    </p>

    <p style="font-size:14px;">
        Reporting Period:
        <strong>
            {{ $fromDate->format('d M Y') }}
            -
            {{ $toDate->format('d M Y') }}
        </strong>
    </p>

    <table style="width:100%; border-collapse: collapse; margin-top:20px;">

        <thead>

            <tr>

                <th style="border:1px solid #ccc; padding:10px; text-align:left;">
                    District
                </th>

                <th style="border:1px solid #ccc; padding:10px; text-align:left;">
                    Applications Received
                </th>

                <th style="border:1px solid #ccc; padding:10px; text-align:left;">
                    Applications Evaluated
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($report as $item)

                <tr>

                    <td style="border:1px solid #ccc; padding:10px;">
                        {{ $item['district'] }}
                    </td>

                    <td style="border:1px solid #ccc; padding:10px;">
                        {{ $item['received'] }}
                    </td>

                    <td style="border:1px solid #ccc; padding:10px;">
                        {{ $item['evaluated'] }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <div style="margin-top:20px;">

        <table style="width:350px; border-collapse: collapse;">

            <tr>

                <td style="border:1px solid #ccc; padding:10px; font-weight:bold;">
                    Total Applications Received
                </td>

                <td style="border:1px solid #ccc; padding:10px;">
                    {{ $totalReceived }}
                </td>

            </tr>

            <tr>

                <td style="border:1px solid #ccc; padding:10px; font-weight:bold;">
                    Total Applications Evaluated
                </td>

                <td style="border:1px solid #ccc; padding:10px;">
                    {{ $totalEvaluated }}
                </td>

            </tr>

        </table>

    </div>

    <p style="margin-top:20px; font-size:14px;">
        Thank you
    </p>

</div>