
<x-layouts.app title="Loans">

    <div class="flex flex-col gap-5">

        <!-- Page Title -->
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Loans
            </h1>

            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }} loans
            </p>
        </div>

        
        <form action="{{ route('loans.index') }}" method="GET"
            class="flex w-full items-center justify-end gap-3">

            <label for="type" class="text-sm font-semibold">
                Filter Type:
            </label>

            <select name="type" id="type"
                onchange="this.form.submit()"
                class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 dark:border-stone-700 dark:bg-stone-900 dark:text-white">

                <option value="">All Types</option>

                <option value="daily" {{ $type == 'daily' ? 'selected' : '' }}>
                    Daily
                </option>

                <option value="weekly" {{ $type == 'weekly' ? 'selected' : '' }}>
                    Weekly
                </option>

                <option value="monthly" {{ $type == 'monthly' ? 'selected' : '' }}>
                    Monthly
                </option>

            </select>

        </form>


        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <table class="w-full whitespace-nowrap text-left text-sm">

                <caption class="sr-only">
                    Loans List
                </caption>

            
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">

                    <tr>
                        <th class="px-5 py-3 font-semibold">ID</th>
                        <th class="px-5 py-3 font-semibold">Debtor</th>
                        <th class="px-5 py-3 font-semibold">Type</th>
                        <th class="px-5 py-3 font-semibold">Term</th>
                        <th class="px-5 py-3 font-semibold">Principal</th>
                        <th class="px-5 py-3 font-semibold">Balance</th>
                        <th class="px-5 py-3 font-semibold">#</th>
                    </tr>

                </thead>

                
                <tbody class="divide-y divide-stone-200 text-stone-900 dark:divide-stone-800 dark:text-stone-100">

                    @forelse ($loans as $loan)

                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">

                            <td class="px-5 py-4">
                                {{ $loan->id }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                {{ $loan->debtor->lname }},
                                {{ $loan->debtor->fname }}
                            </td>

                            <td class="px-5 py-4">
                                {{ ucfirst($loan->type) }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $loan->terms }}
                            </td>

                            <td class="px-5 py-4">
                                ₱{{ number_format($loan->principal, 2) }}
                            </td>

                            <td class="px-5 py-4">
                                ₱{{ number_format($loan->payment_schedules_sum_balance ?? 0, 2) }}
                            </td>

                            <td class="px-5 py-4">

                                <a href="{{ route('loans.show', $loan->id) }}"class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                             View
                            </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                No loans to display.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        
        {{ $loans->links() }}

    </div>

</x-layouts.app>
