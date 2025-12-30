<x-mobile-app title="Pilih Bakat" :withNavbar="true">
    @push('styles')
    <style>
        .main-container { padding: 235px 24px; background: #fff; min-height: calc(100vh - 35px);; }
        .instruction-text { text-align: center; color: #3577E5; font-weight: 700; font-size: 14px; margin-bottom: 24px; }
        .talent-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .talent-card { 
            position: relative; aspect-ratio: 1/1; border-radius: 20px; overflow: hidden; 
            cursor: pointer; transition: 0.2s;
        }
        .talent-card img { width: 100%; height: 100%; object-fit: cover; }
        .overlay { 
            position: absolute; inset: 0; padding: 12px; display: flex; align-items: flex-end;
            background: linear-gradient(180deg, rgba(0,0,0,0) 50%, rgba(0,0,0,0.8) 100%);
        }
        .talent-name { color: white; font-size: 13px; font-weight: 800; }
            .header-layer {
        position: absolute;
        top: 0; 
        left: 0;
        right: 0;
        z-index: 50;
        pointer-events: none;
    }
    </style>
    @endpush
    <div class="header-layer">
        <x-custom-header title="HarmoTalent" />
    </div>


    <div class="main-container">
        <p class="instruction-text">“Pilih salah satu minat & bakat si kecil.”</p>
        <div class="talent-grid">
            @php
                $talents = [
                    ['name' => 'Seni & Kreativitas', 'img' => 'seni.png'],
                    ['name' => 'Musik', 'img' => 'musik.png'],
                    ['name' => 'Olahraga', 'img' => 'olahraga.png'],
                    ['name' => 'Akademik Dasar', 'img' => 'basic.png'],
                    ['name' => 'Sains & Eksperimen', 'img' => 'sains.png'],
                    ['name' => 'Sosial & Komunikasi', 'img' => 'komunikasi.png'],
                ];
            @endphp

            @foreach($talents as $t)
            <div class="talent-card" onclick="location.href='{{ route('harmotalent.result') }}?bakat={{ urlencode($t['name']) }}'">
                <img src="{{ asset('assets/images/' . $t['img']) }}">
                <div class="overlay"><span class="talent-name">{{ $t['name'] }}</span></div>
            </div>
            @endforeach
        </div>
    </div>
</x-mobile-app>