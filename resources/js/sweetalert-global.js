// public/js/sweetalert-global.js

const swalColors = {
    success : '#3B6D11',
    error   : '#A32D2D',
    warning : '#854F0B',
    info    : '#185FA5',
    question: '#534AB7',
};

const swalDefaults = {
    didOpen: () => {
        const container = document.querySelector('.swal2-container');
        if (container) container.style.zIndex = 99999;
    }
};

function swalToast(icon, title, text) {
    Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (t) => {
            t.onmouseenter = Swal.stopTimer;
            t.onmouseleave = Swal.resumeTimer;
        }
    }).fire({ icon, title, text });
}

function swalPopup(icon, title, text, btnText) {
    return Swal.fire({
        ...swalDefaults,
        icon, title, text,
        confirmButtonText: btnText || 'Oke',
        confirmButtonColor: swalColors[icon] || '#185FA5',
    });
}

function doSubmitForm(formId) {
    const formEl = document.getElementById(formId);
    if (!formEl) return;

    const modalEl = formEl.closest('.modal');
    if (modalEl) {
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) modalInstance.hide();
        setTimeout(() => formEl.submit(), 300);
    } else {
        formEl.submit();
    }
}

// ✅ Cek semua field required dalam form, kembalikan list yang kosong
function cekFieldKosong(formId) {
    const formEl = document.getElementById(formId);
    if (!formEl) return [];

    const kosong = [];

    formEl.querySelectorAll('[required]').forEach(field => {
        if (!field.value.trim()) {
            // Ambil label dari elemen <label> yang berkaitan
            const labelEl = formEl.querySelector(`label[for="${field.id}"]`)
                         || field.closest('.mb-3, .col-md-6, .form-group')
                                 ?.querySelector('label');

            const namaField = labelEl
                ? labelEl.textContent.replace('*', '').trim()
                : field.getAttribute('placeholder') || field.getAttribute('name') || 'Field';

            kosong.push(namaField);
        }
    });

    return kosong;
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-swal]:not([data-swal-scope="soal"])')
    .forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            
            const type   = el.dataset.swal;
            const nama   = el.dataset.nama   || '';
            const formId = el.dataset.form   || '';
            const href   = el.dataset.href   || '';
            const title  = el.dataset.title  || null;
            const text   = el.dataset.text   || null;

            // ── SIMPAN / STORE ─────────────────────────────────────
            if (type === 'simpan') {

                // ✅ Cek field required yang masih kosong
                const kosong = cekFieldKosong(formId);

                if (kosong.length > 0) {
                    // Ada field yang belum diisi → tampilkan warning
                    const listHtml = kosong
                        .map(f => `<li style="margin-bottom:4px">
                                     <i class="fa fa-times-circle" style="color:#A32D2D;margin-right:6px"></i>${f}
                                   </li>`)
                        .join('');

                    Swal.fire({
                        ...swalDefaults,
                        icon: 'warning',
                        title: 'Data Belum Lengkap!',
                        html: `<p style="margin-bottom:10px;color:#5F5E5A">
                                   Harap isi field berikut terlebih dahulu:
                               </p>
                               <ul style="text-align:left;padding-left:1rem;list-style:none">
                                   ${listHtml}
                               </ul>`,
                        confirmButtonText: 'Oke, Isi Dulu',
                        confirmButtonColor: swalColors.warning,
                    });
                    return; // stop, tidak lanjut ke konfirmasi
                }

                // ✅ Semua field terisi → tampilkan konfirmasi simpan
                Swal.fire({
                    ...swalDefaults,
                    icon: 'question',
                    title: title || 'Simpan Data?',
                    text:  text  || 'Apakah data yang diinput sudah benar?',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: swalColors.question,
                    cancelButtonColor: '#5F5E5A',
                    reverseButtons: true,
                }).then(r => {
                    if (r.isConfirmed) doSubmitForm(formId);
                });
            }

            // ── HAPUS SATU ─────────────────────────────────────────
            else if (type === 'hapus') {
                Swal.fire({
                    ...swalDefaults,
                    icon: 'warning',
                    title: title || 'Hapus Data?',
                    html:  text  || `Anda akan menghapus <strong>${nama}</strong>.<br>
                           <span style="color:#A32D2D">Tindakan ini tidak bisa dibatalkan!</span>`,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: swalColors.error,
                    cancelButtonColor: '#5F5E5A',
                    reverseButtons: true,
                }).then(r => {
                    if (r.isConfirmed) {
                        doSubmitForm(formId);
                    } else if (r.dismiss === Swal.DismissReason.cancel) {
                        swalToast('info', 'Dibatalkan', `Data ${nama} tidak jadi dihapus.`);
                    }
                });
            }

            // ── HAPUS SEMUA ────────────────────────────────────────
            else if (type === 'hapus-semua') {
                Swal.fire({
                    ...swalDefaults,
                    icon: 'warning',
                    title: title || 'Hapus SEMUA Data?',
                    html:  text  || `<span style="color:#A32D2D;font-weight:600">PERINGATAN KERAS!</span><br>
                           Seluruh data akan terhapus permanen.<br>
                           Ketik <strong>HAPUS SEMUA</strong> untuk konfirmasi.`,
                    input: 'text',
                    inputPlaceholder: 'Ketik: HAPUS SEMUA',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus Sekarang!',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: swalColors.error,
                    cancelButtonColor: '#5F5E5A',
                    reverseButtons: true,
                    preConfirm: (val) => {
                        if (val !== 'HAPUS SEMUA')
                            Swal.showValidationMessage('Ketik tepat: HAPUS SEMUA');
                    }
                }).then(r => {
                    if (r.isConfirmed) doSubmitForm(formId);
                });
            }

            // ── EDIT / UPDATE ──────────────────────────────────────
            else if (type === 'edit') {

                // ✅ Cek juga field required saat edit
                const kosong = cekFieldKosong(formId);

                if (kosong.length > 0) {
                    const listHtml = kosong
                        .map(f => `<li style="margin-bottom:4px">
                                     <i class="fa fa-times-circle" style="color:#A32D2D;margin-right:6px"></i>${f}
                                   </li>`)
                        .join('');

                    Swal.fire({
                        ...swalDefaults,
                        icon: 'warning',
                        title: 'Data Belum Lengkap!',
                        html: `<p style="margin-bottom:10px;color:#5F5E5A">
                                   Harap isi field berikut terlebih dahulu:
                               </p>
                               <ul style="text-align:left;padding-left:1rem;list-style:none">
                                   ${listHtml}
                               </ul>`,
                        confirmButtonText: 'Oke, Isi Dulu',
                        confirmButtonColor: swalColors.warning,
                    });
                    return;
                }

                Swal.fire({
                    ...swalDefaults,
                    icon: 'question',
                    title: title || 'Simpan Perubahan?',
                    text:  text  || 'Apakah perubahan data sudah benar?',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Update!',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: swalColors.info,
                    cancelButtonColor: '#5F5E5A',
                    reverseButtons: true,
                }).then(r => {
                    if (r.isConfirmed) doSubmitForm(formId);
                });
            }

            // ── LOGOUT ─────────────────────────────────────────────
            else if (type === 'logout') {
                Swal.fire({
                    ...swalDefaults,
                    icon: 'question',
                    title: title || 'Keluar Aplikasi?',
                    text:  text  || 'Sesi Anda akan diakhiri.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar!',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: swalColors.warning,
                    cancelButtonColor: '#5F5E5A',
                    reverseButtons: true,
                }).then(r => {
                    if (r.isConfirmed) doSubmitForm(formId);
                });
            }

            // ── WARNING / INFO / ERROR / SUCCESS ───────────────────
            else if (type === 'warning') swalPopup('warning', title || 'Perhatian!', text || '');
            else if (type === 'info')    swalPopup('info',    title || 'Informasi',  text || '');
            else if (type === 'error')   swalPopup('error',   title || 'Gagal!',     text || '');
            else if (type === 'success') swalToast('success', title || 'Berhasil!',  text || '');
        });
    });
});