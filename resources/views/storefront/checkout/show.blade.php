@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <h1 class="text-2xl font-extrabold text-slate-900">Checkout</h1>

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 font-bold text-slate-800">Ringkasan Pesanan</h2>

                <div class="divide-y divide-slate-100 text-sm">
                    @foreach ($cart->items as $item)
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-slate-700">{{ $item->product->name }} <span class="text-slate-400">&times;{{ $item->quantity }}</span></span>
                            <span class="font-medium text-slate-800">{{ \App\Support\Rupiah::format($item->price_snapshot * $item->quantity) }}</span>
                        </div>
                    @endforeach
                </div>

                <div id="checkout-subtotal" class="mt-3 flex justify-end border-t border-slate-100 pt-3 font-bold text-slate-800"
                    data-subtotal="{{ $cart->items->sum(fn ($item) => $item->price_snapshot * $item->quantity) }}">
                    Subtotal: {{ \App\Support\Rupiah::format($cart->items->sum(fn ($item) => $item->price_snapshot * $item->quantity)) }}
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 font-bold text-slate-800">Pilih Alamat Pengiriman</h2>

                @if ($addresses->isEmpty())
                    <p class="text-sm text-slate-500">
                        Anda belum memiliki alamat. <a href="{{ route('addresses.create') }}" class="font-semibold text-brand-600 hover:underline">Tambah alamat</a>.
                    </p>
                @else
                    <form method="GET" action="{{ route('checkout.show') }}" class="space-y-2">
                        @foreach ($addresses as $address)
                            <label class="flex items-start gap-3 rounded-xl border p-3 text-sm transition {{ (int) $selectedAddressId === $address->id ? 'border-brand-500 bg-brand-50' : 'border-slate-200 hover:border-brand-300' }}">
                                <input type="radio" name="address_id" value="{{ $address->id }}" class="mt-1 accent-brand-600"
                                    {{ (int) $selectedAddressId === $address->id ? 'checked' : '' }}
                                    onchange="this.form.submit()">
                                <span>
                                    <span class="font-semibold text-slate-800">{{ $address->label ?? 'Alamat' }}</span> &mdash; {{ $address->recipient_name }}<br>
                                    <span class="text-slate-500">{{ $address->address_line }}, {{ $address->city_name }}, {{ $address->province_name }} {{ $address->postal_code }}</span>
                                </span>
                            </label>
                        @endforeach
                    </form>
                @endif
            </div>

            @if ($selectedAddressId)
                <div id="shipping-options" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="mb-3 font-bold text-slate-800">Pilih Pengiriman</h2>
                    <p id="shipping-loading" class="text-sm text-slate-500">Memuat opsi pengiriman...</p>
                    <div id="shipping-list" class="space-y-2"></div>
                </div>
            @endif
        </div>

        <div>
            <div class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 font-bold text-slate-800">Total Pembayaran</h2>

                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-slate-600"><span>Subtotal</span><span id="summary-subtotal" class="font-medium text-slate-800"></span></div>
                    <div class="flex justify-between text-slate-600"><span>Ongkos Kirim</span><span id="summary-shipping" class="font-medium text-slate-800">-</span></div>
                    <div class="mt-2 flex justify-between border-t border-slate-100 pt-3 text-base font-bold text-slate-900">
                        <span>Total</span><span id="summary-total" class="text-brand-700"></span>
                    </div>
                </div>

                <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}" class="mt-5">
                    @csrf
                    <input type="hidden" name="address_id" value="{{ $selectedAddressId }}">
                    <input type="hidden" name="courier" id="input-courier">
                    <input type="hidden" name="service" id="input-service">

                    <button type="submit" id="pay-button" disabled
                        class="w-full rounded-full bg-accent-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-accent-900/20 transition hover:bg-accent-600 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none">
                        Buat Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if ($selectedAddressId)
        <script>
            (function () {
                const rupiah = (value) => 'Rp ' + Number(value).toLocaleString('id-ID');
                const subtotal = Number(document.getElementById('checkout-subtotal').dataset.subtotal);
                document.getElementById('summary-subtotal').textContent = rupiah(subtotal);
                document.getElementById('summary-total').textContent = rupiah(subtotal);

                fetch("{{ route('checkout.shipping-options') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ address_id: {{ $selectedAddressId }} }),
                })
                    .then((response) => response.json())
                    .then((data) => {
                        document.getElementById('shipping-loading').remove();

                        const list = document.getElementById('shipping-list');

                        if (!data.options || data.options.length === 0) {
                            list.innerHTML = '<p class="text-sm text-slate-500">Opsi pengiriman tidak tersedia untuk alamat ini.</p>';
                            return;
                        }

                        data.options.forEach((option, index) => {
                            const label = document.createElement('label');
                            label.className = 'flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200 p-3 text-sm transition hover:border-brand-300';
                            label.innerHTML = `
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="shipping_option" class="accent-brand-600" ${index === 0 ? 'checked' : ''}>
                                    <span>
                                        <span class="font-semibold text-slate-800">${option.courier.toUpperCase()} - ${option.service}</span>
                                        <span class="text-slate-500"> (${option.description}, ${option.etd} hari)</span>
                                    </span>
                                </span>
                                <span class="font-bold text-brand-700">${rupiah(option.cost)}</span>
                            `;

                            const radio = label.querySelector('input');
                            radio.addEventListener('change', () => selectOption(option, label));
                            list.appendChild(label);

                            if (index === 0) {
                                selectOption(option, label);
                            }
                        });
                    });

                function selectOption(option, label) {
                    document.querySelectorAll('#shipping-list label').forEach((el) => el.classList.remove('border-brand-500', 'bg-brand-50'));
                    label.classList.add('border-brand-500', 'bg-brand-50');

                    document.getElementById('input-courier').value = option.courier;
                    document.getElementById('input-service').value = option.service;
                    document.getElementById('summary-shipping').textContent = rupiah(option.cost);
                    document.getElementById('summary-total').textContent = rupiah(subtotal + option.cost);
                    document.getElementById('pay-button').disabled = false;
                }
            })();
        </script>
    @endif
@endsection
