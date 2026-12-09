<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MessageController extends Controller
{
    public function index()
    {
        return view('admin.messages.index', [
            'stats' => [
                'total' => (int) ContactMessage::count(),
                'unread' => (int) ContactMessage::unread()->count(),
                'today' => (int) ContactMessage::whereDate('created_at', today())->count(),
                'aboutOrders' => (int) ContactMessage::whereNotNull('order_number')->count(),
            ],
        ]);
    }

    public function data()
    {
        $query = ContactMessage::query()->latest('id');

        return DataTables::eloquent($query)
            ->editColumn('created_at', fn (ContactMessage $m) => '<span class="placed-when">'.e(optional($m->created_at)->format('d M Y · H:i')).'</span>')
            ->addColumn('sender', fn (ContactMessage $m) => $this->senderCell($m))
            ->addColumn('subject', fn (ContactMessage $m) => $this->subjectCell($m))
            ->addColumn('status_label', fn (ContactMessage $m) => '<span class="pill '.($m->isUnread() ? 'ms-new' : 'ms-read').'">'.($m->isUnread() ? 'New' : 'Read').'</span>')
            ->addColumn('action', fn (ContactMessage $m) => $this->actions($m))
            ->rawColumns(['created_at', 'sender', 'subject', 'status_label', 'action'])
            ->toJson();
    }

    /** Reading a message marks it read. */
    public function show(ContactMessage $message)
    {
        $message->markRead();

        return response()->json([
            'id' => $message->id,
            'name' => $message->name,
            'email' => $message->email,
            'topic' => $message->topic,
            'order_number' => $message->order_number,
            'message' => $message->message,
            'received' => optional($message->created_at)->format('d M Y · H:i'),
        ]);
    }

    public function toggle(ContactMessage $message)
    {
        $message->isUnread() ? $message->markRead() : $message->markUnread();

        return response()->json([
            'message' => $message->isUnread() ? 'Marked as unread.' : 'Marked as read.',
            'unread' => (bool) $message->isUnread(),
        ]);
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return response()->json(['message' => 'Message deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $deleted = ContactMessage::whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => $deleted.' '.($deleted === 1 ? 'message' : 'messages').' deleted.',
        ]);
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'status' => ['required', 'in:read,unread'],
        ]);

        $readAt = $data['status'] === 'read' ? now() : null;
        $affected = ContactMessage::whereIn('id', $data['ids'])->update(['read_at' => $readAt]);

        return response()->json([
            'message' => $affected.' '.($affected === 1 ? 'message' : 'messages').' marked '.$data['status'].'.',
        ]);
    }

    protected function senderCell(ContactMessage $m): string
    {
        $initials = strtoupper(collect(explode(' ', trim($m->name)))->filter()->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode(''));

        return '<div class="msg-sender">'
            .'<span class="msg-avatar">'.e($initials ?: 'M').'</span>'
            .'<div class="msg-sender-main">'
            .'<span class="msg-name">'.e($m->name).'</span>'
            .'<span class="msg-email">'.e($m->email)
            .'<button type="button" class="js-copy copy-mini" data-copy="'.e($m->email).'" aria-label="Copy email"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg></button>'
            .'</span></div></div>';
    }

    protected function subjectCell(ContactMessage $m): string
    {
        return '<div class="msg-subject">'
            .'<span class="msg-topic">'.e($m->topic).'</span>'
            .($m->order_number ? '<span class="msg-order">'.e($m->order_number).'</span>' : '')
            .'<span class="msg-preview">'.e($m->preview()).'</span>'
            .'</div>';
    }

    protected function actions(ContactMessage $m): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-view" data-id="'.$m->id.'" title="Read message" aria-label="Read message">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button>'
            .'<button type="button" class="row-act act-del" data-id="'.$m->id.'" data-name="'.e($m->name).'" title="Delete" aria-label="Delete message">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg></button>'
            .'</div>';
    }
}
