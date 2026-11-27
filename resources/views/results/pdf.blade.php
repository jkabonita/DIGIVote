<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Results - {{ $election->title }}</title>
    <style>
        @page { margin: 15px 15px 20px; }
        * { font-family: DejaVu Sans, Arial, sans-serif; }
        body { font-size: 10px; color: #000; line-height: 1.3; }
        h1 { font-size: 16px; margin: 0 0 6px; font-weight: bold; color: #000; }
        h2 { font-size: 12px; margin: 10px 0 4px; font-weight: bold; color: #000; page-break-after: avoid; }
        .muted { color: #333; }
        .meta { margin: 0 0 8px; }
        .meta div { margin: 2px 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 4px; margin-bottom: 8px; }
        thead { display: table-header-group; }
        tfoot { display: table-footer-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #333; padding: 4px 5px; vertical-align: middle; }
        th { background: #e8e8e8; text-align: left; font-weight: bold; font-size: 10px; color: #000; }
        td { font-size: 10px; color: #000; }
        td.num, th.num { text-align: right; white-space: nowrap; font-weight: bold; }
        .badges { margin-top: 3px; margin-bottom: 4px; }
        .badge { 
            display: inline-block; 
            padding: 2px 6px; 
            border: 1px solid #333; 
            border-radius: 3px; 
            margin-right: 6px; 
            font-size: 9px; 
            font-weight: bold;
            background: #f5f5f5;
            color: #000;
        }
        tfoot td {
            background: #e8e8e8;
            font-weight: bold;
            font-size: 10px;
        }
        strong { font-weight: bold; color: #000; }
        
        /* Signature Section Styles */
        .signature-section {
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .signature-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .signature-header .name {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .signature-header .title {
            font-size: 10px;
            color: #333;
        }
        .signature-approved {
            text-align: center;
            font-weight: bold;
            font-size: 11px;
            margin: 15px 0 20px;
        }
        .signature-grid {
            display: table;
            width: 100%;
            margin-top: 10px;
        }
        .signature-row {
            display: table-row;
        }
        .signature-cell {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 10px 5px;
            vertical-align: top;
        }
        .signature-cell .name {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 2px;
            text-align: center;
        }
        .signature-cell .title {
            font-size: 9px;
            color: #333;
            text-align: center;
        }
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
        <h2 style="margin-top: 10px;">Voter Turnout by College</h2>
        <table style="margin-bottom: 10px;">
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

    <h2 style="margin-top: 10px;">Election Results by Position</h2>

    @foreach ($results as $idx => $block)
        @php($pos = $block['position'])
        @php($st = $block['stats'] ?? [])
        @php($hasMultipleParties = !empty($block['has_multiple_parties']))
        @php($showAnonymous = !empty($anonymousMode) && $hasMultipleParties)
        @php($isRep = !empty($st['is_rep']))
        @php($isCollegeSpecific = !empty($st['is_college_specific']))
        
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
                        <th class="num">
                            @if($isCollegeSpecific)
                                % (of {{ $pos->college?->name ?? 'college' }} voters)
                            @elseif($isRep)
                                % (of uploaded)
                            @else
                                % (of voters)
                            @endif
                        </th>
                    @else
                        <th>Candidate</th>
                        <th>Party</th>
                        <th>College</th>
                        <th class="num">Votes</th>
                        <th class="num">
                            @if($isCollegeSpecific)
                                % (of {{ $pos->college?->name ?? 'college' }} voters)
                            @elseif($isRep)
                                % (of uploaded)
                            @else
                                % (of voters)
                            @endif
                        </th>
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

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-approved">APPROVED BY:</div>

        <!-- First row: Jay Luzon and Elbert Baeta (2 columns, centered) -->
        <div style="display: table; width: 70%; margin: 0 auto 15px;">
            <div style="display: table-row;">
                <div style="display: table-cell; width: 50%; text-align: center; padding: 10px 15px;">
                    <div class="name"><strong>JAY L. LUZON, Ph.D.</strong></div>
                    <div class="title">Chairperson, LEGASIYA 2026 Electoral Board</div>
                </div>
                <div style="display: table-cell; width: 50%; text-align: center; padding: 10px 15px;">
                    <div class="name"><strong>ELBERT O. BAETA, MA</strong></div>
                    <div class="title">Member, Electoral Board</div>
                </div>
            </div>
        </div>

        <!-- Second row: Three members (full width) -->
        <div class="signature-grid">
            <div class="signature-row">
                <div class="signature-cell">
                    <div class="name"><strong>FERNAN MATTHEW A. ENIMEDEZ</strong></div>
                    <div class="title">Member, Electoral Board</div>
                </div>
                <div class="signature-cell">
                    <div class="name"><strong>JOSEFA ALTHEA B. PANAGAN</strong></div>
                    <div class="title">Member, Electoral Board</div>
                </div>
                <div class="signature-cell">
                    <div class="name"><strong>JOCHELL A. LOMEDA</strong></div>
                    <div class="title">Member, Electoral Board</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

