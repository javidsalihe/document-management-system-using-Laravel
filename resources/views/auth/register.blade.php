@extends('layouts.master')
@section('title')
    register neues benuzer
@endsection
@section('header')
            <link rel="stylesheet" href="{{ asset("template/src/plugins/src/filepond/filepond.min.css") }}">
            <link rel="stylesheet" href="{{ asset("template/src/plugins/src/filepond/FilePondPluginImagePreview.min.css") }}">
            <link href="{{ asset("template/src/plugins/src/notification/snackbar/snackbar.min.css") }}" rel="stylesheet" type="text/css" />
            <link rel="stylesheet" href="{{ asset("template/src/plugins/src/sweetalerts2/sweetalerts2.css") }}">
            <link href="{{ asset("template/src/plugins/css/light/filepond/custom-filepond.css") }}" rel="stylesheet" type="text/css" />
            <link href="{{ asset("template/src/assets/css/light/components/tabs.css") }}" rel="stylesheet" type="text/css">
            <link rel="stylesheet" type="text/css" href="{{ asset("template/src/assets/css/light/elements/alert.css") }}">
            <link href="{{ asset("template/src/plugins/css/light/sweetalerts2/custom-sweetalert.css") }}" rel="stylesheet" type="text/css" />
            <link href="{{ asset("template/src/plugins/css/light/notification/snackbar/custom-snackbar.css") }}" rel="stylesheet" type="text/css" />
            <link rel="stylesheet" type="text/css" href="{{ asset("template/src/assets/css/light/forms/switches.css") }}">
            <link href="{{ asset("template/src/assets/css/light/components/list-group.css") }}" rel="stylesheet" type="text/css">
            <link href="{{ asset("template/src/assets/css/light/users/account-setting.css") }}" rel="stylesheet" type="text/css" />

@endsection
@section('content')
                <div class="tab-content" id="animateLineContent-4">
                    <div class="tab-pane fade show active" id="animated-underline-home" role="tabpanel" aria-labelledby="animated-underline-home-tab">
                        <div class="row">


                            @if ($errors->any())
                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Fehler!',
                                            html: `
                    <ul>
                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                        @endforeach
                                            </ul>
`,
                                            confirmButtonColor: '#d33',
                                        });
                                    });
                                </script>
                            @endif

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


                            <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                                <form action="{{ route('register') }}" method="POST"  class="section general-info"  enctype="multipart/form-data" >
                                    @csrf
                                    <div class="info">
                                        <h6 class="">General Information</h6>

                                        <div class="row">
                                            <div class="col-lg-11 mx-auto">
                                                <div class="row">
                                                    <div class="col-xl-2 col-lg-12 col-md-4">
                                                        <div class="profile-image  mt-4 pe-md-4">
                                                            <div class="img-uploader-content">
                                                                <input type="file" class="" name="photo"  />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                                        <div class="form">
                                                            <div class="row">
                                                                  {{--name field --}}
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="name">Name</label>
                                                                        <input type="text" name="name" class="form-control mb-3" id="name" placeholder="Geben Sie den Namen ein!" autofocus required>
                                                                    </div>
                                                                    @error('name')
                                                                    <div class="mt-2 text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                    @enderror
                                                                </div>
                                                                {{--email field --}}
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="email">E-mail</label>
                                                                        <input type="email" name="email" class="form-control mb-3" id="email" placeholder="Geben Sie den Email ein" required >
                                                                    </div>
                                                                    @error('email')
                                                                    <div class="mt-2 text-danger">
                                                                        {{ $message }}
                                                                    </div>
                                                                    @enderror
                                                                </div>
                                                                {{--phone field --}}
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="phone_number">Telefon Nummer</label>
                                                                        <input type="text" name="phone_number" class="form-control mb-3" id="phone_number" placeholder="geben sie den Telefon Nummer ein!" >
                                                                    </div>
                                                                </div>
                                                                {{--position field --}}
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="position">Position</label>
                                                                        <input type="text" name="position" class="form-control mb-3" id="position"  placeholder="position eingeben!" >
                                                                    </div>
                                                                </div>
                                                                {{--address field --}}
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="address">Adresse</label>
                                                                        <input type="text" name="address" class="form-control mb-3" id="address" placeholder="Adresse eingeben!" >
                                                                    </div>
                                                                </div>
                                                                {{--address field --}}
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="role">Role</label>
                                                                        <select name="role" id="role" class="form-control"  required >
                                                                            <option value="">select the role</option>
                                                                            @foreach($roles as $role)
                                                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-12 mt-1">
                                                                    <div class="form-group text-end">
                                                                        <input type="submit"  class="mt-4 mb-4 btn btn-primary">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
 @endsection
@section('script')

            <script src="{{ asset("template/src/plugins/src/filepond/filepond.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/filepond/FilePondPluginFileValidateType.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/filepond/FilePondPluginImageExifOrientation.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/filepond/FilePondPluginImagePreview.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/filepond/FilePondPluginImageCrop.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/filepond/FilePondPluginImageResize.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/filepond/FilePondPluginImageTransform.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/filepond/filepondPluginFileValidateSize.min.js") }}"></script>
            <script src="{{ asset("template/src/plugins/src/notification/snackbar/snackbar.min.js") }}"></script>
            <script src="{{ asset("template/src/assets/js/users/account-settings.js") }}"></script>
            <script src="{{ asset('template/src/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>

@endsection
