<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/html5-qrcode"></script>
<script src='https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js'></script>

<x-app-layout>
    <div class="py-6 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-blue-500 text-center">
                    <p class="text-sm font-bold text-gray-500 uppercase">Toplam Kazanç</p>
                    <p class="text-3xl font-black text-gray-800">{{ number_format($totalEarnings, 2) }} TL</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-red-500 text-center">
                    <p class="text-sm font-bold text-gray-500 uppercase">İçerideki Araçlar</p>
                    <p class="text-3xl font-black text-gray-800">{{ $activeVehicles }} Araç</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-green-500 text-center">
                    <p class="text-sm font-bold text-gray-500 uppercase">Doluluk Oranı</p>
                    <p class="text-3xl font-black text-gray-800 uppercase">%{{ $occupancyRate }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold mb-4">🚗 Akıllı Giriş Sistemi</h3>
                        <form id="lpr-form" action="{{ route('parking.check-in') }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="border-2 border-dashed border-gray-300 p-4 rounded-lg text-center bg-gray-50 hover:bg-gray-100 transition">
                                <input type="file" id="plate-image" accept="image/*" class="hidden">
                                <label for="plate-image" class="cursor-pointer text-blue-600 font-bold flex flex-col items-center">
                                    <span class="text-3xl mb-2">📷</span>
                                    Plaka Fotoğrafı Yükle (AI Tarama)
                                </label>
                                <div id="loading-text" class="hidden text-xs text-orange-500 font-bold mt-2 italic animate-pulse">
                                    Yapay zeka plakayı analiz ediyor...
                                </div>
                            </div>

                            <input type="text" id="plate-field" name="plate" required placeholder="PLAKA OTOMATİK DOLDURULACAK" 
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 uppercase font-bold text-center text-2xl tracking-widest bg-gray-50">
                            
                            <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-lg font-black text-lg hover:bg-blue-700 transition shadow-lg uppercase">
                                Sisteme Kaydet ve Park Et
                            </button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold mb-4">🅿️ Otopark Durumu</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            @foreach($slots as $slot)
                                <div class="p-4 text-center rounded-xl border-2 {{ $slot->status == 'available' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200 shadow-inner' }}">
                                    <span class="block text-xl font-black {{ $slot->status == 'available' ? 'text-green-700' : 'text-red-700' }}">{{ $slot->slot_number }}</span>
                                    @if($slot->status == 'occupied')
                                        <form action="{{ route('parking.check-out', $slot->id) }}" method="POST" class="mt-2">
                                            @csrf
                                            <button class="text-[10px] bg-red-600 text-white px-3 py-1 rounded-full font-bold hover:bg-black transition uppercase">ÇIKIŞ YAP</button>
                                        </form>
                                    @else
                                        <span class="text-[10px] font-bold text-green-600 uppercase">BOŞ</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1 space-y-6">
                    
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-6">
                        <h3 class="text-lg font-bold mb-4 flex items-center">
                            <span class="mr-2">📸</span> Çıkış Kapısı (QR Tarama)
                        </h3>
                        <div id="reader" class="overflow-hidden rounded-lg border-2 border-gray-200 bg-gray-50" style="width: 100%;"></div>
                        <div id="scanner-status" class="mt-3 text-center text-xs font-bold text-gray-500 italic">
                            Kamera QR kod bekliyor...
                        </div>
                        <form id="qr-checkout-form" action="" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold mb-4 text-gray-700">🕒 Son Çıkan Araçlar</h3>
                        <div class="space-y-4">
                            @forelse($recentRecords as $record)
                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg border border-gray-100">
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $record->vehicle->plate_number ?? 'Bilinmiyor' }}</p>
                                        <p class="text-[10px] text-gray-500 italic">{{ \Carbon\Carbon::parse($record->exit_time)->format('H:i') }}'de çıktı</p>
                                    </div>
                                    <div class="text-right flex flex-col items-end">
                                        <span class="text-sm font-bold text-green-600">+{{ $record->total_price }} TL</span>
                                        <a href="{{ route('parking.receipt', $record->id) }}" class="mt-1 text-blue-600 hover:text-blue-900 font-bold text-[10px]">
                                            📄 Fiş İndir
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-gray-400 text-center italic">Henüz işlem yok.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div id="modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-8 rounded-2xl shadow-2xl max-w-sm w-full text-center">
            <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl">✅</div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2">İşlem Başarılı</h3>
            <p class="text-gray-600 mb-6">{{ session('success') }}</p>
            <button onclick="document.getElementById('modal').remove()" class="w-full bg-gray-800 text-white font-bold py-3 rounded-xl hover:bg-black transition">Tamam</button>
        </div>
    </div>
    @endif
</x-app-layout>

<script>
    // --- 1. AI PLAKA TANIMA (Tesseract.js) ---
    document.getElementById('plate-image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById('loading-text').classList.remove('hidden');
        document.getElementById('plate-field').value = "Taranıyor...";

        Tesseract.recognize(file, 'eng').then(({ data: { text } }) => {
            const cleanPlate = text.replace(/[^A-Z0-9]/gi, '').toUpperCase();
            document.getElementById('plate-field').value = cleanPlate;
            document.getElementById('loading-text').classList.add('hidden');
        });
    });

    // --- 2. QR TARAYICI AYARLARI (Html5Qrcode) ---
    function onScanSuccess(decodedText, decodedResult) {
        // decodedText: QR kodun içindeki ParkingRecord ID'sidir
        console.log(`Kod Tarandı: ${decodedText}`);
        
        // Tarayıcıyı durdur
        html5QrcodeScanner.clear();
        
        document.getElementById('scanner-status').innerHTML = "<span class='text-green-600 animate-bounce font-bold'>✔ Kod Okundu! İşleniyor...</span>";

        // QR için özel oluşturduğumuz rotaya gönder
        const checkoutForm = document.getElementById('qr-checkout-form');
        checkoutForm.action = `/parking/check-out-qr/${decodedText}`; 
        
        // Kullanıcıya başarıyı göstermek için 1 saniye bekleyip gönder
        setTimeout(() => {
            checkoutForm.submit();
        }, 1000);
    }

    function onScanFailure(error) {
        // Okuma hatalarını konsola basabilirsin (isteğe bağlı)
    }

    // Tarayıcıyı Başlat
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", 
        { fps: 10, qrbox: {width: 250, height: 250} },
        /* verbose= */ false
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>