@if (session('success'))
    <div class="trx-alert success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="trx-alert error">{{ session('error') }}</div>
@endif
