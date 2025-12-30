<x-mobile-app title="Hasil HarmoTalent" :withNavbar="true">
    @push('styles')
    <style>
        .result-body { padding: 20px; padding-top: 59px; background: #fff; min-height: 100vh; }
        .filter-row { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 20px; scrollbar-width: none; }
        .filter-row::-webkit-scrollbar { display: none; }
        
        /* Tombol Filter sebagai Link (A tag) */
        .btn-filter { 
            display: inline-block;
            padding: 8px 18px; border-radius: 20px; border: 1px solid #3577E5; 
            background: #fff; color: #3577E5; font-weight: 700; font-size: 12px; 
            white-space: nowrap; text-decoration: none; transition: 0.2s;
        }
        
        /* State Active */
        .btn-filter.active { background: #3577E5; color: #fff; }
        
        /* State Hover */
        .btn-filter:hover { opacity: 0.9; }

        .btn-sort { 
            padding: 8px 15px; border-radius: 20px; border: 1px solid #ddd; 
            background: #f8f9fa; color: #333; font-weight: 700; font-size: 12px; 
            display: flex; align-items: center; gap: 5px; cursor: pointer; text-decoration: none;
        }
        
        /* Style Card */
        .school-card { display: flex; position: relative; background: white; border-radius: 16px; padding: 12px; margin-bottom: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); align-items: flex-start; border: 1px solid #f8f9fa; cursor: pointer; transition: transform 0.1s; }
        .school-card:active { transform: scale(0.98); }
        .sc-img { width: 100px; height: 100px; border-radius: 12px; object-fit: cover; flex-shrink: 0; background: #eee; }
        .sc-content { flex: 1; padding-left: 14px; display: flex; flex-direction: column; justify-content: space-between; min-height: 100px; }
        .sc-title { font-weight: 800; font-size: 15px; color: #3577E5; margin-bottom: 2px; line-height: 1.2; padding-right: 40px; }
        .sc-price { font-weight: 700; font-size: 14px; color: #3577E5; margin-bottom: 8px; }
        .sc-badge { display: inline-flex; align-items: center; background-color: #4CD964; color: white; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 8px; width: fit-content; margin-bottom: 8px; }
        .sc-badge i { margin-right: 5px; font-size: 11px; }
        .sc-location { font-size: 12px; color: #666; font-weight: 600; display: flex; align-items: center; }
        .sc-location i { color: #3577E5; margin-right: 6px; font-size: 14px; }
        .sc-rating { position: absolute; top: 12px; right: 12px; background: white; border: 1px solid #f0f0f0; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-radius: 20px; padding: 4px 8px; display: flex; align-items: center; font-weight: 800; font-size: 12px; color: #333; }
        .sc-rating i { color: #FFC107; margin-right: 4px; font-size: 11px; }
    </style>
    @endpush

    <div class="header-layer">
        <x-custom-header title="HarmoTalent" />
    </div>
    <div class="result-body">
        
        <div class="filter-row">
            {{-- TOMBOL URUTKAN (Sudah Dimodifikasi agar Berfungsi) --}}
            <a href="{{ route('harmotalent.result', array_merge(request()->query(), ['sort' => $sort === 'termurah' ? null : 'termurah'])) }}" 
               class="btn-sort"
               style="{{ $sort === 'termurah' ? 'background-color: #e3f2fd; border-color: #3577E5; color: #3577E5;' : '' }}">
               @if($sort === 'termurah')
                   <i class="fa-solid fa-check"></i> Termurah
               @else
                   <i class="fa-solid fa-sliders"></i> Urutkan
               @endif
            </a>

            {{-- TOMBOL FILTER --}}
            <a href="{{ route('harmotalent.result', ['bakat' => $bakat]) }}" 
               class="btn-filter {{ !$kategori ? 'active' : '' }}">
               Semua
            </a>

            <a href="{{ route('harmotalent.result', ['bakat' => $bakat, 'kategori' => 'TK']) }}" 
               class="btn-filter {{ $kategori == 'TK' ? 'active' : '' }}">
               TK
            </a>

            <a href="{{ route('harmotalent.result', ['bakat' => $bakat, 'kategori' => 'Daycare']) }}" 
               class="btn-filter {{ $kategori == 'Daycare' ? 'active' : '' }}">
               Daycare
            </a>
        </div>

        <h6 class="mb-3 fw-bold">
            Hasil untuk: <span class="text-primary">{{ $bakat }}</span>
            @if($kategori)
                <span class="text-muted small">({{ $kategori == 'TK' ? 'TK/PG' : 'Daycare' }})</span>
            @endif
        </h6>

        <div id="school-container"></div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data JSON dari Controller
            const data = {!! $instansiJson !!};
            const container = document.getElementById('school-container');

            if (data.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5">
                        <img src="{{ asset('assets/images/find.png') }}" width="100" style="opacity:0.5; margin-bottom:10px;">
                        <p class="text-muted">Tidak ada sekolah ditemukan untuk kategori ini.</p>
                    </div>`;
                return;
            }

            // RENDER DATA
            container.innerHTML = data.map(item => {
                let imgPath = item.image ? `/storage/${item.image}` : '{{ asset("assets/images/anak_playground.png") }}';
                let price = new Intl.NumberFormat('id-ID').format(item.biaya_pendaftaran);

                return `
                    <div class="school-card" onclick="window.location.href='/wali/sekolah/${item.id}'">
                        <img src="${imgPath}" class="sc-img">
                        <div class="sc-rating">
                            <i class="fa-solid fa-star"></i> 5.0
                        </div>
                        <div class="sc-content">
                            <div>
                                <div class="sc-title">${item.nama}</div>
                                <div class="sc-price">Rp ${price} /Bulan</div>
                                <div class="sc-badge">
                                    <i class="fa-solid fa-circle-check"></i> ${item.label ?? 'Terpopuler'}
                                </div>
                            </div>
                            <div class="sc-location">
                                <i class="fa-solid fa-location-dot"></i> ${item.lokasi}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        });
    </script>
    @endpush
</x-mobile-app>