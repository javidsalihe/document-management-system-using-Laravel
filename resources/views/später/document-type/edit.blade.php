@extends('layouts.master')
@section('title')
    Dokumenttyp aktualisieren
@endsection
@section('header')
    <link href="{{ asset('template/src/assets/css/light/scrollspyNav.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('template/src/plugins/src/sweetalerts2/sweetalerts2.css') }}">
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div id="tableCustomBasic" class="col-lg-6 col-12 layout-spacing">
                <div class="statbox widget box box-shadow">
                    <div class="widget-header">
                        <div class="row">
                            <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                <h4>Dokumenttyp aktualisieren</h4>
                            </div>
                        </div>
                    </div>
                    <div class="widget-content widget-content-area">
                        <form method="post" action="{{ route('documentType.update',$documentType) }}" class="mt-6 space-y-6">
                            @csrf
                            @method('put')
                            <div class="form-group">
                                <label for="documentTypeName" class="form-custom-label">Dokumenttypname</label>
                                <input
                                    type="text"
                                    id="documentTypeName"
                                    name="document_type_name"
                                    class="form-control"
                                    placeholder="Geben Sie den Dokumenttyp ein"
                                    value="{{ $documentType->document_type_name }}"
                                    autofocus
                                    required
                                />
                            </div>

                            <div class="flex items-center gap-4">
                                <input type="submit" name="time" class="mt-4 mb-4 btn btn-primary">
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('template/src/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/src/sweetalerts2/custom-sweetalert.js') }}"></script>
@endsection

