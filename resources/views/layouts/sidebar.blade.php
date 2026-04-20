<div class="sidebar-wrapper sidebar-theme">
    <nav id="sidebar">
        <div class="navbar-nav theme-brand flex-row  text-center">
            <div class="nav-logo">
                <div class="nav-item theme-logo">
                    <img src="{{ asset("template/src/assets/img/logo.svg") }}" alt="">
                </div>
                <div class="nav-item theme-text">
                    <a href="" class="nav-link" style="font-size: 20px;">Doc MgM</a>
                </div>
            </div>
            <div class="nav-item sidebar-toggle">
                <div class="btn-toggle sidebarCollapse">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevrons-left"><polyline points="11 17 6 12 11 7"></polyline><polyline points="18 17 13 12 18 7"></polyline></svg>
                </div>
            </div>
        </div>

        <div class="profile-info">
            <div class="user-info">
                <div class="profile-img">
                    <img src="{{ Storage::url(Auth::user()->photo) }}" alt="avatar">
                </div>
                <div class="profile-content">
                    <h6 class="">
                        @if(Auth::check())
                            <h5>{{ Auth::user()->name }}</h5>
                        @else
                            <h5>Guest</h5>
                        @endif
                    </h6>
                    <p class="">Chef</p>
                </div>
            </div>
        </div>

        <div class="shadow-bottom"></div>
        <ul class="list-unstyled menu-categories" id="accordionExample">

            {{--dashboard --}}
            <li class="menu @if(request()->routeIs('dashboard')) active @endif">
                <a href="{{ route("dashboard") }}" aria-expanded="{{ request()->routeIs("dashboard") ? 'true' : 'false' }}  false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>

            {{--document --}}
            <li class="menu @if(request()->routeIs('document.create') || request()->routeIs('document.index')) active @endif">
                <a href="#documentsMenu" data-bs-toggle="collapse"
                   aria-expanded="{{ request()->routeIs('document.create') || request()->routeIs('document.index') ? 'true' : 'false' }}"
                   class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                        <span>Documents</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled @if(request()->routeIs('document.create') || request()->routeIs('document.index')) show @endif" id="documentsMenu" data-bs-parent="#accordionExample">

                    <li class="@if(request()->routeIs('document.create')) active @endif">
                        <a href="{{ route('document.create') }}">Neues Dokument</a>
                    </li>

                    <li class="@if(request()->routeIs('document.index')) active @endif">
                        <a href="{{ route('document.index') }}">Liste der Dokumente</a>
                    </li>


                    <li class="@if(request()->routeIs('documents.folder_view')) active @endif">
                        <a href="{{ route('documents.folder_view') }}">Ordner</a>
                    </li>

                </ul>
            </li>

            {{--document type --}}
            <li class="menu @if(request()->routeIs('documentType.index')) active @endif">
                <a href="{{ route('documentType.index') }}" aria-expanded="{{ request()->routeIs('documentType.index') ? 'true' : 'false' }}  false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-book"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                        <span>Documenttype</span>
                    </div>
                </a>
            </li>

            {{--document status --}}
            <li class="menu @if(request()->routeIs('documentStatus.index')) active @endif">
                <a href="{{ route('documentStatus.index') }}" aria-expanded="{{ request()->routeIs('documentStatus.index') ? 'true' : 'false' }}  false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-activity"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        <span>Documentstatus</span>
                    </div>
                </a>
            </li>

            {{--document priority --}}
            <li class="menu @if(request()->routeIs('documentPriority.index')) active @endif">
                <a href="{{ route('documentPriority.index') }}" aria-expanded="{{ request()->routeIs('documentPriority.index') ? 'true' : 'false' }}  false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trending-up"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                        <span>DocumentPriority</span>
                    </div>
                </a>
            </li>

            {{--document recipient --}}
            <li class="menu @if(request()->routeIs('documentRecipient.index')) active @endif">
                <a href="{{ route('documentRecipient.index') }}" aria-expanded="{{ request()->routeIs('documentRecipient.index') ? 'true' : 'false' }}  false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-check"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
                        <span>Dokumentempfänger</span>
                    </div>
                </a>
            </li>


            {{--document sender --}}
            <li class="menu @if(request()->routeIs('documentSender.index')) active @endif">
                <a href="{{ route('documentSender.index') }}" aria-expanded="{{ request()->routeIs('documentSender.index') ? 'true' : 'false' }}  false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                        <span>Dokumentsender</span>
                    </div>
                </a>
            </li>
            {{--end document sender --}}




            {{--document folder --}}
            <li class="menu @if(request()->routeIs('folders.index')) active @endif">
                <a href="{{ route('folders.index') }}" aria-expanded="{{ request()->routeIs('folders.index') ? 'true' : 'false' }}  false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                        <span>DocumentOrdner</span>
                    </div>
                </a>
            </li>
            {{--end document sender --}}

            {{-- user --}}

            <li class="menu @if(request()->routeIs('profile.edit') || request()->routeIs('register') || request()->routeIs('user.index')) active @endif">
                <a href="#usersMenu" data-bs-toggle="collapse"
                   aria-expanded="{{ request()->routeIs('profile.edit') || request()->routeIs('register') || request()->routeIs('user.index') ? 'true' : 'false' }}"
                   class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span>Benutzer</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled @if(request()->routeIs('profile.edit') || request()->routeIs('register')  || request()->routeIs('user.index') ) show @endif" id="usersMenu" data-bs-parent="#accordionExample">
                    <li class="@if(request()->routeIs('profile.edit')) active @endif">
                        <a href="{{ route('profile.edit') }}">Profil</a>
                    </li>

                        <li class="@if(request()->routeIs('register')) active @endif">
                            <a href="{{ route('register') }}">Neuer Benutzer</a>
                        </li>

                        <li class="@if(request()->routeIs('user.index')) active @endif">
                            <a href="{{ route('user.index') }}">Benutzer Liste</a>
                        </li>

                </ul>
            </li>




            {{-- <li class="menu">
                 <a href="#ecommerce" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                     <div class="">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-car">
                             <path d="M5 16L3 12V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5l-2 4"/>
                             <rect x="3" y="12" width="18" height="6" rx="2"/>
                             <circle cx="7" cy="18" r="2"/>
                             <circle cx="17" cy="18" r="2"/>
                         </svg>
                         <span>Autos</span>
                     </div>
                     <div>
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                     </div>
                 </a>
                 <ul class="collapse submenu list-unstyled" id="ecommerce" data-bs-parent="#accordionExample">
                     <li>
                         <a href="{{ route("car.create") }}">Neues Auto</a>
                     </li>
                     <li>
                         <a href="{{ route("car.index") }}">Liste der Autos</a>
                     </li>
                     <li>
                         <a href="">Bericht</a>
                     </li>
                 </ul>
             </li>
             <li class="menu">
                 <a href="#blog" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                     <div class="">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                             <path d="M12 1v22M6 8h12M6 16h12"/>
                         </svg>
                         <span>Geld</span>
                     </div>
                     <div>
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                     </div>
                 </a>
                 <ul class="collapse submenu list-unstyled" id="blog" data-bs-parent="#accordionExample">
                     <li>
                         <a href="{{ route("money.create") }}">registrieren</a>
                     </li>
                     <li>
                         <a href="{{ route("money.index") }}">Übertragungsliste</a>
                     </li>
                     <li>
                         <a href="./app-blog-post.html">Bericht</a>
                     </li>
                 </ul>
             </li>
             <li class="menu">
                 <a href="#users" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                     <div class="">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                         <span>Users</span>
                     </div>
                     <div>
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"></polyline></svg>
                     </div>
                 </a>
                 <ul class="collapse submenu list-unstyled" id="users" data-bs-parent="#accordionExample">
                     <li>
                         <a href="./user-account-settings.html">Neuer Benutzer</a>
                     </li>
                     <li>
                         <a href="./user-profile.html">Benutzerliste</a>
                     </li>
                 </ul>
             </li>
 --}}

        </ul>
    </nav>
</div>



