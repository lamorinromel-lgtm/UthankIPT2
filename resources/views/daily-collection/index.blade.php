<x-layouts.app title="Daily Collection">

    <div class="flex flex-col gap-5">

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
                Daily Collection
            </h1>

            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($payments->total()) }} collections
            </p>
        </div>

        <form action="{{ route('daily-collection.index') }}" method="GET"
            class="flex items-center justify-start gap-2">

            <input type="text" name="search" value="{{ $search }}"
                placeholder="Search debtor name..."
                class="w-full max-w-sm rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-teal-700 focus:outline-none dark:border-stone-700 dark:bg-stone-900 dark:text-white">

            <button type="submit"
                class="rounded-lg bg-teal-800 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-700">
                Go
            </button>

            @if ($search)
                <a href="{{ route('daily-collection.index') }}"
                    class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">
                    Clear
                </a>
            @endif

        </form>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">

            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">

                    <tr>
                        <th class="px-5 py-3 font-semibold">Time</th>
                        <th class="px-5 py-3 font-semibold">Loan ID</th>
                        <th class="px-5 py-3 font-semibold">Debtor</th>
                        <th class="px-5 py-3 font-semibold">Amount</th>
                        <th class="px-5 py-3 font-semibold">Payment Allocation</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">

                    @forelse ($payments as $payment)

                        @php
                            $firstAllocation = $payment->paidPaymentSchedules->first();
                            $firstSchedule = $firstAllocation?->paymentSchedule;
                            $firstLoan = $firstSchedule?->loan;
                            $firstDebtor = $firstLoan?->debtor;
                        @endphp

                        <tr class="align-top hover:bg-stone-50 dark:hover:bg-stone-800/50">

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ \Carbon\Carbon::parse($payment->paid_at)->format('g:i:s A') }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $firstLoan?->id ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                @if ($firstDebtor)
                                    {{ $firstDebtor->lname }}, {{ $firstDebtor->fname }}
                                @else
                                    {{ $payment->payor }}
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 tabular-nums">
                                ₱{{ number_format($payment->amount, 2) }}
                            </td>

                            <td class="px-5 py-4">

                                <div class="flex min-w-[480px] flex-col gap-2">

                                    @forelse ($payment->paidPaymentSchedules as $allocation)

                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-stone-100 pb-2 last:border-0 last:pb-0 dark:border-stone-800">

                                            <span class="font-semibold">
                                                #{{ $payment->receipt_no }}
                                            </span>

                                            <span class="text-stone-600 dark:text-stone-400">
                                                {{ \Carbon\Carbon::parse($allocation->paymentSchedule->date)->format('F j, Y') }}
                                            </span>

                                            <span>
                                                ₱{{ number_format($allocation->amount, 2) }}
                                            </span>

                                            <span class="text-stone-600 dark:text-stone-400">
                                                Balance: ₱{{ number_format($allocation->paymentSchedule->balance ?? 0, 2) }}
                                            </span>

                                        </div>

                                    @empty

                                        <span class="text-stone-500 dark:text-stone-400">
                                            No payment allocation.
                                        </span>

                                    @endforelse

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">
                                No collections to display.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $payments->links() }}

    </div>

</x-layouts.app>
