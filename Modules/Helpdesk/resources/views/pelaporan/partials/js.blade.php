@include('layouts.partials.datatable')
@include('layouts.partials.swalalert')
@include('layouts.partials.prism')
@include('layouts.partials.loader')
<script type="text/javascript">
$(function () {
   

    // DataTable
    var moduleTable = $('#module-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('helpdesk.pelaporan') }}", // Pastikan route ini benar
            columns: [
                // 1. Nomor Urut
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                
                // 2. Kode Tiket (Contoh: HD-2023...)
                { data: 'kode_tiket', name: 'kode_tiket' },
                
                // 3. Judul Masalah
                { data: 'judul', name: 'judul' },

                // 4. Kategori (Hardware, Software, dll)
                { data: 'kategori', name: 'kategori' },

                // 5. Prioritas (Dengan Badge Warna)
                { 
                    data: 'prioritas', 
                    name: 'prioritas',
                    render: function(data, type, row) {
                        // Mapping warna bootstrap
                        var badges = {
                            'rendah': 'success',   // Hijau
                            'sedang': 'info',      // Biru Muda
                            'tinggi': 'warning',   // Kuning/Oranye
                            'critical': 'danger'   // Merah
                        };
                        var color = badges[data] || 'secondary';
                        // Huruf pertama kapital (ucfirst logic di JS)
                        var label = data.charAt(0).toUpperCase() + data.slice(1);
                        
                        return '<span class="badge bg-' + color + '">' + label + '</span>';
                    }
                },

                // 6. Status (Dengan Badge Warna)
                { 
                    data: 'status', 
                    name: 'status',
                    render: function(data, type, row) {
                        var badges = {
                            'menunggu': 'secondary', // Abu-abu
                            'diproses': 'primary',   // Biru
                            'ditahan': 'warning',    // Kuning
                            'selesai': 'success',    // Hijau
                            'ditolak': 'danger'      // Merah
                        };
                        var color = badges[data] || 'light';
                        var label = data.charAt(0).toUpperCase() + data.slice(1);

                        return '<span class="badge bg-' + color + '">' + label + '</span>';
                    }
                },

                // 7. Tanggal Lapor (Format user friendly)
                { data: 'created_at', name: 'created_at' },

                // 8. Tombol Aksi
                { 
                    data: 'action', 
                    name: 'action', 
                    orderable: false, 
                    searchable: false 
                },
            ],
            // Opsional: Default sort berdasarkan Tanggal (Terbaru di atas)
            order: [[6, 'desc']] 
        });

    // Form Submit (Tambah & Update)
    $('#form-module').on('submit', function(e) {
        e.preventDefault();
        let id = $('#module_id').val();
        let url = id ? "{{ route('helpdesk.pelaporan.update', ':id') }}".replace(':id', id) : "{{ route('helpdesk.pelaporan.store') }}";
        
        // Gunakan FormData untuk handle method PUT di Laravel via AJAX
        let formData = $(this).serialize();
        if(id) formData += "&_method=PUT";

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            success: function(response) {
                Swal.fire('Berhasil!', response.message, 'success');
                $('#showModal').modal('hide');
                moduleTable.ajax.reload();
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let msg = '';
                $.each(errors, (key, value) => { msg += value[0] + '<br>'; });
                Swal.fire('Gagal!', msg, 'error');
            }
        });
    });

    // Auto Slug
    $('#title').on('input', function() {
        if (!$('#module_id').val()) { // Hanya auto-slug saat tambah baru
            let slug = $(this).val().toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
            $('#url').val(slug);
        }
    });

    // Icon Preview
    $('#icon-input').on('input', function() {
        let iconClass = $(this).val();
        $('#icon-preview').html(iconClass ? `<i class="${iconClass}"></i>` : '<i class="ri-search-line"></i>');
    });

    // Export Handler
    $('#btn-export-excel, #btn-export-pdf').on('click', function () {
        Loader.show();
        let isExcel = $(this).attr('id') === 'btn-export-excel';
        let baseUrl = isExcel ? "{{ route('setting.daftar-role.excel') }}" : "{{ route('setting.daftar-role.pdf') }}";
        window.location.href = baseUrl + "?search=" + encodeURIComponent(moduleTable.search());
        setTimeout(() => Loader.hide(), 3000);
    });
});


function showDetail(id) {
    $('#global-loader').css('display', 'flex');

    $.get("{{ route('setting.daftar-module.show', ':id') }}".replace(':id', id), function(response) {
        $('#global-loader').fadeOut('fast');
        if(response.success) {
            let data = response.data;
            
            // 1. Setup Modal
            $('#modal-title').text('Detail Role');
            $('#btn-save').hide(); // Sembunyikan tombol simpan
            
            // 2. Isi data & Set Readonly
            $('#form-module input').val(''); // Reset dulu
            $('#form-module input').prop('readonly', true); // Matikan semua input
            
            $('#name').val(data.name);
            $('#guard_name').val(data.guard_name);
            $('#showModal').modal('show');
        }
    });
}

$(document).ready(function() {
    // Inisialisasi Select2
    $('#modules_select').select2({
        placeholder: "Pilih Modul",
        allowClear: true,
        dropdownParent: $('#showModal') // Agar select2 tampil benar di dalam modal
    });
});
// Fungsi Switch Mode ke Tambah
function addMode() {
    $('#modal-title').text('Tambah Role');
    $('#btn-save').show();
    $('#form-module input').prop('readonly', false);
    $('#form-module')[0].reset();
    $('#modules_select').val(null).trigger('change'); // Reset select2
    $('#module_id').val('');
    $('#showModal').modal('show');
}

// Fungsi Edit (Dipanggil dari kolom Action DataTable)
function editData(id) {
    Loader.show();
    $.get("{{ route('setting.daftar-role.show', ':id') }}".replace(':id', id), function(response) {
        Loader.hide();
        if(response.success) {
            let data = response.data;
            $('#modal-title').text('Edit Role');
            $('#btn-save').show();
            $('#form-module input').prop('readonly', false);
            
            $('#module_id').val(data.id);
            $('#title').val(data.name);
            
            // Logic mengisi Select2 dengan data modul dari relasi
            if (data.modules) {
                let moduleIds = data.modules.map(m => m.id);
                $('#modules_select').val(moduleIds).trigger('change');
            }

            $('#showModal').modal('show');
        }
    });
}

// Fungsi Delete
function confirmDelete(id, title) {
    Swal.fire({
        title: 'Hapus Data?',
        text: `Module '${title}' akan dihapus!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33', // Warna merah untuk hapus
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('setting.daftar-role.destroy', ':id') }}".replace(':id', id),
                type: "DELETE",
                data: { 
                    _token: "{{ csrf_token() }}" 
                },
                success: function(response) {
                    // Berhasil dihapus
                    Swal.fire('Terhapus!', response.message, 'success');
                    $('#module-table').DataTable().ajax.reload();
                },
                error: function(xhr) {
                    // Tangkap pesan error dari Controller (seperti validasi status)
                    let errorMessage = 'Terjadi kesalahan sistem.';
                    
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    Swal.fire('Gagal!', errorMessage, 'error');
                }
            });
        }
    });
}
</script>