@props(['status'])
<span @class([
    'inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold ring-1',
    'bg-blush-50 text-blush-600 ring-blush-200' => $status === 'pending',
    'bg-powder-50 text-powder-700 ring-powder-200' => $status === 'confirmed',
    'bg-indigo-50 text-indigo-600 ring-indigo-200' => $status === 'shipped',
    'bg-emerald-50 text-emerald-700 ring-emerald-200' => $status === 'completed',
    'bg-slate-100 text-slate-500 ring-slate-200' => $status === 'cancelled',
])>{{ \App\Models\Order::STATUSES[$status] ?? $status }}</span>
