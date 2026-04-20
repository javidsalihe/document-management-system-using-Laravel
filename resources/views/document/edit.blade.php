@extends("layouts.master")
@section("title")
    Dokument bearbeiten
@endsection
@section('header')
    <link rel="stylesheet" href="{{ asset('template/src/plugins/src/sweetalerts2/sweetalerts2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/src/tomSelect/tom-select.default.min.css") }}">
    <link rel="stylesheet" type="text/css" href="{{ asset("template/src/plugins/css/light/tomSelect/custom-tomSelect.css") }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
@endsection
@section("content")

    <div class="container d-flex justify-content-center">
        <div class="col-lg-6 col-md-10 col-12">
            <div class="statbox widget box box-shadow">
                <div class="widget-header">
                    <div class="row">
                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                            <h4 class="form-custom-label">Dokument bearbeiten</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form action="{{ route("document.update", $document) }}" method="POST" enctype="multipart/form-data" >
                        @csrf
                        @method('PUT')

                        {{-- document name --}}
                        <div class="form-group mb-4">
                            <label for="document_name" class="form-custom-label">DokumentName</label>
                            <input type="text" id="document_name" name="document_name"  value="{{ $document->document_name }}" class="form-control" placeholder="Wählen Sie das documentname aus"  autofocus>
                        </div>
                        {{-- end document name --}}


                        {{-- folder name --}}
                        <div class="form-group mb-4">
                            <label for="document_folder_id" class="form-custom-label">Ordnername</label>
                            <select id="document_folder_id" name="document_folder_id" >
                                <option value="">Wählen Sie eine Ordnername</option>
                                <option value="add_new_folder" >Neus hinzufügen</option>
                                @foreach($folders as $folder)
                                    <option value="{{ $folder->id }}"
                                            @if($folder->id == $document->document_folder_id) selected @endif>
                                        {{ $folder->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-4 new-folder">
                            <label for="name" class="form-custom-label">neuer Ordnername</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="neuen Ordnername hinzufügen" />
                        </div>
                        {{-- end folder name --}}



                        {{-- document type --}}
                        <div class="form-group mb-4">
                            <label for="document_type_id" class="form-custom-label">Dokumenttype</label>
                            <select id="document_type_id" name="document_type_id">
                                <option value="">Wählen Sie DokumentType aus...</option>
                                <option value="add_new_type">Neus Dokumenttype</option>
                                @foreach($document_types as $type)
                                    <option value="{{ $type->id }}"
                                            @if($type->id == $document->document_type_id) selected @endif>
                                        {{ $type->document_type_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-4 new-type">
                            <label for="document_type_name" class="form-custom-label">neuer Dokumenttype</label>
                            <input type="text" name="document_type_name" id="document_type_name" class="form-control" placeholder="neuen Dokumenttype hinzufügen" />
                        </div>
                        {{-- end document type --}}


                        {{-- document date --}}
                        <div class="form-group mb-4">
                            <label for="document_date" class="form-custom-label">Dokumentdatum</label>
                            <input type="text" id="document_date" name="document_date" value="{{ $document->document_date }}" class="form-control" placeholder="Wählen Sie das Dokumentdatum aus" required >
                        </div>
                        {{-- end document date --}}


                        {{-- document sender --}}
                        <div class="form-group mb-4">
                            <label for="document_sender_id" class="form-custom-label">Absender</label>
                            <select id="document_sender_id" name="document_sender_id" required>
                                <option value="">Wählen Sie den Absender aus...</option>
                                <option value="add_new_sender" >Neus hinzufügen</option>
                                @foreach($document_sender as $sender)
                                    <option value="{{ $sender->id }}"
                                            @if($sender->id == $document->document_sender_id) selected @endif>
                                        {{ $sender->document_sender_name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="form-group mb-4 new-sender">
                            <label for="document_sender_name" class="form-custom-label">neuer Absender</label>
                            <input type="text" name="document_sender_name" id="document_sender_name" class="form-control" placeholder="neuen Absender hinzufügen" />
                        </div>
                        <div class="form-group mb-4 new-sender">
                            <label for="document_sender_address" class="form-custom-label">Absenderadresse</label>
                            <input type="text" name="document_sender_address" id="document_sender_address" class="form-control" placeholder="neue Absenderadresse hinzufügen, wenn möglich" />
                        </div>
                        {{-- end document sender --}}

                        {{-- document recipient --}}
                        <div class="form-group mb-4">
                            <label for="document_recipient_id" class="form-custom-label">Empfänger</label>
                            <select id="document_recipient_id" name="document_recipient_id" required>
                                <option value="">Wählen Sie Empfänger aus...</option>
                                <option value="add_new_recipient">Neus hinzufügen</option>
                                @foreach($document_recipient as $recipient)
                                    <option value="{{ $recipient->id }}"
                                            @if($recipient->id == $document->document_recipient_id) selected @endif>
                                        {{ $recipient->document_recipient_name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="form-group mb-4 new-recipient">
                            <label for="document_recipient_name" class="form-custom-label">neuer Empfänger</label>
                            <input type="text" name="document_recipient_name" id="document_recipient_name" class="form-control" placeholder="neuen Empfänger hinzufügen" />
                        </div>
                        <div class="form-group mb-4 new-recipient">
                            <label for="document_recipient_code_number" class="form-custom-label">Empfänger code</label>
                            <input type="text" name="document_recipient_code_number" id="document_recipient_code_number" class="form-control" placeholder="neue Empfängeradresse hinzufügen, wenn möglich" />
                        </div>
                        {{-- end document recipient --}}


                        {{-- document status --}}
                        <div class="form-group mb-4">
                            <label for="document_status_id" class="form-custom-label">Dokumentstatus</label>
                            <select id="document_status_id" name="document_status_id" required>
                                <option value="">Wählen Sie Dokumentstatus aus...</option>
                                <option value="add_new_status">Neus Dokumentstatus</option>
                                @foreach($document_status as $status)
                                    <option value="{{ $status->id }}"
                                            @if($status->id == $document->document_status_id) selected @endif>
                                        {{ $status->document_status_name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="form-group mb-4 new-status">
                            <label for="document_status_name" class="form-custom-label">neuer Documentstatus</label>
                            <input type="text" name="document_status_name" id="document_status_name" class="form-control" placeholder="neuen Documentstatus hinzufügen" />
                        </div>
                        {{-- end document status --}}

                        {{-- document proirity --}}
                        <div class="form-group mb-4">
                            <label for="document_priority_id" class="form-custom-label">Dokumentpriorität</label>
                            <select id="document_priority_id" name="document_priority_id">
                                <option value="">Wählen Sie Dokumentpriorität aus...</option>
                                <option value="add_new_priority">Neus Dokumentpriorität</option>
                                @foreach($document_priority as $priority)
                                    <option value="{{ $priority->id }}"
                                            @if($priority->id == $document->document_priority_id) selected @endif>
                                        {{ $priority->document_priority_name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="form-group mb-4 new-priority">
                            <label for="document_priority_name" class="form-custom-label">neuer Dokumentpriorität</label>
                            <input type="text" name="document_priority_name" id="document_priority_name" class="form-control" placeholder="neuen Dokumentpriorität hinzufügen" />
                        </div>
                        {{-- end document proirity --}}

                        {{-- document purpose --}}
                        <div class="form-group mb-4">
                            <label for="document_purpose" class="form-custom-label">Kurze Dokumentdetails</label>
                            <textarea name="document_purpose"  class="form-control" id="document_purpose" rows="3" required style="resize: none;" >{{ $document->document_purpose }}</textarea>
                        </div>
                        {{-- end document purpose --}}

                        {{-- document file --}}
                        <div class="form-group mb-4 mt-3">
                            <label for="document_file" class="form-custom-label">Dokumentdatei</label>

                            <!-- Show existing file if available -->
                            @if ($document->document_file)
                                <div class="mb-2">
                                    <a href="{{ route('document.view', ['filename' => $document->document_file]) }}"
                                       target="_blank" class="btn btn-info btn-sm">
                                        📂 Vorschau (Preview)
                                    </a>
                                </div>
                            @endif

                            <!-- File input for upload -->
                            <input type="file" name="document_file" class="form-control-file" id="document_file">
                            <!-- Show a note to the user -->
                            <small class="form-text text-muted">
                                * Falls Sie keine neue Datei hochladen, bleibt die alte Datei erhalten.
                            </small>
                        </div>

                        {{-- end document file --}}

                        <input type="submit" name="time" class="mt-4 mb-4 btn btn-primary">
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('template/src/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
    <script src="{{ asset("template/src/plugins/src/tomSelect/tom-select.base.js") }}"></script>
    <script src="{{ asset("template/src/plugins/src/tomSelect/custom-tom-select.js") }}"></script>
    <script>
        new TomSelect("#document_sender_id",{
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
        new TomSelect("#document_recipient_id",{
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
        new TomSelect("#document_status_id",{
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });
        new TomSelect("#document_priority_id",{
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });

        new TomSelect("#document_folder_id",{
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });

        new TomSelect("#document_type_id",{
            create: true,
            sortField: {
                field: "text",
                direction: "asc"
            }
        });

        document.addEventListener("DOMContentLoaded", function () {
            const selectElement = document.getElementById("document_folder_id");
            const newSenderFields = document.querySelectorAll(".new-folder");
            const nameField = document.getElementById("name");
            newSenderFields.forEach(div => {
                div.style.display = "none";
                div.style.border = "2px solid red";
                div.style.padding = "10px";
            });
            selectElement.addEventListener("change", function () {
                if (this.value === "add_new_folder") {
                    newSenderFields.forEach(div => div.style.display = "block");
                    nameField.setAttribute("required", "true");
                } else {
                    newSenderFields.forEach(div => div.style.display = "none");
                    nameField.removeAttribute("required");
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const selectElement = document.getElementById("document_type_id");
            const newSenderFields = document.querySelectorAll(".new-type");
            const nameField = document.getElementById("document_type_name");
            newSenderFields.forEach(div => {
                div.style.display = "none";
                div.style.border = "2px solid red";
                div.style.padding = "10px";
            });
            selectElement.addEventListener("change", function () {
                if (this.value === "add_new_type") {
                    newSenderFields.forEach(div => div.style.display = "block");
                    nameField.setAttribute("required", "true");
                } else {
                    newSenderFields.forEach(div => div.style.display = "none");
                    nameField.removeAttribute("required");
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const selectElement = document.getElementById("document_sender_id");
            const newSenderFields = document.querySelectorAll(".new-sender");
            const nameField = document.getElementById("document_sender_name");
            newSenderFields.forEach(div => {
                div.style.display = "none";
                div.style.border = "2px solid red";
                div.style.padding = "10px";
            });
            selectElement.addEventListener("change", function () {
                if (this.value === "add_new_sender") {
                    newSenderFields.forEach(div => div.style.display = "block");
                    nameField.setAttribute("required", "true");
                } else {
                    newSenderFields.forEach(div => div.style.display = "none");
                    nameField.removeAttribute("required");
                }
            });
        });
        document.addEventListener("DOMContentLoaded", function () {
            const selectRecipientElement = document.getElementById("document_recipient_id");
            const newRecipientFields = document.querySelectorAll(".new-recipient");
            const recipientNameField = document.getElementById("document_recipient_name");
            newRecipientFields.forEach(div => {
                div.style.display = "none";
                div.style.border = "2px solid red";
                div.style.padding = "10px";
            });
            selectRecipientElement.addEventListener("change", function () {
                if (this.value === "add_new_recipient") {
                    newRecipientFields.forEach(div => div.style.display = "block");
                    recipientNameField.setAttribute("required", "true");
                } else {
                    newRecipientFields.forEach(div => div.style.display = "none");
                    recipientNameField.removeAttribute("required");
                }
            });
        });
        document.addEventListener("DOMContentLoaded", function () {
            const selectStatusElement = document.getElementById("document_status_id");
            const newStatusFields = document.querySelectorAll(".new-status");
            const statusNameField = document.getElementById("document_status_name");
            newStatusFields.forEach(div => {
                div.style.display = "none";
                div.style.border = "2px solid red";
                div.style.padding = "10px";
            });
            selectStatusElement.addEventListener("change", function () {
                if (this.value === "add_new_status") {
                    newStatusFields.forEach(div => div.style.display = "block");
                    statusNameField.setAttribute("required", "true");
                } else {
                    newStatusFields.forEach(div => div.style.display = "none");
                    statusNameField.removeAttribute("required");
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function () {
            const selectPriorityElement = document.getElementById("document_priority_id");
            const newPriorityFields = document.querySelectorAll(".new-priority");
            const priorityNameField = document.getElementById("document_priority_name");
            newPriorityFields.forEach(div => {
                div.style.display = "none";
                div.style.border = "2px solid red";
                div.style.padding = "10px";
            });
            selectPriorityElement.addEventListener("change", function () {
                if (this.value === "add_new_priority") {
                    newPriorityFields.forEach(div => div.style.display = "block");
                    priorityNameField.setAttribute("required", "true");
                } else {
                    newPriorityFields.forEach(div => div.style.display = "none");
                    priorityNameField.removeAttribute("required");
                }
            });
        });

        flatpickr(document.getElementById("document_date"), {
            dateFormat: "d.m.Y",
            locale: "de"
            //defaultDate: new Date(), if want to default
        });

    </script>
@endsection
