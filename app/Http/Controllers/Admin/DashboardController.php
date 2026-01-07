<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceMaster;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('admin.content.dashboard');
    }

    public function invoiceMonthDataNew()
    {
        $month = request('month');
        $year  = request('year');

        $start = "$year-$month-01";
        $end   = date("Y-m-t", strtotime($start));

        // 1️⃣ Total Invoice Amount (by created_at)
        $invoiceAmounts = Invoice::selectRaw("
                DATE(created_at) as date,
                SUM(final_amount) as total_amount
            ")
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->pluck('total_amount', 'date');   // key => value

        // 2️⃣ Total Received Amount (by received_date)
        $receivedAmounts = InvoiceSettlement::selectRaw("
                DATE(received_date) as date,
                SUM(received_amount) as total_received
            ")
            ->whereBetween('received_date', [$start, $end])
            ->groupBy('date')
            ->pluck('total_received', 'date'); // key => value

        // 3️⃣ Prepare full month dates
        $today = date('Y-m-d');

        // If today < month end → stop at today
        $lastDate = ($today < $end) ? $today : $end;

        $allDates = [];
        $period = new \DatePeriod(
            new \DateTime($start),
            new \DateInterval('P1D'),
            (new \DateTime($lastDate))->modify('+1 day')
        );

        foreach ($period as $date) {
            $allDates[] = $date->format('Y-m-d');
        }

        // 4️⃣ Prepare final arrays
        $labels = [];
        $amounts = [];
        $received = [];

        foreach ($allDates as $d) {
            $labels[] = date('d M', strtotime($d));
            $amounts[] = $invoiceAmounts[$d] ?? 0;
            $received[] = $receivedAmounts[$d] ?? 0;
        }

        return response()->json([
            'labels'   => $labels,
            'amounts'  => $amounts,
            'received' => $received,
        ]);
    }

    public function invoiceMonthData()
    {
        $month = request('month');
        $year  = request('year');

        // Prepare start & end date
        $start = "$year-$month-01";
        $end   = date("Y-m-t", strtotime($start));

        // Get daily invoice data
        $invoices = Invoice::selectRaw("
                DATE(created_at) as date,
                SUM(final_amount) as total_amount,
                SUM(received_amount) as total_received
            ")
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'labels'   => $invoices->pluck('date')->map(fn($d) => date('d M', strtotime($d))),
            'amounts'  => $invoices->pluck('total_amount'),
            'received' => $invoices->pluck('total_received')
        ]);
    }

    public function partyWiseChart()
    {
        $data = Invoice::selectRaw("
                parties.full_name as party,
                SUM(invoices.final_amount) as total_amount,
                SUM(invoices.received_amount) as received_amount,
                SUM(invoices.due_amount) as due_amount
            ")
            ->join('parties', 'parties.id', '=', 'invoices.party_id')
            ->groupBy('invoices.party_id', 'parties.full_name')
            ->orderBy('parties.full_name')
            ->get();

        return response()->json([
            'short_labels' => $data->pluck('party')->map(function ($p) {
                return strlen($p) > 5 ? substr($p, 0, 5) . '...' : $p;
            }),
            'full_labels' => $data->pluck('party'),
            'received' => $data->pluck('received_amount'),
            'due' => $data->pluck('due_amount'),
        ]);
    }
}
