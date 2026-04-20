@extends("layouts.master")

@section("title")
    Register New Transaction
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
                            <h4 class="form-custom-label">Neue Transaktion Registrieren</h4>
                        </div>
                    </div>
                </div>
                <div class="widget-content widget-content-area">
                    <form>

                        <div class="form-group mb-4">
                            <label for="currency-type" class="form-custom-label">Währungstyp</label>
                            <select class="form-select" id="currency-type" name="currency_type">
                                <option value="USD">Dollar</option>
                                <option value="EUR">Euro</option>
                                <option value="GBP">Pfund</option>
                                <option value="other">Andere Währung</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="amount" class="form-custom-label">Betrag</label>
                            <input type="number" id="amount" class="form-control" name="amount" placeholder="Geben Sie den Betrag ein" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="commission" class="form-custom-label">Kommission</label>
                            <input type="number" id="commission" class="form-control" name="commission" placeholder="Geben Sie die Kommission ein" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="payment-date" class="form-custom-label">Zahlungsdatum</label>
                            <input type="date" id="payment-date" class="form-control" name="payment_date" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="payment-status" class="form-custom-label">Zahlungsstatus</label>
                            <select class="form-select" id="payment-status" name="payment_status">
                                <option value="delivered">Empfänger hat erhalten</option>
                                <option value="sent-to-responsible">Geld an Verantwortlichen übergeben</option>
                                <option value="loan">Kredit</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="sender-name" class="form-custom-label">Absender (Name)</label>
                            <input type="text" id="sender-name" class="form-control" name="sender_name" placeholder="Name des Absenders" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="sender-country" class="form-custom-label">Land des Absenders</label>
                            <select class="form-select" id="sender-country" name="sender_country">
                                <option value="Afghanistan">Afghanistan</option>
                                <option value="Pakistan">Pakistan</option>
                                <option value="Iran">Iran</option>
                                <option value="Germany">Deutschland</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="sender-city" class="form-custom-label">Stadt des Absenders</label>
                            <select class="form-select" id="sender-city" name="sender_city">
                                <option value="Kabul">Kabul</option>
                                <option value="Herat">Herat</option>
                                <option value="Mazar">Mazar</option>
                                <option value="Berlin">Berlin</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="sender-region" class="form-custom-label">Region des Absenders</label>
                            <select class="form-select" id="sender-region" name="sender_region">
                                <option value="District1">Bezirk 1</option>
                                <option value="District2">Bezirk 2</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="receiver-name" class="form-custom-label">Empfänger (Name)</label>
                            <input type="text" id="receiver-name" class="form-control" name="receiver_name" placeholder="Name des Empfängers" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="transaction-code" class="form-custom-label">Transaktionscode (nur lesbar)</label>
                            <input type="text" id="transaction-code" class="form-control" name="transaction_code" value="123" readonly>
                        </div>

                        <div class="form-group mb-4">
                            <label for="receiver-country" class="form-custom-label">Land des Empfängers</label>
                            <select class="form-select" id="receiver-country" name="receiver_country">
                                <option value="Afghanistan">Afghanistan</option>
                                <option value="Pakistan">Pakistan</option>
                                <option value="Iran">Iran</option>
                                <option value="Germany">Deutschland</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="receiver-city" class="form-custom-label">Stadt des Empfängers</label>
                            <select class="form-select" id="receiver-city" name="receiver_city">
                                <option value="Kabul">Kabul</option>
                                <option value="Herat">Herat</option>
                                <option value="Mazar">Mazar</option>
                                <option value="Berlin">Berlin</option>
                            </select>
                        </div>

                        <div class="form-group mb-4">
                            <label for="receiver-region" class="form-custom-label">Region des Empfängers</label>
                            <select class="form-select" id="receiver-region" name="receiver_region">
                                <option value="District1">Bezirk 1</option>
                                <option value="District2">Bezirk 2</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Absenden</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section("script")

@endsection
