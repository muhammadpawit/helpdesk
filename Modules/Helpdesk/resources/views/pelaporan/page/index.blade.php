@extends('layouts.master')
@section('content')
@include('helpdesk::pelaporan.partials.modal')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0 flex-grow-1">{{ $title ?? 'Daftar Module' }}</h5>
                @include('helpdesk::pelaporan.partials.buttons')
            </div>
            <div class="card-body">
                <table id="module-table" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Tiket</th>
                            <th>Judul Masalah</th>
                            <th>Kategori</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
@include('layouts.partials.select2')
@include('helpdesk::pelaporan.partials.js')
@endsection