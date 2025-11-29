@php
    use App\Models\User;

    $role = auth()->check() ? auth()->user()->role : null;
@endphp

<div class="app-menu">

    <!-- Sidenav Brand Logo -->
    <a href="{{ route('dashboard') }}" class="logo-box">
        <!-- Light Brand Logo -->
        <div class="logo-light">
            <img src="{{ asset('assets/images/logo-light.png') }}" class="logo-lg" alt="Light logo">
            <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Small logo">
        </div>

        <!-- Dark Brand Logo -->
        <div class="logo-dark">
            <img src="{{ asset('assets/images/logo-dark.png') }}" class="logo-lg" alt="Dark logo" style="height: 80px" width="200px">
            <img src="{{ asset('assets/images/logo-sm.png') }}" class="logo-sm" alt="Small logo">
        </div>
    </a>

    <!-- Sidenav Menu Toggle Button -->
    <button id="button-hover-toggle" class="absolute top-5 end-2 rounded-full p-1.5">
        <span class="sr-only">Menu Toggle Button</span>
        <i class="mgc_round_line text-xl"></i>
    </button>

    <!--- Menu -->
    <div class="srcollbar" data-simplebar>
        <ul class="menu" data-fc-type="accordion">

            {{-- ================== EMPLOYEE MENU ================== --}}
            @if ($role === User::ROLE_NORMAL_EMPLOYEE)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Employee</span>
                    </a>
                </li>

                <li class="menu-title">Employee Dashboard</li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_calendar_line"></i></span>
                        <span class="menu-text">Task Dashboard</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_folder_2_line"></i></span>
                        <span class="menu-text">File Manager</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_coupon_line"></i></span>
                        <span class="menu-text">Tickets</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">Payroll Dashboard</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="javascript:void(0)" data-fc-type="collapse" class="menu-link">
                        <span class="menu-icon"><i class="mgc_building_2_line"></i></span>
                        <span class="menu-text">Project</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="sub-menu hidden">
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">List</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Detail</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Create</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            {{-- ================== PROJECT MANAGER MENU ================== --}}
         

                <li class="menu-title">Projects</li>

                <li class="menu-item">
                    <a href="/dashboard" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">Employee Dashboard</span>
                    </a>
                </li>

                   @if ($role === User::ROLE_PROJECT_MANAGER)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Project Manager</span>
                    </a>
                </li>

                @if (auth()->check() && auth()->user()->hasAnyRole([
                User::ROLE_ADMIN,
                User::ROLE_EXECUTIVES,
                User::ROLE_PROJECT_MANAGER,
                ]))

                   <li class="menu-item">
                    <a href="{{ route('tasks.index') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Assign Task</span>
                    </a>
                </li>


                @endif

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_folder_2_line"></i></span>
                        <span class="menu-text">File Manager</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="javascript:void(0)" data-fc-type="collapse" class="menu-link">
                        <span class="menu-icon"><i class="mgc_building_2_line"></i></span>
                        <span class="menu-text">Project</span>
                        <span class="menu-arrow"></span>
                    </a>

                    <ul class="sub-menu hidden">
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">List</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Detail</span>
                            </a>
                        </li>
                        <li class="menu-item">
                            <a href="#" class="menu-link">
                                <span class="menu-text">Create</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            {{-- ================== HR MENU ================== --}}
            @if ($role === User::ROLE_HR)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">HR Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">HR</li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_user_line"></i></span>
                        <span class="menu-text">Employees</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_task_2_line"></i></span>
                        <span class="menu-text">Payroll</span>
                    </a>
                </li>
            @endif

            {{-- ================== ACCOUNTING MENU ================== --}}
            @if ($role === User::ROLE_ACCOUNTING)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Accounting Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Accounting</li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_coupon_line"></i></span>
                        <span class="menu-text">Accounts Payable</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_receipt_line"></i></span>
                        <span class="menu-text">Accounts Receivable</span>
                    </a>
                </li>
            @endif

            {{-- ================== EXECUTIVES MENU ================== --}}
            @if ($role === User::ROLE_EXECUTIVES)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Executive Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Executive</li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_presentation_line"></i></span>
                        <span class="menu-text">Reports</span>
                    </a>
                </li>
            @endif

            {{-- ================== ADMIN MENU ================== --}}
            @if ($role === User::ROLE_ADMIN)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Admin Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Administration</li>

                <li class="menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_user_add_line"></i></span>
                        <span class="menu-text">User Management</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <span class="menu-icon"><i class="mgc_file_lock_line"></i></span>
                        <span class="menu-text">System Logs</span>
                    </a>
                </li>
            @endif

            {{-- ================== VISITOR MENU ================== --}}
            @if ($role === User::ROLE_VISITOR)
                <li class="menu-title">Menu</li>

                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <span class="menu-icon"><i class="mgc_home_3_line"></i></span>
                        <span class="menu-text">Visitor Dashboard</span>
                    </a>
                </li>
            @endif

        </ul>
    </div>
</div>
