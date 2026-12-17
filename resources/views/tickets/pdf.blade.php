<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket {{ $ticket->code }}</title>
    <style>
        @page {margin: 25pt}
        body {background:#fff; font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color:#092d68}
        .ticket {border:1px solid #c9d9ee; border-top:6px solid #f26b38; padding:12pt}
        h1 {font-size:16pt; margin:0 0 10pt}
        h1 span {color:#f26b38}
        small {display:block; font-size:8pt; color:#657189; margin-bottom:4pt}
        table {border-collapse:collapse; width:100%; table-layout:fixed}
        td {padding:10pt 6pt; vertical-align:top; word-wrap:break-word}
        .journey {background:#f1f5fa}
        .right {text-align:right}
        .stub {width:142pt; text-align:center; border-left:1pt dashed #c9d9ee}
        .line {border-bottom:1px dashed #c9d9ee; margin:10pt 0}
        .note {color:#657189; font-size:8pt}
    </style>
</head>
<body>
<div class="ticket">
    <h1>JUGIJAK<span>GIJUK</span></h1>
    <small>BOARDING PASS · {{ $schedule->locomotive->name }} · {{ $schedule->code }}</small>
    <table class="journey">
        <tr>
            <td><small>BERANGKAT</small><b>{{ $schedule->origin->name }}</b><br>{{ $schedule->departure_at->translatedFormat('j M Y, H:i') }} WIB</td>
            <td class="right"><small>TIBA</small><b>{{ $schedule->destination->name }}</b><br>{{ $schedule->arrival_at->translatedFormat('j M Y, H:i') }} WIB</td>
        </tr>
    </table>
    <div class="line"></div>
    <table>
        <tr>
            <td><small>PENUMPANG</small><b>{{ $seat->passenger_name }}</b><br><br>
                <small>GERBONG / KURSI</small><b>{{ $seat->label() }} · {{ $seat->coach->class }}</b>
            </td>
            <td class="stub"><img width="164" height="164" src="{{ $ticket->qrImage() }}"><br>{{ $ticket->code }}</td>
        </tr>
    </table>
    <p class="note">Tunjukkan tiket dan identitas resmi saat proses boarding.</p>
</div>
</body>
</html>
