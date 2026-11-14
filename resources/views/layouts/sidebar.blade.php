<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand / Logo -->
    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom border-secondary">
            <div class="image">
                <img src="{{ asset('faviconn.png') }}" alt="Logo" height="100" width="100">
            </div>
            <div class="info ml-2">
                <a href="{{ url('/') }}" class="d-block font-weight-bold text-light"
                    style="font-size: 1.05rem; letter-spacing: .5px;">
                    SISTEM TALLY
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ request()->is('/*') ? 'active' : '' }} text-light">
                        <span class="nav-icon" style="width:1rem;height:1rem;display:inline-block;">
                            {!! file_get_contents(public_path('svg/home.svg')) !!}
                        </span>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header text-uppercase text-secondary"
                    style="font-size: .7rem; letter-spacing: 1px; padding-top: 1rem;">
                    Ciomas
                </li>

                <li
                    class="nav-item has-treeview {{ request()->is('tanggalbahan*') || request()->is('tally*') || request()->is('tanggalbyproduk*') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->is('tanggalbahan*') || request()->is('tally*') || request()->is('tanggalbyproduk*') ? 'active' : '' }} text-light">
                        <span class="nav-icon" style="width:1.25rem;height:1.25rem;display:inline-block;">
                            {!! file_get_contents(public_path('svg/tally.svg')) !!}
                        </span>
                        <p>Tally <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('tanggalbahan') }}"
                                class="nav-link {{ request()->is('tanggalbahan*') || request()->is('timbanganbahan*') ? 'active' : '' }} text-light">
                                <span class="nav-icon" style="width:1.25rem;height:1.25rem;display:inline-block;">
                                    {!! file_get_contents(public_path('svg/bahan.svg')) !!}
                                </span>
                                <p>Bahan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ url('tally') }}"
                                class="nav-link {{ request()->is('tally*') || request()->is('tujuan*') || request()->is('timbangan/*') ? 'active' : '' }} text-light">
                                <span class="nav-icon" style="width:1.25rem;height:1.25rem;display:inline-block;">
                                    {!! file_get_contents(public_path('svg/hasil.svg')) !!}
                                </span>
                                <p>Hasil</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ url('tanggalbyproduk') }}"
                                class="nav-link {{ request()->is('tanggalbyproduk*') || request()->is('rit*') || request()->is('timbanganbyproduk*') ? 'active' : '' }} text-light">
                                <span class="nav-icon" style="width:1.25rem;height:1.25rem;display:inline-block;">
                                    {!! file_get_contents(public_path('svg/produk.svg')) !!}
                                </span>
                                <p>By Produk</p>
                            </a>
                        </li>


                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ url('pengiriman') }}"
                        class="nav-link {{ request()->is('pengiriman*') ? 'active' : '' }} text-light">
                        <span class="nav-icon" style="width:1.25rem;height:1.25rem;display:inline-block;">
                            {!! file_get_contents(public_path('svg/truk.svg')) !!}
                        </span>
                        <p>Pengiriman</p>
                    </a>
                </li>

                <li class="nav-header text-uppercase text-secondary"
                    style="font-size: .7rem; letter-spacing: 1px; padding-top: .75rem;">
                    Indofarm
                </li>

                <li class="nav-item">
                    <a href="{{ url('tanggalparting') }}"
                        class="nav-link {{ request()->is('tanggalparting*') || request()->is('parting*') || request()->is('timbanganparting*') || request()->is('marinasi*') ? 'active' : '' }} text-light">
                        <span class="nav-icon" style="width:1.3rem;height:1.3rem;display:inline-block;">
                            {!! file_get_contents(public_path('svg/marinasi.svg')) !!}
                        </span>
                        <p>Parting & Marinasi</p>
                    </a>
                </li>

                <li class="nav-header text-uppercase text-secondary"
                    style="font-size: .7rem; letter-spacing: 1px; padding-top: .75rem;">
                    Data Master
                </li>

                <li
                    class="nav-item has-treeview {{ request()->is('produk*') || request()->is('bahan*') || request()->is('byproduk*') || request()->is('do*') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->is('produk*') || request()->is('bahan*') || request()->is('byproduk*') || request()->is('do*') ? 'active' : '' }} text-light">
                        <span class="nav-icon" style="width:1rem;height:1rem;display:inline-block;">
                            {!! file_get_contents(public_path('svg/database.svg')) !!}
                        </span>
                        <p>Ciomas <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('produk') }}"
                                class="nav-link {{ request()->is('produk*') ? 'active' : '' }} text-light">
                                <i class="fas fa-tags nav-icon"></i>
                                <p>Item</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('do') }}"
                                class="nav-link {{ request()->is('do*') ? 'active' : '' }} text-light">
                                <i class="fas fa-file-invoice nav-icon"></i>
                                <p>DO</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('bahan') }}"
                                class="nav-link {{ request()->is('bahan*') ? 'active' : '' }} text-light">
                                <i class="fas fa-boxes-stacked nav-icon"></i>
                                <p>Bahan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('byproduk') }}"
                                class="nav-link {{ request()->is('byproduk*') ? 'active' : '' }} text-light">
                                <i class="fas fa-recycle nav-icon"></i>
                                <p>By Product</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li
                    class="nav-item has-treeview {{ request()->is('indbahan*') || request()->is('indhasil*') || request()->is('indsupplier*') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->is('indbahan*') || request()->is('indhasil*') || request()->is('indsupplier*') ? 'active' : '' }} text-light">
                        <span class="nav-icon" style="width:1rem;height:1rem;display:inline-block;">
                            {!! file_get_contents(public_path('svg/database.svg')) !!}
                        </span>
                        <p>Indofarm <i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('indbahan') }}"
                                class="nav-link {{ request()->is('indbahan*') ? 'active' : '' }} text-light">
                                <i class="fas fa-tags nav-icon"></i>
                                <p>Bahan Parting</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('indhasil') }}"
                                class="nav-link {{ request()->is('indhasil*') ? 'active' : '' }} text-light">
                                <i class="fas fa-box nav-icon"></i>
                                <p>Hasil Parting</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('inditemmarinasi') }}"
                                class="nav-link {{ request()->is('indhasilmarinasi*') ? 'active' : '' }} text-light">
                                <i class="fas fa-box nav-icon"></i>
                                <p>Hasil Marinasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('indsupplier') }}"
                                class="nav-link {{ request()->is('indsupplier*') ? 'active' : '' }} text-light">
                                <i class="fas fa-truck-loading nav-icon"></i>
                                <p>Supplier</p>
                            </a>
                        </li>
                    </ul>
                </li>

                @if (auth()->user()->role == 'Master')
                    <li class="nav-item">
                        <a href="{{ url('user') }}"
                            class="nav-link {{ request()->is('user*') ? 'active' : '' }} text-light">
                            <span class="nav-icon" style="width:1.25rem;height:1rem;display:inline-block;">
                                {!! file_get_contents(public_path('svg/user.svg')) !!}
                            </span>
                            <p>User</p>
                        </a>
                    </li>
                @elseif (auth()->user()->role == 'User')
                @endif

            </ul>
        </nav>
    </div>
