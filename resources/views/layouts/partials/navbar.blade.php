<div class="header-main px-3 px-lg-4">
  <a id="menuSidebar" href="#" class="menu-link me-3 me-lg-4"><i class="ri-menu-2-fill"></i></a>

  <div class="form-search me-auto">
    <input type="text" class="form-control" placeholder="Search">
    <i class="ri-search-line"></i>
  </div><!-- form-search -->

  <div class="dropdown dropdown-skin">
    <a href="" class="dropdown-link" data-bs-toggle="dropdown" data-bs-auto-close="outside"><i class="ri-settings-3-line"></i></a>
    <div class="dropdown-menu dropdown-menu-end mt-10-f">
      <label>Skin Mode</label>
      <nav id="skinMode" class="nav nav-skin">
        <a href="" class="nav-link active">Light</a>
        <a href="" class="nav-link">Dark</a>
      </nav>
      <hr>
      <!-- <label>Sidebar Skin</label>
      <nav id="sidebarSkin" class="nav nav-skin">
        <a href="" class="nav-link active">Default</a>
        <a href="" class="nav-link">Prime</a>
        <a href="" class="nav-link">Dark</a>
      </nav>
      <hr>
      <label>Direction</label>
      <nav id="layoutDirection" class="nav nav-skin">
        <a href="" class="nav-link active">LTR</a>
        <a href="" class="nav-link">RTL</a>
      </nav> -->
    </div><!-- dropdown-menu -->
  </div><!-- dropdown -->

  <div class="dropdown dropdown-notification ms-3 ms-xl-4">
    <a href="" class="dropdown-link" data-bs-toggle="dropdown" data-bs-auto-close="outside"><small>3</small><i class="ri-notification-3-line"></i></a>
    <div class="dropdown-menu dropdown-menu-end mt-10-f me--10-f">
      <div class="dropdown-menu-header">
        <h6 class="dropdown-menu-title">Notifications</h6>
      </div><!-- dropdown-menu-header -->
      <ul class="list-group">
        <li class="list-group-item">
          <div class="avatar online"><img src="{{ asset('build/assets/img/img10.jpg') }}" alt=""></div>
          <div class="list-group-body">
            <p><strong>System</strong> New user registered</p>
            <span>{{ now()->format('M d H:i') }}</span>
          </div><!-- list-group-body -->
        </li>
        <li class="list-group-item">
          <div class="avatar online"><img src="{{ asset('build/assets/img/img11.jpg') }}" alt=""></div>
          <div class="list-group-body">
            <p><strong>System</strong> Database backup completed</p>
            <span>{{ now()->subHours(2)->format('M d H:i') }}</span>
          </div><!-- list-group-body -->
        </li>
        <li class="list-group-item">
          <div class="avatar online"><img src="{{ asset('build/assets/img/img14.jpg') }}" alt=""></div>
          <div class="list-group-body">
            <p><strong>System</strong> New content uploaded</p>
            <span>{{ now()->subHours(4)->format('M d H:i') }}</span>
          </div><!-- list-group-body -->
        </li>
      </ul>
      <div class="dropdown-menu-footer">
        <a href="#">View All Notifications</a>
      </div><!-- dropdown-menu-footer -->
    </div><!-- dropdown-menu -->
  </div><!-- dropdown -->

  <div class="dropdown dropdown-profile ms-3 ms-xl-4">
    <a href="" class="dropdown-link" data-bs-toggle="dropdown" data-bs-auto-close="outside"><div class="avatar online"><img src="{{ asset('build/assets/img/img1.jpg') }}" alt=""></div></a>
    <div class="dropdown-menu dropdown-menu-end mt-10-f">
      <div class="dropdown-menu-body">
        <div class="avatar avatar-xl online mb-3"><img src="{{ asset('build/assets/img/img1.jpg') }}" alt=""></div>
        <h6 class="mb-1">{{ Auth::user()->name ?? 'User' }}</h6>
        <p class="fs-sm text-secondary mb-3">{{ Auth::user()->email ?? 'user@example.com' }}</p>
        <hr>
        <nav class="nav">
          <a href="{{ route('profile.edit') }}"><i class="ri-user-3-line"></i> My Profile</a>
          <a href="#"><i class="ri-notification-3-line"></i> Notifications</a>
          <a href="#"><i class="ri-settings-3-line"></i> Settings</a>
          <hr>
          <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="ri-logout-box-r-line"></i> Log Out
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
          </form>
        </nav>
      </div><!-- dropdown-menu-body -->
    </div><!-- dropdown-menu -->
  </div><!-- dropdown -->
</div><!-- header-main -->
