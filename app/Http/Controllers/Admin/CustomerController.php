<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function index()
    {
        $base = User::query()->customers();
        $ids = (clone $base)->pluck('id');

        return view('admin.customers.index', [
            'stats' => [
                'total' => (int) (clone $base)->count(),
                'vip' => (int) User::query()->customers()->where('status', 'vip')->count(),
                'blocked' => (int) User::query()->customers()->where('status', 'blocked')->count(),
                'spent' => (int) Order::whereIn('email', User::query()->customers()->pluck('email'))
                    ->where('status', '!=', 'cancelled')
                    ->sum('total'),
            ],
            'statuses' => User::STATUSES,
        ]);
    }

    public function data()
    {
        $query = User::query()->customers()
            ->withCount('orders')
            ->withSum(['orders as spent_total' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'total');

        return DataTables::eloquent($query)
            ->editColumn('created_at', fn (User $u) => '<span class="placed-when">'.e(optional($u->created_at)->format('d M Y')).'</span>')
            ->addColumn('customer', fn (User $u) => $this->customerCell($u))
            ->addColumn('orders_count', fn (User $u) => '<span class="count-pill">'.(int) $u->orders_count.'</span>')
            ->addColumn('spent', fn (User $u) => '<span class="om-money">'.money((int) $u->spent_total).'</span>')
            ->addColumn('status_label', fn (User $u) => '<span class="pill '.$u->statusClass().'">'.e($u->statusLabel()).'</span>')
            ->addColumn('action', fn (User $u) => $this->actions($u))
            ->rawColumns(['created_at', 'customer', 'orders_count', 'spent', 'status_label', 'action'])
            ->toJson();
    }

    public function edit(User $customer)
    {
        return response()->json([
            'id' => $customer->id,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'status' => $customer->status ?: 'active',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'status' => $data['status'],
            'password' => Hash::make($data['password'] ?? \Illuminate\Support\Str::random(24)),
        ]);

        return response()->json(['message' => 'Customer added.']);
    }

    public function update(Request $request, User $customer)
    {
        $data = $this->validated($request, $customer);

        $customer->name = $data['name'];
        $customer->email = $data['email'];
        $customer->phone = $data['phone'] ?? null;
        $customer->status = $data['status'];

        if (! empty($data['password'])) {
            $customer->password = Hash::make($data['password']);
        }

        $customer->save();

        return response()->json(['message' => 'Customer updated.']);
    }

    public function updateStatus(Request $request, User $customer)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(User::STATUSES))],
        ]);

        $customer->update(['status' => $data['status']]);

        return response()->json([
            'message' => $customer->name.' is now '.strtolower($customer->statusLabel()).'.',
            'status' => $customer->status,
            'status_label' => $customer->statusLabel(),
            'status_class' => $customer->statusClass(),
        ]);
    }

    public function destroy(User $customer)
    {
        $customer->delete();

        return response()->json(['message' => 'Customer deleted.']);
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $count = User::query()->customers()->whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'customer' : 'customers').' deleted.',
        ]);
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'status' => ['required', Rule::in(array_keys(User::STATUSES))],
        ]);

        $count = User::query()->customers()->whereIn('id', $data['ids'])
            ->update(['status' => $data['status']]);

        return response()->json([
            'message' => $count.' '.($count === 1 ? 'customer' : 'customers').' marked '
                .strtolower(User::STATUSES[$data['status']]).'.',
        ]);
    }

    protected function validated(Request $request, ?User $customer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', Rule::unique('users', 'email')->ignore($customer?->id)],
            'phone' => ['nullable', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'status' => ['required', Rule::in(array_keys(User::STATUSES))],
            'password' => [$customer ? 'nullable' : 'nullable', 'string', 'min:8'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 01712345678).',
        ]);
    }

    protected function customerCell(User $u): string
    {
        $phone = trim((string) $u->phone);
        $digits = preg_replace('/\D+/', '', $phone);
        $display = strlen($digits) === 11 ? substr($digits, 0, 5).' '.substr($digits, 5) : $digits;

        $meta = '<span class="chip chip--num"><span class="chip-text">'.e($u->email).'</span></span>';
        if ($phone !== '') {
            $meta .= '<span class="chip chip--phone"><svg class="chip-glyph" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>'
                .'<span class="chip-text">'.e($display).'</span>'
                .'<button type="button" class="copy-btn js-copy" data-copy="'.e($digits).'" title="Copy phone" aria-label="Copy phone '.e($display).'">'
                .'<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>'
                .'</button></span>';
        }

        return '<div class="cu">'
            .'<span class="cu-ava">'.e($u->initials()).'</span>'
            .'<div class="cu-body"><span class="cu-name">'.e($u->name).'</span>'
            .'<div class="cu-meta">'.$meta.'</div></div></div>';
    }

    protected function actions(User $u): string
    {
        return '<div class="row-actions">'
            .'<button type="button" class="row-act act-edit" data-id="'.$u->id.'" title="Edit customer" aria-label="Edit customer">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>'
            .'</button>'
            .'<button type="button" class="row-act act-del" data-id="'.$u->id.'" data-name="'.e($u->name).'" title="Delete customer" aria-label="Delete customer">'
            .'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>'
            .'</button>'
            .'</div>';
    }
}
