@extends('layouts.main')

@section('content')
  <x-container title="Server Settings">
    <div class="mb-8 grid gap-6 md:grid-cols-2 xl:grid-cols-4">

      <div class="flex items-center rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
        <div class="mr-4 rounded-full bg-orange-100 p-3 text-orange-500 dark:bg-orange-500 dark:text-orange-100">
          <!-- heroicons icon -->
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01">
            </path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('Server Name') }}
          </p>
          <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $server->name }}
          </p>
        </div>
      </div>
      <x-modal title="{{ __('Renew Server') }}" btnTitle="{{ __('Renew') }}"
        btnClass="bg-primary-600 active:bg-primary-600 hover:bg-primary-700 focus:outline-none focus:shadow-outline-purple">
        @slot('content')
          <form action="{{ route('servers.renew', ['server' => $server->id]) }}" method="POST" id="renew-form">
            @csrf
            <x-label title="{{ __('Billing period') }}">
              <x-select name="period_key" required>
                @foreach ($billing_periods as $periodKey => $seconds)
                  <option value="{{ $periodKey }}">{{ ucfirst($periodKey) }}</option>
                @endforeach
              </x-select>
            </x-label>
          </form>
        @endslot
        @slot('buttons')
          <x-button
            class="focus:shadow-outline-purple w-full rounded-lg border border-transparent bg-primary-600 px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-primary-700 focus:outline-none active:bg-primary-600 sm:w-auto sm:px-4 sm:py-2"
            type="button" onclick="document.querySelector('#renew-form').submit()">
            {{ __('Renew') }}
          </x-button>
        @endslot
      </x-modal>

      <x-modal title="{{ __('Update Resources') }}" btnTitle="{{ __('Update Resources') }}"
        btnClass="ml-4 bg-indigo-600 active:bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:shadow-outline-purple">
        @slot('content')
          <form action="{{ route('servers.resources', ['server' => $server->id]) }}" method="POST" id="resources-form">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
              <x-label title="{{ __('CPU') }}">
                <x-input name="cpu" type="number" min="1" value="{{ $server->custom_cpu ?? $server->product->cpu }}" />
              </x-label>
              <x-label title="{{ __('Memory (MB)') }}">
                <x-input name="memory" type="number" min="1" value="{{ $server->custom_memory ?? $server->product->memory }}" />
              </x-label>
              <x-label title="{{ __('Disk (MB)') }}">
                <x-input name="disk" type="number" min="1" value="{{ $server->custom_disk ?? $server->product->disk }}" />
              </x-label>
            </div>
          </form>
        @endslot
        @slot('buttons')
          <x-button
            class="focus:shadow-outline-purple w-full rounded-lg border border-transparent bg-indigo-600 px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-indigo-700 focus:outline-none active:bg-indigo-600 sm:w-auto sm:px-4 sm:py-2"
            type="button" onclick="document.querySelector('#resources-form').submit()">
            {{ __('Save') }}
          </x-button>
        @endslot
      </x-modal>

      <div class="flex items-center rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
        <div class="mr-4 rounded-full bg-green-100 p-3 text-green-500 dark:bg-green-500 dark:text-green-100">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z">
            </path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
            CPU
          </p>
          <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
            @php($cpuLimit = $server->custom_cpu ?? $server->product->cpu)
            @if ($cpuLimit == 0)
              {{ __('Unlimited') }}
            @else
              {{ $cpuLimit }} %
            @endif
          </p>
        </div>
      </div>

      <div class="flex items-center rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
        <div class="mr-4 rounded-full bg-blue-100 p-3 text-blue-500 dark:bg-blue-500 dark:text-blue-100">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Memory
          </p>
          <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
            @php($memoryLimit = $server->custom_memory ?? $server->product->memory)
            @if ($memoryLimit == 0)
              {{ __('Unlimited') }}
            @else
              {{ $memoryLimit }}MB
            @endif
          </p>
        </div>
      </div>

      <div class="flex items-center rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
        <div class="mr-4 rounded-full bg-violet-100 p-3 text-violet-500 dark:bg-violet-500 dark:text-violet-100">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z">
            </path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('STORAGE') }}
          </p>
          <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
            @php($diskLimit = $server->custom_disk ?? $server->product->disk)
            @if ($diskLimit == 0)
              {{ __('Unlimited') }}
            @else
              {{ $diskLimit }}MB
            @endif
          </p>
        </div>
      </div>
    </div>

    <x-card title="Server Information">
      <div class="mb-8 grid gap-6 md:grid-cols-2">
        <div class="w-full overflow-x-auto rounded-lg shadow-sm">
          <table class="whitespace-no-wrap w-full">
            <tbody class="divide-y bg-white dark:divide-gray-700 dark:bg-gray-800">
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Server ID') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ $server->id }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Pterodactyl ID') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ $server->identifier }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Monthly Price') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ Currency::formatForDisplay($server->product->getMonthlyPrice()) }} {{ $server->product->currency_code ?? 'EGP' }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Paid Until') }}
                    </p>
                  </div>
                </td>
                <td class="px-4 py-3 text-sm">
                  {{ $server->paid_until ? $server->paid_until->format('Y-m-d H:i') : __('Not paid') }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Current Billing Priority') }}
                    </p>
                  </div>
                </td>

                <td class="flex items-center gap-2 px-4 py-3 text-sm">
                  <span>
                    {{ $server->effective_billing_priority->label() }}
                  </span>
                  <span>
                    <x-icon icon="mingcute:information-line" height="20" width="20"
                      class="mr-2 flex cursor-pointer items-center" data-toggle="popover" data-trigger="hover"
                      data-html="true" data-content="{{ $server->effective_billing_priority->description() }}">
                    </x-icon>
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="w-full overflow-x-auto rounded-lg shadow-sm">
          <table class="whitespace-no-wrap w-full">
            <tbody class="divide-y bg-white dark:divide-gray-700 dark:bg-gray-800">
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Location') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ $serverAttributes['relationships']['location']['attributes']['short'] }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Node') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ $serverAttributes['relationships']['node']['attributes']['name'] }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('OOM Killer') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ $server->product->oom_killer ? __('enabled') : __('disabled') }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('Backups') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ $server->product->backups }}
                </td>
              </tr>
              <tr class="text-gray-700 dark:text-gray-400">
                <td class="px-4 py-3">
                  <div class="flex items-center text-sm">
                    <p class="font-semibold">
                      {{ __('MySQL Database') }}
                    </p>
                  </div>
                </td>

                <td class="px-4 py-3 text-sm">
                  {{ $server->product->databases }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      @if ($server_enable_upgrade && Auth::user()->can('user.server.upgrade'))
        <x-modal title="{{ __('Upgrade/Downgrade Server') }}" btnTitle="{{ __('Upgrade / Downgrade') }}"
          btnClass=" mr-4 bg-primary-600 active:bg-primary-600 hover:bg-primary-700 focus:outline-none focus:shadow-outline-purple">
          @slot('content')
            <strong>{{ __('Current Product') }}: </strong> {{ $server->product->name }}

            <form action="{{ route('servers.upgrade', ['server' => $server->id]) }}" method="POST" class="upgrade-form"
              id="upgrade-form">
              @csrf

              <x-select
                x-on:change="$el.value ? $refs.upgradeSubmit.disabled = false : $refs.upgradeSubmit.disabled = true"
                name="product_upgrade" id="product_upgrade">
                <option value="">{{ __('Select the product') }}</option>
                @foreach ($products as $product)
                  @if ($product->id != $server->product->id && $product->disabled == false)
                    <option value="{{ $product->id }}" @if ($product->doesNotFit) disabled @endif>
                      {{ $product->name }} [ {{ Currency::formatForDisplay($product->getMonthlyPrice()) }} {{ $product->currency_code ?? 'EGP' }} @if ($product->doesNotFit)
                        ] {{ __('Server can´t fit on this node') }}
                      @else
                        ]
                      @endif
                    </option>
                  @endif
                @endforeach
              </x-select>
              <div class="mt-4 grid gap-4 md:grid-cols-2">
                <x-label title="{{ __('Billing period') }}">
                  <x-select name="period_key" required>
                    @foreach ($billing_periods as $periodKey => $seconds)
                      <option value="{{ $periodKey }}">{{ ucfirst($periodKey) }}</option>
                    @endforeach
                  </x-select>
                </x-label>
                <x-label title="{{ __('CPU') }}">
                  <x-input name="cpu" type="number" min="1" value="{{ $server->custom_cpu ?? $server->product->cpu }}" />
                </x-label>
                <x-label title="{{ __('Memory (MB)') }}">
                  <x-input name="memory" type="number" min="1" value="{{ $server->custom_memory ?? $server->product->memory }}" />
                </x-label>
                <x-label title="{{ __('Disk (MB)') }}">
                  <x-input name="disk" type="number" min="1" value="{{ $server->custom_disk ?? $server->product->disk }}" />
                </x-label>
              </div>
              <br> <strong>{{ __('Caution') }}:</strong>
              {{ __('Upgrading/Downgrading your server will apply pro-rata billing based on remaining time. Any additional payment will be processed before changes are applied.') }}.
              <br>
              <br> {{ __('Server will be automatically restarted once upgraded') }}
            </form>
          @endslot

          @slot('buttons')
            <x-button x-ref="upgradeSubmit" disabled
              class="upgrade-once focus:shadow-outline-purple w-full rounded-lg border border-transparent bg-primary-600 px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-primary-700 focus:outline-none active:bg-primary-600 sm:w-auto sm:px-4 sm:py-2"
              type="button" onclick="document.querySelector('#upgrade-form').submit()">
              {{ __('Change Product') }}
            </x-button>
          @endslot
        </x-modal>
      @endif
      <x-modal title="{{ __('Are you sure?') }}" btnTitle="Delete"
        btnClass="bg-red-600 active:bg-red-600 hover:bg-red-700 focus:shadow-outline-red">
        @slot('content')
          {{ __('This is an irreversible action, all files of this server will be removed.') }}
        @endslot
        @slot('buttons')
          <form method="post" action="{{ route('servers.destroy', ['server' => $server->id]) }}">
            @csrf
            @method('DELETE')
            <x-button
              class="focus:shadow-outline-red w-full rounded-lg border border-transparent bg-red-600 px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-red-700 focus:outline-none active:bg-red-600 sm:w-auto sm:px-4 sm:py-2"
              type="submit">
              {{ __('Delete') }}
            </x-button>
          </form>
        @endslot
      </x-modal>
      <x-modal title="{{ __('Are you sure?') }}" btnTitle="Cancel Server"
        btnDisabled="{{ $server->suspended || $server->canceled }}"
        btnClass="ml-4 bg-yellow-600 active:bg-yellow-600 hover:bg-yellow-700 focus:shadow-outline-yellow disabled:cursor-not-allowed disabled:hover:bg-yellow-600 disabled:focus:shadow-none">
        @slot('content')
          {{ __('This will cancel your current server to the next billing period. It will get suspended when the current period runs out.') }}
        @endslot
        @slot('buttons')
          <form method="post" action="{{ route('servers.cancel', ['server' => $server->id]) }}">
            @csrf
            @method('PATCH')
            <x-button
              class="focus:shadow-outline-yellow w-full rounded-lg border border-transparent bg-yellow-600 px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-yellow-700 focus:outline-none active:bg-yellow-600 sm:w-auto sm:px-4 sm:py-2"
              type="submit">
              {{ __('Yes, Cancel.') }}
            </x-button>
          </form>
        @endslot
      </x-modal>
      <x-modal title="{{ __('Update Billing Priority') }}" btnTitle="Change Billing Priority"
        btnClass="ml-4 bg-primary-600 active:bg-primary-600 hover:bg-primary-700 focus:shadow-outline-primary disabled:cursor-not-allowed disabled:hover:bg-primary-600 disabled:focus:shadow-none">
        @slot('content')
          <form action="{{ route('servers.updateBillingPriority', ['server' => $server->id]) }}" method="POST"
            id="billing_priority_form">
            @csrf
            @method('PATCH')

            <x-select
              x-on:change="$el.value ? $refs.prioritySubmit.disabled = false : $refs.prioritySubmit.disabled = true"
              name="billing_priority" id="billing_priority" autocomplete="off">

              <option value="">{{ __('Select the billing priority') }}</option>
              @foreach (App\Enums\BillingPriority::cases() as $priority)
                <option value="{{ $priority->value }}" @selected($server->effective_billing_priority == $priority)>
                  {{ $priority->label() }} - ({{ $priority->description() }})
                </option>
              @endforeach
            </x-select>

          </form>
        @endslot

        @slot('buttons')
          <x-button x-ref="prioritySubmit" disabled
            class="billing_priority_submit focus:shadow-outline-purple w-full rounded-lg border border-transparent bg-primary-600 px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 hover:bg-primary-700 focus:outline-none active:bg-primary-600 sm:w-auto sm:px-4 sm:py-2"
            type="button" onclick="document.querySelector('#billing_priority_form').submit()">
            {{ __('Update') }}
          </x-button>
        @endslot
      </x-modal>
    </x-card>

    <x-card title="Server Billing Priority">

    </x-card>

  </x-container>

  <script type="text/javascript">
    $(".upgrade-form").submit(function(e) {

      $(".upgrade-once").attr("disabled", true);
      return true;
    })

    $("#billing_priority_form").submit(function(e) {
      $(".billing_priority_submit").attr("disabled", true);
      return true;
    })
  </script>
@endsection
