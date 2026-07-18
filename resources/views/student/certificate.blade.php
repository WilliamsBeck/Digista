<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Sertifikat UTP — {{ $user->name }}</title>
    <style>
        @page { margin: 30px; }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background: #ffffff;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            width: 100%;
            border: 2px solid #0F2C5C;
            border-radius: 10px;
        }
        
        /* Header */
        .header {
            background-color: #0F2C5C;
            color: #ffffff;
            padding: 30px 35px;
            border-top-left-radius: 7px;
            border-top-right-radius: 7px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #93c5fd;
        }
        .header-name {
            font-size: 26px;
            font-weight: bold;
            margin-top: 5px;
            margin-bottom: 5px;
            color: #ffffff;
        }
        .header-school {
            font-size: 13px;
            color: #cbd5e1;
        }
        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 10px;
        }
        .badge-mahir { background-color: #f59e0b; color: #111; }
        .badge-berkembang { background-color: #3b82f6; color: white; }
        .badge-dasar { background-color: #64748b; color: white; }

        .score-box {
            text-align: right;
            vertical-align: top;
        }
        .score-num {
            font-size: 50px;
            font-weight: bold;
            color: #f59e0b;
            line-height: 1;
        }
        .score-label {
            font-size: 12px;
            color: #cbd5e1;
            text-align: right;
            margin-top: 5px;
        }

        /* Body */
        .body-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            margin-bottom: 30px;
        }
        .col-left {
            width: 50%;
            padding: 0 35px;
            vertical-align: top;
        }
        .col-right {
            width: 50%;
            padding: 0 35px;
            vertical-align: top;
            border-left: 1px solid #e2e8f0;
        }

        .section-label {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 15px;
        }

        /* Bars */
        .comp-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .comp-name {
            font-size: 13px;
            color: #334155;
            font-weight: bold;
            padding-bottom: 4px;
        }
        .comp-score {
            font-size: 13px;
            color: #0F2C5C;
            font-weight: bold;
            text-align: right;
            padding-bottom: 4px;
        }
        .bar-bg {
            background-color: #f1f5f9;
            height: 8px;
            border-radius: 4px;
            width: 100%;
        }
        .bar-fill {
            background-color: #0F2C5C;
            height: 8px;
            border-radius: 4px;
        }

        /* Recommendations */
        .rec-main {
            background-color: #0F2C5C;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 15px;
            color: #ffffff;
        }
        .rec-main-label {
            font-size: 10px;
            color: #93c5fd;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .rec-main-name {
            font-size: 18px;
            font-weight: bold;
            margin-top: 5px;
            margin-bottom: 5px;
        }
        .rec-main-score {
            font-size: 12px;
            color: #cbd5e1;
        }

        .rec-alt {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 10px;
        }
        .rec-alt-table {
            width: 100%;
        }
        .rec-alt-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        .rec-alt-name {
            font-size: 14px;
            font-weight: bold;
            color: #0F2C5C;
        }
        .rec-alt-score {
            font-size: 11px;
            color: #64748b;
            text-align: right;
            vertical-align: bottom;
        }

        /* Footer */
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 15px 35px;
            border-bottom-left-radius: 7px;
            border-bottom-right-radius: 7px;
        }
        .footer-table {
            width: 100%;
        }
        .footer-logo {
            font-size: 12px;
            font-weight: bold;
            color: #0F2C5C;
        }
        .footer-text {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 2px;
        }
        .qr-box {
            width: 40px;
            height: 40px;
            border: 1px solid #cbd5e1;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            line-height: 40px;
            background: white;
            border-radius: 4px;
        }
    </style>
</head>
<body>
@php
    $finalScore = $session->final_score ?? 0;
    if ($finalScore >= 75) { $badge = 'Mahir'; $badgeClass = 'badge-mahir'; }
    elseif ($finalScore >= 50) { $badge = 'Berkembang'; $badgeClass = 'badge-berkembang'; }
    else { $badge = 'Dasar'; $badgeClass = 'badge-dasar'; }

    $topRec = $recommendations->first();
    $isTopSIorTI = $topRec && in_array($topRec->studyProgram->code, ['SI', 'TI']);

    // Hitung sumFinalScore untuk persentase relatif (sama dengan logika di result.blade.php)
    $sumFinalScore = $recommendations->sum('final_score');
    if ($sumFinalScore <= 0) $sumFinalScore = 1; // Prevent division by zero

    $compNames = [
        'LD'  => 'Literasi Digital',
        'LK'  => 'Logika Komputasi',
        'CT'  => 'Computational Thinking',
        'DPS' => 'Design & Problem Solving',
    ];
    $compScores = [
        'LD'  => round($session->score_ld ?? 0, 1),
        'LK'  => round($session->score_lk ?? 0, 1),
        'CT'  => round($session->score_ct ?? 0, 1),
        'DPS' => round($session->score_dps ?? 0, 1),
    ];
@endphp

<div class="container">
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="header-title">Ukrida Tech Pulse</div>
                    <div class="header-name">{{ $user->name }}</div>
                    <div class="header-school">{{ $user->school }} &middot; Kelas {{ $user->class_level }}</div>
                    <div class="badge {{ $badgeClass }}">{{ $badge }}</div>
                </td>

            </tr>
        </table>
    </div>

    <table class="body-table">
        <tr>
            <td class="col-left">
                <div class="section-label">Profil Kompetensi Digital</div>
                @foreach($compScores as $code => $score)
                    <table class="comp-table">
                        <tr>
                            <td class="comp-name">{{ $compNames[$code] }}</td>
                            <td class="comp-score">{{ $score }}/100</td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <div class="bar-bg">
                                    <div class="bar-fill" style="width: {{ $score }}%"></div>
                                </div>
                            </td>
                        </tr>
                    </table>
                @endforeach
            </td>
            
            <td class="col-right">
                <div class="section-label">Rekomendasi Jurusan</div>

                @if($isTopSIorTI)
                    <div class="rec-main">
                        <div class="rec-main-label">Rekomendasi Utama</div>
                        <div class="rec-main-name">{{ $topRec->studyProgram->name }}</div>
                        <div class="rec-main-score">Persentase Kecocokan: {{ round(($topRec->final_score / $sumFinalScore) * 100) }}%</div>
                    </div>

                    @foreach($recommendations->skip(1)->filter(fn($r) => in_array($r->studyProgram->code, ['SI','TI'])) as $altRec)
                        <div class="rec-alt">
                            <table class="rec-alt-table">
                                <tr>
                                    <td>
                                        <div class="rec-alt-label">Alternatif</div>
                                        <div class="rec-alt-name">{{ $altRec->studyProgram->name }}</div>
                                    </td>
                                    <td class="rec-alt-score">Persentase Kecocokan: {{ round(($altRec->final_score / $sumFinalScore) * 100) }}%</td>
                                </tr>
                            </table>
                        </div>
                    @endforeach
                @else
                    <div style="background-color:#fef3c7; border:1px solid #f59e0b; border-radius:8px; padding:15px;">
                        <div style="font-size:13px; font-weight:bold; color:#92400e; margin-bottom:5px;">Masih Perlu Eksplorasi</div>
                        <div style="font-size:12px; color:#92400e; line-height:1.4;">Profil kompetensimu belum menunjukkan kecocokan kuat ke SI/TI. Terus kembangkan kemampuan digitalmu!</div>
                    </div>
                @endif

                <div style="margin-top:20px; font-size:10px; color:#94a3b8; line-height:1.5;">
                    Sertifikat ini adalah hasil asesmen awal dan bersifat rekomendasi untuk eksplorasi minat, bukan merupakan keputusan final penerimaan mahasiswa.
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>
                    <div class="footer-logo">UTP &middot; UKRIDA</div>
                    <div class="footer-text">Dicetak: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}</div>
                </td>
                <td style="text-align:center;">
                    <div class="footer-text">ID Sesi: {{ $session->id }}</div>
                    <div class="footer-text">Diselesaikan: {{ \Carbon\Carbon::parse($session->submitted_at)->format('d M Y, H:i') }}</div>
                </td>
                <td style="text-align:right; width:40px;">
                    <div class="qr-box">VALID</div>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
