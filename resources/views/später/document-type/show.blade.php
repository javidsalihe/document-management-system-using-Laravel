@extends('layouts.master')
@section('title')
    Documenttype
@endsection
@section('header')
    <link href="{{ asset('template/src/assets/css/light/scrollspyNav.css') }}" rel="stylesheet" type="text/css" />

@endsection
@section('content')
    <div class="container">
        <div class="row">
                <div id="tableCustomBasic" class="col-lg-6 col-12 layout-spacing">
                                <div class="statbox widget box box-shadow">
                                    <div class="widget-header">
                                        <div class="row">
                                            <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                                <h4>Dokumenttyp</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="widget-content widget-content-area">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <tbody>
                                                <tr>
                                                    <td>Document type name</td>
                                                    <td class="text-center">{{ $documentType->document_type_name }}</td>
                                                </tr>
                                                <tr>
                                                    <td>Aktion</td>
                                                    <td class="text-center">
                                                        <div class="action-btns">
                                                            <a href="{{ route('documentType.index') }}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="List">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-list">
                                                                    <line x1="3" y1="6" x2="21" y2="6"></line>
                                                                    <line x1="3" y1="12" x2="21" y2="12"></line>
                                                                    <line x1="3" y1="18" x2="21" y2="18"></line>
                                                                </svg>
                                                            </a>
                                                            <a href="{{ route('documentType.edit',$documentType) }}" class="action-btn btn-edit bs-tooltip me-2" data-toggle="tooltip" data-placement="top" title="Edit">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path></svg>
                                                            </a>
                                                            <form action="{{ route('documentType.destroy', $documentType) }}" method="POST" class="d-inline">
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
                                                        </div>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
    </script>
@endsection
