@extends("layouts.master")
@section("title")
    Ordner
@endsection
@section("header")
    <link href="{{ asset("template/src/assets/css/light/elements/custom-tree_view.css") }}" rel="stylesheet" type="text/css" />
@endsection
@section('style')
@endsection
@section("content")

    <div id="treeviewFStructure" class="col-lg-12 layout-spacing">
    <div class="statbox widget box box-shadow">
        <div class="widget-header">
            <div class="row">
                <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                    <h4>Absender Ordner</h4>
                </div>
            </div>
        </div>
        <div class="widget-content widget-content-area">
            <ul class="treeview folder-structure" id="treeviewFolderStructureEx">
                @foreach($senders as $sender)
                    <li class="tv-item">
                        <div class="tv-header" id="sender{{ $sender->id }}">
                            <div class="tv-collapsible" data-bs-toggle="collapse" data-bs-target="#senderCollapse{{ $sender->id }}" aria-expanded="false" aria-controls="senderCollapse{{ $sender->id }}">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-folder" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                    </svg>
                                </div>
                                <p class="title">{{ $sender->document_sender_name }}</p>
                            </div>
                        </div>
                        <div id="senderCollapse{{ $sender->id }}" class="treeview-collapse collapse">
                            <ul class="treeview" id="sender{{ $sender->id }}Recipients"></ul>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

