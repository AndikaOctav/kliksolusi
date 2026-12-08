<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketReplyRequest;
use App\Models\VolunteerTicket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketWorkspaceController extends Controller
{
    public function __construct(private readonly TicketService $ticketService)
    {
    }

    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', 'menunggu'));
        if (! in_array($status, ['menunggu', 'diproses', 'selesai'], true)) {
            $status = 'menunggu';
        }

        $query = trim((string) $request->query('q', ''));
        $tickets = $this->ticketService->getWorkspaceTickets($status, $query);
        $counts = $this->ticketService->getStatusCounts();

        $selectedCode = trim((string) $request->query('kode', ''));
        $selectedTicket = $selectedCode !== ''
            ? $tickets->firstWhere('ticket_number', strtoupper($selectedCode))
            : $tickets->first();

        return view('relawan-panel', [
            'status' => $status,
            'query' => $query,
            'tickets' => $tickets,
            'counts' => $counts,
            'selectedTicket' => $selectedTicket,
        ]);
    }

    public function reply(StoreTicketReplyRequest $request, VolunteerTicket $ticket): RedirectResponse
    {
        $this->ticketService->replyToTicket(
            $ticket,
            $request->user(),
            $request->validated(),
            $request->file('attachment')
        );

        return redirect()
            ->route('relawan.tiket', ['status' => 'selesai', 'kode' => $ticket->ticket_number])
            ->with('reply_sent', "Jawaban untuk #{$ticket->ticket_number} berhasil dikirim ke pengguna.");
    }
}
