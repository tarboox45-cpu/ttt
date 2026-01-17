@extends('layouts.main')

@section('head')
  <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.24/datatables.min.css" />
@endsection

@section('scripts')
  <script src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.24/datatables.min.js"></script>
@endsection

@section('content')
  <div class="container mx-auto grid px-6">
    <div class="mb-8 grid gap-6 md:grid-cols-3">

      <div class="col-span-2 w-full overflow-hidden">
        <h2 class="my-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
          {{ __('Ticket BlackList') }}
        </h2>
        <div class="w-full overflow-hidden rounded-lg">
          <div class="w-full overflow-x-auto">
            <table class="whitespace-no-wrap w-full" id="datatable">
              <thead>
                <tr
                  class="border-b bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400">

                  <th class="px-4 py-3">{{ __('User') }}</th>
                  <th class="px-4 py-3">{{ __('Status') }}</th>
                  <th class="px-4 py-3">{{ __('Reason') }}</th>
                  <th class="px-4 py-3">{{ __('Created At') }}</th>
                  <th class="px-4 py-3">{{ __('Actions') }}</th>

                </tr>
              </thead>
              <tbody class="divide-y bg-white dark:divide-gray-700 dark:bg-gray-800">
              </tbody>
            </table>
          </div>
          <x-pagination />
        </div>
      </div>
      <div class="w-full overflow-hidden">
        <h2 class="my-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
          {{ __('BlackList User') }}
        </h2>
        <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
          <form action="{{ route('admin.ticket.blacklist.add') }}" method="POST" class="ticket-form"
            x-init="$nextTick(() => { window.sel.update(); })">
            @csrf
            <x-label title="User">
              <select id="user_id" style="width:100%" class="custom-select" name="user_id" required autocomplete="off"
                @error('user_id') is-invalid @enderror>
              </select>
            </x-label>
            <x-label title="Reason">
              <x-input id="reason" type="text" name="reason" placeholder="Input Some Reason" required>
              </x-input>
              @slot('text')
                {{ __('Please note, the blacklist will make the user unable to make a ticket/reply again') }}
              @endslot
            </x-label>

            <x-button>{{ __('Ban') }}</x-button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.addEventListener("load", function() {
      window.table = $('#datatable').DataTable({
        ajax: "{{ route('admin.ticket.blacklist.datatable') }}",
        columns: [{
            data: 'user',
            name: 'user.name'
          },
          {
            data: 'status'
          },
          {
            data: 'reason'
          },
          {
            data: 'created_at',
            sortable: false
          },
          {
            data: 'actions',
            sortable: false
          },
        ],
      })
    });

    function initUserIdSelect(data) {
      function escapeHtml(str) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
      }

      $('#user_id').select2({
        theme: 'tailwindcss-3',
        placeholder: "Select a user",
        ajax: {

          url: '/admin/users.json',
          dataType: 'json',
          delay: 250,

          data: function(params) {
            return {
              filter: {
                email: params.term
              },
              page: params.page,
            };
          },

          processResults: function(data, params) {
            return {
              results: data
            };
          },

          cache: true,
        },

        data: data,
        minimumInputLength: 2,

        escapeMarkup: function(markup) {
          return markup;
        },
        templateResult: function(data) {
          if (data.loading) return escapeHtml(data.text);
          return `
                    <span class="select2-item text-sm">
                      ${escapeHtml(data.name)} (${escapeHtml(data.email)})
                    </span>
                `;
        },

        templateSelection: function(data) {
          return data.text ? data.text : `
                    <span class="select2-item">
                      ${escapeHtml(data.name)} (${escapeHtml(data.email)})
                    </span>
                `;
        },
        formatSelection: function(object, container) {
          return `${escapeHtml(data.name)} (${escapeHtml(data.email)})`;
        }

      });
    }

    $(document).ready(function() {
      @if (old('user_id'))
        $.ajax({
          url: "/admin/users.json?user_id={{ old('user_id') }}",
          dataType: 'json',
        }).then(function(data) {
          initUserIdSelect([data]);
        });
      @else
        initUserIdSelect();
      @endif
    });
  </script>
  <x-page_script></x-page_script>
  <script src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
@endsection
@section('head')
  <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
@endsection
