@extends("layouts.master")
@section("title")
    Liste der Dokumente
@endsection
@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/src/table/datatable/datatables.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/light/table/datatable/dt-global_style.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/light/table/datatable/custom_dt_miscellaneous.css") }}">

    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/light/table/datatable/dt-global_style.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/light/table/datatable/custom_dt_custom.css") }}">

    <style>
         .wrap-text {
             white-space: normal !important;
             max-width: 400px !important;
             min-width: 400px;
             display: table-cell;
         }

     </style>
@endsection
@section("content")

    <div class="container d-flex justify-content-center">
        <div class="col-lg-12 col-md-10 col-12">
            <div class="statbox widget box box-shadow">
                <div class="widget-header">
                    <div class="row">
                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                            <h4 class="form-custom-label">Liste der Dokumente</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <table id="individual-col-search" class="table dt-table-hover table-striped">
                        <thead>
                        <tr>
                            <th class="text-center">#</th>
                        {{--    <th>Name</th>--}}
                            <th>Purpose</th>
                            <th>Ordnename</th>
                            <th>Datum</th>
                            <th>Empfänger</th>
                            <th>Absender</th>
                            <th>Priorität</th>
                            <th>Status</th>
                            <th class="text-center dt-no-sorting">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($documents as $doc)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                               {{-- <td>{{ $doc->document_name ?? 'Keine Name' }}</td>--}}
                                <td class="wrap-text">{{ $doc->document_purpose }}</td>
                                <td >{{ $doc->Folder->name }}</td>
                                <td>{{ $doc->document_date }}</td>
                                <td>{{ $doc->documentRecipient->document_recipient_name ?? 'Kein Empfänger' }}</td>
                                <td>{{ $doc->documentSender->document_sender_name ?? 'Kein Absender' }}</td>
                                <td>{{ $doc->documentPriorities->document_priority_name ?? 'Keine Priorität' }}</td>
                                <td class="text-center">
                                <span class="shadow-none badge
                                    {{ $doc->documentStatus->document_status_name == 'überarbeitung' ? 'badge-light-danger' : 'badge-success' }}">
                                    {{ $doc->documentStatus->document_status_name ?? 'Kein Status' }}
                                </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-dark btn-sm">offen</button>
                                        <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuReference3">
                                            <a class="dropdown-item" href="{{ route('document.edit', $doc->id) }}">Bearbeiten</a>

                                            <a class="dropdown-item" target="_blank" href="{{ route('document.view', ['filename' => $doc->document_file]) }}">
                                                Anzeigen
                                            </a>
                                            <a class="dropdown-item" href="{{ route('document.download', ['filename' => $doc->document_file]) }}">
                                                Herunterladen
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <th class="text-center invisible">#</th>
                           {{-- <th>Name</th>--}}
                            <th>Purpose</th>
                            <th>Ordnename</th>
                            <th>Datum</th>
                            <th>Empfänger</th>
                            <th>Absender</th>
                            <th>Priorität</th>
                            <th>Status</th>
                            <th class="invisible"></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('script')
    <script src="{{ asset("template/src/plugins/src/table/datatable/datatables.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/dataTables.buttons.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/jszip.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/buttons.html5.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/buttons.print.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/custom_miscellaneous.js") }}"></script>
@endsection
