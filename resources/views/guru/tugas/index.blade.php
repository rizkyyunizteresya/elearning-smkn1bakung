@extends('layouts.guru')

@section('title','Tugas & Kuis')

@section('content')
<style>
    .card-hover {
    transition: all 0.25s ease-in-out;
}

.card-hover:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
}

.card-hover i {
    transition: 0.3s;
}

.card-hover:hover i {
    transform: scale(1.1);
}
</style>

<div class="container-fluid">

    <!-- 🔥 HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>
            <div>
                <h4 class="fw-semibold mb-1">Tugas & Kuis</h4>
                <small class="text-muted">Buat dan atur tugas atau kuis untuk siswa</small>
            </div>
            <!-- FILTER -->
            <div class="d-flex gap-2 mt-2 flex-wrap">
                <a href="{{ route('guru.tugas.index') }}"
                   class="btn btn-sm {{ request('kelas') ? 'btn-outline-primary' : 'btn-primary' }}">
                   Semua Kelas
                </a>

                @foreach($kelasDiampu as $k)
                    <a href="?kelas={{ $k->id_kelas }}"
                       class="btn btn-sm {{ request('kelas') == $k->id_kelas ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $k->nama_kelas }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- BUTTON -->
        <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modalTugas">
            <i class="fa fa-plus me-1"></i> Buat Tugas
        </button>

    </div>

    <!-- 🔥 LIST -->
    @forelse($tugas as $item)

    <div class="card mb-3 shadow-sm border-0 card-hover" style="cursor:pointer;">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <!-- KIRI -->
                <div class="d-flex gap-3">

                    <div class="bg-light rounded p-2">
                        <i class="fa fa-file-alt text-secondary"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $item->judul }}
                        </h6>
                        {{-- DESKRIPSI (OPTIONAL) --}}
                @if($item->deskripsi)
            <small class="text-muted d-block mb-1">
             {{ $item->deskripsi }}
            </small>
            @endif

                        <small class="text-muted d-block d-flex flex-wrap gap-3">

                            <span>
                                <i class="fa fa-users text-primary me-1"></i>
                                {{ $item->kelas->nama_kelas ?? '-' }}
                            </span>
                        
                            <span>
                                <i class="fa fa-book text-info me-1"></i>
                                {{ $item->mapel->nama_mapel ?? '-' }}
                            </span>
                        
                            <span>
                                <i class="fa fa-clock text-warning me-1"></i>
                                {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y H:i') }}
                            </span>
                        
                            <span>
                                <i class="fa fa-file-alt text-secondary me-1"></i>
                                {{ $item->jumlah_soal }} soal
                            </span>
                        
                            <span>
                                <i class="fa fa-check-circle text-success me-1"></i>
                                {{ $item->jumlah_kumpul ?? 0 }} / {{ $item->kelas->siswa->count() ?? 0 }}
                            </span>
                        
                        </small>
                    </div>

                </div>

                <!-- KANAN -->
                <div class="text-end">

                    {{-- STATUS --}}
                    @php
                    $now = now();
                    $deadline = \Carbon\Carbon::parse($item->deadline);
                @endphp
                
                @if($item->status == 'draft')
                
                    <span class="badge bg-secondary mb-2">
                        Draft
                    </span>
                
                @else
                
                    @if($now->gt($deadline))
                        <span class="badge bg-danger mb-2">
                            Deadline
                        </span>
                    @else
                        <span class="badge bg-success mb-2">
                            Publish
                        </span>
                    @endif
                
                @endif
                
                    {{-- ICON BUTTONS --}}
                    <div class="d-flex gap-2 justify-content-end">

                        {{-- ================= DRAFT ================= --}}
                        @if($item->status == 'draft')
                    
                            {{-- Lanjutkan buat soal --}}
                            <a href="{{ route('guru.tugas.soal',$item->id_tugas) }}"
                               class="btn btn-sm btn-secondary"
                               title="Lanjutkan buat soal">
                                <i class="fa fa-pen"></i>
                            </a>
                            {{-- EDIT --}}
                            <a href="{{ route('guru.tugas.edit',$item->id_tugas) }}"
                                class="btn btn-sm btn-warning text-white"
                                title="Edit">
                                 <i class="fa fa-edit"></i>
                             </a>
                    
                        {{-- ================= PUBLISH ================= --}}
                        @else
                    
                            {{-- SUBMISSION --}}
                            <a href="{{ route('guru.nilai.show', $item->id_tugas) }}"
                                class="btn btn-sm btn-primary"
                                title="Lihat Submission">
                                 <i class="fa fa-users"></i>
                             </a>
                            {{-- EDIT --}}
                            <a href="{{ route('guru.tugas.edit',$item->id_tugas) }}"
                               class="btn btn-sm btn-warning text-white"
                               title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                    
                        @endif
                    
                        {{-- DELETE (MUNCUL DI KEDUA STATUS) --}}
                        <form id="form-hapus-{{ $item->id_tugas }}"
                            action="{{ route('guru.tugas.destroy',$item->id_tugas) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                        
                            <button type="button"
                                class="btn btn-sm btn-danger"
                                data-swal="hapus"
                                data-form="form-hapus-{{ $item->id_tugas }}"
                                title="Hapus">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    
                    </div>
                
                </div>

            </div>

            @php
            $total = $item->kelas->siswa->count() ?? 0;
            $kumpul = $item->jumlah_kumpul ?? 0;
            $persen = $total > 0 ? ($kumpul / $total) * 100 : 0;
        @endphp
        
        <!-- PROGRESS -->
        <div class="mt-3">
            <div class="progress" style="height:6px;">
                <div class="progress-bar 
                    {{ $persen < 40 ? 'bg-danger' : ($persen < 80 ? 'bg-warning' : 'bg-success') }}"
                    style="width: {{ $persen }}%">
                </div>
            </div>
        
            <!-- OPTIONAL TEXT -->
            <div class="text-end mt-1" style="font-size:11px;">
                {{ number_format($persen, 0) }}%
            </div>
        </div>
        
        </div>
    </div>

    @empty
    <div class="col-12 text-center py-5">
        <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>
        <h6 class="text-muted">Belum ada tugas yang dibuat</h6>
    </div>
    @endforelse

</div>


<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalTugas" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

    <form id="form-tugas" action="{{ route('guru.tugas.store') }}" method="POST">
@csrf

<div class="modal-header">
    <h5 class="modal-title">Buat Tugas / Kuis</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <!-- STEP 1 -->
    <div class="step step-1">

        <h6 class="fw-bold mb-3">Step 1 - Kelas & Jenis Soal</h6>

        <label class="form-label">Pilih Kelas</label>
        <div class="d-flex flex-wrap gap-3 mb-3">
            @foreach($kelasDiampu as $k)
                <div class="form-check">
                    <input class="form-check-input"
                           type="radio"
                           name="id_kelas"
                           value="{{ $k->id_kelas }}"
                           id="kelas{{ $k->id_kelas }}">
        
                    <label class="form-check-label" for="kelas{{ $k->id_kelas }}">
                        {{ $k->nama_kelas }}
                    </label>
                </div>
            @endforeach
        </div>
        <label class="form-label">Jenis Soal</label>
        <div class="d-flex gap-3">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="jenis_soal" value="pg">
                <label class="form-check-label">Pilihan Ganda</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="jenis_soal" value="essay">
                <label class="form-check-label">Essay</label>
            </div>
        </div>

    </div>



    <!-- STEP 2 -->
    <div class="step step-2 d-none">

        <h6 class="fw-bold mb-3">Step 2 - Detail Tugas</h6>

        <label class="form-label">Judul Tugas</label>
        <input type="text" name="judul" class="form-control mb-3">

        <div class="mb-3">
    <label class="form-label">Mata Pelajaran</label>
    <select name="id_mapel" id="mapelSelect" class="form-select">
        <option value="">-- Pilih Mapel --</option>
    </select>
</div>

        <label class="form-label">Tanggal Upload</label>
        <input type="date" name="tanggal_upload" class="form-control mb-3">

        <label class="form-label">Deadline</label>

        <div class="row mb-3">
            <div class="col-md-6">
                <input type="date" name="deadline_tanggal" class="form-control">
            </div>
        
            <div class="col-md-6">
                <input type="time" name="deadline_jam" class="form-control">
            </div>
        </div>

        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>

    </div>

    <!-- STEP 3 -->
    <div class="step step-3 d-none">

        <h6 class="fw-bold mb-3">Step 3 - Pengaturan Soal</h6>
    
        <label class="form-label">Jumlah Soal</label>
        <input type="number" name="jumlah_soal" class="form-control mb-3">
    
        <!-- 🔥 WRAPPER KHUSUS PG -->
        <div id="pg-section">
            <label class="form-label">Jumlah Pilihan (PG)</label>
            <input type="number" name="jumlah_pilihan" class="form-control mb-3">
        </div>
    
        <label class="form-label">Nilai per Soal</label>
        <input type="number" name="nilai_per_soal" class="form-control">
    
    </div>
</div>

<div class="modal-footer">

    <button type="button" class="btn btn-secondary" onclick="prevStep()">
        Back
    </button>

    <button type="button"
        class="btn btn-primary"
        id="btnNext"
        onclick="nextStep()">
        Next
    </button>

    <button type="submit"
        class="btn btn-success d-none"
        id="btnSubmit"
        data-swal="simpan"
        data-form="form-tugas">
        Simpan
    </button>

</div>

</form>

</div>
</div>
</div>


<!-- SCRIPT -->
<script>
    let currentStep = 1;
let jenisSoalTerpilih = null; // 🔥 penting untuk kontrol PG / Essay

function showStep(step){

    document.querySelectorAll('.step').forEach(el => el.classList.add('d-none'))
    document.querySelector('.step-' + step).classList.remove('d-none')

    // tombol next & submit
    document.getElementById('btnNext').style.display = (step === 3) ? 'none' : 'inline-block'
    document.getElementById('btnSubmit').classList.toggle('d-none', step !== 3)

    // 🔥 update UI step 3 sesuai jenis soal
    if(step === 3){
        updateStep3UI()
    }
}

function nextStep(){

    // ================= STEP 1 =================
    if(currentStep === 1){
        let kelas = document.querySelector('input[name="id_kelas"]:checked')
        let jenis = document.querySelector('input[name="jenis_soal"]:checked')

        if(!kelas || !jenis){
            Swal.fire('Oops','Pilih kelas & jenis soal dulu','warning')
            return
        }

        // 🔥 SIMPAN JENIS SOAL
        jenisSoalTerpilih = jenis.value
    }

    // ================= STEP 2 =================
    if(currentStep === 2){
        let judul = document.querySelector('input[name="judul"]').value
        let mapel = document.querySelector('#mapelSelect').value
        let tgl = document.querySelector('input[name="tanggal_upload"]').value
        let d_tgl = document.querySelector('input[name="deadline_tanggal"]').value
        let d_jam = document.querySelector('input[name="deadline_jam"]').value

        if(!judul || !mapel || !tgl || !d_tgl || !d_jam){
            Swal.fire('Oops','Lengkapi semua field Step 2','warning')
            return
        }
    }

    // ================= STEP 3 =================
    if(currentStep === 3){

        let jumlah = document.querySelector('input[name="jumlah_soal"]').value
        let nilai = document.querySelector('input[name="nilai_per_soal"]').value

        // 🔥 ESSAY
        if(jenisSoalTerpilih === 'essay'){
            if(!jumlah || !nilai){
                Swal.fire('Oops','Isi pengaturan soal essay','warning')
                return
            }
        }

        // 🔥 PG
        if(jenisSoalTerpilih === 'pg'){
            let pilihan = document.querySelector('input[name="jumlah_pilihan"]').value

            if(!jumlah || !nilai || !pilihan){
                Swal.fire('Oops','Isi pengaturan soal PG lengkap','warning')
                return
            }
        }
    }

    currentStep++
    showStep(currentStep)
}

function prevStep(){
    if(currentStep > 1){
        currentStep--
        showStep(currentStep)
    }
}

function updateStep3UI(){

let pgSection = document.getElementById('pg-section')

if(jenisSoalTerpilih === 'essay'){
    pgSection.style.display = 'none'
} 
else {
    pgSection.style.display = 'block'
}
}

// init pertama
showStep(1)
    
    // 🔥 MAPEL DINAMIS (AMAN)
    document.querySelectorAll('[name="id_kelas"]').forEach(radio => {
        radio.addEventListener('change', function(){
    
            let kelasId = this.value;
    
            fetch(`/guru/mapel-by-kelas/${kelasId}`)
            .then(res => res.json())
            .then(data => {
    
                let select = document.getElementById('mapelSelect');
                select.innerHTML = '<option value="">-- Pilih Mapel --</option>';
    
                data.forEach(item => {
                    select.innerHTML += `
                        <option value="${item.id_mapel}">
                            ${item.nama_mapel}
                        </option>
                    `;
                });
    
            });
    
        });
    });
    </script>

@endsection