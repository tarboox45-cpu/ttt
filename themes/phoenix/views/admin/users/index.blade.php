@extends('layouts.main')

@section('content')
  <div class="container mx-auto grid px-6">

    <div class="flex justify-between py-6">

      <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-200">
        {{ __('Users') }}
      </h2>
      <a title="Notify users!"
        class="focus:shadow-outline-purple focus:shadow-outline-purple rounded-md border border-transparent bg-primary-600 px-3 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-primary-700 focus:outline-none active:bg-primary-600"
        href="{{ route('admin.users.notifications.index') }}">{{ __('Notify') }}</a>
    </div>
    <div class="w-full overflow-hidden rounded-lg">
      <div class="w-full overflow-x-auto">
        <table class="whitespace-no-wrap w-full" id="datatable">
          <thead>
            <tr
              class="border-b bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400">
              <th class="px-4 py-3">discordId</th>
              <th class="px-4 py-3">ip</th>
              <th class="px-4 py-3">pterodactyl_id</th>
              <th class="px-4 py-3">{{ __('Avatar') }}</th>
              <th class="px-4 py-3">{{ __('Name') }}</th>
              <th class="px-4 py-3">{{ __('Role') }}</th>
              <th class="px-4 py-3">{{ __('Email') }}</th>
              <th class="min-w-32 px-4 py-3">{{ $wallet_label }}</th>
              <th class="px-4 py-3">{{ __('Servers') }}</th>
              <th class="px-4 py-3">{{ __('Referrals') }}</th>
              <th class="px-4 py-3">{{ __('Verified') }}</th>
              <th class="px-4 py-3">{{ __('Last seen') }}</th>
              <th class="min-w-44 px-4 py-3">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody class="divide-y-2 bg-white dark:divide-gray-700 dark:bg-gray-800">

          </tbody>
        </table>
      </div>
      <x-pagination></x-pagination>
    </div>
  </div>

  <script>
    function submitResult() {
      return confirm("{{ __('Are you sure you wish to delete?') }}") !== false;
    }
    window.addEventListener("load", function() {

      window.table = $('#datatable').DataTable({
        ajax: "{{ route('admin.users.datatable') }}",
        order: [
          [11, "asc"]
        ],
        columns: [{
            data: 'discordId',
            visible: false,
            name: 'discordUser.id'
          },
          {
            data: 'pterodactyl_id',
            visible: false
          },
          {
            data: 'ip',
            visible: false
          },
          {
            data: 'avatar',
            sortable: false
          },
          {
            data: 'name'
          },
          {
            data: 'role',
            name: 'roles.name'
          },
          {
            data: 'email',
            name: 'users.email'
          },
          {
            data: 'wallet_balance',
            name: 'users.wallet_balance'
          },
          {
            data: 'servers_count',
            searchable: false
          },
          {
            data: 'referrals_count',
            searchable: false
          },
          {
            data: 'verified',
            sortable: false
          },
          {
            data: 'last_seen',
          },
          {
            data: 'actions',
            sortable: false
          },
        ]
      });
    });
  </script>
  <x-page_script></x-page_script>
@endsection
@section('head')
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.24/datatables.min.css" />
@endsection

@section('scripts')
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.24/datatables.min.js"></script>
@endsection
