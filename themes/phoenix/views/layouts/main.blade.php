@php
    $vite = app(\Illuminate\Foundation\Vite::class);
    $vite->useBuildDirectory('themes/phoenix');
    $website_settings = app(App\Settings\WebsiteSettings::class);
    $general_settings = app(App\Settings\GeneralSettings::class);
    $phoenixSettings = app(App\Extensions\Themes\Phoenix\PhoenixSettings::class);
@endphp

<!DOCTYPE html>
<html @if (!$phoenixSettings->force_theme_mode) :class="{ 'dark': dark }" @endif x-data="data"
  lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="{{ $website_settings->seo_title }}" property="og:title">
  <meta content="{{ $website_settings->seo_description }}" property="og:description">
  <meta
    content='{{ \Illuminate\Support\Facades\Storage::disk('public')->exists('logo.png') ? asset('storage/logo.png') : asset('images/ctrlpanel_logo.png') }}'
    property="og:image">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <title>X-Host | Premium Cloud Hosting</title>
  
  <link rel="icon"
    href="{{ \Illuminate\Support\Facades\Storage::disk('public')->exists('favicon.ico') ? asset('storage/favicon.ico') : asset('favicon.ico') }}"
    type="image/x-icon">

  <style>
    :root {
      --primary: #4f46e5;
      --primary-light: #6366f1;
      --primary-dark: #4338ca;
      --secondary: #10b981;
      --secondary-dark: #059669;
      --error: #ef4444;
      --warning: #f59e0b;
      --glass-bg: rgba(255, 255, 255, 0.03);
      --glass-border: rgba(255, 255, 255, 0.1);
      --text-light: #f8fafc;
      --text-muted: #cbd5e1;
      --background-gradient: linear-gradient(
        135deg,
        rgba(15, 23, 42, 0.95) 0%,
        rgba(30, 41, 59, 0.92) 50%,
        rgba(15, 23, 42, 0.95) 100%
      );
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      width: 100%;
      overflow-x: hidden;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: 
        radial-gradient(circle at 20% 30%, rgba(79, 70, 229, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(16, 185, 129, 0.08) 0%, transparent 50%),
        url('https://f.top4top.io/p_364615hr30.jpg') no-repeat center center fixed;
      background-size: cover;
      color: var(--text-light);
      min-height: 100vh;
      position: relative;
    }

    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--background-gradient);
      z-index: -1;
      pointer-events: none;
    }

    [x-cloak] {
      display: none !important;
    }

    /* ===== MAIN LAYOUT CONTAINER ===== */
    .main-layout {
      display: flex;
      min-height: 100vh;
      width: 100%;
      position: relative;
      background: rgba(255, 255, 255, 0.02);
      isolation: isolate;
    }

    /* ===== MAIN CONTENT WRAPPER ===== */
    .main-content-wrapper {
      flex: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      width: 100%;
      position: relative;
      z-index: 1;
      transition: margin-left 0.3s ease;
    }

    /* ===== HEADER ===== */
    .header-container {
      position: sticky;
      top: 0;
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      z-index: 40;
      width: 100%;
    }

    /* ===== CONTENT AREA ===== */
    .content-area-main {
      flex: 1;
      padding: 2rem;
      overflow-y: auto;
      background: rgba(255, 255, 255, 0.01);
      position: relative;
      z-index: 1;
    }

    /* ===== FOOTER ===== */
    .footer-container {
      padding: 1.5rem 2rem;
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      text-align: center;
      color: var(--text-muted);
      font-size: 0.9rem;
      position: relative;
      z-index: 10;
      width: 100%;
    }

    .footer-content {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.5rem;
    }

    .footer-brand {
      font-size: 0.9rem;
      color: var(--text-muted);
    }

    .footer-link {
      color: var(--primary-light);
      text-decoration: none;
      transition: color 0.2s ease;
      font-weight: 500;
    }

    .footer-link:hover {
      color: var(--primary);
      text-decoration: underline;
    }

    /* ===== PAGE HEADER ===== */
    .page-header {
      margin-bottom: 2rem;
      position: relative;
      z-index: 2;
    }

    .page-title {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--text-light);
      margin-bottom: 0.5rem;
    }

    .page-subtitle {
      color: var(--text-muted);
      font-size: 0.9rem;
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (min-width: 768px) {
      .main-content-wrapper {
        margin-left: 16rem; /* 64 = 16rem */
        width: calc(100% - 16rem);
      }
    }

    @media (max-width: 767px) {
      .content-area-main {
        padding: 1rem;
      }
      
      .footer-container {
        padding: 1rem;
      }
    }

    /* ===== GLASS EFFECTS ===== */
    .glass-panel {
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(40px) saturate(200%);
      -webkit-backdrop-filter: blur(40px) saturate(200%);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 12px;
      box-shadow: 
        0 25px 60px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1),
        0 0 0 1px rgba(255, 255, 255, 0.03);
      position: relative;
      z-index: 10;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(30px) saturate(180%);
      -webkit-backdrop-filter: blur(30px) saturate(180%);
      border: 1px solid rgba(255, 255, 255, 0.06);
      border-radius: 12px;
      box-shadow: 
        0 15px 40px rgba(0, 0, 0, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.05);
      position: relative;
      z-index: 5;
    }

    /* ===== DROPDOWN FIXES ===== */
    .profile-dropdown-container {
      position: relative !important;
      z-index: 10000 !important;
      isolation: isolate !important;
    }

    .profile-dropdown-menu {
      position: absolute !important;
      top: 100% !important;
      right: 0 !important;
      z-index: 10001 !important;
      margin-top: 0.5rem !important;
      min-width: 12rem !important;
      background: rgba(30, 41, 59, 0.98) !important;
      backdrop-filter: blur(30px) saturate(200%) !important;
      -webkit-backdrop-filter: blur(30px) saturate(200%) !important;
      border: 1px solid rgba(255, 255, 255, 0.15) !important;
      border-radius: 12px !important;
      box-shadow: 
        0 25px 50px rgba(0, 0, 0, 0.4),
        0 10px 30px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
      overflow: visible !important;
      pointer-events: auto !important;
    }

    @media (max-width: 768px) {
      .profile-dropdown-menu {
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

    /* ===== SWEETALERT CUSTOMIZATION ===== */
    .swal2-popup {
      background: rgba(30, 41, 59, 0.95) !important;
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      color: var(--text-light) !important;
      border-radius: 20px !important;
      z-index: 999999 !important;
    }

    .swal2-title {
      color: var(--text-light) !important;
    }

    .swal2-input {
      background: rgba(255, 255, 255, 0.05) !important;
      border: 1px solid rgba(255, 255, 255, 0.1) !important;
      color: #000000 !important;
      border-radius: 12px !important;
    }

    .swal2-confirm {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%) !important;
      border: none !important;
      border-radius: 12px !important;
    }

    .swal2-cancel {
      background: rgba(255, 255, 255, 0.05) !important;
      border: 1px solid rgba(255, 255, 255, 0.1) !important;
      color: var(--text-muted) !important;
      border-radius: 12px !important;
    }

    /* ===== UTILITY CLASSES ===== */
    .content-visible {
      opacity: 1 !important;
      visibility: visible !important;
    }

    .overflow-visible-force {
      overflow: visible !important;
    }

    .pointer-events-all {
      pointer-events: all !important;
    }
/* ===== ULTRA GLASS EFFECT FOR SIDEBAR ===== */
.glass-sidebar {
  background: rgba(255, 255, 255, 0.07) !important;
  backdrop-filter: blur(30px) saturate(200%) !important;
  -webkit-backdrop-filter: blur(30px) saturate(200%) !important;
  border-right: 1px solid rgba(255, 255, 255, 0.18) !important;
  box-shadow: 
    inset 1px 0 0 rgba(255, 255, 255, 0.1),
    inset -1px 0 0 rgba(255, 255, 255, 0.05),
    0 25px 50px -12px rgba(0, 0, 0, 0.5),
    0 10px 30px -15px rgba(0, 0, 0, 0.4) !important;
  position: relative;
  overflow: hidden;
}

.glass-sidebar::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 1px;
  background: linear-gradient(
    90deg,
    transparent,
    rgba(255, 255, 255, 0.3),
    transparent
  );
}

