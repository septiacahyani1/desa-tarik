@extends('layouts.app')

@section('title', 'Potensi Desa - Desa Tarik, Sidoarjo')

@section('content')
<!-- Hero Banner -->
<section class="bg-[#070B19] text-white py-20 text-center px-4">
    <div class="max-w-3xl mx-auto">
        <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 text-emerald-400 text-xs font-semibold tracking-wider uppercase mb-4">
            • KEUNGGULAN & SUMBER DAYA
        </span>
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4">
            Potensi Desa Tarik
        </h1>
        <p class="text-slate-300 text-sm md:text-base leading-relaxed">
            Mengenal lebih dekat kekayaan sektor pertanian, produk UMKM unggulan, serta potensi strategis wilayah Desa Tarik, Kecamatan Tarik.
        </p>
    </div>
</section>

<!-- Daftar Kartu Potensi Desa -->
<section class="py-16 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($potensis->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                @foreach($potensis as $item)
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                        <div class="relative h-56 bg-slate-200">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                                    Tidak ada gambar
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 bg-[#070B19]/90 text-white text-[11px] font-bold px-3 py-1 rounded-md uppercase tracking-wider">
                                {{ $item->kategori }}
                            </span>
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900 mb-2">
                                    {{ $item->judul }}
                                </h3>

                                @if(strlen($item->deskripsi) > 135)
                                    <p id="short-{{ $item->id }}" class="text-slate-600 text-sm leading-relaxed mb-2">
                                        {{ Str::limit($item->deskripsi, 135) }}
                                    </p>
                                    <p id="full-{{ $item->id }}" class="hidden text-slate-600 text-sm leading-relaxed mb-2">
                                        {{ $item->deskripsi }}
                                    </p>
                                    <button type="button"
                                        onclick="toggleDeskripsi({{ $item->id }})"
                                        id="btn-{{ $item->id }}"
                                        class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 mb-4 inline-flex items-center gap-1 cursor-pointer">
                                        Baca selengkapnya
                                    </button>
                                @else
                                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                                        {{ $item->deskripsi }}
                                    </p>
                                @endif
                            </div>

                            @if($item->alamat || $item->no_wa || $item->link_maps)
                                <div class="pt-4 border-t border-slate-100 space-y-3">
                                    @if($item->alamat)
                                        <p class="text-xs text-slate-500 flex items-start gap-1.5">
                                            <span class="text-rose-500 shrink-0">📍</span>
                                            <span>{{ $item->alamat }}</span>
                                        </p>
                                    @endif

                                    @if($item->no_wa || $item->link_maps)
                                        <div class="flex flex-wrap gap-2">
                                            @if($item->no_wa)
                                                @php
                                                    $waNumber = preg_replace('/[^0-9]/', '', $item->no_wa);
                                                    if (str_starts_with($waNumber, '0')) {
                                                        $waNumber = '62' . substr($waNumber, 1);
                                                    }
                                                @endphp
                                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
                                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                                    Hubungi WA
                                                </a>
                                            @endif

                                            @if($item->link_maps)
                                                <a href="{{ $item->link_maps }}" target="_blank" rel="noopener"
                                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                                                    Lihat Maps
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-14 text-center">
                <p class="text-slate-500 text-sm">Data potensi Desa Tarik belum tersedia saat ini.</p>
            </div>
        @endif
    </div>
</section>

<script>
function toggleDeskripsi(id) {
    const shortText = document.getElementById('short-' + id);
    const fullText = document.getElementById('full-' + id);
    const btn = document.getElementById('btn-' + id);

    if (fullText.classList.contains('hidden')) {
        shortText.classList.add('hidden');
        fullText.classList.remove('hidden');
        btn.textContent = 'Sembunyikan';
    } else {
        fullText.classList.add('hidden');
        shortText.classList.remove('hidden');
        btn.textContent = 'Baca selengkapnya';
    }
}
</script>
@endsection