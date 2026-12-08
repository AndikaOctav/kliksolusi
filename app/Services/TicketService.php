<?php

namespace App\Services;

use App\Models\TicketReply;
use App\Models\User;
use App\Models\VolunteerTicket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

class TicketService
{
    public function createTicket(array $data, ?UploadedFile $attachment = null): VolunteerTicket
    {
        $path = $attachment ? $attachment->store('tickets/attachments', 'public') : null;

        return VolunteerTicket::create([
            'ticket_number' => $this->generateUniqueTicketNumber(),
            'category_id' => $data['kategori'],
            'requester_name' => $data['nama'],
            'requester_contact' => $data['kontak'] ?? null,
            'device_info' => $data['device'] ?? null,
            'title' => $data['judul'],
            'description' => $data['detail'],
            'attachment_path' => $path,
            'status' => 'menunggu',
        ]);
    }

    public function findByTicketNumber(string $ticketNumber): ?VolunteerTicket
    {
        $normalized = strtoupper(trim($ticketNumber));
        if ($normalized === '') {
            return null;
        }

        return VolunteerTicket::query()
            ->with(['category', 'replies'])
            ->where('ticket_number', $normalized)
            ->first();
    }

    public function markResolved(VolunteerTicket $ticket): VolunteerTicket
    {
        $ticket->update([
            'status' => 'selesai',
            'resolved_at' => now(),
        ]);

        return $ticket->fresh(['category', 'replies']);
    }

    public function getWorkspaceTickets(string $status = 'menunggu', string $query = ''): Collection
    {
        return VolunteerTicket::query()
            ->with(['category', 'replies'])
            ->when($status !== '', function ($q) use ($status) {
                if ($status === 'selesai') {
                    $q->whereIn('status', ['selesai', 'dijawab']);
                } else {
                    $q->where('status', $status);
                }
            })
            ->when($query !== '', function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('ticket_number', 'like', "%{$query}%")
                        ->orWhere('title', 'like', "%{$query}%")
                        ->orWhere('requester_name', 'like', "%{$query}%");
                });
            })
            ->latest()
            ->get();
    }

    public function getStatusCounts(): array
    {
        return [
            'menunggu' => VolunteerTicket::where('status', 'menunggu')->count(),
            'diproses' => VolunteerTicket::where('status', 'diproses')->count(),
            'selesai' => VolunteerTicket::whereIn('status', ['selesai', 'dijawab'])->count(),
        ];
    }

    public function replyToTicket(VolunteerTicket $ticket, User $volunteer, array $data, ?UploadedFile $attachment = null): TicketReply
    {
        $path = $attachment ? $attachment->store('tickets/replies', 'public') : null;

        $reply = TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => $volunteer->id,
            'sender_name' => $volunteer->name,
            'sender_role_label' => 'Relawan Digital KlikSolusi',
            'message' => $data['message'],
            'attachment_path' => $path,
            'attachment_caption' => $data['attachment_caption'] ?? ($attachment ? 'Lampiran Ilustrasi Solusi' : null),
        ]);

        $ticket->update([
            'assigned_to' => $volunteer->id,
            'status' => 'dijawab',
        ]);

        return $reply;
    }

    private function generateUniqueTicketNumber(): string
    {
        $year = now()->format('Y');

        do {
            $suffix = str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
            $code = "KS-{$year}-{$suffix}";
        } while (VolunteerTicket::where('ticket_number', $code)->exists());

        return $code;
    }
}
