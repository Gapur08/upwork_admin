{{--<nav class="navbar navbar-expand-sm navbar-dark bg-primary" aria-label="Main navigation">--}}
{{--    <div class="container-xxl">--}}
<nav class="navbar navbar-expand-lg navbar-dark bg-secondary" aria-label="Navbar">
    <div class="container-xl">


        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Home</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="securityDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Security
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="securityDropdown">
                        <li><a class="dropdown-item" href="{{ route('admin.ipaddres') }}">IP Address</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.useragent') }}">User Agent</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.authattempt') }}">Auth Attempt</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.visitor') }}">Visitor</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.verification') }}">Verification</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="usersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Users
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="usersDropdown">
                        <li><a class="dropdown-item" href="{{ route('admin.user') }}">User</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.client') }}">Client</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.freelancer') }}">Freelancer</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.profile') }}">Profile</a></li>
                    </ul>
                </li>


               <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="catalogsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Catalogs
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="catalogsDropdown">
                        <li><a class="dropdown-item" href="{{ route('admin.skill') }}">Skills</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.location') }}">Locations</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.review') }}">Reviews</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="workDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Work
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="workDropdown">
                        <li><a class="dropdown-item" href="{{ route('admin.work') }}">Works</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.proposal') }}">Proposals</a></li>
                    </ul>
                </li>
            </ul>


            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>



