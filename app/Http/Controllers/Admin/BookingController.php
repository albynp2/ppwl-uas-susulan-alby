<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MuaPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function index()
    {
        return view('modules.booking.index', [
            'bookings' => Booking::with('package')->latest()->get(),
            'packages' => MuaPackage::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'package_id' => ['nullable', 'exists:mua_packages,id'],
            'event_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'transfer_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', 'in:new,confirmed,follow_up,cancelled'],
        ]);

        if (($data['status'] ?? null) === 'confirmed' && !$request->hasFile('transfer_proof')) {
            return redirect()->back()
                ->withErrors(['status' => 'Status confirmed hanya bisa dipilih jika bukti transfer sudah diupload admin.'])
                ->withInput();
        }

        if ($request->hasFile('transfer_proof')) {
            $data['transfer_proof_path'] = $request->file('transfer_proof')->store('transfer-proofs', 'public');
        }

        $data['booking_code'] = $this->generateBookingCode();

        Booking::create($data);

        return redirect()->route('admin.booking')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'package_id' => ['nullable', 'exists:mua_packages,id'],
            'event_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'transfer_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', 'in:new,confirmed,follow_up,cancelled'],
        ]);

        if (($data['status'] ?? null) === 'confirmed' && !$request->hasFile('transfer_proof') && !$booking->transfer_proof_path) {
            return redirect()->back()
                ->withErrors(['status' => 'Status confirmed hanya bisa dipilih jika bukti transfer sudah diupload admin.'])
                ->withInput();
        }

        if ($request->hasFile('transfer_proof')) {
            if ($booking->transfer_proof_path) {
                Storage::disk('public')->delete($booking->transfer_proof_path);
            }

            $data['transfer_proof_path'] = $request->file('transfer_proof')->store('transfer-proofs', 'public');
        }

        $booking->update($data);

        return redirect()->route('admin.booking')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->transfer_proof_path) {
            Storage::disk('public')->delete($booking->transfer_proof_path);
        }

        $booking->delete();

        return redirect()->route('admin.booking')->with('success', 'Booking berhasil dihapus.');
    }

    public function storeFromLanding(Request $request)
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'package_id' => ['nullable', 'exists:mua_packages,id'],
            'event_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $alreadyBooked = Booking::query()
            ->whereDate('event_date', $data['event_date'])
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($alreadyBooked) {
            return redirect()->route('landing')
                ->withErrors(['event_date' => 'Tanggal yang dipilih sudah terbooking, silakan pilih tanggal lain.'])
                ->withInput();
        }

        $data['booking_code'] = $this->generateBookingCode();
        $data['status'] = 'new';

        Booking::create($data);

        return redirect()->route('landing')->with('success', 'Booking berhasil dikirim. Tim kami akan menghubungi Anda.');
    }

    public function checkStatusFromLanding(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lookup_email' => ['nullable', 'email'],
            'lookup_phone' => ['nullable', 'string', 'max:30'],
        ]);

        if ($validator->fails()) {
            return redirect()->to(route('landing').'#cek-status')
                ->withErrors($validator)
                ->withInput();
        }

        if (!$request->filled('lookup_email') && !$request->filled('lookup_phone')) {
            return redirect()->to(route('landing').'#cek-status')
                ->withErrors(['lookup' => 'Masukkan email atau nomor telepon untuk cek status booking.']);
        }

        return redirect()->to(route('landing', [
            'lookup_email' => $request->input('lookup_email'),
            'lookup_phone' => $request->input('lookup_phone'),
        ]).'#cek-status')->with('status_lookup', true);
    }

    private function generateBookingCode(): string
    {
        return 'BK-'.now()->format('Ymd').'-'.str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
    }
}
