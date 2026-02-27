@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- NAVBAR -->
<header>
<nav class="flex justify-between items-center p-6 bg-violet-400 text-white">

    <div class="text-xl font-bold">Rachell</div>

    <button id="menu-btn" class="md:hidden">
        <span class="material-symbols-outlined">menu</span>
    </button>

    <!-- MENU DESKTOP -->
    <ul class="hidden md:flex gap-6">
        <li><a href="{{ route('index') }}" class="hover:text-blue-400">Home</a></li>
        <li><a href="#about" class="hover:text-blue-400">About</a></li>
        <li><a href="#services" class="hover:text-blue-400">Layanan</a></li>
        <li><a href="#portfolio" class="hover:text-blue-400">Portfolio</a></li>
        <li><a href="#contact" class="hover:text-blue-400">Contact</a></li>
        <li>
            <a href="{{ route('login') }}"
               class="bg-violet-600 hover:bg-violet-700 text-white px-6 py-2 rounded-lg font-semibold">
               Login
            </a>
        </li>
    </ul>

</nav>
</header>

<!-- HERO -->
<section id="hero"
class="bg-cover bg-center relative min-h-[80vh] flex flex-col justify-center items-center text-center px-4"
style="background-image: url('{{ asset('img/bu.jpg') }}');"
    <!-- overlay -->
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative z-10">
        <h1 class="text-3xl sm:text-4xl md:text-6xl font-extrabold text-white mb-4">
            {{ $hero['title'] }}
        </h1>

        <p class="text-white mb-6">{{ $hero['subtitle'] }}</p>

        <button class="bg-violet-600 hover:bg-violet-700 text-white px-8 py-3 rounded-lg font-semibold shadow-lg">
    Lihat Layanan
   </button>
        </button>

        <div class="mt-8 flex flex-wrap justify-center gap-6 text-sm text-white">
            <div><span class="font-bold">50</span> Project selesai</div>
            <div><span class="font-bold">10</span> Client</div>
            <div><span class="font-bold">3+</span> Tahun pengalaman</div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="px-6 py-16 bg-white">
<div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-10">

    <div>
        <h2 class="text-3xl font-bold mb-4">About Us</h2>

        @foreach ($about['intro'] as $item)
            <p class="text-gray-700 mb-4">{{ $item }}</p>
        @endforeach
    </div>

    <div class="space-y-6">

        <div class="bg-gray-100 p-8 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-2">Visi Kami</h3>
            @foreach ($about['visi'] as $item)
                <p class="text-gray-600">{{ $item }}</p>
            @endforeach
        </div>

        <div class="bg-gray-100 p-8 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4">Nilai Kami</h3>
            <ul class="space-y-2 text-gray-700">
                @foreach ($about['values'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>

    </div>
</div>
</section>

<!-- SERVICES -->
<section id="services" class="px-6 py-16 bg-gray-100">
<h2 class="text-3xl font-bold text-center mb-10">Layanan Kami</h2>

<div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8">
@foreach ($services as $item)

    <div class="bg-white p-8 rounded-xl shadow hover:shadow-xl">
        <div class="mb-4">{!! $item['icon'] !!}</div>

        <h3 class="text-xl font-semibold mb-2">{{ $item['title'] }}</h3>
        <p class="text-gray-600">{{ $item['subtitle'] }}</p>
    </div>

@endforeach
</div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio" class="px-6 py-16 bg-gray-100">

        <h2 class="text-3xl font-bold text-center mb-10">

            Portfolio Kami

        </h2>


        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">

        
            @foreach ($portfolios as $item)
                <a href="{{route('project_show', $item['slug'])}}" class="bg-white rounded-xl shadow overflow-hidden transition hover:shadow-xl hover:-translate-y-1 block">


                    <!-- Thumbnail -->

                    <img src="{{ asset($item['thumbnail']) }}"

                        alt="{{ $item['title'] }}"

                        class="w-full h-48 object-cover">


                    <!-- Content -->

                    <div class="p-6">

                        <h3 class="text-xl font-semibold mb-2">

                            {{ $item['title'] }}

                        </h3>


                        <p class="text-gray-600 mb-3">

                            {{ $item['short_description'] }}

                        </p>


                        <p class="text-sm text-gray-500">

                            Tech:

                            {{ implode(', ', $item['tech_stack']) }}

                        </p>

                    </div>


                </a>

            @endforeach


        </div>

    </section>

<!-- CONTACT -->
<section id="contact" class="px-6 py-16 bg-white">
<h2 class="text-3xl font-bold text-center mb-10">Contact</h2>

<form id="contactForm"
      class="max-w-xl mx-auto bg-gray-100 p-8 rounded-xl shadow space-y-4">

    <input type="text" id="nama" placeholder="Nama"
           class="w-full px-4 py-3 rounded-lg border">

    <input type="email" id="email" placeholder="Email"
           class="w-full px-4 py-3 rounded-lg border">

    <textarea id="pesan" rows="4" placeholder="Pesan"
              class="w-full px-4 py-3 rounded-lg border"></textarea>

    <button type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold">
        Kirim Pesan
    </button>
</form>
</section>

<footer class="bg-violet-400 text-white py-6 mt-20 border-t border-white/20">
    <div class="max-w-5xl mx-auto px-6 text-center">
        {{-- Tulisan di tengah tanpa bayangan --}}
        <p class="text-sm font-medium tracking-wide">
            &copy; {{ date('Y') }} <span class="font-bold">Rachell</span>. All Rights Reserved.
        </p>
    </div>
</footer>

@endsection

@section('javascript')

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const nama = document.getElementById("nama").value;
    const email = document.getElementById("email").value;
    const pesan = document.getElementById("pesan").value;

    if (!nama || !email) {
        alert("Nama dan Email wajib diisi!");
        return;
    }

    const data = { nama, email, pesan };

    let list = JSON.parse(localStorage.getItem("pesan")) || [];
    list.push(data);

    localStorage.setItem("pesan", JSON.stringify(list));

    alert("Pesan berhasil disimpan!");
    this.reset();
});
</script>

@endsection