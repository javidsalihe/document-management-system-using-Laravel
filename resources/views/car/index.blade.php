@extends("layouts.master")

@section("title")
    Liste der Autos
@endsection

@section("header")
    <!-- BEGIN PAGE LEVEL STYLES -->
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/src/table/datatable/datatables.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/light/table/datatable/dt-global_style.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/light/table/datatable/custom_dt_miscellaneous.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/dark/table/datatable/dt-global_style.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/dark/table/datatable/custom_dt_miscellaneous.css") }}">
    <!-- END PAGE LEVEL STYLES -->
@endsection

@section("content")
    <div class="row">

        <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
            <div class="statbox widget box box-shadow">
                <div class="widget-content widget-content-area">
                    <table id="html5-extension" class="table dt-table-hover" style="width:100%">
                        <thead>
                        <tr>
                            <th>Nr.</th>
                            <th>Autotyp</th>
                            <th>Marke</th>
                            <th>Preis</th>
                            <th>Erstzulassung</th>
                            <th>Kilometerstand</th>
                            <th>Farbe</th>
                            <th>Bild</th>
                            <th>Aktionen</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>1</td>
                            <td>BMW</td>
                            <td>BMW X5</td>
                            <td>€50,000</td>
                            <td>2020/03/15</td>
                            <td>35,000 km</td>
                            <td>Schwarz</td>
                            <td>
                                <div class="d-flex">
                                    <div class="usr-img-frame mr-2 rounded-circle">
                                        <img alt="avatar" class="img-fluid rounded-circle" src="../src/assets/img/bmw-x5.jpg">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-dark btn-sm">Details</button>
                                    <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference15" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuReference15">
                                        <a class="dropdown-item" href="#">zeigen</a>
                                        <a class="dropdown-item" href="#">herunterladen</a>
                                        <a class="dropdown-item" href="#">bearbeiten</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Audi</td>
                            <td>Audi Q7</td>
                            <td>€45,000</td>
                            <td>2019/07/10</td>
                            <td>50,000 km</td>
                            <td>Weiß</td>
                            <td>
                                <div class="d-flex">
                                    <div class="usr-img-frame mr-2 rounded-circle">
                                        <img alt="avatar" class="img-fluid rounded-circle" src="../src/assets/img/audi-q7.jpg">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-dark btn-sm">Details</button>
                                    <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference16" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuReference16">
                                        <a class="dropdown-item" href="#">Aktion 1</a>
                                        <a class="dropdown-item" href="#">Aktion 2</a>
                                        <a class="dropdown-item" href="#">Aktion 3</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">Getrennte Aktion</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Mercedes</td>
                            <td>Mercedes E-Class</td>
                            <td>€60,000</td>
                            <td>2021/01/20</td>
                            <td>20,000 km</td>
                            <td>Silber</td>
                            <td>
                                <div class="d-flex">
                                    <div class="usr-img-frame mr-2 rounded-circle">
                                        <img alt="avatar" class="img-fluid rounded-circle" src="../src/assets/img/mercedes-e-class.jpg">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-dark btn-sm">Details</button>
                                    <button type="button" class="btn btn-dark btn-sm dropdown-toggle dropdown-toggle-split" id="dropdownMenuReference17" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-reference="parent">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuReference17">
                                        <a class="dropdown-item" href="#">Aktion 1</a>
                                        <a class="dropdown-item" href="#">Aktion 2</a>
                                        <a class="dropdown-item" href="#">Aktion 3</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">Getrennte Aktion</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{ asset("template/src/plugins/src/table/datatable/datatables.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/dataTables.buttons.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/jszip.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/buttons.html5.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/button-ext/buttons.print.min.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/table/datatable/custom_miscellaneous.js") }}"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
@endsection
