@extends('layouts.main')

@section('content')
  <x-container title="Partner Details">
    <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST">
      @csrf
      @method('PATCH')
      <x-card title="">

        <x-validation-errors :errors="$errors" />

        <div class="grid gap-6 md:grid-cols-2">
          <x-label title="User">
            <select name='user_id' autocomplete="off" id="user_id" class="w-full">
            </select>
          </x-label>
          <x-label title="Partner Discount">
            <x-input value="{{ $partner->partner_discount }}" placeholder="{{ __('Discount in percent') }}"
              id="partner_discount" name="partner_discount" type="number" step="any" min="0" max="100" />
            @slot('text')
              {{ __('The discount in percent given to the partner at checkout.') }}
            @endslot
          </x-label>
          <x-label title="Registered User Discount">
            <x-input value="{{ $partner->registered_user_discount }}" placeholder="Discount in percent"
              id="registered_user_discount" name="registered_user_discount" type="number" />
            @slot('text')
              {{ __('The discount in percent given to all users registered using the partners referral link.') }}
            @endslot
          </x-label>
          <x-label title="Referral Commission">
            <x-input value="{{ $partner->referral_system_commission }}" placeholder="{{ __('Commission in percent') }}"
              id="referral_system_commission" name="referral_system_commission" type="number" step="any"
              min="-1" max="100" />
            @slot('text')
              {{ __('Override value for referral system commission. You can set it to -1 to get the default commission from settings.') }}
            @endslot
          </x-label>

        </div>
        <x-button type='submit' class="mt-4">{{ __('Submit') }}</x-button>

      </x-card>
    </form>
  </x-container>

  <script>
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
                      ${escapeHtml(data.name)} (<strong>${escapeHtml(data.email)}</strong>)
                    </span>
                `;
        },

        templateSelection: function(data) {
          return data.text ? data.text : `
                    <span class="select2-item">
                      ${escapeHtml(data.name)} (<strong>${escapeHtml(data.email)}</strong>)
                    </span>
                `;
        },
        formatSelection: function(object, container) {
          return `${escapeHtml(data.name)} (<strong>${escapeHtml(data.email)}</strong>)`;
        }

      });
    }

    $(document).ready(function() {
      @if ($partner->user_id)
        $.ajax({
          url: '/admin/users.json?user_id={{ $partner->user_id }}',
          dataType: 'json',
        }).then(function(data) {
          initUserIdSelect([data]);
        });
      @else
        initUserIdSelect();
      @endif
    });
  </script>
  <script src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
@endsection
@section('head')
  <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
@endsection
