<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Models\VolunteerTicket;
use App\Services\GuideService;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private readonly TicketService $ticketService,
        private readonly GuideService $guideService,
    ) {
    }

    public function index(Request $request): View
    {
        $activeTab = $request->query('tab') === 'cek' ? 'cek' : 'kirim';
        $ticketCode = trim((string) $request->query('kode', ''));
        $trackedTicket = $ticketCode !== '' ? $this->ticketService->findByTicketNumber($ticketCode) : null;

        return view('tanya-relawan', [
            'categories' => $this->guideService->getActiveCategories(),
            'activeTab' => $activeTab,
            'ticketCode' => $ticketCode,
            'trackedTicket' => $trackedTicket,
            'prefillTitle' => trim((string) $request->query('judul', '')),
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = $this->ticketService->createTicket(
            $request->validated(),
            $request->file('screenshot')
        );

        return redirect()->route('tiket-berhasil', [
            'kode' => $ticket->ticket_number,
        ]);
    }

    public function success(Request $request): View
    {
        $code = trim((string) $request->query('kode', 'KS-2026-849'));
        $ticket = $this->ticketService->findByTicketNumber($code);

        return view('tiket-berhasil', [
            'ticketCode' => $ticket?->ticket_number ?? ($code !== '' ? strtoupper($code) : 'KS-2026-849'),
            'ticket' => $ticket,
        ]);
    }

    public function markResolved(string $ticketNumber): RedirectResponse
    {
        $ticket = $this->ticketService->findByTicketNumber($ticketNumber);
        if (! $ticket) {
            abort(404);
        }

        $this->ticketService->markResolved($ticket);

        return redirect()
            ->route('tanya-relawan', ['tab' => 'cek', 'kode' => $ticket->ticket_number])
            ->with('resolved_notice', 'Terima kasih! Status tiket telah ditandai sebagai selesai.');
    }
}
