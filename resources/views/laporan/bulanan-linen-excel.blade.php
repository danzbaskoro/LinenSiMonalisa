<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<table>
    <tr><td colspan="{{ count($ruanganMap) + 6 }}"><strong>PENGELOLAAN LINEN INSTALASI LAUNDRY (POTONG)</strong></td></tr>
    <tr><td colspan="{{ count($ruanganMap) + 6 }}"><strong>RSJD Dr RM SOEDJARWADI PROVINSI JAWA TENGAH</strong></td></tr>
    <tr><td colspan="{{ count($ruanganMap) + 6 }}"><strong>BULAN {{ $blok['nama_bulan'] }} {{ $blok['tahun'] }}</strong></td></tr>
    <tr></tr>
</table>

<table border="1">
    <thead>
        <tr>
            <th>NO</th>
            <th>BULAN</th>
            <th>JENIS LINEN</th>
            @foreach ($ruanganMap as $labelRuang => $keyRuang)
                <th>{{ $labelRuang }}</th>
            @endforeach
            <th>&Sigma; Masuk</th>
            <th>&Sigma; Kirim</th>
            <th>SELISIH</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($blok['rows'] as $idx => $row)
            <tr>
                <td>{{ $idx === 0 ? 1 : '' }}</td>
                <td>{{ $idx === 0 ? $blok['nama_bulan'] : '' }}</td>
                <td>{{ $row['jenis_linen'] }}</td>
                @foreach ($ruanganMap as $labelRuang => $keyRuang)
                    <td>{{ $row[$keyRuang] ?? 0 }}</td>
                @endforeach
                <td>{{ $row['jml_masuk'] }}</td>
                <td>{{ $row['jml_kirim'] }}</td>
                <td>{{ $row['selisih'] }}</td>
            </tr>
        @endforeach
        <tr>
            <td></td>
            <td></td>
            <td><strong>SUB JUMLAH</strong></td>
            @foreach ($ruanganMap as $labelRuang => $keyRuang)
                <td><strong>{{ $blok['sub_jumlah'][$keyRuang] ?? 0 }}</strong></td>
            @endforeach
            <td><strong>{{ $blok['sub_jumlah']['jml_masuk'] }}</strong></td>
            <td><strong>{{ $blok['sub_jumlah']['jml_kirim'] }}</strong></td>
            <td><strong>{{ $blok['sub_jumlah']['selisih'] }}</strong></td>
        </tr>
    </tbody>
</table>