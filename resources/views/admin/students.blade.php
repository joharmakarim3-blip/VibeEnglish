@extends('layouts.app')

@section('title', 'Kelola Siswa — VibeEnglish')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<style>
    .vibe-dt .dataTables_wrapper .dataTables_length,
    .vibe-dt .dataTables_wrapper .dataTables_filter {
        padding: 1rem 1rem 0.75rem;
        font-size: 0.75rem;
        color: #475569;
    }
    .vibe-dt .dataTables_wrapper .dataTables_length select {
        border: 1px solid #e6e1d6;
        border-radius: 0.5rem;
        padding: 0.25rem 0.5rem;
        margin: 0 0.25rem;
        background-color: #fff;
        color: #14283f;
        outline: none;
    }
    .vibe-dt .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e6e1d6;
        border-radius: 0.5rem;
        padding: 0.35rem 0.65rem;
        margin-left: 0.4rem;
        background-color: #fff;
        color: #14283f;
        outline: none;
    }
    .vibe-dt .dataTables_wrapper .dataTables_filter input:focus,
    .vibe-dt .dataTables_wrapper .dataTables_length select:focus {
        border-color: #14283f;
    }
    .vibe-dt table.dataTable {
        border-collapse: collapse !important;
        width: 100% !important;
        margin: 0 !important;
    }
    .vibe-dt table.dataTable thead th {
        border-top: 1px solid #e6e1d6 !important;
        border-bottom: 1px solid #e6e1d6 !important;
        background-color: #faf8f4;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.75rem 1rem !important;
    }
    .vibe-dt table.dataTable tbody td {
        padding: 0.75rem 1rem !important;
        border-bottom: 1px solid #f0ece3;
    }
    .vibe-dt table.dataTable tbody tr:hover {
        background-color: rgba(250, 248, 244, 0.7) !important;
    }
    .vibe-dt table.dataTable.no-footer {
        border-bottom: 1px solid #e6e1d6 !important;
    }
    .vibe-dt .dataTables_wrapper .dataTables_info,
    .vibe-dt .dataTables_wrapper .dataTables_paginate {
        padding: 0.85rem 1rem;
        font-size: 0.75rem;
        color: #64748b;
    }
    .vibe-dt .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #e6e1d6 !important;
        border-radius: 0.5rem !important;
        padding: 0.25rem 0.65rem !important;
        margin-left: 0.25rem !important;
        background: #fff !important;
        color: #14283f !important;
        font-size: 0.75rem;
    }
    .vibe-dt .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #faf8f4 !important;
        color: #14283f !important;
        border-color: #d6cfc0 !important;
    }
    .vibe-dt .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .vibe-dt .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #14283f !important;
        color: #fff !important;
        border-color: #14283f !important;
        font-weight: 600;
    }
    .vibe-dt .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .vibe-dt .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        color: #94a3b8 !important;
        background: #fff !important;
        border-color: #e6e1d6 !important;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-xl font-bold text-[#14283f]">Daftar Siswa</h1>
        <p class="text-sm text-slate-500 mt-0.5">Diurutkan berdasarkan poin tertinggi secara default (dapat dicari & diurutkan).</p>
    </div>

    <div class="vibe-dt bg-white rounded-xl border border-[#e6e1d6] overflow-hidden">
        <div class="overflow-x-auto">
            <table id="students-table" class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th class="w-12">No</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Email</th>
                        <th>Poin</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
    $(function () {
        $('#students-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.students') }}',
            order: [[4, 'desc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-slate-500' },
                { data: 'name', name: 'name', className: 'font-semibold text-[#14283f]' },
                { data: 'class_name', name: 'class_name', className: 'text-slate-600' },
                { data: 'email', name: 'email', className: 'text-slate-500' },
                { data: 'points', name: 'points', className: 'font-semibold text-[#a46b27]' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right' }
            ],
            language: {
                processing: 'Memuat data...',
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ siswa',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ siswa',
                infoEmpty: 'Menampilkan 0 siswa',
                infoFiltered: '(difilter dari _MAX_ total siswa)',
                zeroRecords: 'Tidak ada siswa yang cocok.',
                emptyTable: 'Belum ada siswa terdaftar.',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
</script>
@endpush
