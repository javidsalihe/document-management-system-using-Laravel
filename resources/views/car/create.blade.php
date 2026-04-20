@extends("layouts.master")

@section("title")
    Register New Car
@endsection

<style>
    .form-custom-label {
        font-weight: bold !important;
        font-size: 15px !important;
    }

    textarea {
        resize: none!important;
    }

</style>

@section("content")
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-lg-6 col-md-10 col-12">
            <div class="statbox widget box box-shadow">
                <div class="widget-header">
                    <div class="row">
                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                            <h4 class="form-custom-label">Neues Auto registrieren</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form>

                        <!-- Car Type -->
                        <div class="form-group mb-4">
                            <label for="car-type" class="form-custom-label">Autotyp</label>
                            <select class="form-select" id="car-type" autofocus>
                                <option>-- Autotyp auswählen --</option>
                                <option>BENZ</option>
                                <option>BMW</option>
                                <option>VW</option>
                                <option>Neuen Autotyp hinzufügen</option>
                            </select>
                        </div>

                        <!-- Vehicle Specifications -->
                        <div class="form-group mb-4">
                            <label for="vehicle-specifications" class="form-custom-label">Fahrzeugspezifikationen</label>
                            <textarea id="vehicle-specifications" class="form-control" rows="4" placeholder="Geben Sie die Fahrzeugspezifikationen hier ein..."></textarea>
                        </div>

                        <!-- Vehicle Price -->
                        <div class="form-group mb-4">
                            <label for="vehicle-price" class="form-custom-label">Fahrzeugpreis</label>
                            <input type="text" id="vehicle-price" class="form-control" placeholder="Preis eingeben">
                        </div>

                        <!-- Purchase Date -->
                        <div class="form-group mb-4">
                            <label for="buy-date" class="form-custom-label">Kaufdatum</label>
                            <input type="text" id="buy-date" class="form-control" placeholder="2025-02-28">
                        </div>

                        <!-- Buyer Name -->
                        <div class="form-group mb-4">
                            <label for="buyer-name" class="form-custom-label">Käufer (Name)</label>
                            <input type="text" id="buyer-name" class="form-control" placeholder="Geben Sie den Namen des Käufers ein">
                        </div>

                        <!-- Seller Information -->
                        <div class="form-group mb-4">
                            <label for="seller-name-address-phone" class="form-custom-label">Verkäufer (Name / Adresse / Telefonnummer)</label>
                            <input type="text" id="seller-name-address-phone" class="form-control" placeholder="Geben Sie den Namen, die Adresse und die Telefonnummer des Verkäufers ein">
                        </div>

                        <!-- Country -->
                        <div class="form-group mb-4">
                            <label for="country" class="form-custom-label">Land</label>
                            <select class="form-select" id="country">
                                <option>-- Land auswählen --</option>
                                <option>Deutschland</option>
                                <option>Frankreich</option>
                                <option>USA</option>
                                <option>Neues Land hinzufügen</option>
                            </select>
                        </div>

                        <!-- City -->
                        <div class="form-group mb-4">
                            <label for="city" class="form-custom-label">Stadt</label>
                            <select class="form-select" id="city">
                                <option>-- Stadt auswählen --</option>
                                <option>Berlin</option>
                                <option>München</option>
                                <option>Hamburg</option>
                                <option>Neue Stadt hinzufügen</option>
                            </select>
                        </div>

                        <!-- Region -->
                        <div class="form-group mb-4">
                            <label for="region" class="form-custom-label">Region</label>
                            <select class="form-select" id="region">
                                <option>-- Region auswählen --</option>
                                <option>Spandau</option>
                                <option>Charlottenburg</option>
                                <option>Mitte</option>
                                <option>Neue Region hinzufügen</option>
                            </select>
                        </div>

                        <!-- Additional Vehicle Costs -->
                        <div class="form-group mb-4">
                            <label for="additional-vehicle-costs" class="form-custom-label">Zusätzliche Fahrzeugkosten</label>
                            <input type="text" id="additional-vehicle-costs" class="form-control" placeholder="Geben Sie zusätzliche Kosten ein">
                        </div>

                        <!-- Vehicle Images -->
                        <div class="form-group mb-4">
                            <label for="vehicle-images" class="form-custom-label">Fahrzeugbilder</label>
                            <input type="file" id="vehicle-images" class="form-control" accept="image/*">
                        </div>

                        <!-- Vehicle Documents -->
                        <div class="form-group mb-4">
                            <label for="vehicle-documents" class="form-custom-label">Fahrzeugdokumente</label>
                            <input type="file" id="vehicle-documents" class="form-control" accept=".pdf, .doc, .jpg, .png">
                        </div>

                        <!-- Vehicle Status -->
                        <div class="form-group mb-4">
                            <label for="vehicle-status" class="form-custom-label">Fahrzeugstatus</label>
                            <select class="form-select" id="vehicle-status">
                                <option>-- Fahrzeugstatus auswählen --</option>
                                <option>In Deutschland</option>
                                <option>In Polen</option>
                                <option>In Afghanistan</option>
                                <option>Verkauft</option>
                                <option>Neuen Status hinzufügen</option>
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-group mb-4">
                            <button type="submit" class="btn btn-primary">Absenden</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
