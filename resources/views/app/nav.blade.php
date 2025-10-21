<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">Home</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item"><a class="nav-link" href="{{ route('auth attempt.index') }}">Auth Attempts</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('clients.index') }}">Clients</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('freelancers.index') }}">Freelancers</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('addresses.index') }}">IP Addresses</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('locations.index') }}">Locations</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('profiles.index') }}">Profiles</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('proposals.index') }}">Proposals</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('reviews.index') }}">Reviews</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('skills.index') }}">Skills</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('user agents.index') }}">User Agents</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('verifications.index') }}">Verifications</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('visitors.index') }}">Visitors</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('works.index') }}">Works</a></li>

            </ul>
        </div>
    </div>
</nav>
