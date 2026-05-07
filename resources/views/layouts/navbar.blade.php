<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

    {{-- Title --}}
    <span class="ml-3 font-weight-bold">Dashboard HRIS</span>

    {{-- Right Menu --}}
    <ul class="navbar-nav ml-auto">

        {{-- User Dropdown --}}
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    {{ Auth::user()->name }}
                </span>

                <img class="img-profile rounded-circle"
                    src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}">
            </a>

            {{-- Dropdown --}}
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">

                {{-- Profile --}}
                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Profile
                </a>

                <div class="dropdown-divider"></div>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                        Logout
                    </button>
                </form>

            </div>
        </li>

    </ul>

</nav>