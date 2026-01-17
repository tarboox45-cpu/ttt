@php
  $phoenixSettings = app(App\Extensions\Themes\Phoenix\PhoenixSettings::class);
@endphp

<header class="z-40 bg-white/5 backdrop-blur-xl shadow-lg border-b border-white/10 dark:border-gray-700/20 py-4 dark:bg-gray-900/30">
  <div class="container mx-auto flex h-full items-center justify-between px-6 text-gray-200 dark:text-gray-300">
    <!-- Mobile hamburger -->
    <button class="glass-button -ml-1 mr-5 rounded-lg p-2 focus:outline-none md:hidden"
      @click="toggleSideMenu" aria-label="Menu">
      <svg class="h-6 w-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd"
          d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
          clip-rule="evenodd"></path>
      </svg>
    </button>

    <!-- Useful Links -->
    <div class="hidden items-center gap-6 sm:flex">
      @foreach ($useful_links as $link)
        <div class="flex items-center gap-1.5 text-gray-300 hover:text-white transition-colors duration-200">
          <x-icon :icon="$link->icon" height="18" width="18" class="text-primary-300"></x-icon>
          <a href="{{ $link->link }}" class="text-sm font-medium" target="__blank">
            {{ $link->title }}
          </a>
        </div>
      @endforeach
    </div>

    <!-- Wallet Balance -->
    <div class="flex-1 text-center lg:text-left">
      <div class="glass-card inline-flex items-center px-4 py-2 rounded-xl">
        <svg class="mr-3 h-5 w-5 text-primary-300" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd"
            d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
            clip-rule="evenodd"></path>
        </svg>
        <span class="font-semibold text-white">{{ Currency::formatForDisplay(Auth::user()->wallet_balance) }} {{ config('app.currency', 'EGP') }}</span>
      </div>
    </div>

    <!-- Right Side Actions -->
    <ul class="flex flex-shrink-0 items-center space-x-3 sm:space-x-4">
      <!-- Theme Toggler -->
      @if (!$phoenixSettings->force_theme_mode)
        <li class="flex">
          <button class="glass-button rounded-lg p-2 focus:outline-none" @click="toggleTheme"
            aria-label="Toggle color mode">
            <template x-if="!dark">
              <svg class="h-5 w-5 text-gray-300 hover:text-yellow-300 transition-colors" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
              </svg>
            </template>
            <template x-if="dark">
              <svg class="h-5 w-5 text-gray-300 hover:text-yellow-300 transition-colors" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                  clip-rule="evenodd"></path>
              </svg>
            </template>
          </button>
        </li>
      @endif

      <!-- Profile Menu -->
      <li class="relative">
        <button class="glass-button relative rounded-full p-0.5 focus:outline-none"
          @click="toggleProfileMenu" @keydown.escape="closeProfileMenu" aria-label="Account" aria-haspopup="true">
          <div class="relative">
            <img class="h-9 w-9 rounded-full object-cover border-2 border-white/20" 
                 src="{{ Auth::user()->getAvatar() }}"
                 alt="{{ Auth::user()->name }}'s Avatar" 
                 aria-hidden="true" 
                 loading="lazy" />

            <!-- Notification badge -->
            @if (Auth::user()->unreadNotifications->count() != 0)
              <span aria-hidden="true"
                class="absolute -right-1 -top-1 inline-flex h-5 w-5 items-center justify-center rounded-full border-2 border-white/30 bg-primary-500 text-xs font-bold text-white dark:border-gray-800">
                {{ Auth::user()->unreadNotifications->count() }}
              </span>
            @endif
          </div>
        </button>

        <!-- Profile Dropdown Menu -->
        <ul x-cloak x-show="isProfileMenuOpen" x-transition:leave="transition ease-in duration-150"
          x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click.away="closeProfileMenu"
          @keydown.escape="closeProfileMenu"
          class="glass-dropdown absolute right-0 mt-3 w-60 space-y-1 rounded-2xl border border-white/10 bg-gradient-to-b from-white/10 to-white/5 p-3 shadow-2xl backdrop-blur-2xl"
          aria-label="submenu">

          <!-- User Info -->
          <li class="px-3 py-2 border-b border-white/10 mb-2">
            <div class="flex items-center">
              <img class="h-10 w-10 rounded-full border-2 border-white/20 mr-3" 
                   src="{{ Auth::user()->getAvatar() }}"
                   alt="{{ Auth::user()->name }}">
              <div>
                <p class="font-semibold text-white text-sm">{{ Auth::user()->name }}</p>
                <p class="text-gray-400 text-xs">{{ Auth::user()->email }}</p>
              </div>
            </div>
          </li>

          <!-- Profile -->
          <li>
            <a class="dropdown-item" href="{{ route('profile.index') }}">
              <svg class="dropdown-icon" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              <span>{{ __('Profile') }}</span>
            </a>
          </li>

          <!-- Preferences -->
          <li>
            <a class="dropdown-item" href="{{ route('preferences.index') }}">
              <svg class="dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                </path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                </path>
              </svg>
              <span>{{ __('Preferences') }}</span>
            </a>
          </li>

          <!-- Notifications -->
          <li>
            <a class="dropdown-item" href="{{ route('notifications.index') }}">
              <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                viewBox="0 0 24 24">
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.03 2.03 0 0 1 18 14.158V11a6 6 0 0 0-4-5.659V5a2 2 0 1 0-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9" />
              </svg>
              <span>{{ __('Notifications') }}</span>
              @if (Auth::user()->unreadNotifications->count() != 0)
                <span class="notification-badge">
                  {{ Auth::user()->unreadNotifications->count() }}
                </span>
              @endif
            </a>
          </li>

          <!-- Redeem Code -->
          <li>
            <button class="dropdown-item" @click="handleRedeemModal(); closeProfileMenu()">
              <svg class="dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122">
                </path>
              </svg>
              <span>{{ __('Redeem Code') }}</span>
            </button>
          </li>

          <!-- Log back in (if available) -->
          @if (session()->get('previousUser'))
            <li>
              <a class="dropdown-item" href="{{ route('users.logbackin') }}">
                <svg class="dropdown-icon" aria-hidden="true" fill="none" stroke-linecap="round"
                  stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                  </path>
                  <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>{{ __('Log back in') }}</span>
              </a>
            </li>
          @endif

          <!-- Logout -->
          <li class="pt-2 border-t border-white/10">
            <form method="POST" class="flex w-full" id="logout-form" action="{{ route('logout') }}">
              @csrf
              <button class="dropdown-item logout-item" onclick="document.getElementById('logout-form').submit()">
                <svg class="dropdown-icon" aria-hidden="true" fill="none" stroke-linecap="round"
                  stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                  </path>
                </svg>
                <span>Log out</span>
              </button>
            </form>
          </li>

        </ul>
      </li>
    </ul>
  </div>
