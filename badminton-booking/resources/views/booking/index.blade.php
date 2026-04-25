<!DOCTYPE html>
<html>
<head>
    <title>Booking Lapangan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

    <style>
        body {
            margin: 0;
            padding: 0;

            background:
                linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)),
                url('https://images.unsplash.com/photo-1584467735871-8b1aefc1e82b?auto=format&fit=crop&w=1600&q=80');

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(0,123,255,0.3), transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(0,123,255,0.2), transparent 40%);
            pointer-events: none;
        }

        button:hover {
            transform: scale(1.03);
        }
    </style>
</head>

<body>

<div class="flex items-center justify-center min-h-screen px-4">

    <!-- KIRI -->
    <div class="hidden md:block text-white max-w-md mr-16">
        <h1 class="text-5xl font-bold leading-tight">
            BOOKING <br>
            <span class="text-blue-400">LAPANGAN</span>
        </h1>

        <p class="mt-4 text-lg text-gray-300">
            Mudah, cepat, dan nyaman untuk booking lapangan badminton favoritmu.
        </p>

        <div class="mt-6 space-y-3 text-gray-400">
            <p>📅 Pilih tanggal sesuai jadwalmu</p>
            <p>⏰ Tentukan jam bermain</p>
            <p>💳 Bayar aman dengan Midtrans</p>
        </div>
    </div>

    <!-- CARD GRADIENT -->
    <div class="relative p-[2px] rounded-2xl bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500 shadow-2xl">

        <div class="bg-white/80 backdrop-blur-2xl p-8 rounded-2xl w-full max-w-md">

            <h2 class="text-2xl font-bold mb-5 text-center text-gray-800">
                🏸 Booking Lapangan
            </h2>

            <form id="form" class="space-y-4">

                <input name="name"
                    placeholder="Nama kamu..."
                    class="w-full bg-white/70 border border-gray-200 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">

                <div>
                    <label class="text-gray-700 font-semibold">Pilih Lapangan</label>

                    <div class="grid grid-cols-2 gap-3 mt-2">
                        @foreach($courts as $court)
                        <button type="button"
                            onclick="selectCourt({{ $court->id }}, this)"
                            class="court-btn bg-white/60 border border-gray-200 p-3 rounded-lg hover:bg-blue-500 hover:text-white transition">
                            {{ $court->name }}
                        </button>
                        @endforeach
                    </div>

                    <input type="hidden" name="court_id" id="court_id">
                </div>

                <input type="date" name="date"
                    class="w-full bg-white/70 border border-gray-200 p-3 rounded-lg">

                <div class="flex gap-3">
                    <input type="time" name="start_time"
                        class="w-1/2 bg-white/70 border border-gray-200 p-3 rounded-lg">

                    <input type="time" name="end_time"
                        class="w-1/2 bg-white/70 border border-gray-200 p-3 rounded-lg">
                </div>

                <button
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
                    Booking & Bayar
                </button>

            </form>

        </div>

    </div>

</div>

<script>
function selectCourt(id, el){
    document.getElementById('court_id').value = id;

    document.querySelectorAll('.court-btn').forEach(btn=>{
        btn.classList.remove('bg-blue-500','text-white');
    });

    el.classList.add('bg-blue-500','text-white');
}

document.getElementById('form').onsubmit = async function(e){
    e.preventDefault();

    let court = document.getElementById('court_id').value;

    if(!court){
        alert('Pilih lapangan dulu!');
        return;
    }

    let res = await fetch('/booking',{
        method:'POST',
        headers:{
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body:new FormData(this)
    });

    let data = await res.json();

    if(data.error){
        alert(data.error);
        return;
    }

    snap.pay(data.snap_token);
}
</script>

</body>
</html>