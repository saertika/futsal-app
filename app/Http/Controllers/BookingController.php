<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Exports\BookingExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Fungsi Index (URL: /booking)
    public function index() {
        // CEK ROLE DI SINI JUGA SAR!
        if (auth()->user()->role == 'admin') {
            $bookings = Booking::latest()->get();
            return view('booking.index', compact('bookings')); // Tabel buat lu
        }

        // Kalau Customer, lempar ke form booking atau katalog
        return redirect()->route('booking.create'); 
    }

    // Fungsi Dashboard (URL: /dashboard)
    public function dashboard() {
        if (auth()->user()->role == 'admin') {
            $bookings = Booking::latest()->get();

            // 1. Total semua data booking (tetap hitung semua buat statistik)
            $total_booking = Booking::count();

            // 2. Booking yang masuk khusus HARI INI
            $booking_hari_ini = Booking::whereDate('created_at', now())->count();

            // 3. SINKRONISASI: Hitung yang beneran LUNAS (yang fotonya sudah di-verified admin)
            // Ini biar angka "Sudah Bayar" gak ngaco lagi
            $sudah_bayar = Booking::where('foto_lapangan', 'verified')->count();

            // 4. SINKRONISASI: Total uang yang beneran MASUK (Hanya yang statusnya verified)
            // Ini biar omzet lu gak selisih 100rb lagi sama Excel!
            $total_duit = Booking::where('foto_lapangan', 'verified')->sum('total_bayar');

            // Ganti baris 47-53 di controller lu jadi ini:
return view('dashboard', compact(
    'bookings', 
    'total_booking', 
    'booking_hari_ini', 
    'sudah_bayar', // Tadi ada garis miringnya di sini, sekarang udah gue apus
    'total_duit'
));
        }

        return view('customer.index');
    }

    // Fungsi buat nampilin FORM BOOKING (URL: /booking/create)
    public function create() {
        return view('booking.create'); // File form yang kita buat tadi
    }
    // Menampilkan Riwayat Transaksi (history.blade.php)
    public function history()
{
    // Cari berdasarkan ID user yang lagi login, bukan pake Nama lagi
    $booking = Booking::where('user_id', Auth::id())->latest()->get();

    return view('customer.history', compact('booking'));
}
    


public function store(Request $request)
{
    // 1. Validasi
    $request->validate([
        'nama_pemesan' => 'required',
        'pilih_lapangan' => 'required',
        'tanggal_booking' => 'required|date',
        'waktu_mulai' => 'required',
        'durasi' => 'required|integer',
        'foto_lapangan' => 'image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // 2. Gabungin Jam
    $jamMulai = $request->tanggal_booking . ' ' . $request->waktu_mulai . ':00';

    // 3. Siapin Data (Wajib masukin nama filenya di sini juga)
    $data = [
        'user_id'        => auth()->id(),
        'nama_pemesan'   => $request->nama_pemesan,
        'lapangan'       => $request->pilih_lapangan, // Ini biar gak error "lapangan cannot be null"
        'jam_mulai'      => $jamMulai,
        'durasi'         => $request->durasi,
        'total_bayar'    => $request->durasi * 100000,
        'foto_lapangan'  => null, // Default kalo gak upload
    ];

    // 4. Proses Foto
    if ($request->hasFile('foto_lapangan')) {
        $file = $request->file('foto_lapangan');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        
        // Pindahin langsung ke public/futsal
        $file->move(public_path('futsal'), $nama_file);
        
        // Update isi array $data sebelum di-create ke DB
        $data['foto_lapangan'] = $nama_file;
    } 

    // 5. Simpan ke Database
    \App\Models\Booking::create($data);

    return redirect()->back()->with('success', 'Booking berhasil dikirim!');
}
public function konfirmasi($id)
{
    $booking = \App\Models\Booking::findOrFail($id);
    
    // Ganti isi kolom foto_lapangan jadi penanda lunas
    $booking->update([
        'foto_lapangan' => 'verified'
    ]);

    return redirect()->back()->with('success', 'Transaksi berhasil divalidasi!');
}
// Menampilkan form edit dengan data lama
public function edit($id)
{
    $booking = \App\Models\Booking::findOrFail($id);
    return view('booking.edit', compact('booking'));
}

// Menyimpan perubahan data
public function update(Request $request, $id)
{
    $booking = \App\Models\Booking::findOrFail($id);
    
    $booking->update([
        'nama_pemesan' => $request->nama_pemesan,
        'lapangan'     => $request->lapangan,
        'total_bayar'  => $request->total_bayar,
    ]);

    return redirect()->route('booking.index')->with('success', 'Data berhasil diperbarui!');
}

   

    public function destroy($id) {
        $booking = Booking::findOrFail($id);
        if ($booking->foto_lapangan) {
            Storage::disk('public')->delete($booking->foto_lapangan);
        }
        $booking->delete();
        return redirect()->back()->with('success', 'Data Dihapus!');
    }

    public function downloadPdf() 
{
    // Cuma ambil data yang sudah divalidasi admin (verified)
    // Biar laporan PDF-nya gak malu-maluin pas diperiksa dosen
    $booking = Booking::where('foto_lapangan', 'verified')->get(); 

    // Hitung total omzet buat ditampilin di bawah tabel PDF (opsional tapi bagus)
    $total_omzet = $booking->sum('total_bayar');

    // Kirim data ke view pdf
    $pdf = PDF::loadView('booking.pdf', compact('booking', 'total_omzet'));

    return $pdf->download('Laporan-Booking-Futsal-Final.pdf');
}
public function cetakStruk($id)
{
    // Cari data booking milik user yang sedang login
    $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

    // Load view khusus struk
    $pdf = PDF::loadView('customer.struk', compact('booking'));

    // Download dengan nama file unik
    return $pdf->download('Struk-Futsal-'.$booking->id.'.pdf');
}

    public function exportExcel() {
        return Excel::download(new BookingExport, 'laporan.xlsx');
    }
}