</header>

<style>
  /* Glass Button Effect */
  .glass-button {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    transition: all 0.3s ease;
  }

  .glass-button:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
  }

  .glass-button:active {
    transform: translateY(0);
  }

  /* Glass Card for Credits */
  .glass-card {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 
      inset 0 1px 0 rgba(255, 255, 255, 0.1),
      0 4px 20px rgba(0, 0, 0, 0.2);
  }

  /* Glass Dropdown Menu */
  .glass-dropdown {
    background: rgba(30, 41, 59, 0.95);
    backdrop-filter: blur(30px) saturate(200%);
    -webkit-backdrop-filter: blur(30px) saturate(200%);
    border: 1px solid rgba(255, 255, 255, 0.15);
    box-shadow: 
      0 25px 50px -12px rgba(0, 0, 0, 0.5),
      0 10px 30px -15px rgba(0, 0, 0, 0.4),
      inset 0 1px 0 rgba(255, 255, 255, 0.1);
  }

  /* Dropdown Items */
  .dropdown-item {
    display: flex;
    align-items: center;
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: 0.75rem;
    font-size: 0.875rem;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9);
    transition: all 0.2s ease;
    text-decoration: none;
  }

  .dropdown-item:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    transform: translateX(4px);
  }

  .dropdown-item.logout-item:hover {
    background: rgba(239, 68, 68, 0.2);
    color: #fecaca;
  }

  .dropdown-icon {
    width: 1.25rem;
    height: 1.25rem;
    margin-right: 0.75rem;
    color: rgba(255, 255, 255, 0.6);
  }

  .dropdown-item:hover .dropdown-icon {
    color: white;
  }

  /* Notification Badge */
  .notification-badge {
    margin-left: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 1.5rem;
    min-width: 1.5rem;
    padding: 0 0.375rem;
    border-radius: 9999px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    font-size: 0.75rem;
    font-weight: 600;
  }

  /* Header Glass Effect */
  header {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 
      0 4px 30px rgba(0, 0, 0, 0.1),
      inset 0 1px 0 rgba(255, 255, 255, 0.05);
  }

  /* Dark mode adjustments */
  .dark header {
    background: rgba(15, 23, 42, 0.3);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    .glass-dropdown {
      position: fixed !important;
      top: auto !important;
      bottom: 0 !important;
      left: 0 !important;
      right: 0 !important;
      width: 100% !important;
      max-width: 100% !important;
      border-radius: 20px 20px 0 0 !important;
      margin: 0 !important;
      z-index: 99999 !important;
    }
  }
</style>
