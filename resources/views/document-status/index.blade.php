@extends('layouts.master')

@section('title')
    Dokumentenstatusliste
@endsection

@section('header')
    <link href="{{ asset('template/src/assets/css/light/scrollspyNav.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('template/src/plugins/src/sweetalerts2/sweetalerts2.css') }}">
    <link href="{{ asset("template/src/plugins/src/animate/animate.css") }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset("template/src/assets/css/light/components/carousel.css") }}" rel="stylesheet" type="text/css">
    <link href="{{ asset("template/src/assets/css/light/components/modal.css") }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div id="tableCustomBasic" class="col-lg-12 col-12 layout-spacing">
                <div class="statbox widget box box-shadow">
                    <div class="widget-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4>Dokumentenstatusliste</h4>
                            </div>
                            <div>
                                <!-- Button trigger modal for creating new -->
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus">
                                        <path d="M12 5v14M5 12h14"/>
                                    </svg>
                                    Neu erstellen
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="widget-content widget-content-area">
                        @if (session('success'))
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Erfolg!',
                                        text: '{{ session('success') }}',
                                        confirmButtonColor: '#3085d6',
                                    });
                                });
                            </script>
                        @endif

                        @if (session('storeMessage'))
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Erfolg!',
                                        text: '{{ session('storeMessage') }}',
                                        confirmButtonColor: '#3085d6',
                                    });
                                });
                            </script>
                        @endif

                        @if (session('updateMessage'))
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Erfolg!',
                                        text: '{{ session('updateMessage') }}',
                                        confirmButtonColor: '#3085d6',
                                    });
                                });
                            </script>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th scope="col">NO</th>
                                    <th scope="col">Dokumentenstatusname</th>
                                    <th class="text-center" scope="col">Aktion</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($documentStatus as $status)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $status->document_status_name }}</td>
                                        <td class="text-center">
                                            <div class="action-btns">
                                                <!-- View Button -->
                                                <a href="javascript:void(0);" class="action-btn btn-view bs-tooltip me-2" data-bs-toggle="modal" data-bs-target="#showModal" data-id="{{ $status->id }}" data-name="{{ $status->document_status_name }}" title="View">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-eye">
                                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                        <circle cx="12" cy="12" r="3"></circle>
                                                    </svg>
                                                </a>

                                                <!-- Edit Button -->
                                                <a href="javascript:void(0);" class="action-btn btn-edit bs-tooltip me-2" data-bs-toggle="modal" data-bs-target="#editModal" data-id="{{ $status->id }}" data-name="{{ $status->document_status_name }}" title="Edit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2">
                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                                    </svg>
                                                </a>

                                                <!-- Delete Button -->
                                                    <form action="{{ route('documentStatus.destroy', $status) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn btn-delete bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="Delete" style="border: none; background: none; padding: 0; cursor: pointer;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2">
                                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                                                <line x1="14" y1="11" x2="14" y2="17"></line>
                                                            </svg>
                                                        </button>
                                                    </form>

                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Neuen Dokumentenstatus erstellen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('documentStatus.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="document_status_name">Dokumentenstatusname</label>
                            <input type="text" id="document_status_name" name="document_status_name" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                            <button type="submit" class="btn btn-primary">Speichern</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Dokumentenstatus bearbeiten</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('documentStatus.update', 'id') }}" id="editForm">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="edit_document_status_name">Dokumentenstatusname</label>
                            <input type="text" id="edit_document_status_name" name="document_status_name" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                            <button type="submit" class="btn btn-primary">Speichern</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Show Modal -->
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="showModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="showModalLabel">Dokumentenstatus anzeigen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="show_document_status_name">Dokumentenstatusname</label>
                        <input type="text" id="show_document_status_name" class="form-control" readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Schließen</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('template/src/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
    <script src="{{ asset('template/src/plugins/src/sweetalerts2/custom-sweetalert.js') }}"></script>
    <script>
        document.querySelectorAll('.btn-delete').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                Swal.fire({
                    title: 'Sind Sie sicher?',
                    text: "Dies lässt sich nicht rückgängig machen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ja, löschen!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        button.closest('form').submit(); // Submit the form after confirming
                    }
                });
            });
        });
    </script>
    <script>
        // Set data for Edit Modal
        document.querySelectorAll('.btn-edit').forEach(function(button) {
            button.addEventListener('click', function() {
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                const form = document.getElementById('editForm');

                // Set form action to correct route
                form.action = `/documentStatus/${id}`;
                document.getElementById('edit_document_status_name').value = name;
            });
        });

        // Set data for Show Modal
        document.querySelectorAll('.btn-view').forEach(function(button) {
            button.addEventListener('click', function() {
                const name = button.getAttribute('data-name');
                document.getElementById('show_document_status_name').value = name;
            });
        });
    </script>

@endsection
