<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow-sm border-bottom">

    <!-- Sidebar Toggle -->
    <button id="sidebarToggleTop"
            class="btn btn-link rounded-circle mr-3">

        <i class="fa fa-bars"></i>

    </button>



    <!-- TITLE -->
    <div class="d-flex align-items-center">

        <h5 class="mb-0 font-weight-bold text-primary">

            1988 Pocha HRIS

        </h5>

    </div>



    <!-- RIGHT MENU -->
    <ul class="navbar-nav ml-auto align-items-center">



        <!-- DATE -->
        <li class="nav-item mr-3 d-none d-lg-block">

            <span class="text-gray-600 small">

                <i class="fas fa-calendar-alt mr-1"></i>

                {{ now()->format('d M Y') }}

            </span>

        </li>





        <!-- NOTIFICATION -->
        <li class="nav-item dropdown no-arrow mx-1">

            <a class="nav-link dropdown-toggle"
               href="#">

                <i class="fas fa-bell fa-fw text-gray-500"></i>

                <span class="badge badge-danger badge-counter">

                    3+

                </span>

            </a>

        </li>





        <!-- USER -->
        <li class="nav-item dropdown no-arrow">

            <a class="nav-link dropdown-toggle"
               href="#"
               id="userDropdown"
               role="button"
               data-toggle="dropdown"
               aria-haspopup="true"
               aria-expanded="false">

                <div class="text-right mr-3 d-none d-lg-block">

                    <div class="small text-gray-500">

                        {{ Auth::user()->getRoleNames()->first() }}

                    </div>

                    <div class="font-weight-bold">

                        {{ Auth::user()->name }}

                    </div>

                </div>



                <img class="img-profile rounded-circle shadow-sm"
                     width="45"
                     height="45"
                     src="https://ui-avatars.com/api/?background=4e73df&color=fff&name={{ Auth::user()->name }}">

            </a>





            <!-- DROPDOWN -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in border-0"
                 style="border-radius:15px; min-width:220px;">

                <!-- PROFILE -->
                <a class="dropdown-item py-2"
                   href="{{ route('profile.edit') }}">

                    <i class="fas fa-user fa-sm fa-fw mr-2 text-primary"></i>

                    Profile

                </a>



                <!-- SETTING -->
                <a class="dropdown-item py-2"
                   href="#">

                    <i class="fas fa-cog fa-sm fa-fw mr-2 text-warning"></i>

                    Pengaturan

                </a>



                <div class="dropdown-divider"></div>



                <!-- LOGOUT -->
                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button class="dropdown-item py-2">

                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>

                        Logout

                    </button>

                </form>

            </div>

        </li>

    </ul>

</nav>