<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Laporan Pdf</title>
</head>
<body>
    <div class="row">
      <div class="col-md-5">
          <img src="{{ url('/rskklogo-02.png') }}" alt="" style="max-height: 3.26rem;">
      </div>
      <div class="col-md-6 mb-5 text-center">
          <h2 class="fw-bold">Permohonan Service</h2><br>
          <p>{{ date('d/M/Y', strtotime($start_date)).' s/d '.date('d/M/Y', strtotime($end_date)) }}</p>
      </div>
      <table class="table table-striped table-bordered" style="font-size:11px;">
        <tr style="background-color:skyblue">
          <th>No</th>
          <th>Nama Pemohon</th>
          <th>Dari Department</th>
          <th>Jenis Service</th>
          <th>Inventaris</th>
          <th>Service/Perbaikan</th>
          <th>Biaya Service</th>
          <th>Tanggal</th>
          <th>Keterangan</th>
          <th>Teknisi</th>
        </tr>
        @php $no=1; @endphp
        @foreach ($data_service as $val)
          <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $val->pemohon }}</td>
            <td>{{ $val->department }}</td>
            <td>{{ $val->jenis_inventaris }}</td>
            <td>{{ $val->inventaris }}</td>
            <td>{{ $val->service }}</td>
            <td>{{ $val->biaya_service }}</td>
            <td>{{ $val->created_at->format('d-m-Y') }}</td>
            <td>{{ $val->keterangan }}</td>
            <td>{{ $val->nama_teknisi }}</td>
          </tr>
        @endforeach
      </table>
    </div>
</body>
</html>
