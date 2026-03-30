<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $year = (int) now()->format('Y');

        $selectedMonthInput = (string) $request->query('month', now()->format('Y-m'));

        try {
            $selectedMonthDate = Carbon::createFromFormat('Y-m', $selectedMonthInput)->startOfMonth();
        } catch (\Throwable $e) {
            $selectedMonthDate = now()->startOfMonth();
        }

        $selectedMonth = $selectedMonthDate->format('Y-m');
        $daysInSelectedMonth = $selectedMonthDate->daysInMonth;

        $dailyBookingsMap = Booking::query()
            ->selectRaw('DAY(event_date) as day_number, COUNT(*) as total')
            ->whereYear('event_date', $selectedMonthDate->year)
            ->whereMonth('event_date', $selectedMonthDate->month)
            ->groupBy('day_number')
            ->pluck('total', 'day_number');

        $dailyChartLabels = [];
        $dailyChartData = [];
        foreach (range(1, $daysInSelectedMonth) as $day) {
            $dailyChartLabels[] = str_pad((string) $day, 2, '0', STR_PAD_LEFT);
            $dailyChartData[] = (int) ($dailyBookingsMap[$day] ?? 0);
        }

        $bookingsByMonth = Booking::query()
            ->selectRaw('MONTH(event_date) as month_number, COUNT(*) as total')
            ->whereYear('event_date', $year)
            ->groupBy('month_number')
            ->pluck('total', 'month_number');

        $chartData = [];
        foreach (range(1, 12) as $month) {
            $chartData[] = (int) ($bookingsByMonth[$month] ?? 0);
        }

        $calendarEvents = Booking::with('package')
            ->orderBy('event_date')
            ->take(100)
            ->get()
            ->map(function (Booking $booking) {
                return [
                    'title' => 'Booking: '.$booking->client_name.' ('.($booking->package?->name ?? 'No Package').')',
                    'start' => $booking->event_date,
                    'color' => $this->colorByStatus($booking->status),
                    'extendedProps' => [
                        'kode_booking' => $booking->booking_code,
                        'client' => $booking->client_name,
                        'paket' => $booking->package?->name ?? '-',
                        'lokasi' => '-',
                        'status' => ucfirst(str_replace('_', ' ', $booking->status)),
                        'email' => $booking->email,
                        'phone' => $booking->phone,
                    ],
                ];
            })
            ->values();

        return view('dashboard', [
            'selectedMonth' => $selectedMonth,
            'dailyChartLabels' => $dailyChartLabels,
            'dailyChartData' => $dailyChartData,
            'chartLabels' => $monthLabels,
            'chartData' => $chartData,
            'calendarEvents' => $calendarEvents,
        ]);
    }

    private function colorByStatus(string $status): string
    {
        return match ($status) {
            'confirmed' => '#28a745',
            'follow_up' => '#ffc107',
            'cancelled' => '#dc3545',
            default => '#17a2b8',
        };
    }
}