</aside>

<style>
    .main-sidebar .nav-header {
        color: #6c757d !important;
        font-weight: 600;
    }

    .main-sidebar .nav-sidebar .nav-link {
        border-radius: 6px;
        margin: 2px 8px;
        transition: all .15s ease-in-out;
    }

    .main-sidebar .nav-sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.08);
        transform: translateX(2px);
    }

    .main-sidebar .nav-sidebar>.nav-item>.nav-link.active {
        background-color: rgba(0, 123, 255, 0.2) !important;
        border-left: 3px solid #007bff;
        border-radius: 4px;
        font-weight: 600;
    }

    .main-sidebar .nav-treeview .nav-link.active {
        background-color: rgba(0, 123, 255, 0.15) !important;
        border-left: 3px solid #007bff;
        color: #4dabf7 !important;
    }

    .main-sidebar .nav-treeview {
        padding-left: 1rem;
    }

    .main-sidebar .nav-treeview .nav-link {
        padding-left: 1.5rem;
        font-size: .92rem;
    }

    .main-sidebar .nav-treeview .nav-icon {
        width: 1.2rem;
    }

    .main-sidebar .nav-icon {
        width: 1.4rem;
        text-align: center;
    }

    .main-sidebar .user-panel .info a {
        transition: color .15s;
    }

    .main-sidebar .user-panel .info a:hover {
        color: #4dabf7 !important;
        text-decoration: none;
    }
</style>
