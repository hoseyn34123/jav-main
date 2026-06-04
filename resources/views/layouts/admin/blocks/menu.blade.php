<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="bx bx-menu bx-md"></i>
                        </a>
                    </div>



                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-between" id="navbar-collapse">
                        <!-- Search -->
                        <ul class="navbar-nav flex-row align-items-center">
                            <!-- Place this tag where you want the button to render. -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('admin') }}/img/avatars/image.webp" alt
                                            class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </a>

                            </li>
                            <li class="nav-item lh-1 ms-3">
                                <h6 class="mb-0 fw-bold">{{ Auth::user()->name }}</h6>
                                <small class="text-muted">{{ Auth::user()->role->name }}</small>
                            </li>

                            <!-- User -->

                            <!--/ User -->
                        </ul>
                        <div class="navbar-nav align-items-center text-danger fw-bold">
                            <a onclick="confirmLogOut()" href="{{ route("admin-login.logout") }}" class="text-danger d-flex align-items-center">
                                <span class="d-none d-sm-block me-1">خروج از حساب</span>
                                <i class='bx bx-log-out-circle'></i>
                            </a>
                        </div>
                        <!-- /Search -->
                    </div>
                </nav>