@endsection
@section("script")
    <script src="{{ asset("template/src/plugins/src/treeview/custom-jstree.js") }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @foreach($senders as $sender)
            fetch(`/documents/sender/{{ $sender->id }}/recipients`)
                .then(res => res.json())
                .then(recipients => {
                    const container = document.getElementById(`sender{{ $sender->id }}Recipients`);
                    if (!container) {
                        console.error(`Container für sender{{ $sender->id }}Recipients nicht gefunden.`);
                        return;
                    }

                    recipients.forEach(recipient => {
                        const recItem = document.createElement('li');
                        recItem.classList.add('tv-item');
                        recItem.innerHTML = `
                        <div class="tv-header">
                            <div class="tv-collapsible" data-bs-toggle="collapse" data-bs-target="#recipient${recipient.id}" aria-expanded="false" aria-controls="recipient${recipient.id}">
                                <div class="icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-folder" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                    </svg>
                                </div>
                                <p class="title">${recipient.document_recipient_name}</p>
                            </div>
                        </div>
                        <div id="recipient${recipient.id}" class="treeview-collapse collapse">
                            <ul class="treeview" id="recipient${recipient.id}Years"></ul>
                        </div>
                    `;
                        container.appendChild(recItem);

                        recItem.querySelector('.tv-collapsible').addEventListener('click', () => {
                            loadYears({{ $sender->id }}, recipient.id);
                        });
                    });
                })
                .catch(err => {
                    console.error('Fehler beim Abrufen der Empfänger:', err);
                });
            @endforeach
        });

        function loadYears(senderId, recipientId) {
            fetch(`/documents/${senderId}/${recipientId}/years`)
                .then(res => res.json())
                .then(years => {
                    const yearContainer = document.getElementById(`recipient${recipientId}Years`);
                    if (!yearContainer) {
                        console.error(`Container für recipient${recipientId}Years nicht gefunden.`);
                        return;
                    }
                    yearContainer.innerHTML = '';
                    years.forEach(year => {
                        const yearItem = document.createElement('li');
                        yearItem.classList.add('tv-item');
                        yearItem.innerHTML = `
                    <div class="tv-header">
                        <div class="tv-collapsible" data-bs-toggle="collapse" data-bs-target="#year${senderId}${recipientId}${year.year}" aria-expanded="false">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-folder" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                </svg>
                            </div>
                        <p class="title">${year.year}</p>
                    </div>
                </div>
                <div id="year${senderId}${recipientId}${year.year}" class="treeview-collapse collapse">
                    <ul class="treeview" id="months${senderId}${recipientId}${year.year}"></ul>
                </div>
            `;
                        yearContainer.appendChild(yearItem);

                        yearItem.querySelector('.tv-collapsible').addEventListener('click', () => {
                            loadMonths(senderId, recipientId, year.year);
                        });
                    });
                })
                .catch(err => {
                    console.error('Fehler beim Laden der Jahre:', err);
                });
        }

        function loadMonths(senderId, recipientId, year) {
            fetch(`/documents/${senderId}/${recipientId}/${year}/months`)
                .then(res => res.json())
                .then(months => {
                    const container = document.getElementById(`months${senderId}${recipientId}${year}`);
                    if (!container) {
                        console.error(`Container für months${senderId}${recipientId}${year} nicht gefunden.`);
                        return;
                    }
                    container.innerHTML = '';
                    months.forEach(month => {
                        const monthItem = document.createElement('li');
                        monthItem.classList.add('tv-item');
                        monthItem.innerHTML = `
                    <div class="tv-header">
                        <div class="tv-collapsible" data-bs-toggle="collapse" data-bs-target="#docs${senderId}${recipientId}${year}${month.month}" aria-expanded="false">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-folder" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"></path>
                                </svg>
                            </div>
                        </div>
                        <p class="title">${month.month_name}</p>
                    </div>
                </div>
                <div id="docs${senderId}${recipientId}${year}${month.month}" class="treeview-collapse collapse">
                    <ul class="treeview" id="docsList${senderId}${recipientId}${year}${month.month}"></ul>
                </div>
            `;
                        container.appendChild(monthItem);

                        monthItem.querySelector('.tv-collapsible').addEventListener('click', () => {
                            loadDocuments(senderId, recipientId, year, month.month);
                        });
                    });
                })
                .catch(err => {
                    console.error('Fehler beim Laden der Monate:', err);
                });
        }

        function loadDocuments(senderId, recipientId, year, month) {
            console.log(`Lade Dokumente für Sender: ${senderId}, Empfänger: ${recipientId}, Jahr: ${year}-${month}`);

            month = String(month).padStart(2, '0');

            fetch(`/documents/${senderId}/${recipientId}/${year}/${month}/documents`)
                .then(response => response.json())
                .then(documents => {
                    console.log('Dokumente empfangen:', documents);

                    const documentContainer = document.getElementById(`docsList${senderId}${recipientId}${year}${month}`);

                    if (!documentContainer) {
                        console.error(`Container für docsList${senderId}${recipientId}${year}${month} nicht gefunden.`);
                        return;
                    }

                    documentContainer.innerHTML = ''; // Vorhandene Inhalte löschen

                    if (documents.length === 0) {
                        console.log('Keine Dokumente gefunden.');
                    }

                    documents.forEach(doc => {
                        const documentItem = document.createElement('li');
                        documentItem.classList.add('tv-item');

                        // Replace buttons with SVG icons
                        documentItem.innerHTML = `
    <div class="document-actions" style="font-weight: normal;">
         ${doc.document_name ? doc.document_name : "keine name"} &nbsp;
        <!-- Download Icon -->
        <a href="javascript:void(0)" onclick="downloadDocument('${doc.document_file}')" style="text-decoration: none; color: inherit;">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-download" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <path d="M5 12l5 5l5 -5m-5 5v-8m-7 7v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
            </svg>
        </a>

        <!-- View Icon -->
        <a href="javascript:void(0)" onclick="viewDocument('${doc.document_file}')" style="text-decoration: none; color: inherit;">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                <path d="M12 3c-6 0 -10 6 -10 9c0 3 4 9 10 9c6 0 10 -6 10 -9c0 -3 -4 -9 -10 -9zm0 4a5 5 0 0 1 0 10a5 5 0 0 1 0 -10"></path>
            </svg>
        </a>
    </div>
`;

                        documentContainer.appendChild(documentItem);
                    });
                })
                .catch(err => {
                    console.error('Error fetching documents:', err);
                });
        }


        function downloadDocument(filePath) {
            window.location.href = `/download_document/${filePath.split('/').pop()}`;
        }

        function viewDocument(filePath) {
            window.open(`/view_document/${filePath.split('/').pop()}`, '_blank');
        }
    </script>
@endsection
