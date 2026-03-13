<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking System Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans p-10">

    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-center text-gray-700">Pilih Unit Anda</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($units as $unit)
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl font-semibold mb-2">{{ $unit->unit_code }}</h2>
                        <p class="text-gray-500 mb-4">{{ $unit->name }}</p>
                        <p class="text-lg font-medium mb-4">Rp {{ number_format($unit->price, 0, ',', '.') }}</p>
                        
                        <p class="mb-6">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $unit->status === 'Available' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $unit->status }}
                            </span>
                        </p>
                    </div>

                    @if($unit->status === 'Available')
                        <button onclick="bookUnit({{ $unit->id }})" 
                                class="w-full bg-gray-900 text-white py-2.5 rounded-lg hover:bg-gray-800 transition shadow-md active:scale-95">
                            Booking Sekarang
                        </button>
                    @else
                        <button disabled 
                                class="w-full bg-gray-200 text-gray-400 py-2.5 rounded-lg cursor-not-allowed">
                            Tidak Tersedia
                        </button>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <script>
        // Fungsi JS untuk menembak API Booking yang sudah kita buat
        async function bookUnit(unitId) {
            try {
                const response = await fetch('/api/booking', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ unit_id: unitId })
                });

                const result = await response.json();

                if (response.ok) {
                    // Jika sukses (Status 200 OK)
                    alert('✅ SUKSES:\n' + result.message + '\nKode Booking Anda: ' + result.data.booking_code);
                } else {
                    // Jika gagal (Status 409 Conflict - Race condition terdeteksi!)
                    alert('❌ GAGAL:\n' + result.message);
                    console.error(result);
                }

                // Segarkan halaman untuk memperbarui status unit
                // window.location.reload();

            } catch (error) {
                alert('Terjadi kesalahan jaringan atau server.');
            }
        }
    </script>

</body>
</html>