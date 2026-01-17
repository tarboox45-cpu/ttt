@extends('layouts.main')

@section('head')
  <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
@endsection

@section('scripts')
  <script src="{{ asset('plugins/select2/js/select2.min.js') }}"></script>
@endsection

@section('content')
  <x-container title="Products">

    <form action="{{ route('admin.products.store') }}" method="POST">
      @csrf
      <div class="grid gap-6 md:grid-cols-2">
        <x-card title="Details">

          <x-validation-errors :errors="$errors" />

          <x-checkbox title="Disabled" value="true" id="disabled" name="disabled">
            {{ __('Will hide this option from being selected') }}
          </x-checkbox>

          <div class="grid gap-6 md:grid-cols-2">
            <x-label title="Name">
              <x-input required value="{{ $product->name ?? old('name') }}" id="name" name="name"
                type="text" />
            </x-label>
            <x-label title="Description" text="{{ __('This is what the users sees') }}">
              <x-textarea required id="description" name="description">{{ $product->description ?? old('description') }}
              </x-textarea>
            </x-label>
            <x-label title="Billing Period">
              <x-select requried name='billing_period' autocomplete="off">
                <option value="hourly" selected>
                  {{ __('Hourly') }}
                </option>
                <option value="daily">
                  {{ __('Daily') }}
                </option>
                <option value="weekly">
                  {{ __('Weekly') }}
                </option>
                <option value="monthly">
                  {{ __('Monthly') }}
                </option>
                <option value="quarterly">
                  {{ __('Quarterly') }}
                </option>
                <option value="half-annually">
                  {{ __('Half Annually') }}
                </option>
                <option value="annually">
                  {{ __('Annually') }}
                </option>
              </x-select>
              @slot('text')
                {{ __('Period when the user will be charged for the given price') }}
              @endslot
            </x-label>
            <x-label title="Default Billing Priority">
              <x-select requried name='default_billing_priority' autocomplete="off">
                @foreach (App\Enums\BillingPriority::options() as $value => $label)
                  <option value="{{ $value }}" @selected(old('default_billing_priority', $product->default_billing_priority->value ?? '') == $value || $value == App\Enums\BillingPriority::MEDIUM->value)>
                    {{ $label }}
                  </option>
                @endforeach
              </x-select>
              @slot('text')
                {{ __('Defines the priority at which the servers in this product will be charged.') }}
              @endslot
            </x-label>
            <x-label title="Price in {{ $credits_display_name }}">
              <x-input required
                value="{{ old('price', isset($product) ? Currency::formatForForm($product->price) : '') }}"
                id="price" name="price" step=".01" type="number" />
            </x-label>
            <x-label title="Minimum {{ $credits_display_name }}">
              <x-input requried
                value="{{ old('minimum_credits', isset($product) && $product->minimum_credits ? Currency::formatForForm($product->minimum_credits) : null) }}"
                id="minimum_credits" name="minimum_credits" type="number" />
              @slot('text')
                {{ __('Setting to empty will use the value from configuration.') }}
              @endslot
            </x-label>
            <x-label title="CPU">
              <x-input required value="{{ $product->cpu ?? old('cpu') }}" id="cpu" name="cpu" type="number" />
            </x-label>
            <x-label title="Disk">
              <x-input required value="{{ $product->disk ?? (old('disk') ?? 1000) }}" id="disk" name="disk"
                type="number" />
            </x-label>
            <x-label title="Memory">
              <x-input required value="{{ $product->memory ?? old('memory') }}" id="memory" name="memory"
                type="number" />
            </x-label>
            <x-label title="IO">
              <x-input requried value="{{ $product->io ?? (old('io') ?? 500) }}" id="io" name="io"
                type="number" />
            </x-label>
            <x-label title="Swap">
              <x-input required value="{{ $product->swap ?? old('swap') }}" id="swap" name="swap"
                type="number" />
            </x-label>
            <x-label title="Serverlimit">
              <x-input requried value="{{ $product->serverlimit ?? (old('serverlimit') ?? 0) }}" id="serverlimit"
                name="serverlimit" type="number" />
              @slot('text')
                {{ __('The maximum amount of Servers that can be created with this Product per User. 0 = unlimited') }}
              @endslot
            </x-label>
          </div>
          <div class="flex gap-4">
            <x-label title="Allocations">
              <x-input requried value="{{ $product->allocations ?? (old('allocations') ?? 0) }}" id="allocations"
                name="allocations" type="number" />
            </x-label>
            <x-label title="Databases">
              <x-input requried value="{{ $product->databases ?? (old('databases') ?? 1) }}" id="databases"
                name="databases" type="number" />
            </x-label>
            <x-label title="Backups">
              <x-input requried value="{{ $product->backups ?? (old('backups') ?? 1) }}" id="backups" name="backups"
                type="number" />
            </x-label>
          </div>
          <x-checkbox title="OOM Killer" value="true" id="oom_killer" name="oom_killer">
            {{ __('Enable or Disable the OOM Killer for this Product.') }}
          </x-checkbox>

          <x-button type='submit' class="mt-4">{{ __('Submit') }}</x-button>

        </x-card>

        <x-card title="{{ __('Product Linking') }}">
          <p class="text-sm">{{ __('Link your products to nodes and eggs to create dynamic pricing for each option') }}
          </p>
          <br>

          <x-label title="Select Nodes">
            <div>
              <select required id="nodes" style="width:100%"
                class="custom-select wide @error('nodes') is-invalid @enderror" name="nodes[]" multiple="multiple"
                autocomplete="off">
                @foreach ($locations as $location)
                  <optgroup label="{{ $location->name }}">
                    @foreach ($location->nodes as $node)
                      <option @if (isset($product)) @if ($product->nodes->contains('id', $node->id)) selected @endif
                        @endif
                        value="{{ $node->id }}">{{ $node->name }}</option>
                    @endforeach
                  </optgroup>
                @endforeach
              </select>
            </div>

            @slot('text')
              {{ __('This product will only be available for these nodes') }}
            @endslot
          </x-label>

          <x-label title="Eggs">
            <div class="flex">
              <select id="eggs" style="width:100%" class="custom-select wide @error('eggs') is-invalid @enderror"
                name="eggs[]" multiple="multiple" autocomplete="off">
                @foreach ($nests as $nest)
                  <optgroup label="{{ $nest->name }}">
                    @foreach ($nest->eggs as $egg)
                      <option @if (isset($product) && $product->eggs->contains('id', $egg->id)) selected @endif value="{{ $egg->id }}">
                        {{ $egg->name }}</option>
                    @endforeach
                  </optgroup>
                @endforeach
              </select>
            </div>

            <div class="mt-2 flex gap-2">
              <x-button size="small" type="button" id="select-all-eggs">{{ __('Select All') }}</x-button>
              <x-button size="small" type="button" id="deselect-all-eggs">{{ __('Deselect All') }}</x-button>
            </div>

            @slot('text')
              {{ __('This product will only be available for these eggs') }}
            @endslot
          </x-label>

          <p class="text-gray-500">
            {{ __('No Eggs or Nodes shown?') }} <a href="{{ route('admin.overview.sync') }}"
              class="text-primary-600 underline">{{ __('Sync now') }}</a>
          </p>

        </x-card>

      </div>
    </form>
  </x-container>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      $('[data-toggle="popover"]').popover();
      $('.custom-select').select2({
        theme: 'tailwindcss-3',
        closeOnSelect: false,
        minimumResultsForSearch: -1
      });

      document.getElementById('select-all-eggs').addEventListener('click', function() {
        $('#eggs option').prop('selected', true);
        $('#eggs').trigger('change');
      });

      document.getElementById('deselect-all-eggs').addEventListener('click', function() {
        $('#eggs option').prop('selected', false);
        $('#eggs').trigger('change');
      });
    });
  </script>
@endsection
