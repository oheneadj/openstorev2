<div class="max-w-6xl mx-auto space-y-6 px-4 sm:px-0">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Customers</h1>
            <div class="text-sm opacity-60">Manage your business customers and their balances</div>
        </div>
        <a href="{{ route('customers.create', ['tenant' => auth()->user()->currentBusiness->slug]) }}"
            class="btn btn-primary btn-sm sm:btn-md w-full sm:w-auto">
            <span class="icon-[tabler--user-plus] size-4 mr-1"></span> New Customer
        </a>
    </div>

    <!-- Search & Filters Card -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body py-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <div class="relative flex-grow">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none opacity-50">
                        <span class="icon-[tabler--search] size-5"></span>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="Search by name, phone or email..." class="input input-bordered w-full pl-10" />
                </div>

                <select wire:model.live="filterCredit" class="select select-bordered w-full sm:w-64">
                    <option value="">All Customers</option>
                    <option value="credit">Credit Approved</option>
                    <option value="cash">Cash Only</option>
                    <option value="balance">With Outstanding Balance</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="bg-base-200">
                        <tr>
                            <th wire:click="sortBy('name')" class="cursor-pointer hover:bg-base-300">
                                <div class="flex items-center gap-1">
                                    Name
                                    @if($sortBy === 'name')
                                        <span
                                            class="icon-[tabler--chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}] size-4"></span>
                                    @endif
                                </div>
                            </th>
                            <th>Contact</th>
                            <th class="text-center">Credit Status</th>
                            <th wire:click="sortBy('current_balance')"
                                class="cursor-pointer hover:bg-base-300 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    Balance
                                    @if($sortBy === 'current_balance')
                                        <span
                                            class="icon-[tabler--chevron-{{ $sortDirection === 'asc' ? 'up' : 'down' }}] size-4"></span>
                                    @endif
                                </div>
                            </th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr class="hover:bg-base-200/30 transition-colors">
                                <td>
                                    <div class="font-bold">{{ $customer->name }}</div>
                                    <div class="text-xs opacity-50">ID: {{ substr($customer->id, 0, 8) }}</div>
                                </td>
                                <td>
                                    <div class="text-sm">
                                        @if($customer->phone)
                                            <div class="flex items-center gap-1">
                                                <span class="icon-[tabler--phone] size-3 opacity-50"></span>
                                                {{ $customer->phone }}
                                            </div>
                                        @endif
                                        @if($customer->email)
                                            <div class="flex items-center gap-1">
                                                <span class="icon-[tabler--mail] size-3 opacity-50"></span>
                                                {{ $customer->email }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($customer->is_credit_customer)
                                        <span class="badge badge-soft badge-info text-xs">Credit Approved</span>
                                    @else
                                        <span class="badge badge-soft badge-ghost text-xs">Cash Only</span>
                                    @endif
                                </td>
                                <td
                                    class="text-right font-mono font-bold @if($customer->current_balance > 0) text-error @else text-success @endif">
                                    ₵{{ number_format($customer->current_balance, 2) }}
                                </td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('customers.show', ['tenant' => auth()->user()->currentBusiness->slug, 'customer' => $customer]) }}"
                                            class="btn btn-primary btn-sm btn-square">
                                            <span class="icon-[tabler--eye] size-4"></span>
                                        </a>
                                        <a href="{{ route('customers.edit', ['tenant' => auth()->user()->currentBusiness->slug, 'customer' => $customer]) }}"
                                            class="btn btn-warning btn-sm btn-square">
                                            <span class="icon-[tabler--edit] size-4"></span>
                                        </a>
                                        <button class="btn btn-error btn-sm btn-square" x-data
                                            x-on:click="$dispatch('open-delete-modal', { id: '{{ $customer->id }}', name: '{{ $customer->name }}' })">
                                            <span class="icon-[tabler--trash] size-4"></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-20 opacity-50">
                                    <div class="flex flex-col items-center gap-2">
                                        <span class="icon-[tabler--users-group] size-12"></span>
                                        <span>No customers found.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $customers->links() }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <div x-data="{ open: false, id: null, name: '' }"
        x-on:open-delete-modal.window="open = true; id = $event.detail.id; name = $event.detail.name" x-show="open"
        style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity">
        <div class="card bg-base-100 w-full max-w-sm shadow-2xl scale-100 transform transition-transform">
            <div class="card-body text-center">
                <div class="flex justify-center mb-4 text-error">
                    <span class="icon-[tabler--alert-circle] size-16"></span>
                </div>
                <h3 class="text-xl font-bold">Delete Customer?</h3>
                <p class="py-4 text-base-content/70">
                    Are you sure you want to delete <span class="font-bold text-base-content" x-text="name"></span>?
                    <br>This action cannot be undone and only works if there is no sales history.
                </p>
                <div class="card-actions justify-center gap-4">
                    <button @click="open = false" class="btn btn-ghost">Cancel</button>
                    <button @click="open = false; $wire.deleteCustomer(id)" class="btn btn-error text-white">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>