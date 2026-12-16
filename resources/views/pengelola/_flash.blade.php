@if (session('success'))
    <p role="status" class="mb-6 rounded-lg border border-emerald-900/20 bg-emerald-100 px-4 py-3 text-sm font-semibold text-emerald-900">{{ session('success') }}</p>
@endif
@if (session('error'))
    <p role="alert" class="mb-6 rounded-lg border border-red-700/20 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error') }}</p>
@endif
