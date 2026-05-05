<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Results - {{ $election->title }}</title>
    <style>
        @page { margin: 20px 20px 25px; }
        * { font-family: DejaVu Sans, Arial, sans-serif; }
        body { font-size: 13px; color: #000; line-height: 1.5; }
        h1 { font-size: 22px; margin: 0 0 8px; font-weight: bold; color: #000; }
        h2 { font-size: 16px; margin: 14px 0 6px; font-weight: bold; color: #000; page-break-after: avoid; }
        .muted { color: #333; }
        .meta { margin: 0 0 12px; }
        .meta div { margin: 3px 0; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; margin-bottom: 12px; }
        thead { display: table-header-group; }
        tfoot { display: table-footer-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1.5px solid #333; padding: 8px 6px; vertical-align: middle; }
        th { background: #e8e8e8; text-align: left; font-weight: bold; font-size: 13px; color: #000; }
        td { font-size: 13px; color: #000; }
        td.num, th.num { text-align: right; white-space: nowrap; font-weight: bold; }
        .badges { margin-top: 4px; margin-bottom: 6px; }
        .badge { 
            display: inline-block; 
            padding: 4px 10px; 
            border: 1.5px solid #333; 
            border-radius: 4px; 
            margin-right: 8px; 
            font-size: 12px; 
            font-weight: bold;
            background: #f5f5f5;
            color: #000;
        }
        tfoot td {
            background: #e8e8e8;
            font-weight: bold;
            font-size: 14px;
        }
        strong { font-weight: bold; color: #000; }
    </style>
</head>
<body>
    <h1>Results: {{ $election->title }}</h1>
    <div class="meta muted">
        <div>Total uploaded (eligible) voters: <strong>{{ number_format($totalUploadedVoters) }}</strong></div>
        <div>Total students who voted: <strong>{{ number_format($totalVoted ?? 0) }}</strong></div>
        @php
            $overallTurnout = $totalUploadedVoters > 0 ? round(($totalVoted / $totalUploadedVoters) * 100, 1) : 0;
        @endphp
        <div>Overall turnout: <strong>{{ number_format($overallTurnout, 1) }}%</strong></div>
        <div>Generated: {{ now()->format('Y-m-d H:i') }}</div>
    </div>

    <!-- College Turnout Section -->
    @if(!empty($turnoutData) && count($turnoutData) > 0)
        <h2 style="margin-top: 16px;">Voter Turnout by College</h2>
        <table style="margin-bottom: 16px;">
            <thead>
                <tr>
                    <th>College</th>
                    <th class="num">Students Who Voted</th>
                </tr>
            </thead>
            <tbody>
                @foreach($turnoutData as $college)
                    <tr>
                        <td>{{ $college->college_name }}</td>
                        <td class="num">{{ number_format($college->voted_students) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot style="background: #f3f3f3; font-weight: bold;">
                <tr>
                    <td>TOTAL</td>
                    <td class="num">{{ number_format($totalVoted ?? 0) }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <h2 style="margin-top: 16px;">Election Results by Position</h2>

    @foreach ($results as $idx => $block)
        @php($pos = $block['position'])
        @php($st = $block['stats'] ?? [])
        @php($hasMultipleParties = !empty($block['has_multiple_parties']))
        @php($showAnonymous = !empty($anonymousMode) && $hasMultipleParties)
        
        <h2>{{ $pos->title }}</h2>
        <div class="badges">
            <span class="badge">Voters: {{ $st['voters'] ?? 0 }}</span>
            <span class="badge">Turnout: {{ number_format((float)($st['turnout_pct'] ?? 0), 1) }}%</span>
            <span class="badge">Selections: {{ $st['selections'] ?? 0 }}</span>
            <span class="badge">Abstains: {{ $st['abstains'] ?? 0 }}</span>
            @if($showAnonymous)
                <span class="badge" style="background: #ff6b35; color: white;">Opposed - Anonymous</span>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    @if($showAnonymous)
                        <th>Candidate</th>
                        <th class="num">Votes</th>
                        <th class="num">% (of uploaded)</th>
                    @else
                        <th>Candidate</th>
                        <th>Party</th>
                        <th>College</th>
                        <th class="num">Votes</th>
                        <th class="num">% (of uploaded)</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($block['rows'] as $rowIndex => $row)
                    @php($cand = $row['candidate'] ?? null)
                    <tr>
                        @if($showAnonymous)
                            <td>
                                @if (!empty($row['is_abstain']))
                                    <strong>ABSTAIN</strong>
                                @else
                                    Candidate {{ $rowIndex + 1 }}
                                @endif
                            </td>
                            <td class="num">{{ $row['votes'] }}</td>
                            <td class="num">{{ number_format((float)($row['percentage'] ?? 0), 1) }}%</td>
                        @else
                            <td>
                                @if (!empty($row['is_abstain']))
                                    <strong>ABSTAIN</strong>
                                @else
                                    {{ $cand?->name ?? '—' }}
                                @endif
                            </td>
                            <td>{{ $cand?->partyList?->name ?? '—' }}</td>
                            <td>{{ $cand?->college?->name ?? '—' }}</td>
                            <td class="num">{{ $row['votes'] }}</td>
                            <td class="num">{{ number_format((float)($row['percentage'] ?? 0), 1) }}%</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>

