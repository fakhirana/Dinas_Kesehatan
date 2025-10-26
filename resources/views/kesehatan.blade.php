<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Data Kesehatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">

    <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-2xl font-bold text-center mb-6 text-blue-700">
            Cek Data Kesehatan Warga
        </h2>

        <form method="GET" action="/kesehatan/cari" class="flex gap-2 mb-6">
            <input type="text" name="nik" class="flex-1 border border-gray-300 px-3 py-2 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Masukkan NIK..." required>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                Cari
            </button>
        </form>

        @if(isset($data))
            @if($data['status'] === 'success')
                <div class="bg-green-50 border border-green-300 rounded-lg p-4">
                    <p><strong>NIK:</strong> {{ $data['data']->nik }}</p>
                    <p><strong>Nama:</strong> {{ $data['data']->nama }}</p>
                    <p><strong>Penyakit:</strong> {{ $data['data']->riwayat_penyakit }}</p>
                    <p><strong>Faskes:</strong> {{ $data['data']->faskes }}</p>
                    <p><strong>Tahun:</strong> {{ $data['data']->tahun }}</p>
                </div>
            @else
                <div class="bg-red-50 border border-red-300 text-red-700 rounded-lg p-4">
                    {{ $data['message'] }}
                </div>
            @endif
        @endif
    </div>

</body>
</html>
