@extends('layouts.master')
@section('content')
    <div class="row">
                        <div class="col-xl-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Jumlah Pegawai</h4>
                                </div><!-- end card header -->

                                <div class="card-body">
                                    <div id="myChart" style="height: 350px;"></div>
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div>
                        <!-- end col -->
                    </div>
@endsection
@section('scripts')
    @include('layouts.partials.loader')
    @include('layouts.partials.apexchart')
    
@endsection