.glass-sidebar::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: 
    radial-gradient(
      circle at 20% 80%,
      rgba(79, 70, 229, 0.15) 0%,
      transparent 50%
    ),
    radial-gradient(
      circle at 80% 20%,
      rgba(16, 185, 129, 0.1) 0%,
      transparent 50%
    );
  pointer-events: none;
  z-index: -1;
}

.dark .glass-sidebar {
  background: rgba(15, 23, 42, 0.35) !important;
  backdrop-filter: blur(30px) saturate(180%) !important;
  -webkit-backdrop-filter: blur(30px) saturate(180%) !important;
  border-right: 1px solid rgba(255, 255, 255, 0.12) !important;
}

/* تحسينات للمحتوى داخل الـ sidebar */
.sidebar-content {
  position: relative;
  z-index: 1;
  height: 100%;
  padding: 1rem 0;
}

.sidebar-content * {
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

/* تأثيرات النصوص */
.sidebar-text {
  color: rgba(255, 255, 255, 0.95) !important;
}

.dark .sidebar-text {
  color: rgba(255, 255, 255, 0.95) !important;
}

/* تأثيرات الروابط والأزرار */
.sidebar-link {
  transition: all 0.3s ease;
  border-radius: 0.5rem;
  margin: 0.25rem 0.75rem;
}

.sidebar-link:hover {
  background: rgba(255, 255, 255, 0.15) !important;
  transform: translateX(4px);
  box-shadow: 
    0 4px 12px rgba(0, 0, 0, 0.2),
    inset 0 1px 0 rgba(255, 255, 255, 0.1);
}
  </style>

  <!-- External Dependencies -->
  @vite('js/pace.js')
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
  
  <script src="https://code.jquery.com/jquery-3.6.1.min.js"
    integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
  
  @yield('head')
  @vite(['css/app.css', 'js/app.js', 'js/focus-trap.js'])
  <x-phoenix />
</head>

<body class="dark:bg-gray-900">
  <!-- Main Layout Container -->
  <div class="main-layout">
    <!-- Desktop Sidebar (Fixed, always visible on desktop) -->
    @include('includes.desktop-sidebar')

    <!-- Mobile Sidebar (Hidden by default, shown via Alpine) -->
    @include('includes.mobile-sidebar')

    <!-- Main Content Area -->
    <div class="main-content-wrapper">
      <!-- Header -->
      <div class="header-container">
        @include('includes.header')
      </div>

      <!-- Main Content -->
      <main class="content-area-main">
        <!-- Page Header -->
        <div class="page-header">
          <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
          <p class="page-subtitle">@yield('page-subtitle', 'Premium Cloud Hosting Control Panel')</p>
        </div>

        <!-- Page Content -->
        <div class="content-visible overflow-visible-force">
          @yield('content')
        </div>
      </main>

      <!-- Footer -->
      <footer class="footer-container">
        <div class="footer-content">
          <div class="footer-brand">
            Premium Cloud Hosting © 2021–{{ date('Y') }} • All Rights Reserved
          </div>
          <div>
            Powered by <a href="https://wa.me/+201225655220" target="_blank" class="footer-link">X-Host</a>
          </div>
        </div>
      </footer>
    </div>
  </div>

  <!-- JavaScript remains unchanged -->
  <script>
    $(document).ready(function() {
      $('[data-toggle="popover"]').popover();

      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });
      
      // ✅ إضافة event listener للتأكد من ظهور الـ dropdown
      document.addEventListener('click', function(e) {
        const dropdowns = document.querySelectorAll('[x-data*="dropdown"]');
        dropdowns.forEach(dropdown => {
          if (dropdown.contains(e.target)) {
            // تأكد من أن الـ dropdown في المقدمة
            dropdown.style.zIndex = '10000';
          }
        });
      });
    });

    $(document).on('alpine:init', () => {
      Alpine.magic('currency', () => {
        return {
          format: (amount) => {
            return (amount / 1000);
          },
        }
      });
    });
  </script>

  {{-- ✅ Redeem voucher code (SweetAlert) with black text --}}
  <script>
    function handleRedeemModal() {
      Swal.fire({
        title: "{{ __('Redeem voucher code') }}",
        input: "text",
        inputPlaceholder: "SUMMER",
        inputLabel: "Code",
        inputAttributes: {
          autocomplete: "off",
          name: "voucher_code",
          style: "color: #000000 !important;"
        },

        showCancelButton: true,
        confirmButtonText: "{{ __('Redeem') }}",
        cancelButtonText: "{{ __('Cancel') }}",
        reverseButtons: true,

        showLoaderOnConfirm: true,
        preConfirm: async (code) => {
          try {
            code = (code || "").trim();
            if (!code) {
              Swal.showValidationMessage("{{ __('Please enter a voucher code') }}");
              return false;
            }

            const response = await fetch("{{ route('voucher.redeem') }}", {
              method: "POST",
              headers: {
                "Accept": "application/json",
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({ code })
            });

            let data = {};
            try { data = await response.json(); } catch (e) {}

            if (!response.ok) {
              const msg =
                data.message ||
                (data.errors ? Object.values(data.errors).flat().join("<br>") : null) ||
                "{{ __('Redeem failed') }}";

              Swal.showValidationMessage(msg);
              return false;
            }

            return data;
          } catch (error) {
            Swal.showValidationMessage(`{{ __('Request failed:') }} ${error}`);
            return false;
          }
        },

        allowOutsideClick: () => !Swal.isLoading()
      }).then((result) => {
        if (!result.isConfirmed || !result.value) return;

        const successMsg = result.value.success || "{{ __('Voucher redeemed successfully') }}";

        Swal.fire({
          title: successMsg,
          icon: 'success',
          position: 'bottom-end',
          showConfirmButton: false,
          background: '#343a40',
          toast: true,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
        });
      });
    }
  </script>

  <script>
    window.addEventListener('load', () => {
      @if (Session::has('error'))
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          background: '#343a40',
          html: '{{ Session::get('error') }}',
        })
      @endif

      @if (Session::has('success'))
        Swal.fire({
          icon: 'success',
          title: '{{ Session::get('success') }}',
          position: 'bottom-end',
          showConfirmButton: false,
          background: '#343a40',
          toast: true,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
        })
      @endif

      @if (Session::has('info'))
        Swal.fire({
          icon: 'info',
          title: '{{ Session::get('info') }}',
          position: 'bottom-end',
          showConfirmButton: false,
          background: '#343a40',
          toast: true,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
        })
      @endif

      @if (Session::has('warning'))
        Swal.fire({
          icon: 'warning',
          title: '{{ Session::get('warning') }}',
          position: 'bottom-end',
          showConfirmButton: false,
          toast: true,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
          }
        })
      @endif
    });
  </script>

  @vite('js/iconify-icon.js')
  @yield('scripts')
</body>
</html>