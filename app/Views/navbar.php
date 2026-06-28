<div class="my-navbar">
    <nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top mr-2">
            <a class="navbar-brand" style="margin-left: 20px;" ;><?=$titre?></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        <div class="collapse navbar-collapse" id="navabarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"data-toggle="dropdown"aria-expanded="false">
                        <i class="fas fa-user"></i>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="http://localhost:1080/#/"><i class="fas fa-user-circle mr-2"></i> Mail</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/logout"><i class="fa fa-sign-out mr-2"></i> Logout</a>
                    </div>
                </li>
            </ul>
        </div>
        <a class="navbar-brand" style="margin-right: 20px;" ;><?= auth()->user()->username?></a>
        </nav>
</div>