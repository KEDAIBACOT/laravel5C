<?php

namespace App\Http\Controllers;

use App\Models\Payout;
use App\Models\User;
use App\Services\PayoutService;
use App\Support\Csv;
use App\Support\Format;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function __construct(private PayoutService $payouts) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $data = [
            'payouts' => Payout::visibleTo($user)->with('owner')
                ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
                ->latest('id')->paginate(10)->withQueryString(),
        ];

        if ($user->isAdmin()) {
            return view('payouts.admin', $data + [
                'revenue' => $this->payouts->platformRevenue(),
                'balances' => User::where('role', 'owner')->orderBy('name')->get()
                    ->map(fn ($owner) => ['owner' => $owner] + $this->payouts->balance($owner)),
            ]);
        }

        return view('payouts.owner', $data + ['balance' => $this->payouts->balance($user), 'account' => $user->bankAccount]);
    }

    public function account(Request $request)
    {
        $request->user()->bankAccount()->updateOrCreate([], $request->validate([
            'bank_name' => ['required', 'string', 'max:50'],
            'account_number' => ['required', 'digits_between:5,30'],
            'account_holder' => ['required', 'string', 'max:100'],
        ]));

        return back()->with('success', 'Rekening tujuan disimpan.');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['amount' => ['required', 'integer', 'min:'.config('preloved.min_payout')]]);
        $this->payouts->request($request->user(), $data['amount']);

        return back()->with('success', 'Permintaan pencairan terkirim.');
    }

    public function transfer(Request $request, Payout $payout)
    {
        $this->payouts->markTransferred($payout, $request->user());

        return back()->with('success', 'Pencairan ditandai sudah ditransfer.');
    }

    public function decline(Request $request, Payout $payout)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:255']]);
        $this->payouts->decline($payout, $request->user(), $data['note']);

        return back()->with('success', 'Permintaan ditolak. Saldo penjual kembali.');
    }

    public function export(Request $request)
    {
        $rows = Payout::visibleTo($request->user())->with('owner')->orderBy('id')->lazy()->map(fn ($p) => [
            $p->created_at->format('Y-m-d H:i'), $p->owner->name, (float) $p->amount, $p->bank_name,
            // Petik di depan menjaga angka nol di awal nomor rekening saat dibuka di Excel.
            "'".$p->account_number, $p->account_holder, Format::label($p->status), $p->processed_at?->format('Y-m-d H:i'), $p->note,
        ]);

        return Csv::download('pencairan.csv', ['Tanggal', 'Penjual', 'Jumlah', 'Bank', 'No. Rekening', 'Atas nama', 'Status', 'Diproses', 'Catatan'], $rows);
    }
}
