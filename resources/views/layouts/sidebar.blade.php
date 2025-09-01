<!-- ========== Left Sidebar Start ========== -->
<div class="leftside-menu">

    <!-- Brand Logo Light -->
    <a href="{{ url('/') }}" class="logo logo-light">
        <span class="logo-lg">
            <img src="{{ asset('assets/images/logo-trinova-long.jpeg') }}" alt="logo" style="width: auto; height: 55px;">
        </span>
        <span class="logo-sm">
            <img src="{{ asset('assets/images/logo-sm.png') }}" alt="small logo">
        </span>
    </a>

    <!-- Brand Logo Dark -->
    <a href="{{ url('/') }}" class="logo logo-dark">
        <span class="logo-lg">
            <img src="{{ asset('assets/images/logo-trinova-long.jpeg') }}" alt="logo" style="width: auto; height: 55px;">
        </span>
        <span class="logo-sm">
            <img src="{{ asset('assets/images/logo-sm.png') }}" alt="small logo">
        </span>
    </a>

    <!-- Sidebar -left -->
    <div class="h-100" id="leftside-menu-container" data-simplebar>
        <!--- Sidemenu -->
        <ul class="side-nav">

            <li class="side-nav-title">Main</li>

            <li class="side-nav-item">
                <a href="{{ url('/') }}" class="side-nav-link">
                    <i class="ri-dashboard-3-line"></i>
                    <span> Dashboard </span>
                </a>
            </li>

            <li class="side-nav-title">System Management</li>

            <li class="side-nav-item">
                <a href="{{ route('users.index') }}" class="side-nav-link">
                    <i class="ri-group-2-line"></i>
                    <span> Users </span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="{{ route('categories.index') }}" class="side-nav-link">
                    <i class="ri-price-tag-3-line"></i>
                    <span> Categories </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ route('stages.index') }}" class="side-nav-link">
                    <i class="ri-stack-line"></i>
                    <span> Stages </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ route('activities.index') }}" class="side-nav-link">
                    <i class="ri-task-line"></i>
                    <span> Activities </span>
                </a>
            </li>

            <li class="side-nav-title">Business Management</li>

            <li class="side-nav-item">
                <a href="{{ route('quotations.index') }}" class="side-nav-link">
                    <i class="ri-file-text-line"></i>
                    <span> Quotations </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ route('invoices.index') }}" class="side-nav-link">
                    <i class="ri-bill-line"></i>
                    <span> Invoices </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ route('projects.index') }}" class="side-nav-link">
                    <i class="ri-briefcase-line"></i>
                    <span> Projects </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ route('my-activities.index') }}" class="side-nav-link">
                    <i class="ri-task-line"></i>
                    <span> My Activity </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ route('customers.index') }}" class="side-nav-link">
                    <i class="ri-user-3-line"></i>
                    <span> Customers </span>
                </a>
            </li>

            <li class="side-nav-item">
                <a href="{{ route('notes.index') }}" class="side-nav-link">
                    <i class="ri-sticky-note-line"></i>
                    <span> Notes </span>
                </a>
            </li>

        </ul>
        <!--- End Sidemenu -->

        <div class="clearfix"></div>
    </div>
</div>
<!-- ========== Left Sidebar End ========== -->