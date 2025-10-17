<div class="sidebar">
  <div class="sidebar-header">
    <a href="{{ route('launcher') }}" class="sidebar-logo">
        <img src="{{URL::asset('build/assets/img/logo-elp.png')}}" class="img-logo">
    </a>
  </div><!-- sidebar-header -->
  
  <div id="sidebarMenu" class="sidebar-body">
    @if(isset($activeModule) && $activeModule)
      @if(isset($menus) && $menus->count() > 0)
        @php
          $groupedMenus = $menus->groupBy('group');
        @endphp
        @foreach($groupedMenus as $group => $groupMenus)
          <div class="nav-group show">
            <a href="#" class="nav-label">{{ ucfirst($group) }}</a>
            <ul class="nav nav-sidebar">
              @foreach($groupMenus as $menu)
                @if($menu->route && Auth::user()->can($menu->route))
                  <li class="nav-item">
                    <a href="{{ $menu->getFullUrlAttribute() }}" class="nav-link {{ request()->routeIs($menu->route) ? 'active' : '' }}">
                      <i class="{{ $menu->icon ?? 'ri-circle-line' }}"></i> <span>{{ $menu->name }}</span>
                    </a>
                  </li>
                @elseif(!$menu->route)
                  {{-- External links or menu without route --}}
                  <li class="nav-item">
                    <a href="{{ $menu->getFullUrlAttribute() }}" class="nav-link {{ request()->routeIs($menu->route) ? 'active' : '' }}">
                      <i class="{{ $menu->icon ?? 'ri-circle-line' }}"></i> <span>{{ $menu->name }}</span>
                    </a>
                  </li>
                @endif
              @endforeach
            </ul>
          </div><!-- nav-group -->
        @endforeach
      @else
        <div class="nav-group show">
          <a href="#" class="nav-label">{{ $activeModule['name'] }}</a>
          <ul class="nav nav-sidebar">
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="ri-dashboard-line"></i> <span>Dashboard</span>
              </a>
            </li>
          </ul>
        </div><!-- nav-group -->
      @endif
    @else
      <div class="nav-group show">
        <a href="#" class="nav-label">General</a>
        <ul class="nav nav-sidebar">
          <li class="nav-item">
            <a href="{{ route('launcher') }}" class="nav-link {{ request()->routeIs('launcher') ? 'active' : '' }}">
              <i class="ri-apps-line"></i> <span>Launcher</span>
            </a>
          </li>
        </ul>
      </div><!-- nav-group -->
    @endif
    
    <div class="nav-group show">
      <a href="#" class="nav-label">Account</a>
      <ul class="nav nav-sidebar">
        <li class="nav-item">
          <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="ri-user-settings-line"></i> <span>Profile</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="{{ route('launcher') }}" class="nav-link">
            <i class="ri-apps-line"></i> <span>Back to Launcher</span>
          </a>
        </li>
      </ul>
    </div><!-- nav-group -->
  </div><!-- sidebar-body -->
  
  <div class="sidebar-footer">
    <div class="sidebar-footer-top">
      <div class="sidebar-footer-thumb">
        <img src="{{ asset('build/assets/img/img1.jpg') }}" alt="">
      </div><!-- sidebar-footer-thumb -->
      <div class="sidebar-footer-body">
        <h6><a href="{{ route('profile.edit') }}">{{ Auth::user()->name ?? 'User' }}</a></h6>
        <p>{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</p>
      </div><!-- sidebar-footer-body -->
      <a id="sidebarFooterMenu" href="" class="dropdown-link"><i class="ri-arrow-down-s-line"></i></a>
    </div><!-- sidebar-footer-top -->
    <div class="sidebar-footer-menu">
      <nav class="nav">
        <a href="{{ route('profile.edit') }}"><i class="ri-edit-2-line"></i> Edit Profile</a>
        <a href="#"><i class="ri-notification-3-line"></i> Notifications</a>
        <a href="#"><i class="ri-settings-3-line"></i> Settings</a>
        <hr>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-link text-start p-0 w-100">
            <i class="ri-logout-box-r-line"></i> Log Out
          </button>
        </form>
      </nav>
    </div><!-- sidebar-footer-menu -->
  </div><!-- sidebar-footer -->
</div><!-- sidebar -->
