<?php

namespace App\Http\Controllers;

use App\Models\ParkingSlot;
use App\Models\ParkingRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
class ParkingController extends Controller
{
    public function index()
    {
    // Tüm slotları getir ki ekranda görelim
    $slots = ParkingSlot::all();
    
    // 1. İstatistikler
    $totalEarnings = ParkingRecord::sum('total_price'); // Toplam kazanılan para
    $activeVehicles = ParkingSlot::where('status', 'occupied')->count(); // İçerideki araç sayısı
    $totalSlots = $slots->count();
    $occupancyRate = $totalSlots > 0 ? round(($activeVehicles / $totalSlots) * 100) : 0; // Doluluk oranı

    // 2. Son Çıkış Yapan 5 Araç (Geçmiş)
    $recentRecords = ParkingRecord::with(['vehicle', 'slot'])
                        ->whereNotNull('exit_time')
                        ->latest()
                        ->take(5)
                        ->get();

    return view('dashboard', compact('slots', 'totalEarnings', 'activeVehicles', 'occupancyRate', 'recentRecords'));
    }




    public function checkIn(Request $request)
    {
       $request->validate(['plate' => 'required|string|max:20']);

    // Boş slot bul
    $slot = \App\Models\ParkingSlot::where('status', 'available')->first();

    if (!$slot) {
        return back()->with('error', 'Otopark dolu!');
    }

    // Araç ve Kayıt İşlemi
    $vehicle = \App\Models\Vehicle::firstOrCreate(['plate_number' => $request->plate]);
    
    \App\Models\ParkingRecord::create([
        'vehicle_id' => $vehicle->id,
        'parking_slot_id' => $slot->id,
        'entry_time' => now(),
    ]);

    $slot->update(['status' => 'occupied']);

    return back()->with('success', "Araç {$slot->slot_number} nolu yere park edildi.");   
     }
    public function checkOut($id)
    {
    // Aktif kaydı bul
    $record = \App\Models\ParkingRecord::where('parking_slot_id', $id)
                ->whereNull('exit_time')
                ->firstOrFail();

    // Ücret hesaplama (Örn: Saati 50 TL)
    $entryTime = \Carbon\Carbon::parse($record->entry_time);
    $exitTime = now();
    $hours = ceil($entryTime->diffInMinutes($exitTime) / 60); // 1 dk bile geçse 1 saate tamamlar
    $price = $hours * 50;

    // Kaydı güncelle
    $record->update([
        'exit_time' => $exitTime,
        'total_price' => $price
    ]);

    // Slotu boşalt
    $record->slot->update(['status' => 'available']);

    return back()->with('success', "Araç çıktı. Süre: {$hours} Saat. Ücret: {$price} TL");
    }
    public function downloadReceipt($id)
    {
    // Çıkış yapmış olan kaydı getir (ilişkileriyle birlikte)
    $record = ParkingRecord::with(['vehicle', 'slot'])->findOrFail($id);

    // PDF içeriğini bir view dosyasından oluştur
    $pdf = Pdf::loadView('parking.receipt', compact('record'));

    // PDF'i tarayıcıya "Fis_Plaka.pdf" ismiyle gönder
    return $pdf->download('Fis_' . $record->vehicle->plate_number . '.pdf');
    }
    public function checkOutByQR($recordId)
    {
    $record = \App\Models\ParkingRecord::findOrFail($recordId);

    if ($record->exit_time) {
        return back()->with('error', 'Bu araç zaten çıkış yapmış.');
    }

    // Ücret hesapla (Saati 50 TL)
    $entryTime = \Carbon\Carbon::parse($record->entry_time);
    $exitTime = now();
    $hours = ceil($entryTime->diffInMinutes($exitTime) / 60);
    $price = $hours * 50;

    $record->update(['exit_time' => $exitTime, 'total_price' => $price]);
    $record->slot->update(['status' => 'available']);

    return back()->with('success', "QR Okundu: Araç {$record->slot->slot_number} nolu yerden çıktı. Ücret: {$price} TL");
   }  
 }