@extends('layouts.app')

@section('title', "Monitoring Tunjangan Umana' - E-Barokah")

@section('page-title')
    <span class="text-danger font-weight-bold">Laporan</span> / Monitoring Tunjangan Umana'
@endsection

@push('styles')
    <link href="{{ asset('vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/select2/css/select2.min.css') }}" rel="stylesheet">
    <style>
        .select2-container--default .select2-selection--single {
            height: 40px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 0.75rem !important;
            display: flex !important;
            align-items: center !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
            padding-left: 14px !important;
            color: #374151 !important;
            font-size: 13px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
            right: 8px !important;
        }

        .filter-label {
            font-size: 12px;
            font-weight: 700;
            color: #4b5563;
            margin-bottom: 6px;
            display: block;
        }
        .filter-control {
            height: 40px;
            border-radius: 0.75rem !important;
            border: 1px solid #d1d5db !important;
            font-size: 13px;
            color: #374151;
        }

        .btn-filter-custom {
            background-color: #c026d3;
            color: #fff;
            border: none;
            border-radius: 20px;
            padding: 9px 20px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s ease;
        }
        .btn-filter-custom:hover {
            background-color: #a21caf;
            color: #fff;
        }

        .btn-reset-custom {
            background-color: #ea580c;
            color: #fff;
            border: none;
            border-radius: 20px;
            padding: 9px 20px;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s ease;
        }
        .btn-reset-custom:hover {
            background-color: #c2410c;
            color: #fff;
        }

        .btn-refresh-custom {
            background-color: #00a15d;
            color: #fff;
            border: none;
            border-radius: 20px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 13px;
        }
        .btn-refresh-custom:hover {
            background-color: #00874e;
            color: #fff;
        }
    </style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title font-weight-bold mb-1">Monitoring Tunjangan Umana'</h4>
                    <p class="text-muted fs-13 mb-0">
                        <i class="fas fa-info-circle text-muted me-1"></i> Daftar seluruh SK aktif Umana' (Struktural & Pengajar) beserta status tunjangannya
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm font-weight-bold" onclick="exportExcel()">
                        <i class="fas fa-file-excel me-1"></i> Export XLS
                    </button>
                    <button type="button" class="btn btn-refresh-custom shadow-sm" onclick="refreshTable()">
                        <i class="fas fa-sync-alt me-1"></i> Refresh
                    </button>
                </div>
            </div>

            <div class="card-body">
                <!-- Filter Bar -->
                <div class="row align-items-end g-3 mb-4">
                    <div class="col-lg-4 col-md-6">
                        <label class="filter-label">Filter Lembaga</label>
                        <select class="form-select filter-control" id="filter_lembaga" style="width: 100%;">
                            <option value="">Semua Lembaga</option>
                            @foreach($daftarLembaga as $lem)
                                <option value="{{ $lem->id_lembaga }}">{{ $lem->nama_lembaga }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="filter-label">Kategori</label>
                        <select class="form-select filter-control" id="filter_kategori">
                            <option value="">Semua Kategori</option>
                            <option value="Struktural">Struktural</option>
                            <option value="Pengajar">Pengajar</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="filter-label">Jenis Tunjangan</label>
                        <select class="form-select filter-control" id="filter_jenis_tunjangan">
                            <option value="">Semua Tunjangan</option>
                            <option value="tunkel">Tunkel (Ya)</option>
                            <option value="tunj_anak">Tunj Anak (Ya)</option>
                            <option value="tunj_mp">Tunj MP (Ya)</option>
                            <option value="kehormatan">Kehormatan (Ya)</option>
                            <option value="sertifikasi">Sertifikasi (Sudah)</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 d-flex gap-2">
                        <button type="button" class="btn btn-filter-custom flex-grow-1 shadow-sm" onclick="applyFilter()">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                        <button type="button" class="btn btn-reset-custom flex-grow-1 shadow-sm" onclick="resetFilter()">
                            <i class="fas fa-redo me-1"></i> Reset
                        </button>
                    </div>
                </div>

                <!-- DataTable -->
                <div class="table-responsive">
                    <table id="tabel_monitoring_tunjangan" class="display" style="min-width: 900px; width: 100%;">
                        <thead>
                            <tr>
                                <th style="width: 45px;" class="text-center">No</th>
                                <th>Nama Lengkap</th>
                                <th>Kategori & Lembaga</th>
                                <th class="text-center">Jabatan / IK</th>
                                <th class="text-center">Sertifikasi</th>
                                <th class="text-center">Status Menikah</th>
                                <th class="text-center">Tunkel</th>
                                <th class="text-center">Tunj Anak</th>
                                <th class="text-center">Tunj MP</th>
                                <th class="text-center">Kehormatan</th>
                                <th style="width: 100px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Validasi Tunjangan Umana' -->
<div class="modal fade" id="modalCekValidasiUmana" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1200px;">
    <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
      <div class="modal-header bg-primary text-white py-2 px-3">
        <h5 class="modal-title font-weight-bold text-white mb-0" style="font-size: 1.05rem;">
          <i class="fa fa-id-card mr-2 me-2"></i> Validasi Tunjangan Umana'
        </h5>
        <button type="button" class="close text-white border-0 bg-transparent" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close" style="font-size: 1.5rem;"><span>&times;</span></button>
      </div>
      <div class="modal-body p-3">
        <div class="card bg-light border-0 mb-3 shadow-none">
          <div class="card-body py-2 px-3">
            <span class="text-muted small">Nama Umana':</span>
            <h6 class="font-weight-bold text-dark mb-0" id="val-umana-nama">-</h6>
          </div>
        </div>

        <div class="alert alert-warning py-2 px-3 small mb-3 border-0" style="background-color: #fff8e1; color: #856404;">
          <i class="fa fa-shield-alt mr-1 me-1"></i>
          <strong>Petunjuk:</strong> Tabel di bawah menampilkan seluruh SK penempatan aktif Umana' ini di unit <strong>Struktural</strong> dan <strong>Pengajar</strong>. Pastikan tidak ada duplikasi penerimaan <em>Tunkel</em>, <em>Tunjangan Anak</em>, atau <em>Kehormatan</em> di lebih dari satu penempatan.
        </div>

        <h6 class="font-weight-bold text-primary mb-2" style="font-size: 0.9rem;">
          <i class="fa fa-sitemap mr-1 me-1"></i> 1. Penempatan Struktural
        </h6>
        <div class="table-responsive mb-3">
          <table class="table table-bordered table-sm table-striped mb-0" style="font-size: 0.82rem;">
            <thead class="thead-light">
              <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th>Nama</th>
                <th>Lembaga</th>
                <th class="text-center">Sertifikasi</th>
                <th class="text-center">Tunkel</th>
                <th class="text-center">Tunj Anak</th>
                <th class="text-center">Tunj MP</th>
                <th class="text-center">Kehormatan</th>
              </tr>
            </thead>
            <tbody id="val-tbody-struktural">
              <tr><td colspan="8" class="text-center text-muted">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>

        <h6 class="font-weight-bold text-success mb-2" style="font-size: 0.9rem;">
          <i class="fa fa-graduation-cap mr-1 me-1"></i> 2. Penugasan Pengajar (Guru / Dosen)
        </h6>
        <div class="table-responsive">
          <table class="table table-bordered table-sm table-striped mb-0" style="font-size: 0.82rem;">
            <thead class="thead-light">
              <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th>Nama</th>
                <th>Lembaga</th>
                <th class="text-center">IK</th>
                <th class="text-center">Sertifikasi</th>
                <th class="text-center">GTY / DTY</th>
                <th class="text-center">Tunkel</th>
                <th class="text-center">Tun Anak</th>
                <th class="text-center">Kehormatan</th>
              </tr>
            </thead>
            <tbody id="val-tbody-pengajar">
              <tr><td colspan="9" class="text-center text-muted">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer py-2 px-3 bg-light border-0">
        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/select2/js/select2.full.min.js') }}"></script>
<script>
var dataTable;

$(document).ready(function() {
    if ($.fn.select2) {
        $('#filter_lembaga').select2({
            placeholder: "Semua Lembaga",
            allowClear: true,
            width: '100%'
        });
    }

    dataTable = $('#tabel_monitoring_tunjangan').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: "{{ url('/laporan/monitoring-tunjangan/data') }}",
            type: "POST",
            data: function(d) {
                d._token = "{{ csrf_token() }}";
                d.id_lembaga = $('#filter_lembaga').val();
                d.kategori = $('#filter_kategori').val();
                d.jenis_tunjangan = $('#filter_jenis_tunjangan').val();
            },
            dataSrc: function(json) {
                return json.data || [];
            }
        },
        columns: [
            {
                data: null,
                className: 'text-center font-weight-bold text-muted',
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: 'nama_lengkap',
                render: function(data, type, row) {
                    if (type === 'sort') return data || '';
                    if (type === 'filter') return (data || '') + ' ' + (row.nik || '');
                    return row.nama_html;
                }
            },
            {
                data: 'lembaga',
                render: function(data, type, row) {
                    if (type === 'sort' || type === 'filter') return (row.kategori || '') + ' ' + (data || '');
                    return row.lembaga_html;
                }
            },
            { data: 'jabatan_ik', className: 'text-center' },
            { data: 'sertifikasi', className: 'text-center' },
            { data: 'status_nikah', className: 'text-center' },
            {
                data: 'tunkel',
                className: 'text-center',
                render: function(data, type, row) {
                    return (type === 'sort' || type === 'filter') ? data : row.tunkel_html;
                }
            },
            {
                data: 'tunj_anak',
                className: 'text-center',
                render: function(data, type, row) {
                    return (type === 'sort' || type === 'filter') ? data : row.tunj_anak_html;
                }
            },
            {
                data: 'tunj_mp',
                className: 'text-center',
                render: function(data, type, row) {
                    return (type === 'sort' || type === 'filter') ? data : row.tunj_mp_html;
                }
            },
            {
                data: 'kehormatan',
                className: 'text-center',
                render: function(data, type, row) {
                    return (type === 'sort' || type === 'filter') ? data : row.kehormatan_html;
                }
            },
            { data: 'aksi', className: 'text-center', orderable: false }
        ],
        order: [[1, 'asc']],
        pageLength: 10,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            zeroRecords: "Data tidak ditemukan",
            emptyTable: "Tidak ada data tunjangan",
            paginate: {
                previous: '<i class="fas fa-chevron-left"></i>',
                next: '<i class="fas fa-chevron-right"></i>'
            }
        }
    });

    // Event klik tombol Detail
    $('#tabel_monitoring_tunjangan tbody').on('click', '.btn-detail-tunjangan', function() {
        const nik = $(this).data('nik');
        const nama = $(this).data('nama');

        $('#val-umana-nama').text(nama);
        $('#val-tbody-struktural').html('<tr><td colspan="8" class="text-center text-muted">Memuat data...</td></tr>');
        $('#val-tbody-pengajar').html('<tr><td colspan="9" class="text-center text-muted">Memuat data...</td></tr>');
        $('#modalCekValidasiUmana').modal('show');

        $.getJSON("{{ url('/kehadiran_struktural/cekValidasiUmana') }}/" + nik, function(res) {
            if (!res || !res.status) {
                $('#val-tbody-struktural').html('<tr><td colspan="8" class="text-center text-danger">Gagal memuat data.</td></tr>');
                $('#val-tbody-pengajar').html('<tr><td colspan="9" class="text-center text-danger">Gagal memuat data.</td></tr>');
                return;
            }

            let htmlStruk = '';
            if (res.struktural && res.struktural.length > 0) {
                res.struktural.forEach((item, idx) => {
                    const tunkel = item.tunj_kel === 'Ya' ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check me-1"></i>Ya</span>' : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    const tunjAnak = item.tunj_anak === 'Ya' ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check me-1"></i>Ya</span>' : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    const tunjMp = item.tunj_mp === 'Ya' ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check me-1"></i>Ya</span>' : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    const kehormatan = item.kehormatan === 'Ya' ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check me-1"></i>Ya</span>' : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    htmlStruk += `<tr>
                        <td class="text-center">${idx + 1}</td>
                        <td><strong>${item.nama_lengkap || nama}</strong><br><small class="text-muted">${item.jabatan_lembaga || ''}</small></td>
                        <td>${item.nama_lembaga || '-'}</td>
                        <td class="text-center">${item.status_sertifikasi || '-'}</td>
                        <td class="text-center">${tunkel}</td>
                        <td class="text-center">${tunjAnak}</td>
                        <td class="text-center">${tunjMp}</td>
                        <td class="text-center">${kehormatan}</td>
                    </tr>`;
                });
            } else {
                htmlStruk = '<tr><td colspan="8" class="text-center text-muted">Tidak memiliki data penempatan struktural lain.</td></tr>';
            }
            $('#val-tbody-struktural').html(htmlStruk);

            let htmlPeng = '';
            if (res.pengajar && res.pengajar.length > 0) {
                res.pengajar.forEach((item, idx) => {
                    const tunkel = item.tunj_kel === 'Ya' ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check me-1"></i>Ya</span>' : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    const tunjAnak = item.tunj_anak === 'Ya' ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check me-1"></i>Ya</span>' : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    const kehormatan = item.kehormatan === 'Ya' ? '<span class="badge badge-success px-2 py-1"><i class="fa fa-check me-1"></i>Ya</span>' : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    const gtyDty = item.gty_dty && item.gty_dty !== 'Tidak' ? `<span class="badge badge-info px-2 py-1">${item.gty_dty}</span>` : '<span class="badge badge-secondary px-2 py-1">Tidak</span>';
                    const ikVal = item.jenis_pengajar || item.kategori || '-';
                    const ikBadge = ikVal !== '-'
                        ? `<span class="badge ${['DTY', 'GTY'].includes(ikVal) ? 'badge-primary' : 'badge-secondary'} px-2 py-1">${ikVal}</span>`
                        : '-';
                    htmlPeng += `<tr>
                        <td class="text-center">${idx + 1}</td>
                        <td><strong>${item.nama_lengkap || nama}</strong></td>
                        <td>${item.nama_lembaga || '-'}</td>
                        <td class="text-center">${ikBadge}</td>
                        <td class="text-center">${item.status_sertifikasi || '-'}</td>
                        <td class="text-center">${gtyDty}</td>
                        <td class="text-center">${tunkel}</td>
                        <td class="text-center">${tunjAnak}</td>
                        <td class="text-center">${kehormatan}</td>
                    </tr>`;
                });
            } else {
                htmlPeng = '<tr><td colspan="9" class="text-center text-muted">Tidak memiliki data penugasan pengajar lain.</td></tr>';
            }
            $('#val-tbody-pengajar').html(htmlPeng);
        });
    });
});

function applyFilter() {
    if (dataTable) dataTable.ajax.reload();
}

function resetFilter() {
    $('#filter_kategori').val('');
    $('#filter_jenis_tunjangan').val('');
    if ($.fn.select2) {
        $('#filter_lembaga').val('').trigger('change');
    } else {
        $('#filter_lembaga').val('');
    }
    applyFilter();
}

function refreshTable() {
    if (dataTable) dataTable.ajax.reload(null, false);
}

function exportExcel() {
    const params = new URLSearchParams();
    const idLembaga = $('#filter_lembaga').val();
    const kategori = $('#filter_kategori').val();
    const jenisTunjangan = $('#filter_jenis_tunjangan').val();
    if (idLembaga) params.set('id_lembaga', idLembaga);
    if (kategori) params.set('kategori', kategori);
    if (jenisTunjangan) params.set('jenis_tunjangan', jenisTunjangan);
    window.location.href = "{{ url('/laporan/monitoring-tunjangan/export-excel') }}?" + params.toString();
}
</script>
@endpush
