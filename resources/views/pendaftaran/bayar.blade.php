@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white shadow-lg rounded-xl p-6 mt-10 text-center">
    <h2 class="text-xl font-bold mb-4">Pembayaran Formulir</h2>
    <p class="mb-4">Silakan lakukan pembayaran sebesar <strong>Rp200.000</strong></p>

    <button id="pay-button" class="bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700">
        Bayar Sekarang
    </button>
</div>

<script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        window.snap.pay("{{ $snapToken }}", {
            onSuccess: function(result){
                alert("Pembayaran berhasil! Kami sedang memverifikasi.");
                console.log(result);
                window.location.href = "{{ route('pendaftaran.finish') }}";
            },
            onPending: function(result){
                alert("Menunggu pembayaran...");
                console.log(result);
            },
            onError: function(result){
                alert("Pembayaran gagal!");
                console.log(result);
            }
        });
    });
</script>
@endsection
