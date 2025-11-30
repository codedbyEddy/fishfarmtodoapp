<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ (Request::is('/')) ? 'active' : '' }}" href="/">Home</a>
        </li>
        <li class="nav-item {{ (Request::is('todo/create/form')) ? 'active' : ''}}">
          <a class="nav-link" href="/todo/create/form">Create</a>
        </li>
      </ul>
    </div>
  </div>
</nav>